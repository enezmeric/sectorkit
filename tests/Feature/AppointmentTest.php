<?php

namespace Tests\Feature;

use App\Mail\AppointmentReceived;
use App\Models\Appointment;
use App\Models\Closure;
use App\Models\TeamMember;
use App\Support\Availability;
use App\Support\Settings;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    private function book(array $data = [])
    {
        return $this->post('/en/appointment', [
            'team_member_id' => $this->demoId(TeamMember::class), 'time' => '2027-06-08 10:00', 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$data,
        ]);
    }

    public function test_a_visitor_can_book_and_see_the_status(): void
    {
        $response = $this->book();
        $appointment = Appointment::query()->sole();

        $response->assertRedirect(url('/en/appointment/'.$appointment->reference));
        $this->assertSame('pending', $appointment->status);
        $this->get($response->headers->get('Location'))->assertOk()
            ->assertSee($appointment->reference)->assertSee('noindex')
            ->assertDontSee('555 111 22 33');
    }

    public function test_the_same_time_cannot_be_booked_twice(): void
    {
        $this->book()->assertSessionHasNoErrors();
        $this->book(['name' => 'Second'])->assertSessionHasErrors('time');
        $this->book(['team_member_id' => $this->demoId(TeamMember::class, 1)])->assertSessionHasNoErrors();
        $this->assertSame(2, Appointment::query()->count());
    }

    public function test_the_database_itself_refuses_a_double_booking(): void
    {
        $data = ['team_member_id' => $this->demoId(TeamMember::class), 'starts_at' => '2027-06-08 10:00', 'ends_at' => '2027-06-08 10:30', 'name' => 'A', 'phone' => '1', 'locale' => 'en', 'consented_at' => now()];
        Appointment::query()->create($data);

        $this->expectException(UniqueConstraintViolationException::class);
        Appointment::query()->create($data);
    }

    public function test_a_cancelled_time_is_free_again(): void
    {
        $this->book();
        Appointment::query()->sole()->update(['status' => 'cancelled']);
        $this->book()->assertSessionHasNoErrors();
    }

    public function test_only_offered_times_are_accepted(): void
    {
        foreach ([
            '2027-06-08 12:30', // break
            '2027-06-08 10:10', // between two slots
            '2027-06-08 18:00', // closing time
            '2027-06-13 10:00', // Sunday
            '2027-06-04 10:00', // past
            '2028-06-06 10:00', // too far ahead
        ] as $time) {
            $this->book(['time' => $time])->assertSessionHasErrors('time');
            $this->travel(1)->minutes(); // stay below the rate limit
        }

        $this->assertSame(0, Appointment::query()->count());
    }

    public function test_closed_days_and_short_notice_are_respected(): void
    {
        Closure::query()->create(['date' => '2027-06-08']);
        $this->book()->assertSessionHasErrors('time');

        $this->travelTo('2027-06-09 09:15'); // two hours' notice
        $times = app(Availability::class)->upcoming(TeamMember::query()->orderBy('id')->firstOrFail(), 1)->flatten();
        $this->assertSame('11:30', $times->first()->format('H:i'));
    }

    public function test_consent_and_phone_are_required(): void
    {
        $this->book(['consent' => null, 'phone' => ''])->assertSessionHasErrors(['consent', 'phone']);
    }

    public function test_a_filled_trap_field_stores_nothing(): void
    {
        $this->book(['website' => 'https://spam.example']);
        $this->post('/en/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'body' => 'Hi', 'consent' => '1', 'website' => 'x']);

        $this->assertDatabaseEmpty('appointments');
        $this->assertDatabaseEmpty('messages');
    }

    public function test_the_practice_is_notified_without_personal_details(): void
    {
        Mail::fake();
        app(Settings::class)->put(['notification_email' => 'desk@example.com']);
        $this->book();

        Mail::assertSent(AppointmentReceived::class, function (AppointmentReceived $mail) {
            $mail->assertDontSeeInText('Test Visitor');

            return $mail->hasTo('desk@example.com');
        });
    }

    public function test_forms_are_rate_limited(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $status = $this->post('/en/contact', [])->getStatusCode();
        }

        $this->assertSame(429, $status);
    }

    public function test_old_requests_are_deleted(): void
    {
        $this->book();
        $this->travel(14)->months();
        $this->artisan('model:prune', ['--model' => [Appointment::class]]);

        $this->assertDatabaseEmpty('appointments');
    }

    public function test_a_message_can_be_sent(): void
    {
        $this->post('/tr/iletisim', ['name' => 'Ayşe', 'email' => 'a@example.com', 'body' => 'Merhaba', 'consent' => '1'])->assertSessionHas('sent');
        $this->assertDatabaseHas('messages', ['name' => 'Ayşe', 'locale' => 'tr']);
    }

    /** Verify the calendar download and visitor privacy. */
    public function test_an_appointment_can_be_downloaded_as_a_calendar_file(): void
    {
        Mail::fake();

        $this->book([
            'email' => 'visitor@example.com',
            'note' => 'Private visitor note',
        ])->assertSessionHasNoErrors();

        $appointment = Appointment::query()->sole();
        $url = '/en/appointment/'.$appointment->reference;

        $this->get($url)->assertOk()
            ->assertSee('Add to calendar');

        $this->get($url.'/calendar.ics')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=UTF-8')
            ->assertHeader('Content-Disposition', 'attachment; filename="appointment.ics"')
            ->assertHeader('X-Robots-Tag', 'noindex')
            ->assertSee('BEGIN:VCALENDAR')
            ->assertSee('BEGIN:VEVENT')
            ->assertSee('SUMMARY:Appointment')
            ->assertSee('STATUS:TENTATIVE')
            ->assertSee('END:VCALENDAR')
            ->assertDontSee('Test Visitor')
            ->assertDontSee('555 111 22 33')
            ->assertDontSee('visitor@example.com')
            ->assertDontSee('Private visitor note');
    }

    /** Verify that appointment times are exported in UTC. */
    public function test_calendar_times_are_converted_to_utc(): void
    {
        $timezone = date_default_timezone_get();

        try {
            date_default_timezone_set('Europe/Istanbul');

            $this->book()->assertSessionHasNoErrors();

            $appointment = Appointment::query()->sole();
            $appointment->update([
                'status' => 'confirmed',
                'starts_at' => '2027-06-08 10:00:00',
                'ends_at' => '2027-06-08 10:30:00',
            ]);

            $this->get('/en/appointment/'.$appointment->reference.'/calendar.ics')
                ->assertOk()
                ->assertSee('DTSTART:20270608T070000Z')
                ->assertSee('DTEND:20270608T073000Z')
                ->assertSee('STATUS:CONFIRMED');
        } finally {
            date_default_timezone_set($timezone);
        }
    }

    /** Only an appointment that is still to come belongs in a calendar. */
    public function test_a_cancelled_or_completed_appointment_cannot_be_downloaded(): void
    {
        $this->book()->assertSessionHasNoErrors();

        $appointment = Appointment::query()->sole();
        $url = '/en/appointment/'.$appointment->reference;

        foreach (['cancelled', 'completed'] as $status) {
            $appointment->update(['status' => $status]);

            $this->get($url)->assertOk()->assertDontSee('Add to calendar');
            $this->get($url.'/calendar.ics')->assertNotFound();
        }
    }
}
