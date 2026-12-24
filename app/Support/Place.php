<?php

namespace App\Support;

/** Where the business is: map, directions and the areas it works in. */
class Place
{
    /** Latitude and longitude, written the way map apps copy them: "40.9900, 29.0250". */
    public const COORDINATES = '/^-?([0-8]?\d(\.\d+)?|90(\.0+)?)\s*,\s*-?((1[0-7]\d|\d{1,2})(\.\d+)?|180(\.0+)?)$/';

    /** The address from "Share > Embed a map" in Google Maps, or the whole code that contains it. */
    public const GOOGLE_EMBED = '~^(?:<iframe [^>]*src=")?(https://www\.google\.com/maps/embed\?pb=[^"\s<>]+)(?:"[^>]*>\s*(?:</iframe>)?)?$~';

    /** @return array{float, float}|null */
    public static function coordinates(): ?array
    {
        $value = (string) setting('coordinates');

        return preg_match(self::COORDINATES, $value) ? array_map('floatval', explode(',', $value)) : null;
    }

    /** Page that opens the place in a map app. */
    public static function link(): ?string
    {
        return setting('map_url') ?? self::google('search', 'query');
    }

    public static function directions(): ?string
    {
        return self::google('dir', 'destination');
    }

    /** Map to show inside the page, or null when it is switched off or the place is unknown. */
    public static function embed(): ?string
    {
        if (! setting('show_map', true)) {
            return null;
        }

        if (setting('map_embed') || ! $point = self::coordinates()) {
            return setting('map_embed');
        }

        [$latitude, $longitude] = $point;

        return 'https://www.openstreetmap.org/export/embed.html?'.http_build_query([
            'bbox' => implode(',', [$longitude - .006, $latitude - .003, $longitude + .006, $latitude + .003]),
            'layer' => 'mapnik',
            'marker' => "{$latitude},{$longitude}",
        ]);
    }

    /** @return list<string> one area per line in the panel */
    public static function areas(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) setting('service_areas')))));
    }

    private static function google(string $page, string $parameter): ?string
    {
        $point = self::coordinates();

        return $point ? "https://www.google.com/maps/{$page}/?".http_build_query(['api' => 1, $parameter => implode(',', $point)]) : null;
    }
}
