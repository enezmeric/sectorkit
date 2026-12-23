<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\SettingGroups;
use App\Http\Controllers\Admin\Concerns\HandlesFields;
use App\Http\Controllers\Controller;
use App\Support\HomeSections;
use App\Support\Locales;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesFields;

    public function edit(Settings $settings, string $group): View
    {
        return view('admin.settings', [
            'group' => $group,
            'groups' => array_keys(SettingGroups::all()),
            'fields' => SettingGroups::all()[$group],
            'value' => fn (Field $field) => $settings->raw($field->name) ?? $field->default,
        ]);
    }

    public function update(Request $request, Settings $settings, string $group): RedirectResponse
    {
        $fields = SettingGroups::all()[$group];
        $this->validateFields($request, $fields, 'admin.settings');

        if ($group === 'languages' && ! array_filter(Locales::codes(), fn (string $code) => $request->boolean("language_{$code}"))) {
            throw ValidationException::withMessages(['language_'.Locales::default() => __('admin.one_language')]);
        }

        $values = [];

        foreach ($fields as $field) {
            $values[$field->name] = $field->type === 'sections'
                ? $this->sections($request, $field->name)
                : $this->fieldValue($request, $field, $settings->raw($field->name));
        }

        $settings->put($values);

        return back()->with('status', __('admin.saved'));
    }

    private function sections(Request $request, string $name): array
    {
        $sections = [];

        foreach (HomeSections::keys() as $index => $key) {
            $sections[$key] = [
                'on' => $request->boolean("{$name}.{$key}.on"),
                'position' => max(1, min(99, $request->integer("{$name}.{$key}.position", $index + 1))),
            ];
        }

        return $sections;
    }
}
