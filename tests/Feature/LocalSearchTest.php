<?php

namespace Tests\Feature;

use App\Support\LocalSearch;
use App\Support\Settings;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalSearchTest extends TestCase
{
    private function schema(string $path): array
    {
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $this->get($path)->assertOk()->getContent(), $match);

        return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
    }

    private function set(array $values): void
    {
        app(Settings::class)->put($values);
    }

    private function saveLocation(array $values)
    {
        return $this->actingAs($this->admin())->from('/admin')->call('PUT', '/admin/settings/location', $values);
    }

    public function test_search_engines_get_the_place_in_parts(): void
    {
        $this->set([
            'postal_code' => '35600', 'country' => 'tr', 'service_areas' => ['en' => "Karşıyaka\r\n\n Bostanlı "],
            'profile_google' => 'https://maps.app.goo.gl/example', 'logo' => 'uploads/logo.png',
        ]);
        $data = $this->schema('/en');

        $this->assertSame([
            '@type' => 'PostalAddress', 'streetAddress' => 'Örnek Mah. Deneme Sok. No: 12',
            'addressLocality' => 'Karşıyaka', 'addressRegion' => 'İzmir', 'postalCode' => '35600', 'addressCountry' => 'TR',
        ], $data['address']);
        $this->assertSame(['@type' => 'GeoCoordinates', 'latitude' => 38.456, 'longitude' => 27.11], $data['geo']);
        $this->assertSame(['Karşıyaka', 'Bostanlı'], $data['areaServed']);
        $this->assertSame(['https://maps.app.goo.gl/example'], $data['sameAs']);
        $this->assertSame(url('/storage/uploads/logo.png'), $data['logo']);
        $this->assertCount(2, $data['image']);

        $service = $this->schema('/en/services/general-check-up');
        $this->assertSame(['Service', 'General check-up', url('/').'#business'], [$service['@type'], $service['name'], $service['provider']['@id']]);
    }

    public function test_a_site_from_before_these_settings_keeps_its_address_and_link(): void
    {
        $this->set(['locality' => null, 'region' => null, 'country' => null, 'coordinates' => null, 'map_url' => 'https://example.com/map']);
        $data = $this->schema('/en/contact');

        $this->assertSame('Örnek Mah. Deneme Sok. No: 12, Karşıyaka, İzmir', $data['address']);
        $this->assertSame('https://example.com/map', $data['hasMap']);
        $this->assertArrayNotHasKey('geo', $data);
        $this->get('/en/contact')->assertSee('href="https://example.com/map"', false)->assertDontSee('<iframe', false)->assertDontSee('Get directions');
    }

    public function test_the_map_waits_for_a_click_and_can_be_switched_off(): void
    {
        $response = $this->get('/en/contact')
            ->assertSee('<details class="map">', false)
            ->assertSee('marker=38.456%2C27.11" title="Map: ', false)->assertSee('loading="lazy"', false)
            ->assertSee('https://www.google.com/maps/dir/?api=1&amp;destination=38.456%2C27.11', false);
        $this->assertStringContainsString('frame-src https://www.openstreetmap.org https://www.google.com;', $response->headers->get('Content-Security-Policy'));

        $this->set(['show_map' => false]);
        $this->get('/en/contact')->assertDontSee('<iframe', false)->assertSee('Get directions');
    }

    public function test_only_the_link_of_a_google_map_is_kept(): void
    {
        $link = 'https://www.google.com/maps/embed?pb=!1m18!2sKar%C5%9F%C4%B1yaka!5e0';
        $this->saveLocation(['map_embed' => "<iframe src=\"{$link}\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\"></iframe>", 'show_map' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertSame($link, setting('map_embed'));
        $this->get('/en/contact')->assertSee('src="'.$link.'"', false);
    }

    /** @return array<string, array{string, string}> */
    public static function wrong(): array
    {
        return [
            'other site' => ['map_embed', 'https://example.com/maps/embed?pb=1'],
            'look-alike' => ['map_embed', 'https://www.google.com.example.com/maps/embed?pb=1'],
            'script' => ['map_embed', '<script src="https://www.google.com/maps/embed?pb=1"></script>'],
            'extra code' => ['map_embed', '<iframe src="https://www.google.com/maps/embed?pb=1"></iframe><script>alert(1)</script>'],
            'latitude too high' => ['coordinates', '91.0, 29.0'],
            'longitude too high' => ['coordinates', '40.9, 181'],
            'words' => ['coordinates', 'near the ferry'],
            'country name' => ['country', 'Turkey'],
        ];
    }

    #[DataProvider('wrong')]
    public function test_wrong_values_are_refused(string $field, string $value): void
    {
        $this->saveLocation([$field => $value])->assertSessionHasErrors($field);
    }

    public function test_profiles_and_areas_are_shown(): void
    {
        $this->get('/en')->assertDontSee('Areas we serve')->assertDontSee('Instagram');
        $this->set(['service_areas' => ['en' => "Karşıyaka\n<b>Konak</b>"], 'profile_instagram' => 'https://www.instagram.com/example']);

        $this->get('/en')->assertSee('Areas we serve')->assertSee('<li>Karşıyaka</li>', false)->assertDontSee('<b>Konak', false)
            ->assertSee('<a href="https://www.instagram.com/example" rel="me noopener">Instagram</a>', false);
        $this->get('/llms.txt')->assertSee('Karşıyaka, <b>Konak</b>', false)->assertSee('[Instagram](https://www.instagram.com/example)', false);
    }

    public function test_the_checklist_does_not_count_demo_content(): void
    {
        config(['app.url' => 'http://localhost']);
        $done = fn () => array_keys(array_filter(LocalSearch::checks(), fn (array $check) => $check['done']));
        $this->assertSame(['hours'], $done());

        $this->set([
            'name' => ['en' => 'Mine'], 'phone' => '+90 555 111 11 11', 'address' => ['en' => 'My street 1, Karşıyaka'], 'coordinates' => '38.1, 27.2',
            'meta_description' => ['en' => 'My words'], 'logo' => 'uploads/a.png', 'cover_image' => 'uploads/b.jpg', 'profile_google' => 'https://maps.app.goo.gl/example',
        ]);
        config(['app.url' => 'https://example.com']);
        $this->assertSame(array_keys(LocalSearch::checks()), $done());

        $this->get('/admin/local-search')->assertRedirect('/admin/login');
        $this->actingAs($this->admin())->get('/admin/local-search')->assertOk()->assertSee('Google Business Profile')->assertDontSee('admin.local');
    }
}
