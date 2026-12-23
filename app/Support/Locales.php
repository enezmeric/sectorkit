<?php

namespace App\Support;

class Locales
{
    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(config('sector.locales'));
    }

    public static function default(): string
    {
        $locale = config('app.fallback_locale');

        return in_array($locale, self::codes(), true) ? $locale : self::codes()[0];
    }

    public static function name(string $code): string
    {
        return config("sector.locales.{$code}.name", $code);
    }

    public static function segment(string $code, string $key): string
    {
        return config("sector.locales.{$code}.segments.{$key}", $key);
    }
}
