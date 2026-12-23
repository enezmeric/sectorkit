<?php

return [
    'name' => 'Veterinarian',

    // Type used in the structured data for search engines.
    'schema_type' => 'VeterinaryCare',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // A note on the home page about cases that cannot wait, with the phone number.
    'urgent' => 'call',

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'What we do',
            'services_intro' => 'Fur, feathers or shell. If yours is not on the list, ask.',
            'all_services' => 'Everything we do',
            'other_services' => 'We also do',
            'team' => 'Vets',
            'team_intro' => 'Two people who get down on the floor.',
            'posts' => 'For the people',
            'faq' => 'Before you come',
            'fields.team_member_id' => 'Vet',
            'fields.service_id' => 'Reason for the visit',
            'appointment.what' => 'What is it about?',
            'appointment.who' => 'Which vet?',
            'appointment.with' => 'Vet',
            'appointment.for' => 'Visit',
            'appointment.note_hint' => 'For example that your cat scratches or your dog does not like other dogs.',
            'closing.title' => 'Tails first, forms later.',
            'closing.text' => 'Choose a time, or call and tell us what is wrong.',
            'urgent.title' => 'Do not book, call:',
            'urgent.text' => 'trouble breathing, a seizure, poison, a hard fall, heavy bleeding, or a cat that tries to pee and cannot.',
        ],
        'tr' => [
            'services' => 'Neler yapıyoruz',
            'services_intro' => 'Tüylü, kanatlı ya da kabuklu. Sizinki listede yoksa sorun.',
            'all_services' => 'Yaptığımız her şey',
            'other_services' => 'Bunları da yapıyoruz',
            'team' => 'Veteriner hekimler',
            'team_intro' => 'Muayene için yere oturan iki kişi.',
            'posts' => 'İnsanları için',
            'faq' => 'Gelmeden önce',
            'fields.team_member_id' => 'Veteriner hekim',
            'fields.service_id' => 'Geliş nedeni',
            'appointment.what' => 'Ne için geliyorsunuz?',
            'appointment.who' => 'Hangi veteriner hekim?',
            'appointment.with' => 'Veteriner hekim',
            'appointment.for' => 'Geliş nedeni',
            'appointment.note_hint' => 'Örneğin kediniz tırmalıyorsa ya da köpeğiniz öbür köpeklerden hoşlanmıyorsa.',
            'closing.title' => 'Önce kuyruklar, sonra formlar.',
            'closing.text' => 'Bir saat seçin ya da arayıp neyi olduğunu anlatın.',
            'urgent.title' => 'Randevu almayın, arayın:',
            'urgent.text' => 'nefes almakta zorlanıyorsa, nöbet geçiriyorsa, zehirlendiyse, yüksekten düştüyse, çok kanıyorsa ya da kediniz çişini yapamıyorsa.',
        ],
    ],
];
