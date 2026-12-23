<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use Tests\TestCase;

class DentistPackTest extends TestCase
{
    protected string $sector = 'dentist';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/kanal-tedavisi', '/en/team/ege-karamuk', '/tr/ekip', '/en/articles/toothache-at-night', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"Dentist"', false)->assertSeeInOrder(['Look and care', 'Check-up', 'Repair', 'Filling']);
    }

    public function test_the_smile_has_all_thirty_two_teeth(): void
    {
        $this->assertSame(32, substr_count($this->get('/en')->getContent(), 'class="tooth'));
    }

    public function test_the_owner_changes_the_toothache_note_or_switches_it_off(): void
    {
        $this->get('/en')->assertSee('Toothache?')->assertSee('emergency department')->assertSee('class="urgent-phone" href="tel:+905550000000"', false);

        $this->actingAs($this->admin(['locale' => 'en']))->get('/admin/settings/home')->assertSee('Show the note for urgent cases');
        $this->get('/admin/settings/texts')->assertSee('Urgent note heading');

        setting()->put(['text_urgent__title' => ['en' => 'Does it hurt?']]);
        $this->get('/en')->assertSee('Does it hurt?')->assertDontSee('Toothache?');

        setting()->put(['show_urgent' => false]);
        $this->get('/en')->assertDontSee('class="urgent"', false);
    }

    public function test_a_treatment_is_booked_with_the_dentist_who_does_it(): void
    {
        $service = Service::query()->where('slug->en', 'root-canal')->sole();
        $book = fn (string $slug) => $this->from('/en/appointment')->post('/en/appointment', [
            'team_member_id' => TeamMember::query()->where('slug->en', $slug)->sole()->id, 'service_id' => $service->id,
            'time' => '2027-06-08 09:00', 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1',
        ]);

        $book('ege-karamuk')->assertSessionHasErrors('service_id');
        $book('hikmet-doruksu')->assertSessionHasNoErrors();
        $this->assertSame('10:30', Appointment::query()->sole()->ends_at->format('H:i'));
    }

    public function test_the_demo_makes_no_price_promises(): void
    {
        $this->assertSame(0, Service::query()->whereNotNull('price')->count());
        $this->get('/en/services')->assertDontSee('class="price"', false);
    }
}
