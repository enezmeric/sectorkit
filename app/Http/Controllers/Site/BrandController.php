<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Color;
use Illuminate\Http\Response;

/** The owner's own colour as a small stylesheet, because inline styles are not allowed. */
class BrandController extends Controller
{
    public function __invoke(): Response
    {
        $color = setting('brand_color');
        abort_unless(setting('own_color', false) && Color::isHex($color), 404);

        return response(sprintf(
            ':root { --brand: %s; --brand-strong: %s; --deep: %s; --wash: %s; --line: %s; }',
            $color,
            Color::mix($color, '#000000', .3),
            Color::mix($color, '#000000', .6),
            Color::mix($color, '#ffffff', .93),
            Color::mix($color, '#ffffff', .8),
        ))->withHeaders(['Content-Type' => 'text/css; charset=UTF-8', 'Cache-Control' => 'public, max-age=31536000']);
    }
}
