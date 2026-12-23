<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use Tests\TestCase;

class BeautySalonPackTest extends TestCase
{
    protected string $sector = 'beauty-salon';

    private function service(string $slug): Service
    {
        return Service::query()->where('slug->en', $slug)->sole();
    }

    private function person(string $name): TeamMember
    {
        return TeamMember::query()->where('name', $name)->sole();
    }

    private function book(string $service, string $person)
    {
        return $this->from('/en/appointment')->post('/en/appointment', [
            'team_member_id' => $this->person($person)->id, 'service_id' => $this->service($service)->id, 'time' => '2027-06-08 11:00',
            'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1',
        ]);
    }

    private function save(Service $service, array $changes)
    {
        return $this->put("/admin/content/services/{$service->id}", [
            'title' => $service->title, 'summary' => $service->summary, 'body' => $service->body, 'slug' => $service->slug,
            'price' => $service->price, 'duration' => $service->duration, 'position' => $service->position, 'is_published' => 1, ...$changes,
        ]);
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/en/services/colour', '/tr/hizmetler/kalici-oje', '/en/team', '/en/team/mine-soyluer', '/en/articles/making-polish-last', '/tr/iletisim', '/en/appointment', '/tr/randevu'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"BeautySalon"', false)->assertSee('from ₺1,800');
        $this->get('/tr')->assertSee('1.800 TL')->assertDontSee('₺1,800');
    }

    public function test_the_hero_has_one_nail_per_treatment_and_stops_at_ten(): void
    {
        $nails = fn () => substr_count(str($this->get('/en')->getContent())->betweenFirst('<ul class="nails', '</ul>')->value(), '<li>');
        $this->assertSame(10, $nails());

        Service::query()->create(['title' => ['en' => 'Eleventh'], 'slug' => ['en' => 'eleventh'], 'position' => 11, 'is_published' => true]);
        $this->assertSame(10, $nails());

        Service::query()->where('position', '>', 3)->delete();
        $this->assertSame(3, $nails());
    }

    public function test_booking_offers_only_the_people_who_do_the_treatment(): void
    {
        $pedicure = $this->service('pedicure');
        $leyla = $this->person('Leyla Örsan');

        // Leyla was chosen before, but does not do pedicures.
        $this->get("/en/appointment?service={$pedicure->id}&with={$leyla->id}")->assertOk()
            ->assertSee('Mine Soyluer')->assertDontSee('Leyla Örsan')
            ->assertSee('name="team_member_id" value="'.$this->person('Mine Soyluer')->id.'"', false);

        $this->get('/en/appointment')->assertSee('Mine Soyluer')->assertSee('Leyla Örsan');
    }

    public function test_a_booking_with_the_wrong_person_is_refused(): void
    {
        $this->book('pedicure', 'Leyla Örsan')->assertSessionHasErrors('service_id');
        $this->assertSame(0, Appointment::query()->count());

        $this->followingRedirects()->book('pedicure', 'Leyla Örsan')->assertSee('This person does not offer that service');
        $this->book('pedicure', 'Mine Soyluer')->assertSessionHasNoErrors();
        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_pages_say_who_does_what(): void
    {
        $this->get('/en/services/colour')->assertSee('Leyla Örsan')->assertDontSee('Mine Soyluer');
        $this->get('/en/team/mine-soyluer')->assertSee('Pedicure')->assertSee('Gel polish')->assertDontSee('Highlights');
    }

    public function test_the_owner_chooses_who_does_a_treatment(): void
    {
        $brows = $this->service('brows');
        $baran = $this->person('Baran Tekindal');

        $this->actingAs($this->admin())->get("/admin/content/services/{$brows->id}/edit")->assertOk()
            ->assertSee('Who does this?')->assertSee('value="'.$this->person('Ece Varolan')->id.'" checked', false);

        $this->save($brows, ['team_ids' => [(string) $baran->id]])->assertSessionHasNoErrors();
        $this->assertSame([$baran->id], $brows->fresh()->team_ids);

        $this->save($brows, ['team_ids' => [999]])->assertSessionHasErrors('team_ids.0');
        $this->assertSame([$baran->id], $brows->fresh()->team_ids);

        // Nobody chosen means everybody does it.
        $this->save($brows, [])->assertSessionHasNoErrors();
        $this->assertNull($brows->fresh()->team_ids);
        $this->book('brows', 'Leyla Örsan')->assertSessionHasNoErrors();
    }

    public function test_a_treatment_does_not_go_to_others_when_its_only_person_is_away(): void
    {
        $mine = $this->person('Mine Soyluer');
        $id = $this->service('pedicure')->id;
        $mine->update(['takes_appointments' => false]);

        $this->get("/en/appointment?service={$id}")->assertOk()->assertDontSee('name="team_member_id"', false);
        $this->book('pedicure', 'Leyla Örsan')->assertSessionHasErrors('service_id');

        $mine->delete();
        $this->get("/en/appointment?service={$id}")->assertOk()->assertDontSee('name="team_member_id"', false);
        $this->get('/en/services/pedicure')->assertOk();
    }
}
