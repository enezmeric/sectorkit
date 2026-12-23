<?php

namespace Tests\Feature;

use App\Support\Sector;
use Illuminate\Support\Arr;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    public function test_every_pack_has_a_page_in_both_languages(): void
    {
        $content = require base_path('website/content.php');

        $this->assertSame(array_keys(Arr::dot($content['en'])), array_keys(Arr::dot($content['tr'])));
        $this->assertSame([], array_diff(array_keys($content['en']['packs']), Sector::available()));
    }
}
