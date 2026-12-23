<?php

namespace Tests\Feature;

use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Support\Settings;
use Tests\TestCase;

class HomeRepairPackTest extends TestCase
{
    protected string $sector = 'home-repair';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/su-tesisati', '/en/team/derya-vida', '/tr/ekip', '/en/articles/which-wall-plug', '/tr/yazilar/ana-su-vanasini-bulun', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/en/quote', '/tr/teklif', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"HomeAndConstructionBusiness"', false)
            ->assertSeeInOrder(['Book a visit', 'Price for a bigger job', 'Water running?', 'Next free visits', 'Small jobs, one visit', 'Bigger jobs, after a look']);
    }

    public function test_the_tool_follows_the_title_and_not_the_order(): void
    {
        $tool = fn (string $words) => (string) view(sector()->view('partials.tool'), ['words' => $words]);
        $spanner = $tool('Something else');

        $this->assertSame($tool('Plumbing'), $tool('Su tesisatı'));
        $this->assertSame($tool('Painting'), $tool('BOYA badana'));
        $this->assertCount(6, array_unique([$spanner, ...array_map($tool, ['Plumbing', 'Electrics', 'Painting', 'Tiles', 'Mounting'])]));
        $this->assertSame($spanner, $tool('Appliances Beyaz eşya tamiri'));

        Service::query()->update(['is_published' => false]);
        $this->get('/en')->assertOk()->assertDontSee('class="tools"', false);
    }

    public function test_visits_and_quotes_can_be_switched_off_one_by_one(): void
    {
        app(Settings::class)->put(['quotes_enabled' => false]);
        $this->get('/en')->assertSee('>Book a visit<', false)->assertDontSee('Price for a bigger job');

        app(Settings::class)->put(['quotes_enabled' => true, 'booking_enabled' => false]);
        $this->get('/en')->assertDontSee('>Book a visit<', false)->assertSee('Price for a bigger job');
    }

    public function test_the_demo_requests_fit_the_questions(): void
    {
        $questions = QuoteQuestion::query()->published()->get();

        foreach (require sector()->path('demo-quotes.php') as $demo) {
            foreach ($demo['answers'] as $n => $answer) {
                $this->assertTrue(validator(['answer' => $answer], ['answer' => $questions[$n]->rules()])->passes(), "{$questions[$n]->t('question')}: {$answer}");
            }
        }
    }
}
