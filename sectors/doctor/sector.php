<?php

return [
    'name' => 'Doctor / clinic',

    // Type used in the structured data for search engines (schema.org).
    'schema_type' => 'MedicalClinic',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'team' => 'Doctors',
            'services_intro' => 'What people come to us for. If yours is not on the list, call and ask.',
            'team_intro' => 'You see the same person each time, so you never have to tell your story twice.',
            'faq' => 'Before your visit',
            'fields.team_member_id' => 'Doctor',
            'fields.service_id' => 'Reason for the visit',
            'appointment.what' => 'What is it about?',
            'appointment.who' => 'Which doctor?',
            'appointment.with' => 'Doctor',
            'appointment.for' => 'Visit',
            'appointment.note_hint' => 'Please leave out health details. You can talk about them during the visit.',
            'closing.title' => 'Rather talk to somebody?',
            'closing.text' => 'Book a time online, or call us and tell us in one sentence what it is about.',
            'emergency' => 'In an emergency, do not book online. Call 112.',
        ],
        'tr' => [
            'team' => 'Hekimlerimiz',
            'services_intro' => 'Bize en çok bunlar için geliniyor. Aradığınız listede yoksa arayıp sorun.',
            'team_intro' => 'Her gelişinizde aynı kişiyi görürsünüz, derdinizi baştan anlatmanız gerekmez.',
            'faq' => 'Gelmeden önce',
            'fields.team_member_id' => 'Hekim',
            'fields.service_id' => 'Geliş nedeni',
            'appointment.what' => 'Ne için geliyorsunuz?',
            'appointment.who' => 'Hangi hekim?',
            'appointment.with' => 'Hekim',
            'appointment.for' => 'Muayene',
            'appointment.note_hint' => 'Lütfen sağlık bilgisi yazmayın. Muayenede konuşabilirsiniz.',
            'closing.title' => 'Önce konuşmak mı istersiniz?',
            'closing.text' => 'İnternetten randevu alın ya da bizi arayıp geliş nedeninizi bir cümleyle anlatın.',
            'emergency' => 'Acil durumda internetten randevu almayın, 112\'yi arayın.',
        ],
    ],
];
