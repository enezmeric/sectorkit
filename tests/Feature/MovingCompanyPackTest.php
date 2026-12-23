<?php

namespace Tests\Feature;

use App\Models\Quote;
use App\Models\QuoteQuestion;
use App\Models\Service;
use Tests\TestCase;

class MovingCompanyPackTest extends TestCase
{
    protected string $sector = 'moving-company';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/paketleme', '/en/team/nergis-bantli', '/tr/ekip', '/en/articles/pack-the-kettle-last', '/tr/iletisim', '/en/quote', '/tr/teklif', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors')->assertDontSee('/en/appointment', false);
        }

        $this->get('/en')->assertSee('"@type":"MovingCompany"', false);
        $this->get('/en/appointment')->assertNotFound();
    }

    public function test_the_floors_of_the_house_are_the_first_five_services(): void
    {
        $this->get('/en')->assertSeeInOrder(['class="house"', '>4</b>', 'Home moves', '>0</b>', 'Outside lift', 'class="ladder"'], false);

        Service::query()->orderBy('position')->get()->skip(2)->each->update(['is_published' => false]);
        $this->get('/en')->assertSee('>1</b>', false)->assertDontSee('>2</b>', false);

        Service::query()->update(['is_published' => false]);
        $this->get('/en')->assertOk()->assertDontSee('class="house"', false);
    }

    public function test_a_move_is_described_with_floors_and_rooms(): void
    {
        [$from, $to, $old, $new, , $size] = QuoteQuestion::query()->published()->pluck('id')->all();
        $answers = [$from => 'Bornova', $to => 'Konak', $old => 4, $new => 0, $size => 1];
        $ask = fn (array $answers) => $this->from('/tr/teklif')->post('/tr/teklif', ['answers' => $answers, 'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1']);

        $ask(array_diff_key($answers, [$old => 0]))->assertSessionHasErrors("answers.{$old}");
        $ask($answers)->assertSessionHasNoErrors();
        $this->assertSame(['Bornova', 'Konak', '4', '0', '2+1'], array_column(Quote::query()->sole()->facts(), 'answer'));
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
