<?php

return [
    'name' => 'Barber',

    // Type used in the structured data for search engines (schema.org has none for barbers).
    'schema_type' => 'HairSalon',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'Price list',
            'services_intro' => 'The price on the board is the price you pay. Wash and blow-dry are part of every haircut.',
            'all_services' => 'Full price list',
            'other_services' => 'Also on the board',
            'team' => 'Barbers',
            'team_intro' => 'Three chairs, three pairs of hands. Pick yours when you book.',
            'chair' => 'Chair :number',
            'posts' => 'Between two haircuts',
            'faq' => 'Before you come',
            'fields.team_member_id' => 'Barber',
            'appointment.what' => 'What shall we do?',
            'appointment.who' => 'Which barber?',
            'appointment.with' => 'Barber',
            'appointment.next' => 'Next free chair',
            'appointment.note_hint' => 'Anything your barber should know beforehand, for example that a child is coming along.',
            'closing.title' => 'Time for a haircut?',
            'closing.text' => 'Book a time online or give us a call. If a chair is free, you can also just walk in.',
        ],
        'tr' => [
            'services' => 'Fiyat listesi',
            'services_intro' => 'Tabelada ne yazıyorsa onu ödersiniz. Yıkama ve fön her saç kesimine dahil.',
            'all_services' => 'Fiyat listesinin tamamı',
            'other_services' => 'Listedeki diğerleri',
            'team' => 'Berberlerimiz',
            'team_intro' => 'Üç koltuk, üç usta el. Randevu alırken berberinizi seçin.',
            'chair' => ':number. koltuk',
            'posts' => 'İki tıraş arasında',
            'faq' => 'Gelmeden önce',
            'fields.team_member_id' => 'Berber',
            'appointment.what' => 'Ne yaptıracaksınız?',
            'appointment.who' => 'Hangi berber?',
            'appointment.with' => 'Berber',
            'appointment.next' => 'İlk boş koltuk',
            'appointment.note_hint' => 'Berberinizin önceden bilmesini istediğiniz bir şey varsa yazın, örneğin yanınızda çocuk geliyorsa.',
            'closing.title' => 'Tıraş zamanı mı?',
            'closing.text' => 'İnternetten randevu alın ya da arayın. Koltuk boşsa randevusuz da gelebilirsiniz.',
        ],
    ],
];
