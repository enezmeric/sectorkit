<?php

namespace App\Support;

/** Order and visibility of the home page sections, as chosen in the panel. */
class HomeSections
{
    public const KEYS = ['next', 'services', 'team', 'place', 'posts', 'faqs', 'closing'];

    /** @return list<string> sections that this pack can show */
    public static function keys(): array
    {
        return array_values(array_filter(self::KEYS, fn (string $key) => $key !== 'next' || sector()->offers('appointments')));
    }

    /** @return array<string, array{on: bool, position: int}> in display order */
    public static function all(): array
    {
        $saved = setting('home_sections') ?? [];
        $sections = [];

        foreach (self::keys() as $index => $key) {
            $sections[$key] = [
                'on' => (bool) ($saved[$key]['on'] ?? true),
                'position' => (int) ($saved[$key]['position'] ?? $index + 1),
            ];
        }

        uasort($sections, fn (array $a, array $b) => $a['position'] <=> $b['position']);

        return $sections;
    }

    /** @return list<string> */
    public static function visible(): array
    {
        return array_keys(array_filter(self::all(), fn (array $section) => $section['on']));
    }
}
