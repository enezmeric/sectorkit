<?php

namespace App\Support;

/** Pages of the business elsewhere. Each one is a setting called profile_<key>. */
class Profiles
{
    public const NAMES = [
        'google' => 'Google', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X',
        'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn',
    ];

    /** @return array<string, string> name => address, only the ones the owner filled in */
    public static function all(): array
    {
        return collect(self::NAMES)
            ->mapWithKeys(fn (string $name, string $key) => [$name => setting("profile_{$key}")])
            ->filter()
            ->all();
    }
}
