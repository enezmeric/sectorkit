<?php

use App\Support\Sector;
use App\Support\Settings;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

if (! function_exists('lroute')) {
    /** URL of a public page in the given (or current) language. */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters);
    }
}

if (! function_exists('setting')) {
    /** Site setting. Values stored per language return the current one. Without a key you get the store itself. */
    function setting(?string $key = null, mixed $default = null): mixed
    {
        return $key === null ? app(Settings::class) : app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('media')) {
    /** Address of an uploaded picture, on the host that is being visited (localhost or 127.0.0.1). */
    function media(?string $path): ?string
    {
        return $path ? asset("storage/{$path}") : null;
    }
}

if (! function_exists('sector')) {
    function sector(): Sector
    {
        return app(Sector::class);
    }
}

if (! function_exists('label')) {
    /** Interface text. The active sector pack may override the default wording. */
    function label(string $key, array $replace = []): string
    {
        return sector()->label($key, $replace);
    }
}

if (! function_exists('markdown')) {
    /** Render admin-written Markdown. Raw HTML is stripped, unsafe links are dropped. */
    function markdown(?string $text): HtmlString
    {
        return new HtmlString(Str::markdown($text ?? '', [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }
}
