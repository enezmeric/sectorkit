<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TeamMember;
use Tests\TestCase;

class CarRepairPackTest extends TestCase
{
    protected string $sector = 'car-repair';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/fren', '/en/team/sevda-carkli', '/tr/ekip', '/en/articles/warning-lights', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"AutoRepair"', false);
    }

    public function test_the_gears_open_the_first_five_jobs_and_reverse_calls(): void
    {
        $this->get('/en')->assertSeeInOrder(['class="gear-1"', 'oil-and-filters', 'class="gear-5"', 'battery-and-starting', 'class="gear-r"', 'tel:+905550000000'], false);

        // Fewer jobs mean fewer gears, and without the note there is no reverse.
        Service::query()->orderBy('position')->get()->skip(3)->each->update(['is_published' => false]);
        setting()->put(['show_urgent' => false]);
        $this->get('/en')->assertOk()->assertSee('class="gear-3"', false)->assertDontSee('class="gear-4"', false)->assertDontSee('class="gear-r"', false);

        Service::query()->update(['is_published' => false]);
        $this->get('/en')->assertOk()->assertDontSee('class="shifter"', false);
    }

    public function test_a_drop_off_needs_the_details_of_the_car(): void
    {
        $book = fn (array $more = []) => $this->from('/en/appointment')->post('/en/appointment', [
            'team_member_id' => TeamMember::query()->where('slug->en', 'riza-kavrama')->sole()->id,
            'service_id' => Service::query()->where('slug->en', 'brakes')->sole()->id,
            'time' => '2027-06-08 09:00', 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$more,
        ]);

        $book()->assertSessionHasErrors('answer');
        $book(['answer' => 'Test car, 2014, 00 XX 000'])->assertSessionHasNoErrors();
        $this->assertSame('10:30', Appointment::query()->sole()->ends_at->format('H:i'));
    }
}
