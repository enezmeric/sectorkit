<?php

namespace App\Support;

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

    public function has(string $module): bool
    {
        return in_array($module, $this->get('modules', []), true);
    }

    public function label(string $key, array $replace = []): string
    {
        $line = $this->definition['labels'][app()->getLocale()][$key] ?? null;

        if ($line === null) {
            return __("site.{$key}", $replace);
        }

        foreach ($replace as $name => $value) {
            $line = str_replace(":{$name}", (string) $value, $line);
        }

        return $line;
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
