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
            'team_member_id' => 1, 'time' => '2027-06-08 10:00', 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$data,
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
        $this->book(['team_member_id' => 2])->assertSessionHasNoErrors();
        $this->assertSame(2, Appointment::query()->count());
    }

    public function test_the_database_itself_refuses_a_double_booking(): void
    {
        $data = ['team_member_id' => 1, 'starts_at' => '2027-06-08 10:00', 'ends_at' => '2027-06-08 10:30', 'name' => 'A', 'phone' => '1', 'locale' => 'en', 'consented_at' => now()];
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
        $times = app(Availability::class)->upcoming(TeamMember::query()->find(1), 1)->flatten();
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
}
