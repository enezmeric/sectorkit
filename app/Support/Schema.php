<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Service;
use App\Models\WorkingHour;

/** Structured data (schema.org) for search engines and assistants. */
class Schema
{
    private const DAYS = [1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    /** Safe to print inside a script tag. */
    public static function json(array $schema): string
    {
        return json_encode(['@context' => 'https://schema.org', ...$schema], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    }

    public static function business(): array
    {
        return array_filter([
            ...value(sector()->get('schema', [])),
            '@type' => sector()->get('schema_type', 'LocalBusiness'),
            '@id' => url('/').'#business',
            'name' => setting('name', config('app.name')),
            'description' => setting('meta_description'),
            'url' => lroute('home'),
            'telephone' => setting('phone'),
            'email' => setting('email'),
            'logo' => media(setting('logo')),
            'image' => array_values(array_filter([media(setting('cover_image')), media(setting('place_image'))])),
            'address' => self::address(),
            'geo' => ($point = Place::coordinates()) ? ['@type' => 'GeoCoordinates', 'latitude' => $point[0], 'longitude' => $point[1]] : null,
            'hasMap' => Place::link(),
            'areaServed' => Place::areas(),
            'sameAs' => array_values(Profiles::all()),
            'openingHoursSpecification' => WorkingHour::query()->whereNotNull('opens_at')->orderBy('weekday')->get()
                ->map(fn (WorkingHour $hours) => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => self::DAYS[$hours->weekday],
                    'opens' => $hours->opens_at,
                    'closes' => $hours->closes_at,
                ])->all(),
        ]);
    }

    /** Visitors read one line. Search engines want the town, region and postcode apart from the street. */
    private static function address(): array|string|null
    {
        $line = setting('address');
        $parts = array_filter([
            'addressLocality' => setting('locality'),
            'addressRegion' => setting('region'),
            'postalCode' => setting('postal_code'),
            'addressCountry' => strtoupper((string) setting('country')),
        ]);

        if ($parts === [] || $line === null) {
            return $line;
        }

        $known = array_map(mb_strtolower(...), $parts);
        $street = array_filter(array_map('trim', explode(',', $line)), fn (string $part) => ! in_array(mb_strtolower($part), $known, true));

        return ['@type' => 'PostalAddress', ...array_filter(['streetAddress' => implode(', ', $street)]), ...$parts];
    }

    public static function service(Service $service): array
    {
        $type = sector()->get('item_type', 'Service');

        return array_filter([
            '@type' => $type,
            'name' => $service->t('title'),
            'description' => $service->t('summary'),
            'url' => lroute('services.show', $service->t('slug')),
            'image' => media($service->image),
            ...($type === 'Service' ? [
                'provider' => array_intersect_key(self::business(), array_flip(['@type', '@id', 'name', 'url', 'telephone', 'address'])),
                'areaServed' => Place::areas(),
            ] : []),
        ]);
    }

    public static function article(Post $post): array
    {
        return array_filter([
            '@type' => 'Article',
            'headline' => $post->t('title'),
            'description' => $post->t('summary'),
            'datePublished' => $post->published_at->toIso8601String(),
            'dateModified' => $post->updated_at->toIso8601String(),
            'inLanguage' => app()->getLocale(),
            'publisher' => ['@id' => url('/').'#business'],
        ]);
    }

    /** @return array<string, string> address of the same page in every language */
    public static function alternates(string $route, ?object $record = null): array
    {
        return collect(Locales::visible())
            ->mapWithKeys(fn (string $code) => [$code => lroute($route, $record ? $record->t('slug', $code) : [], $code)])
            ->all();
    }
}
