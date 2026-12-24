<?php

namespace App\Support;

use App\Models\WorkingHour;

/** What the site can tell search engines about the place, and what the owner still has to fill in. */
class LocalSearch
{
    /** Free services outside this site where the owner lists the business. */
    public const OUTSIDE = [
        'google' => 'https://business.google.com/',
        'console' => 'https://search.google.com/search-console',
        'bing' => 'https://www.bingplaces.com/',
        'apple' => 'https://businessconnect.apple.com/',
        'reviews' => null,
    ];

    /** @return array<string, array{done: bool, link: ?string}> demo content does not count as filled in */
    public static function checks(): array
    {
        $demo = (require sector()->path('content.php'))['settings'];
        $own = fn (string $key) => filled(setting($key)) && setting()->raw($key) != ($demo[$key] ?? null)
            && ! str_contains(json_encode(setting()->raw($key)), 'demo-');
        $tab = fn (string $group) => route('admin.settings.edit', $group);

        return array_filter([
            'name' => ['done' => $own('name') && $own('phone'), 'link' => $tab('business')],
            'address' => ['done' => $own('address') && filled(setting('locality')) && filled(setting('country')), 'link' => $tab('location')],
            'map' => ['done' => $own('coordinates'), 'link' => $tab('location')],
            'hours' => ['done' => WorkingHour::query()->whereNotNull('opens_at')->exists(), 'link' => route('admin.schedule')],
            // Businesses that give quotes usually go to the customer.
            'areas' => sector()->offers('quotes') ? ['done' => $own('service_areas'), 'link' => $tab('location')] : null,
            'description' => ['done' => $own('meta_description'), 'link' => $tab('business')],
            'photos' => ['done' => $own('logo') && $own('cover_image'), 'link' => $tab('look')],
            'profile' => ['done' => filled(setting('profile_google')), 'link' => $tab('profiles')],
            'https' => ['done' => str_starts_with((string) config('app.url'), 'https://'), 'link' => null],
        ]);
    }
}
