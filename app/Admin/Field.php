<?php

namespace App\Admin;

/** One input on an admin form. */
final class Field
{
    private function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly array $rules,
        public readonly bool $translatable = false,
    ) {}

    /** Input shown once per language. Only the default language is required. */
    public static function translated(string $name, string $type = 'text', bool $required = false, int $max = 255): self
    {
        return new self($name, $type, [$required ? 'required' : 'nullable', 'string', "max:{$max}"], true);
    }

    public static function slug(): self
    {
        return new self('slug', 'slug', ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'], true);
    }

    public static function text(string $name, bool $required = false, int $max = 255): self
    {
        return new self($name, 'text', [$required ? 'required' : 'nullable', 'string', "max:{$max}"]);
    }

    public static function number(string $name, int $max = 100000): self
    {
        return new self($name, 'number', ['nullable', 'integer', 'min:0', "max:{$max}"]);
    }

    public static function toggle(string $name): self
    {
        return new self($name, 'toggle', ['boolean']);
    }

    public static function datetime(string $name): self
    {
        return new self($name, 'datetime', ['nullable', 'date_format:Y-m-d\TH:i']);
    }

    public static function image(string $name): self
    {
        return new self($name, 'image', ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000']);
    }
}
