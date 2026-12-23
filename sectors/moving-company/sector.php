<?php

return [
    'name' => 'Moving company',

    // Type used in the structured data for search engines.
    'schema_type' => 'MovingCompany',

    // Every move costs something else, so visitors ask for a price. Add "appointments" to let them book a time as well.
    'modules' => ['quotes'],

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'What we carry',
            'services_intro' => 'Prices are for moves within the city. Yours depends on the floors, the lift and the piano.',
            'all_services' => 'Everything we carry',
            'other_services' => 'We also do this',
            'team' => 'The people on the stairs',
            'team_intro' => 'The one who looks at your home also comes on the day.',
            'posts' => 'Before you pack',
            'faq' => 'Asked on the phone',
            'quote.button' => 'Get a price for my move',
            'quote.button_short' => 'Get a price',
            'quote.title' => 'What would my move cost?',
            'quote.intro' => 'Two minutes of questions. We send you a price today, and it stays the price.',
            'quote.what' => 'What are we carrying?',
            'quote.any_service' => 'It is complicated',
            'quote.about' => 'Doors, floors and boxes',
            'quote.note_hint' => 'A piano, an aquarium, a narrow staircase, a cat that hides. No full address needed yet.',
            'quote.send' => 'Ask for my price',
            'quote.sent' => 'Got it, thank you. We look at your answers and send you a price today, or tomorrow morning if it is late.',
            'closing.title' => 'Got the keys?',
            'closing.text' => 'Tell us the two floors and the day. You get one price, with the lift, the blankets and the tape in it.',
        ],
        'tr' => [
            'services' => 'Ne taşıyoruz',
            'services_intro' => 'Fiyatlar şehir içi taşımalar içindir. Sizinki katlara, asansöre ve piyanoya bağlı.',
            'all_services' => 'Taşıdıklarımızın hepsi',
            'other_services' => 'Bunları da yapıyoruz',
            'team' => 'Merdivendekiler',
            'team_intro' => 'Evinize bakmaya gelen kişi taşınma günü de gelir.',
            'posts' => 'Toplamaya başlamadan',
            'faq' => 'Telefonda sorulanlar',
            'quote.button' => 'Taşınmam ne tutar?',
            'quote.button_short' => 'Fiyat al',
            'quote.title' => 'Taşınmam ne tutar?',
            'quote.intro' => 'İki dakikalık soru. Fiyatı bugün bildiririz, sonra da değişmez.',
            'quote.what' => 'Ne taşıyacağız?',
            'quote.any_service' => 'Biraz karışık',
            'quote.about' => 'Kapılar, katlar, koliler',
            'quote.note_hint' => 'Piyano, akvaryum, dar merdiven, saklanan bir kedi. Açık adres şimdilik gerekmez.',
            'quote.send' => 'Fiyatımı iste',
            'quote.sent' => 'Aldık, teşekkürler. Yanıtlarınıza bakıp fiyatı bugün bildiririz, geç olduysa yarın sabah.',
            'closing.title' => 'Anahtarı aldınız mı?',
            'closing.text' => 'İki evin katını ve günü söyleyin. Asansör, battaniye ve bant içinde, tek bir fiyat verelim.',
        ],
    ],
];
