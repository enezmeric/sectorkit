<?php

namespace App\Admin;

use App\Support\Locales;
use App\Support\Place;
use App\Support\Profiles;

/** Everything on the Settings pages. Add a field here and read it with setting('name'). */
class SettingGroups
{
    /** Interface texts that the owner may reword. Empty means: keep the default. */
    public const TEXTS = [
        'services', 'services_intro', 'team', 'team_intro', 'posts', 'contact',
        'reach.title', 'areas.title', 'hours.title', 'faq', 'closing.title', 'closing.text', 'message.title', 'message.intro',
    ];

    /** Texts that only make sense when the pack comes with this module. */
    private const MODULE_TEXTS = [
        'appointments' => ['book', 'book_short', 'appointment.next', 'appointment.title', 'appointment.intro'],
        'quotes' => ['quote.button', 'quote.button_short', 'quote.title', 'quote.intro', 'quote.sent'],
    ];

    /** @return array<string, list<Field>> */
    public static function all(): array
    {
        return [
            'business' => [
                Field::translated('name', required: true, max: 120),
                Field::translated('tagline', max: 160),
                Field::translated('intro', 'textarea', max: 500),
                Field::translated('about', 'textarea', max: 3000),
                Field::phone('phone'),
                Field::email('email'),
                Field::translated('meta_description', 'textarea', max: 200),
            ],
            'location' => [
                Field::translated('address', max: 300),
                Field::text('locality', max: 100),
                Field::text('region', max: 100),
                Field::text('postal_code', max: 20),
                Field::pattern('country', '/^[a-z]{2}$/i', 2),
                Field::translated('directions', 'textarea', max: 500),
                Field::toggle('show_map'),
                Field::pattern('coordinates', Place::COORDINATES),
                Field::googleMap('map_embed'),
                Field::link('map_url'),
                Field::translated('service_areas', 'textarea', max: 1500),
            ],
            'profiles' => array_map(fn (string $key) => Field::link("profile_{$key}"), array_keys(Profiles::NAMES)),
            'look' => [
                Field::image('logo'),
                Field::image('cover_image'),
                Field::image('place_image'),
                Field::toggle('own_color', default: false),
                Field::color('brand_color', '#17398a'),
                Field::toggle('show_credit'),
            ],
            'home' => [
                Field::sections('home_sections'),
                Field::toggle('menu_services'),
                Field::toggle('menu_team'),
                Field::toggle('menu_posts'),
                Field::toggle('menu_contact'),
                Field::translated('notice', 'textarea', max: 300),
                ...(sector()->get('urgent') ? [Field::toggle('show_urgent')] : []),
            ],
            'whatsapp' => [
                Field::toggle('whatsapp_button'),
                Field::phone('whatsapp'),
                Field::translated('whatsapp_label', max: 60),
                Field::translated('whatsapp_text', 'textarea', max: 300),
                Field::select('whatsapp_side', ['right' => 'admin.sides.right', 'left' => 'admin.sides.left'], 'right'),
            ],
            'languages' => [
                ...array_map(fn (string $code) => Field::toggle("language_{$code}"), Locales::codes()),
                Field::select('start_language', ['auto' => 'admin.start_auto', ...array_combine(Locales::codes(), Locales::codes())], 'auto'),
                Field::toggle('show_flags'),
            ],
            'requests' => [
                ...(sector()->offers('appointments') ? [
                    Field::toggle('booking_enabled'),
                    Field::translated('booking_question', max: 120),
                    Field::toggle('booking_question_required', default: false),
                ] : []),
                ...(sector()->offers('quotes') ? [Field::toggle('quotes_enabled')] : []),
                Field::toggle('form_enabled'),
                Field::email('notification_email'),
                Field::number('retention_months', 120, 1, 12),
            ],
            'texts' => array_map(
                fn (string $key) => Field::translated(self::textName($key), str_ends_with($key, 'intro') || str_ends_with($key, 'text') ? 'textarea' : 'text', max: 300),
                [
                    ...array_merge(...array_values(array_filter(self::MODULE_TEXTS, fn (string $module) => sector()->offers($module), ARRAY_FILTER_USE_KEY))),
                    ...self::TEXTS,
                    ...(sector()->get('urgent') ? ['urgent.title', 'urgent.text'] : []),
                ],
            ),
        ];
    }

    /** Setting that holds the owner's wording for an interface text. */
    public static function textName(string $key): string
    {
        return 'text_'.str_replace('.', '__', $key);
    }
}
