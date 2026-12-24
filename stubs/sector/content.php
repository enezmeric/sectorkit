<?php

/* Demo content. Make up every person, address and number. */

return [
    'settings' => [
        'name' => ['en' => 'Demo Business', 'tr' => 'Örnek İşletme'],
        'tagline' => ['en' => 'What you do and where', 'tr' => 'Ne yaptığınız ve nerede olduğunuz'],
        'intro' => ['en' => 'One or two sentences that tell visitors they are in the right place.', 'tr' => 'Ziyaretçiye doğru yerde olduğunu anlatan bir iki cümle.'],
        'meta_description' => ['en' => 'Shown by search engines.', 'tr' => 'Arama motorlarında görünür.'],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 1, Konak, İzmir', 'tr' => 'Örnek Mah. Deneme Sok. No: 1, Konak, İzmir'],
        'locality' => 'Konak',
        'region' => 'İzmir',
        'country' => 'TR',
        'coordinates' => '38.4200, 27.1400',
        'phone' => '+90 555 000 00 00',
        'email' => 'hello@example.com',
        'slot_minutes' => 30,
        'booking_days' => 30,
        'booking_notice' => 120,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '18:00'],
        2 => ['opens_at' => '09:00', 'closes_at' => '18:00'],
        3 => ['opens_at' => '09:00', 'closes_at' => '18:00'],
        4 => ['opens_at' => '09:00', 'closes_at' => '18:00'],
        5 => ['opens_at' => '09:00', 'closes_at' => '18:00'],
    ],

    'services' => [
        [
            'slug' => ['en' => 'first-service', 'tr' => 'ilk-hizmet'],
            'title' => ['en' => 'First service', 'tr' => 'İlk hizmet'],
            'summary' => ['en' => 'What the customer gets.', 'tr' => 'Müşterinin ne alacağı.'],
            'body' => ['en' => 'Details in **Markdown**.', 'tr' => 'Ayrıntılar, **Markdown** ile.'],
            'duration' => 30,
        ],
    ],

    'team' => [
        [
            'name' => 'Deniz Örnek',
            'slug' => ['en' => 'deniz-ornek', 'tr' => 'deniz-ornek'],
            'title' => ['en' => 'Owner', 'tr' => 'Kurucu'],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'A question customers really ask?', 'tr' => 'Müşterilerin gerçekten sorduğu bir soru?'],
            'answer' => ['en' => 'A short, honest answer.', 'tr' => 'Kısa ve dürüst bir yanıt.'],
        ],
    ],

    'posts' => [],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => ['en' => '**Template.** Write what you store, why and for how long.', 'tr' => '**Şablon.** Neyi, neden ve ne kadar süre sakladığınızı yazın.'],
        ],
    ],
];
