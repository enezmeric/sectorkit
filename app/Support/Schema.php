<?php

namespace App\Support;

use App\Models\Post;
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
            'address' => setting('address'),
            'hasMap' => setting('map_url'),
            'openingHoursSpecification' => WorkingHour::query()->whereNotNull('opens_at')->orderBy('weekday')->get()
                ->map(fn (WorkingHour $hours) => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => self::DAYS[$hours->weekday],
                    'opens' => $hours->opens_at,
                    'closes' => $hours->closes_at,
                ])->all(),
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
