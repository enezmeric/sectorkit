<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Locales;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const PLAIN = [
        'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+() .\-]*$/'],
        'whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+() .\-]*$/'],
        'email' => ['nullable', 'email', 'max:190'],
        'map_url' => ['nullable', 'url:https', 'max:500'],
        'notification_email' => ['nullable', 'email', 'max:190'],
        'retention_months' => ['required', 'integer', 'min:1', 'max:120'],
    ];

    private const TRANSLATED = [
        'name' => ['string', 'max:120'],
        'tagline' => ['string', 'max:160'],
        'intro' => ['string', 'max:500'],
        'address' => ['string', 'max:300'],
        'directions' => ['string', 'max:500'],
        'meta_description' => ['string', 'max:200'],
        'notice' => ['string', 'max:300'],
    ];

    public function edit(Settings $settings): View
    {
        return view('admin.settings', [
            'settings' => $settings,
            'plain' => array_keys(self::PLAIN),
            'translated' => array_keys(self::TRANSLATED),
        ]);
    }

    public function update(Request $request, Settings $settings): RedirectResponse
    {
        $rules = self::PLAIN;
        $names = [];

        foreach (self::TRANSLATED as $key => $rule) {
            foreach (Locales::codes() as $locale) {
                $required = $key === 'name' && $locale === Locales::default();
                $rules["{$key}.{$locale}"] = [$required ? 'required' : 'nullable', ...$rule];
                $names["{$key}.{$locale}"] = __("admin.settings.{$key}").' ('.Locales::name($locale).')';
            }
        }

        foreach (array_keys(self::PLAIN) as $key) {
            $names[$key] = __("admin.settings.{$key}");
        }

        $request->validate($rules, [], $names);
        $settings->put($request->only([...array_keys(self::PLAIN), ...array_keys(self::TRANSLATED)]));

        return back()->with('status', __('admin.saved'));
    }
}
