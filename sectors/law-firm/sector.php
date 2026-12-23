<?php

return [
    'name' => 'Law firm',

    // Type used in the structured data for search engines.
    'schema_type' => 'LegalService',

    // Remove "appointments" to hide online booking completely.
    'modules' => ['appointments'],

    // A note about letters with a deadline, with the phone number.
    'urgent' => 'call',

    // Replaces the default wording in lang/*/site.php.
    'labels' => [
        'en' => [
            'services' => 'What we work on',
            'services_intro' => 'If your matter is not here, ask. We tell you who does it well.',
            'all_services' => 'All areas',
            'other_services' => 'Other areas',
            'team' => 'Who signs',
            'team_intro' => 'The lawyer you meet first is the one who does the work.',
            'posts' => 'In plain words',
            'faq' => 'Definitions',
            'book' => 'Book a first meeting',
            'book_short' => 'Book',
            'fields.team_member_id' => 'Lawyer',
            'fields.service_id' => 'Subject',
            'appointment.title' => 'Book a first meeting',
            'appointment.intro' => 'Sixty minutes, in the office or by phone. We confirm every request.',
            'appointment.next' => 'Next free meetings',
            'appointment.what' => 'What is it about?',
            'appointment.who' => 'Which lawyer?',
            'appointment.with' => 'Lawyer',
            'appointment.for' => 'Subject',
            'appointment.note_hint' => 'One sentence is enough. Please do not send details or documents through this form.',
            'closing.title' => 'Before you sign, show us.',
            'closing.text' => 'An hour now is easier than a year later.',
            'urgent.title' => 'A letter with a deadline?',
            'urgent.text' => 'Write the day you received it on the envelope, keep the envelope and call us the same day. Some deadlines are only a few days long.',
        ],
        'tr' => [
            'services' => 'Çalışma alanlarımız',
            'services_intro' => 'Konunuz burada yoksa sorun, kimin baktığını söyleyelim.',
            'all_services' => 'Tüm alanlar',
            'other_services' => 'Diğer alanlar',
            'team' => 'Taraflar',
            'team_intro' => 'İlk görüştüğünüz avukat kimse işinizi de o yürütür.',
            'posts' => 'Düz yazıyla',
            'faq' => 'Tanımlar',
            'book' => 'İlk görüşme için saat al',
            'book_short' => 'Saat al',
            'fields.team_member_id' => 'Avukat',
            'fields.service_id' => 'Konu',
            'appointment.title' => 'İlk görüşme için saat alın',
            'appointment.intro' => 'Altmış dakika, büroda ya da telefonda. Her talebi biz onaylarız.',
            'appointment.next' => 'En yakın görüşme saatleri',
            'appointment.what' => 'Konu ne?',
            'appointment.who' => 'Hangi avukat?',
            'appointment.with' => 'Avukat',
            'appointment.for' => 'Konu',
            'appointment.note_hint' => 'Bir cümle yeter. Lütfen bu formla ayrıntı ya da belge göndermeyin.',
            'closing.title' => 'İmzalamadan önce bize gösterin.',
            'closing.text' => 'Bugün bir saat, sonradan bir yıldan kolaydır.',
            'urgent.title' => 'Süreli bir yazı mı aldınız?',
            'urgent.text' => 'Aldığınız günü zarfın üstüne yazın, zarfı atmayın ve aynı gün bizi arayın. Bazı süreler yalnız birkaç gündür.',
        ],
    ],
];
