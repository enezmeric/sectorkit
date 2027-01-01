<?php

namespace Tests\Feature;

use App\Mail\QuoteOffered;
use App\Mail\QuoteReceived;
use App\Models\Quote;
use App\Models\QuoteQuestion;
use App\Models\Service;
use App\Support\Sector;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Runs on a new pack that gives quotes and takes no appointments. */
class QuoteTest extends TestCase
{
    private string $path;

    private QuoteQuestion $floor;

    private QuoteQuestion $lift;

    private QuoteQuestion $size;

    protected function setUp(): void
    {
        parent::setUp();

        $this->path = sys_get_temp_dir().'/sectorkit-'.bin2hex(random_bytes(6));
        File::makeDirectory($this->path);
        config(['sector.path' => $this->path, 'sector.active' => 'mover']);
        $this->artisan('sector:make', ['name' => 'mover'])->assertSuccessful();
        $this->modules("['quotes']");

        $this->floor = QuoteQuestion::query()->create(['question' => ['en' => 'Which floor?', 'tr' => 'Kaçıncı kat?'], 'kind' => 'number', 'is_required' => true, 'position' => 1]);
        $this->lift = QuoteQuestion::query()->create(['question' => ['en' => 'Is there a lift?', 'tr' => 'Asansör var mı?'], 'kind' => 'yes_no', 'position' => 2]);
        $this->size = QuoteQuestion::query()->create(['question' => ['en' => 'How big?', 'tr' => 'Ne kadar?'], 'kind' => 'choice', 'choices' => ['en' => "Studio\nTwo bedrooms", 'tr' => "1+0\n2+1"], 'position' => 3]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->path);
        parent::tearDown();
    }

    private function modules(string $modules): void
    {
        $file = "{$this->path}/mover/sector.php";
        File::put($file, preg_replace("/'modules' => \[.*?\]/", "'modules' => {$modules}", File::get($file)));
        app()->forgetInstance(Sector::class);
    }

    private function ask(array $data = [], string $url = '/en/quote'): TestResponse
    {
        return $this->from($url)->post($url, [
            'answers' => [$this->floor->id => '3', $this->lift->id => '1', $this->size->id => '1'],
            'name' => 'Test Visitor', 'phone' => '+90 555 111 22 33', 'consent' => '1', ...$data,
        ]);
    }

    public function test_a_visitor_can_ask_for_a_quote(): void
    {
        Mail::fake();
        setting()->put(['notification_email' => 'owner@example.com']);
        $service = Service::query()->first();

        $html = $this->get('/en/quote?service='.$service->id)->assertOk()->assertSeeInOrder(['Which floor?', 'Is there a lift?', 'Two bedrooms'])->getContent();
        $this->assertMatchesRegularExpression('/value="'.$service->id.'"\s+checked/', $html);

        $this->ask(['service_id' => $service->id, 'note' => 'A piano.'], '/tr/teklif')->assertSessionHasNoErrors()->assertRedirect('/tr/teklif#form');
        $this->get('/tr/teklif')->assertSee('talebiniz bize ulaştı');

        $quote = Quote::query()->sole();
        $this->assertSame(['new', 'tr', $service->id], [$quote->status, $quote->locale, $quote->service_id]);
        $this->assertSame(['3', 'Hayır', '2+1'], array_column($quote->facts(), 'answer'));

        // The email to the owner says that there is a request, not who sent it.
        Mail::assertSent(QuoteReceived::class, function (QuoteReceived $mail) {
            $text = $mail->render();

            return $mail->hasTo('owner@example.com') && ! str_contains($text, 'Test Visitor') && ! str_contains($text, 'piano');
        });
    }

    public function test_the_answers_are_checked(): void
    {
        $this->ask(['answers' => []])->assertSessionHasErrors("answers.{$this->floor->id}")->assertRedirect('/en/quote#form');
        $this->ask(['answers' => [$this->floor->id => 'three']])->assertSessionHasErrors("answers.{$this->floor->id}");
        $this->ask(['answers' => [$this->floor->id => '3', $this->size->id => '2']])->assertSessionHasErrors("answers.{$this->size->id}");
        $this->ask(['consent' => null])->assertSessionHasErrors('consent');
        $this->assertSame(0, Quote::query()->count());

        // Only the required question is answered.
        $this->ask(['answers' => [$this->floor->id => '0']])->assertSessionHasNoErrors();
        $this->assertSame(['0'], array_column(Quote::query()->sole()->facts(), 'answer'));
    }

    public function test_a_bot_in_the_trap_stores_nothing(): void
    {
        $this->ask(['website' => 'https://spam.example'])->assertRedirect('/en/quote#form');
        $this->assertSame(0, Quote::query()->count());
    }

    public function test_every_kind_of_question_can_be_asked(): void
    {
        $date = QuoteQuestion::query()->create(['question' => ['en' => 'When?'], 'kind' => 'date', 'position' => 4]);
        $long = QuoteQuestion::query()->create(['question' => ['en' => 'What else?'], 'hint' => ['en' => 'Fragile things'], 'kind' => 'long', 'position' => 5]);
        $this->get('/tr/teklif')->assertOk()->assertSee('type="date"', false)->assertSee('Fragile things')->assertSee('1+0');

        $base = [$this->floor->id => '1'];
        $this->ask(['answers' => $base + [$date->id => '2027-06-06']])->assertSessionHasErrors("answers.{$date->id}");
        $this->ask(['answers' => $base + [$date->id => '2027-06-12', $long->id => 'A mirror']])->assertSessionHasNoErrors();
        $this->assertSame('Saturday 12 June 2027', Quote::query()->sole()->facts()[1]['answer']);
        $this->assertSame('Cumartesi 12 Haziran 2027', Quote::query()->sole()->answers[1]['answer']['tr']);
    }

    public function test_a_translation_with_missing_choices_uses_the_default_language(): void
    {
        $this->size->update(['choices' => ['en' => "Studio\nTwo bedrooms", 'tr' => '1+0']]);
        $this->assertSame(['Studio', 'Two bedrooms'], $this->size->options('tr'));
    }

    public function test_a_changed_question_leaves_old_requests_alone(): void
    {
        $this->ask()->assertSessionHasNoErrors();
        $this->size->update(['choices' => ['en' => "Small\nLarge"]]);
        $this->lift->delete();
        $this->assertSame(['3', 'No', 'Two bedrooms'], array_column(Quote::query()->sole()->facts(), 'answer'));
    }

    public function test_the_owner_answers_with_a_price(): void
    {
        Mail::fake();
        setting()->put(['email' => 'shop@example.com']);
        $this->ask(['email' => 'visitor@example.com'], '/tr/teklif');
        $quote = Quote::query()->sole();

        $this->actingAs($this->admin());
        $this->get('/admin')->assertOk()->assertSee('Test Visitor')->assertSee('new quote requests')->assertDontSee('/admin/appointments');
        $this->get('/admin/quotes')->assertOk()->assertSee('Test Visitor');
        $this->get('/admin/quotes?q=nobody')->assertOk()->assertDontSee('Test Visitor');
        $this->get("/admin/quotes/{$quote->id}")->assertOk()->assertSee('Two bedrooms')->assertDontSee('wa.me/');

        $this->put("/admin/quotes/{$quote->id}/offer", ['price' => ''])->assertSessionHasErrors('price');
        $this->put("/admin/quotes/{$quote->id}/offer", ['price' => '12.000 ₺', 'message' => 'KDV dahil.'])->assertSessionHasNoErrors();
        $this->assertSame('offered', $quote->fresh()->status);
        Mail::assertSent(QuoteOffered::class, fn (QuoteOffered $mail) => $mail->hasTo('visitor@example.com') && $mail->hasReplyTo('shop@example.com')
            && str_contains($mail->render(), '12.000 ₺') && str_contains($mail->render(), 'Talebiniz için teşekkürler'));
        $this->get("/admin/quotes/{$quote->id}")->assertSee('https://wa.me/905551112233?text=', false);

        $this->patch("/admin/quotes/{$quote->id}", ['status' => 'accepted'])->assertSessionHasNoErrors();
        $this->patch("/admin/quotes/{$quote->id}", ['status' => 'paid'])->assertSessionHasErrors('status');
        $this->get('/admin/quotes?show=accepted')->assertSee('Test Visitor');
        $this->get('/admin/quotes?show=new')->assertDontSee('Test Visitor');

        $this->delete("/admin/quotes/{$quote->id}")->assertRedirect('/admin/quotes');
        $this->assertSame(0, Quote::query()->count());
    }

    public function test_quotes_need_an_admin(): void
    {
        $this->ask();
        $id = Quote::query()->sole()->id;
        $this->get("/admin/quotes/{$id}")->assertRedirect('/admin/login');
        $this->put("/admin/quotes/{$id}/offer", ['price' => '1'])->assertRedirect('/admin/login');
        $this->delete("/admin/quotes/{$id}")->assertRedirect('/admin/login');
        $this->assertSame('new', Quote::query()->sole()->status);
    }

    public function test_every_admin_page_works_without_appointments(): void
    {
        $this->ask();
        $admin = $this->admin();

        foreach (['en', 'tr'] as $locale) {
            $admin->update(['locale' => $locale]);

            foreach (['', '/quotes', '/quotes/'.Quote::query()->sole()->id, '/content/questions', "/content/questions/{$this->floor->id}/edit", '/content/services/create', '/schedule', '/settings/requests', '/settings/home', '/settings/texts'] as $path) {
                $html = $this->actingAs($admin)->get("/admin{$path}")->assertOk()->assertDontSee('booking_enabled')->getContent();
                $this->assertDoesNotMatchRegularExpression('/\b(admin|site)\.[a-z_]+(\.[a-z_]+)*(?=[<" ])/', strip_tags($html), "Untranslated text on /admin{$path} ({$locale})");
            }
        }

        // Opening hours can be saved without the booking fields.
        $this->put('/admin/schedule', ['days' => array_fill_keys(range(1, 7), ['opens_at' => '08:00', 'closes_at' => '17:00'])])->assertSessionHasNoErrors();
    }

    public function test_the_owner_edits_the_questions(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/content/questions', ['question' => ['en' => 'Any pets?'], 'kind' => 'yes_no', 'is_published' => '1', 'position' => 9])->assertSessionHasNoErrors();
        $this->post('/admin/content/questions', ['question' => ['en' => 'Bad'], 'kind' => 'file'])->assertSessionHasErrors('kind');
        $this->get('/en/quote')->assertSee('Any pets?');
        $this->patch('/admin/content/questions/'.QuoteQuestion::query()->latest('id')->value('id').'/toggle')->assertRedirect();
        $this->get('/en/quote')->assertDontSee('Any pets?');
    }

    public function test_the_owner_can_switch_quotes_off(): void
    {
        $this->get('/en')->assertSee('/en/quote', false)->assertDontSee('/en/appointment', false);
        $this->get('/sitemap.xml')->assertSee('/tr/teklif');

        setting()->put(['quotes_enabled' => false]);
        $this->get('/en')->assertOk()->assertDontSee('/en/quote', false);
        $this->get('/en/quote')->assertNotFound();
        $this->ask()->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/tr/teklif');
    }

    public function test_a_pack_can_offer_both(): void
    {
        $this->modules("['quotes', 'appointments']");
        $this->get('/en')->assertSee('/en/quote', false)->assertSee('/en/appointment', false);
        $this->actingAs($this->admin())->get('/admin/settings/requests')->assertSee('booking_enabled')->assertSee('quotes_enabled');
    }

    public function test_other_packs_have_no_quote_page(): void
    {
        $this->modules("['appointments']");
        $this->get('/en')->assertDontSee('/en/quote', false);
        $this->get('/en/quote')->assertNotFound();
        $this->actingAs($this->admin())->get('/admin')->assertDontSee('/admin/quotes', false)->assertDontSee('/admin/content/questions', false);
    }

    public function test_old_requests_are_deleted(): void
    {
        $this->ask();
        $this->travel(13)->months();
        $this->artisan('model:prune', ['--model' => [Quote::class]]);
        $this->assertSame(0, Quote::query()->count());
    }
}
