<?php

namespace Tests\Feature;

use App\Mail\AppointmentReceived;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RestaurantPackTest extends TestCase
{
    protected string $sector = 'restaurant';

    private function table(int $number): TeamMember
    {
        return TeamMember::query()->where('name', "No. {$number}")->sole();
    }

    private function reserve(int $table, mixed $guests, string $time = '2027-06-08 19:00', array $more = [])
    {
        return $this->from('/en/appointment')->post('/en/appointment', [
            'team_member_id' => $this->table($table)->id, 'guests' => $guests, 'time' => $time,
            'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$more,
        ]);
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/en/services/fava', '/tr/hizmetler/lor-tatlisi', '/en/team', '/tr/ekip/no-7', '/en/articles/new-olive-oil', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"Restaurant"', false)->assertSee('"acceptsReservations":true', false)->assertSee('hasMenu');
        $this->get('/tr/randevu')->assertSee('Masa ayırtın')->assertDontSee('Randevu');
    }

    public function test_the_menu_stands_under_its_headings(): void
    {
        $this->get('/en/services')->assertSeeInOrder(['Cold meze', 'Fava', 'Cretan cheese paste', 'Warm plates', 'Grilled octopus', 'Mains', 'Something sweet', 'To drink', 'Turkish coffee']);

        // Without headings it is one plain list.
        Service::query()->update(['category' => null]);
        $this->get('/en/services')->assertOk()->assertSee('Fava')->assertDontSee('class="category"', false);
    }

    public function test_the_room_plan_shows_the_tables_that_can_be_reserved(): void
    {
        $tables = fn () => substr_count($this->get('/en')->getContent(), '<svg class="table');
        $this->assertSame(7, $tables());

        $this->table(7)->update(['takes_appointments' => false]);
        $this->assertSame(6, $tables());
    }

    public function test_a_party_sees_only_tables_that_are_big_enough(): void
    {
        $this->get('/en/appointment?guests=6')->assertOk()
            ->assertSee('No. 6')->assertSee('No. 7')->assertDontSee('No. 5')
            ->assertSee('name="team_member_id" value="'.$this->table(6)->id.'"', false)
            ->assertSee('name="guests" value="6"', false)
            ->assertDontSee('Fava');

        // A table that was chosen before but is too small gives way to the smallest one that fits.
        $this->get('/en/appointment?guests=3&with='.$this->table(1)->id)->assertSee('name="team_member_id" value="'.$this->table(3)->id.'"', false);

        // Nonsense in the address does not break the page.
        $this->get('/en/appointment?guests=9999')->assertOk()->assertSee('name="guests" value="8"', false);
        $this->get('/en/appointment?guests=-3')->assertOk()->assertSee('name="guests" value="1"', false);
    }

    public function test_a_reservation_keeps_the_table_for_two_hours(): void
    {
        Mail::fake();
        setting()->put(['notification_email' => 'owner@example.com']);

        $this->reserve(3, 4)->assertSessionHasNoErrors();
        $reservation = Appointment::query()->sole();
        $this->assertSame([4, '21:00'], [$reservation->guests, $reservation->ends_at->format('H:i')]);
        Mail::assertSent(AppointmentReceived::class, fn (AppointmentReceived $mail) => str_contains($mail->render(), '4 guests') && str_contains($mail->envelope()->subject, 'New reservation'));

        $this->reserve(3, 2, '2027-06-08 20:30')->assertSessionHasErrors('time');
        $this->reserve(3, 2, '2027-06-08 21:00')->assertSessionHasNoErrors();
        $this->reserve(4, 4)->assertSessionHasNoErrors();
        $this->get('/en/appointment/'.$reservation->reference)->assertOk()->assertSee('No. 3')->assertSee('Guests')->assertDontSee('Test Visitor');
    }

    public function test_a_table_that_is_too_small_is_refused(): void
    {
        $this->reserve(1, 3)->assertSessionHasErrors('guests');
        $this->reserve(1, null)->assertSessionHasErrors('guests');
        $this->reserve(1, 0)->assertSessionHasErrors('guests');
        $this->assertSame(0, Appointment::query()->count());

        // A dish cannot sneak in and change how long the table is kept.
        $dish = Service::query()->first();
        $dish->update(['duration' => 5]);
        $this->reserve(1, 2, more: ['service_id' => $dish->id])->assertSessionHasNoErrors();
        $this->assertNull(Appointment::query()->sole()->service_id);
    }

    public function test_the_panel_speaks_of_reservations_and_seats(): void
    {
        $this->reserve(6, 5);
        $this->actingAs($this->admin(['locale' => 'en']))->get('/admin')->assertOk()->assertSee('Reservations');
        $this->get('/admin/appointments')->assertSee('5 guests')->assertDontSee('Appointments');

        $table = $this->table(2);
        $this->get("/admin/content/team/{$table->id}/edit")->assertSee('Seats');
        $this->put("/admin/content/team/{$table->id}", ['name' => 'No. 2', 'title' => $table->title, 'slug' => $table->slug, 'seats' => 3, 'takes_appointments' => 1, 'is_published' => 1])->assertSessionHasNoErrors();
        $this->assertSame(3, $table->fresh()->seats);
    }

    public function test_the_owner_changes_how_long_a_table_is_kept(): void
    {
        $days = array_fill(1, 7, ['opens_at' => '12:00', 'closes_at' => '23:00', 'break_starts_at' => null, 'break_ends_at' => null]);
        $rest = ['days' => $days, 'slot_minutes' => 30, 'booking_days' => 28, 'booking_notice' => 60];
        $this->actingAs($this->admin())->put('/admin/schedule', [...$rest, 'visit_minutes' => 90])->assertSessionHasNoErrors();
        $this->reserve(1, 2);
        $this->assertSame('20:30', Appointment::query()->sole()->ends_at->format('H:i'));

        // Empty means one step.
        $this->put('/admin/schedule', [...$rest, 'visit_minutes' => ''])->assertSessionHasNoErrors();
        $this->reserve(2, 2);
        $this->assertSame('19:30', Appointment::query()->latest('id')->first()->ends_at->format('H:i'));
    }
}
