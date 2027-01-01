<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\Availability;
use Tests\TestCase;

class BarberPackTest extends TestCase
{
    protected string $sector = 'barber';

    private function serviceId(string $slug): int
    {
        return Service::query()->where('slug->en', $slug)->value('id');
    }

    private function book(string $service, string $time)
    {
        return $this->post('/en/appointment', [
            'team_member_id' => $this->demoId(TeamMember::class), 'service_id' => $this->serviceId($service), 'time' => $time,
            'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1',
        ]);
    }

    /** @return list<string> */
    private function times(int $minutes): array
    {
        return app(Availability::class)->upcoming(TeamMember::query()->orderBy('id')->firstOrFail(), minutes: $minutes)['2027-06-08']
            ->map->format('H:i')->all();
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/en/services/groom', '/tr/hizmetler/damat-tirasi', '/en/team', '/en/team/selin-aras', '/en/articles/looking-after-a-beard', '/tr/iletisim', '/en/appointment', '/tr/randevu'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"HairSalon"', false)->assertSee('Chair 3');
    }

    public function test_prices_are_shown_in_the_language_of_the_visitor(): void
    {
        $this->get('/en')->assertSee('₺2,500');
        $this->get('/tr')->assertSee('2.500 TL')->assertDontSee('₺2,500');
        $this->get('/en/services/groom')->assertSee('₺2,500')->assertSee('120 minutes');
        $this->get('/llms.txt')->assertSee('₺2,500. 120 minutes.', false);
    }

    public function test_a_long_visit_blocks_every_time_it_covers(): void
    {
        $this->book('groom', '2027-06-08 10:00')->assertSessionHasNoErrors();
        $this->assertSame('12:00', Appointment::query()->sole()->ends_at->format('H:i'));

        $short = $this->times(30);
        $this->assertContains('09:30', $short);
        $this->assertContains('12:00', $short);
        $this->assertSame([], array_intersect(['10:00', '10:30', '11:00', '11:30'], $short));

        // An hour does not fit between 09:30 and 10:00, nor half an hour before closing time.
        $this->assertSame(['09:00', '12:00'], array_slice($this->times(60), 0, 2));
        $this->assertSame('19:00', last($this->times(60)));

        $this->book('haircut-and-beard', '2027-06-08 09:30')->assertSessionHasErrors('time');
        $this->book('haircut', '2027-06-08 09:30')->assertSessionHasNoErrors();
    }

    public function test_the_booking_page_keeps_the_choices(): void
    {
        $id = $this->serviceId('groom');

        $this->get("/en/appointment?service={$id}&with=2")->assertOk()
            ->assertSee("name=\"service_id\" value=\"{$id}\"", false)
            ->assertSee('120 minutes, ₺2,500')
            ->assertDontSee('value="2027-06-08 18:30"', false);
        $this->get('/en/appointment?with=2')->assertSee('value="2027-06-08 18:30"', false);
    }

    public function test_the_owner_can_change_a_price(): void
    {
        $service = Service::query()->find($this->serviceId('haircut'));

        $this->actingAs($this->admin())->put("/admin/content/services/{$service->id}", [
            'title' => $service->title, 'summary' => $service->summary, 'body' => $service->body, 'slug' => $service->slug,
            'price' => ['en' => '₺777', 'tr' => '777 TL'], 'duration' => 45, 'position' => 1, 'is_published' => 1,
        ])->assertSessionHasNoErrors();

        $this->get('/tr')->assertSee('777 TL');
        $this->assertSame(45, $service->fresh()->duration);
    }
}
