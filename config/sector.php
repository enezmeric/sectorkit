<?php

return [

    // Folder name of the active pack inside sectors/.
    'active' => env('SECTOR', 'doctor'),

    'path' => base_path('sectors'),

    // Public URL words per language. The first language is the default one.
    'locales' => [
        'en' => [
            'name' => 'English',
            'segments' => [
                'services' => 'services',
                'team' => 'team',
                'posts' => 'articles',
                'contact' => 'contact',
                'appointment' => 'appointment',
            ],
        ],
        'tr' => [
            'name' => 'Türkçe',
            'segments' => [
                'services' => 'hizmetler',
                'team' => 'ekip',
                'posts' => 'yazilar',
                'contact' => 'iletisim',
                'appointment' => 'randevu',
            ],
        ],
    ],

];
