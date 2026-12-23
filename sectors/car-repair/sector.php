<?php

return [
    'name' => 'Car repair shop',

    // Type used in the structured data for search engines.
    'schema_type' => 'AutoRepair',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // What to do after a breakdown, with the phone number. Reverse gear on the home page calls it too.
    'urgent' => 'call',

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'Jobs',
            'services_intro' => 'Prices include parts and labour for a small car. You get yours before we pick up a spanner.',
            'all_services' => 'All jobs',
            'other_services' => 'Other jobs',
            'team' => 'Mechanics',
            'team_intro' => 'You talk to the person who has the bonnet open.',
            'posts' => 'Under the bonnet',
            'faq' => 'Asked at the counter',
            'book' => 'Book a drop-off',
            'book_short' => 'Book',
            'fields.team_member_id' => 'Mechanic',
            'fields.service_id' => 'Job',
            'appointment.title' => 'Book a drop-off',
            'appointment.intro' => 'Tell us when you bring the car. We call you to confirm.',
            'appointment.next' => 'Next free drop-offs',
            'appointment.what' => 'What needs doing?',
            'appointment.any_service' => 'It makes a noise',
            'appointment.who' => 'Which mechanic?',
            'appointment.when' => 'When do you bring it?',
            'appointment.with' => 'Mechanic',
            'appointment.for' => 'Job',
            'appointment.note_hint' => 'What do you hear, feel or smell, and when? Cold, warm, braking, in a bend?',
            'closing.title' => 'Something rattles?',
            'closing.text' => 'It will not go away by turning up the radio. Bring the car round or call.',
            'urgent.title' => 'Broken down?',
            'urgent.text' => 'With a red light or steam, stop where it is safe, get out on the side away from the traffic and call. We tell you whether it can still drive.',
        ],
        'tr' => [
            'services' => 'İşler',
            'services_intro' => 'Fiyatlar küçük bir araç için parça ve işçilik dahildir. Sizinkini anahtarı elimize almadan önce söyleriz.',
            'all_services' => 'Tüm işler',
            'other_services' => 'Diğer işler',
            'team' => 'Ustalar',
            'team_intro' => 'Kaputu açan kimse onunla konuşursunuz.',
            'posts' => 'Kaputun altından',
            'faq' => 'Tezgâhta sorulanlar',
            'book' => 'Araç bırakma saati al',
            'book_short' => 'Saat al',
            'fields.team_member_id' => 'Usta',
            'fields.service_id' => 'İş',
            'appointment.title' => 'Araç bırakma saati alın',
            'appointment.intro' => 'Aracı ne zaman getireceğinizi seçin. Sizi arayıp onaylarız.',
            'appointment.next' => 'En yakın bırakma saatleri',
            'appointment.what' => 'Ne yapılacak?',
            'appointment.any_service' => 'Ses geliyor',
            'appointment.who' => 'Hangi usta?',
            'appointment.when' => 'Ne zaman getirirsiniz?',
            'appointment.with' => 'Usta',
            'appointment.for' => 'İş',
            'appointment.note_hint' => 'Ne duyuyor, ne hissediyor, ne kokusu alıyorsunuz? Ne zaman oluyor: soğukken, sıcakken, frende, virajda?',
            'closing.title' => 'Bir yerden ses mi geliyor?',
            'closing.text' => 'Radyoyu açınca geçmez. Aracı getirin ya da arayın.',
            'urgent.title' => 'Yolda mı kaldınız?',
            'urgent.text' => 'Kırmızı ışık yandıysa ya da buhar çıkıyorsa güvenli bir yerde durun, trafiğin olmadığı taraftan inin ve arayın. Araç yürür mü, söyleyelim.',
        ],
    ],
];
