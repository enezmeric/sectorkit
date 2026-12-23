<?php

return [
    'name' => 'Dentist',

    // Type used in the structured data for search engines.
    'schema_type' => 'Dentist',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // A note about toothache on the home page, with the phone number.
    'urgent' => 'call',

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'Treatments',
            'services_intro' => 'With the number of visits, so you can plan. What it costs, you get in writing before we start.',
            'all_services' => 'All treatments',
            'other_services' => 'Other treatments',
            'team' => 'Dentists',
            'team_intro' => 'Three people who explain first and start afterwards.',
            'posts' => 'Good to know',
            'faq' => 'Before you come',
            'fields.team_member_id' => 'Dentist',
            'fields.service_id' => 'Reason for the visit',
            'appointment.what' => 'What is it about?',
            'appointment.who' => 'Which dentist?',
            'appointment.with' => 'Dentist',
            'appointment.for' => 'Visit',
            'appointment.note_hint' => 'You can write that you are nervous. Please leave out health details, we ask about them during the visit.',
            'closing.title' => 'Been a while?',
            'closing.text' => 'You will not hear a lecture from us. Choose a time or give us a call.',
            'urgent.title' => 'Toothache?',
            'urgent.text' => 'Call before ten and we see you the same day. With a swollen face, fever or trouble swallowing, go to the emergency department.',
        ],
        'tr' => [
            'services' => 'Tedaviler',
            'services_intro' => 'Kaç seans sürdüğü yanında yazar, planınızı ona göre yapın. Ücreti başlamadan önce yazılı alırsınız.',
            'all_services' => 'Tüm tedaviler',
            'other_services' => 'Diğer tedaviler',
            'team' => 'Diş hekimleri',
            'team_intro' => 'Önce anlatan, sonra başlayan üç kişi.',
            'posts' => 'Bilmekte fayda var',
            'faq' => 'Gelmeden önce',
            'fields.team_member_id' => 'Diş hekimi',
            'fields.service_id' => 'Geliş nedeni',
            'appointment.what' => 'Ne için geliyorsunuz?',
            'appointment.who' => 'Hangi diş hekimi?',
            'appointment.with' => 'Diş hekimi',
            'appointment.for' => 'Geliş nedeni',
            'appointment.note_hint' => 'Çekiniyorsanız yazabilirsiniz. Lütfen sağlık bilgisi yazmayın, muayenede sorarız.',
            'closing.title' => 'Gelmeyeli çok mu oldu?',
            'closing.text' => 'Bizden azar işitmezsiniz. Bir saat seçin ya da arayın.',
            'urgent.title' => 'Dişiniz mi ağrıyor?',
            'urgent.text' => 'Ondan önce arayın, aynı gün bakalım. Yüzünüz şiştiyse, ateşiniz varsa ya da yutkunamıyorsanız acil servise gidin.',
        ],
    ],
];
