<?php

namespace App\Admin;

use App\Support\Place;

/** One input on an admin form. */
final class Field
{
    private function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly array $rules,
        public readonly bool $translatable = false,
        public readonly mixed $default = null,
        public readonly array $options = [],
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

    public static function phone(string $name): self
    {
        return new self($name, 'tel', ['nullable', 'string', 'max:40', 'regex:/^[0-9+() .\-]*$/']);
    }

    public static function email(string $name): self
    {
        return new self($name, 'email', ['nullable', 'email', 'max:190']);
    }

    public static function link(string $name): self
    {
        return new self($name, 'url', ['nullable', 'url:https', 'max:500']);
    }

    /** Short text with a fixed form, such as coordinates. Explain the form in a hint. */
    public static function pattern(string $name, string $pattern, int $max = 60): self
    {
        return new self($name, 'text', ['nullable', 'string', "max:{$max}", "regex:{$pattern}"]);
    }

    /** Link to a Google map, or the code that Google gives to embed it. Only the link is stored. */
    public static function googleMap(string $name): self
    {
        return new self($name, 'google-map', ['nullable', 'string', 'max:2000', 'regex:'.Place::GOOGLE_EMBED]);
    }

    public static function number(string $name, int $max = 100000, int $min = 0, ?int $default = null): self
    {
        return new self($name, 'number', [$default === null ? 'nullable' : 'required', 'integer', "min:{$min}", "max:{$max}"], default: $default);
    }

    public static function toggle(string $name, bool $default = true): self
    {
        return new self($name, 'toggle', ['boolean'], default: $default);
    }

    /** @param array<string, string> $options value => translation key */
    public static function select(string $name, array $options, string $default): self
    {
        return new self($name, 'select', ['required', 'in:'.implode(',', array_keys($options))], default: $default, options: $options);
    }

    public static function color(string $name, string $default): self
    {
        return new self($name, 'color', ['required', 'regex:/^#[0-9a-f]{6}$/i', new ReadableColor], default: $default);
    }

    public static function datetime(string $name): self
    {
        return new self($name, 'datetime', ['nullable', 'date_format:Y-m-d\TH:i']);
    }

    public static function image(string $name): self
    {
        return new self($name, 'image', ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000']);
    }

    /** One checkbox per team member. Nobody chosen is stored as empty. */
    public static function team(string $name): self
    {
        return new self($name, 'team', ['nullable', 'array', 'max:200']);
    }

    /** Sections of the home page: each can be switched off and moved. */
    public static function sections(string $name): self
    {
        return new self($name, 'sections', ['array']);
    }
}
