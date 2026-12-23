<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Models\QuoteQuestion;
use App\Support\Settings;
use Tests\TestCase;

class CleaningCompanyPackTest extends TestCase
{
    protected string $sector = 'cleaning-company';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/cam-temizligi', '/en/team/kerem-silecek', '/tr/ekip', '/en/articles/four-cloths', '/tr/yazilar/kirec-ve-bir-limon', '/tr/iletisim', '/en/quote', '/tr/teklif', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors')->assertDontSee('/en/appointment', false);
        }

        $this->get('/en')->assertSee('"@type":"LocalBusiness"', false);
    }

    public function test_the_name_is_wiped_into_the_dust_with_or_without_a_picture(): void
    {
        $this->get('/tr')->assertSeeInOrder(['class="pane-photo"', 'class="dust"', '<span>Sıfır Toz</span>'], false);

        app(Settings::class)->put(['cover_image' => null]);
        $this->get('/tr')->assertOk()->assertSee('<span>Sıfır Toz</span>', false)->assertDontSee('class="pane-photo"', false);
    }

    public function test_a_place_is_described_by_size_and_how_often(): void
    {
        [$where, $size, $often] = QuoteQuestion::query()->published()->pluck('id')->all();
        $ask = fn (array $answers) => $this->from('/en/quote')->post('/en/quote', ['answers' => $answers, 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1']);

        $ask([$where => 'Muratpaşa', $size => 'big', $often => 1])->assertSessionHasErrors("answers.{$size}");
        $ask([$where => 'Muratpaşa', $size => 95, $often => 1])->assertSessionHasNoErrors();
        $this->assertSame(['Muratpaşa', '95', 'Every week'], array_column(Quote::query()->sole()->facts(), 'answer'));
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
