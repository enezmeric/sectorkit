<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Admin\Field;
use App\Support\Locales;
use App\Support\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Validates and reads the inputs that Field describes. */
trait HandlesFields
{
    /** @param list<Field> $fields */
    protected function validateFields(Request $request, array $fields, string $labels): void
    {
        $rules = $names = [];

        foreach ($fields as $field) {
            $names[$field->name] = __("{$labels}.{$field->name}");

            if (! $field->translatable) {
                $rules[$field->name] = $field->rules;

                if ($field->type === 'team') {
                    $rules["{$field->name}.*"] = ['integer', 'exists:team_members,id'];
                }

                continue;
            }

            foreach (Locales::codes() as $locale) {
                $names["{$field->name}.{$locale}"] = $names[$field->name].' ('.Locales::name($locale).')';
                $rules["{$field->name}.{$locale}"] = $locale === Locales::default()
                    ? $field->rules
                    : array_map(fn (mixed $rule) => $rule === 'required' ? 'nullable' : $rule, $field->rules);
            }
        }

        $request->validate($rules, [], $names);
    }

    protected function fieldValue(Request $request, Field $field, mixed $current): mixed
    {
        return match (true) {
            $field->type === 'image' => $this->storeImage($request, $field->name, $current),
            $field->type === 'google-map' => preg_match(Place::GOOGLE_EMBED, trim((string) $request->input($field->name)), $match) ? html_entity_decode($match[1]) : null,
            $field->type === 'toggle' => $request->boolean($field->name),
            $field->type === 'team' => array_map('intval', array_values($request->input($field->name) ?? [])) ?: null,
            $field->translatable => collect(Locales::codes())
                ->mapWithKeys(fn (string $locale) => [$locale => $request->input("{$field->name}.{$locale}")])
                ->filter()
                ->all(),
            default => $request->input($field->name),
        };
    }

    private function storeImage(Request $request, string $name, ?string $current): ?string
    {
        if ($file = $request->file($name)) {
            $new = $file->store('uploads', 'public');
        } elseif ($request->boolean("remove_{$name}")) {
            $new = null;
        } else {
            return $current;
        }

        if ($current) {
            Storage::disk('public')->delete($current);
        }

        return $new;
    }
}
