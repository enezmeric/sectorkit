<?php

namespace App\Support;

use App\Admin\SettingGroups;
use Illuminate\Support\Facades\View;
use InvalidArgumentException;

/** The active sector pack: identity, wording, enabled modules and view overrides. */
class Sector
{
    private array $definition;

    public function __construct(public readonly string $name)
    {
        // The name ends up in a file path, so accept a plain folder name only.
        if (! preg_match('/^[a-z0-9-]+$/', $name) || ! is_file($this->path('sector.php'))) {
            throw new InvalidArgumentException("Sector pack [{$name}] was not found.");
        }

        $this->definition = require $this->path('sector.php');
    }

    public function path(string $file = ''): string
    {
        return rtrim(config('sector.path')."/{$this->name}/{$file}", '/');
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->definition, $key, $default);
    }

    /** The pack comes with this module, whether or not the owner uses it. */
    public function offers(string $module): bool
    {
        return in_array($module, $this->get('modules', []), true);
    }

    /** Visitors book a table for a number of guests, not a person for a service. */
    public function booksTables(): bool
    {
        return $this->get('booking') === 'tables';
    }

    /** The module is part of the pack and switched on in the panel. */
    public function has(string $module): bool
    {
        return $this->offers($module) && ($module !== 'appointments' || setting('booking_enabled', true));
    }

    /** Wording from the panel first, then from the pack, then the shared text. */
    public function label(string $key, array $replace = []): string
    {
        $locale = app()->getLocale();
        $line = (setting()->raw(SettingGroups::textName($key))[$locale] ?? null) ?: $this->defaultLabel($key, $locale);

        foreach ($replace as $name => $value) {
            $line = str_replace(":{$name}", (string) $value, $line);
        }

        return $line;
    }

    public function defaultLabel(string $key, string $locale): string
    {
        return $this->definition['labels'][$locale][$key] ?? __("site.{$key}", [], $locale);
    }

    /** Pack view when it exists, shared view otherwise. */
    public function view(string $name): string
    {
        return View::exists("sector::{$name}") ? "sector::{$name}" : "site.{$name}";
    }

    /** @return list<string> */
    public static function available(): array
    {
        return array_map(
            fn (string $file) => basename(dirname($file)),
            glob(config('sector.path').'/*/sector.php') ?: [],
        );
    }
}
