<?php

namespace App\Support;

class Locales
{
    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(config('sector.locales'));
    }

    /**
     * Languages that visitors can use. The owner can switch one off in the panel.
     *
     * @return list<string>
     */
    public static function visible(): array
    {
        return array_values(array_filter(self::codes(), fn (string $code) => setting("language_{$code}", true))) ?: self::codes();
    }

    /** Address of the flag picture, when the language has one. */
    public static function flag(string $code): ?string
    {
        $file = "flags/{$code}.svg";

        return setting('show_flags', true) && is_file(public_path($file)) ? asset($file) : null;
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
