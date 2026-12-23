<?php

return [
    'name' => 'Beauty salon',

    // Type used in the structured data for search engines.
    'schema_type' => 'BeautySalon',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'Treatments',
            'services_intro' => 'With the time we set aside and what it costs. If your hair needs more, we tell you before we start.',
            'all_services' => 'All treatments',
            'other_services' => 'Other treatments',
            'team' => 'Our hands',
            'team_intro' => 'Everybody does what they do best. When you book, you see who offers your treatment.',
            'posts' => 'Between visits',
            'faq' => 'Good to know',
            'fields.service_id' => 'Treatment',
            'fields.team_member_id' => 'With',
            'appointment.what' => 'What would you like?',
            'appointment.who' => 'With whom?',
            'appointment.with' => 'With',
            'appointment.next' => 'Next free times',
            'appointment.note_hint' => 'For colour: roughly how long your hair is and what is on it now.',
            'closing.title' => 'When shall we see you?',
            'closing.text' => 'Book online, or call us if you want to talk about colour first.',
        ],
        'tr' => [
            'services' => 'Bakımlar',
            'services_intro' => 'Ayırdığımız süre ve fiyatıyla. Saçınız daha fazlasını isterse başlamadan söyleriz.',
            'all_services' => 'Bütün bakımlar',
            'other_services' => 'Diğer bakımlar',
            'team' => 'İşin ustaları',
            'team_intro' => 'Herkes en iyi bildiği işi yapar. Randevu alırken seçtiğiniz bakımı kimin yaptığını görürsünüz.',
            'posts' => 'İki randevu arasında',
            'faq' => 'Bilmekte fayda var',
            'fields.service_id' => 'Bakım',
            'fields.team_member_id' => 'Kiminle',
            'appointment.what' => 'Ne yaptırmak istersiniz?',
            'appointment.who' => 'Kiminle?',
            'appointment.with' => 'Kiminle',
            'appointment.next' => 'İlk boş saatler',
            'appointment.note_hint' => 'Boya için saçınızın yaklaşık uzunluğunu ve şu an üzerinde ne olduğunu yazın.',
            'closing.title' => 'Sizi ne zaman bekleyelim?',
            'closing.text' => 'İnternetten randevu alın ya da önce rengi konuşmak isterseniz arayın.',
        ],
    ],
];
