<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Service;
use App\Support\Settings;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public static function pages(): array
    {
        return array_map(fn ($path) => [$path], array_combine($paths = [
            '/en', '/tr',
            '/en/services', '/tr/hizmetler', '/en/services/general-check-up', '/tr/hizmetler/genel-muayene',
            '/en/team', '/en/team/deniz-aksoy', '/tr/ekip/ege-tunali',
            '/en/articles', '/tr/yazilar/atesli-cocuk',
            '/en/contact', '/tr/iletisim', '/en/appointment', '/tr/randevu',
            '/en/privacy', '/tr/aydinlatma-metni',
            '/sitemap.xml', '/robots.txt', '/llms.txt',
        ], $paths));
    }

    #[DataProvider('pages')]
    public function test_page_opens(string $path): void
    {
        $this->get($path)->assertOk();
    }

    public function test_every_address_in_the_sitemap_opens(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap.xml')->getContent());
        $this->assertGreaterThan(30, count($xml->url));

        foreach ($xml->url as $url) {
            $this->get((string) $url->loc)->assertOk();
        }
    }

    public function test_structured_data_is_valid_json(): void
    {
        $html = $this->get('/tr')->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);
        $data = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $data['@context']);
        $this->assertSame('MedicalClinic', $data['@type']);
        $this->assertCount(6, $data['openingHoursSpecification']);
    }

    public function test_article_open_graph_image_is_optional(): void
    {
        $post = Post::query()->where('slug->en', 'measuring-blood-pressure-at-home')->firstOrFail();

        $post->update(['image' => 'articles/cover.jpg']);

        $this->get('/en/articles/measuring-blood-pressure-at-home')
            ->assertOk()
            ->assertSee('<meta property="og:image" content="'.url('/storage/articles/cover.jpg').'">', false);

        $post->update(['image' => null]);

        $this->get('/en/articles/measuring-blood-pressure-at-home')
            ->assertOk()
            ->assertDontSee('property="og:image"', false);

        $this->get('/en')->assertOk()->assertDontSee('property="og:image"', false);
    }

    public function test_pages_link_to_their_translation(): void
    {
        $this->get('/en/services/child-health')->assertSee('hreflang="tr" href="'.url('/tr/hizmetler/cocuk-sagligi').'"', false);
    }

    public function test_hidden_and_scheduled_content_is_not_public(): void
    {
        Service::query()->orderBy('id')->first()->update(['is_published' => false]);
        Post::query()->orderBy('id')->first()->update(['published_at' => now()->addDay()]);

        $this->get('/en/services/general-check-up')->assertNotFound();
        $this->get('/en/articles/measuring-blood-pressure-at-home')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('general-check-up')->assertDontSee('measuring-blood-pressure');
    }

    public function test_untranslated_content_falls_back_to_the_default_language(): void
    {
        Service::query()->create(['title' => ['en' => 'Only English'], 'slug' => ['en' => 'only-english'], 'summary' => ['en' => 'x']]);

        $this->get('/tr/hizmetler/only-english')->assertOk()->assertSee('Only English');
    }

    public function test_admin_text_cannot_inject_html(): void
    {
        Service::query()->orderBy('id')->first()->update(['body' => ['en' => '<script>alert(1)</script> [x](javascript:alert(1))'], 'title' => ['en' => '<img src=x onerror=alert(1)>']]);
        app(Settings::class)->put(['name' => ['en' => '</script><script>alert(2)</script>']]);

        $this->get('/en/services/general-check-up')->assertOk()
            ->assertDontSee('<script>alert', false)->assertDontSee('<img src=x', false)->assertDontSee('javascript:alert', false);
        $this->get('/en')->assertDontSee('<script>alert', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get('/en');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("default-src 'self'", $response->headers->get('Content-Security-Policy'));
    }

    public function test_unknown_page_is_a_friendly_404(): void
    {
        $this->get('/tr/yok')->assertNotFound()->assertSee('Böyle bir sayfa yok');
    }
}
