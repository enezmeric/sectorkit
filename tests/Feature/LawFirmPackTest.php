<?php

namespace Tests\Feature;

use App\Models\Service;
use Tests\TestCase;

class LawFirmPackTest extends TestCase
{
    protected string $sector = 'law-firm';

    public function test_every_page_opens_in_both_languages(): void
    {
        foreach (['/en', '/tr', '/en/services', '/tr/hizmetler/miras', '/en/team/kerem-bent', '/tr/ekip', '/en/articles/letter-from-the-court', '/tr/iletisim', '/en/appointment', '/tr/randevu', '/llms.txt'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('>site.', false)->assertDontSee('Doctors');
        }

        $this->get('/en')->assertSee('"@type":"LegalService"', false)->assertSee('A letter with a deadline?');
        $this->get('/en/appointment')->assertSee('Who is the other side?');
    }

    public function test_the_small_print_grows_and_stays_readable_as_text(): void
    {
        $line = function (): string {
            preg_match('/<p class="small-print">(.*?)<\/p>/s', $this->get('/en')->getContent(), $found);

            return $found[1];
        };

        $this->assertSame((string) setting('intro'), trim(preg_replace('/\s+/', ' ', strip_tags($line()))));
        $this->assertStringContainsString('size-0', $line());
        $this->assertSame(1, substr_count($line(), 'size-9'));
        $this->assertSame(2, substr_count($line(), 'is-marked'));

        // One word or none is fine too, and markup in it stays text.
        setting()->put(['intro' => ['en' => '<b>Hello</b>']]);
        $this->assertStringContainsString('&lt;b&gt;Hello', $line());
        setting()->put(['intro' => null]);
        $this->assertSame('', trim($line()));
    }

    public function test_the_demo_makes_no_price_promises(): void
    {
        $this->assertSame(0, Service::query()->whereNotNull('price')->count());
    }
}
