<?php

return [
    'name' => 'Cleaning company',

    // Type used in the structured data for search engines.
    'schema_type' => 'LocalBusiness',

    // Every home is another size, so visitors ask for a price. Add "appointments" to let them book a time as well.
    'modules' => ['quotes'],

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'What we wipe, wash and polish',
            'services_intro' => 'Every price is for the whole job, with our own machines, cloths and cleaning products.',
            'all_services' => 'All our work',
            'other_services' => 'We also clean',
            'team' => 'Who gets the key',
            'team_intro' => 'The same people every time. You know their names, they know your cat.',
            'posts' => 'Do it yourself',
            'faq' => 'Before you ask',
            'quote.button' => 'What does my place cost?',
            'quote.button_short' => 'Get a price',
            'quote.title' => 'What does my place cost?',
            'quote.intro' => 'Tell us how big it is and how bad it is. You get one price for the whole job.',
            'quote.what' => 'What needs cleaning?',
            'quote.any_service' => 'All of it, please',
            'quote.about' => 'About the place',
            'quote.note_hint' => 'A chandelier, a dog, a neighbour who sleeps until noon. No full address needed yet.',
            'quote.send' => 'Ask for my price',
            'quote.sent' => 'Thank you. We read your answers and send you a price today, or tomorrow morning if it is late.',
            'closing.title' => 'Written "wash me" somewhere?',
            'closing.text' => 'Send us the size and a day. We bring everything except the water.',
        ],
        'tr' => [
            'services' => 'Sildiklerimiz, yıkadıklarımız',
            'services_intro' => 'Fiyatlar işin tamamı içindir; makine, bez ve temizlik malzemesi bizden.',
            'all_services' => 'İşlerimizin hepsi',
            'other_services' => 'Bunları da temizliyoruz',
            'team' => 'Anahtarı kime veriyorsunuz',
            'team_intro' => 'Her seferinde aynı kişiler. Siz onların adını bilirsiniz, onlar kedinizinkini.',
            'posts' => 'Kendiniz yapın',
            'faq' => 'Sormadan önce',
            'quote.button' => 'Benim evim ne tutar?',
            'quote.button_short' => 'Fiyat al',
            'quote.title' => 'Benim evim ne tutar?',
            'quote.intro' => 'Ne kadar büyük, ne kadar kirli, söyleyin. İşin tamamı için tek fiyat verelim.',
            'quote.what' => 'Neresi temizlenecek?',
            'quote.any_service' => 'Hepsi, lütfen',
            'quote.about' => 'Temizlenecek yer',
            'quote.note_hint' => 'Avize, köpek, öğlene kadar uyuyan komşu. Açık adres şimdilik gerekmez.',
            'quote.send' => 'Fiyatımı iste',
            'quote.sent' => 'Teşekkürler. Yanıtlarınızı okuyup fiyatı bugün bildiririz, geç olduysa yarın sabah.',
            'closing.title' => 'Bir yere "beni yıka" mı yazdılar?',
            'closing.text' => 'Metrekareyi ve günü yazın. Sudan başka her şeyi biz getiririz.',
        ],
    ],
];
