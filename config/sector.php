<?php

return [

    // Folder name of the active pack inside sectors/.
    'active' => env('SECTOR', 'doctor'),

    'path' => base_path('sectors'),

    // Where `php artisan sector:publish` puts the colours, icon and fonts of the active pack.
    'public' => public_path('sector'),

    // Used once by `php artisan sector:install` to create the first admin without prompts.
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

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
                'quote' => 'quote',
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
                'quote' => 'teklif',
            ],
        ],
    ],

];
