<?php

return [
    'name' => '{{ title }}',

    // Most specific type that fits, see https://schema.org/LocalBusiness
    'schema_type' => 'LocalBusiness',

    // Remove "appointments" when the business does not take bookings.
    'modules' => ['appointments'],

    // Your wording for this trade. Every key in lang/en/site.php can be replaced.
    'labels' => [
        'en' => [
            // 'team' => 'Barbers',
        ],
        'tr' => [
            // 'team' => 'Berberlerimiz',
        ],
    ],
];
