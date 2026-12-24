<?php

/*
| Demo content. Every person, address and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| Treatment pages and articles hold general information only; have a dentist review them before real use.
| There are no prices, before-and-after pictures or patient reviews on purpose: many countries, Türkiye included, restrict them.
*/

$care = ['en' => 'Look and care', 'tr' => 'Kontrol ve bakım'];
$repair = ['en' => 'Repair', 'tr' => 'Onarım'];

return [

    'settings' => [
        'name' => ['en' => 'Thirty-Two', 'tr' => 'Otuz İki'],
        'tagline' => ['en' => 'Dental practice in Samsun', 'tr' => 'Samsun\'da diş hekimleri'],
        'intro' => [
            'en' => 'Dentists for all thirty-two, and for the people attached to them. If you are nervous, say so. We have time.',
            'tr' => 'Otuz ikisine de bakan diş hekimleri, dişlerin sahibini de unutmadan. Çekiniyorsanız söyleyin, vaktimiz var.',
        ],
        'meta_description' => [
            'en' => 'Dental practice in Samsun: check-ups, cleaning, fillings, root canals, crowns and children\'s dentistry. Same-day visits for toothache. Book online.',
            'tr' => 'Samsun\'da diş hekimi: kontrol, diş taşı temizliği, dolgu, kanal tedavisi, kaplama ve çocuk diş hekimliği. Ağrıda aynı gün muayene. İnternetten randevu.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Cad. No: 32, İlkadım, Samsun', 'tr' => 'Örnek Mah. Deneme Cad. No: 32, İlkadım, Samsun'],
        'directions' => [
            'en' => 'First floor, with a lift. The tram stops across the street.',
            'tr' => 'Birinci kat, asansör var. Tramvay karşıda durur.',
        ],
        'about' => [
            'en' => 'Two treatment rooms, a window in each, and paper fish above the chair that generations of children have counted. There are nine. Before we start, you hear what we found, what can wait and what it costs. If you raise your hand, we stop.',
            'tr' => 'İki muayene odası, ikisinde de pencere ve koltuğun üstünde nice çocuğun saydığı kâğıt balıklar. Dokuz tane. Başlamadan önce ne bulduğumuzu, neyin bekleyebileceğini ve ne tutacağını duyarsınız. Elinizi kaldırırsanız dururuz.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'room.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Write on WhatsApp', 'tr' => 'WhatsApp\'tan yazın'],
        'whatsapp_text' => ['en' => 'Hello, I would like to ask about an appointment.', 'tr' => 'Merhaba, randevu hakkında bilgi almak istiyorum.'],
        'email' => 'hello@example.com',
        'locality' => 'İlkadım',
        'region' => 'Samsun',
        'country' => 'TR',
        'coordinates' => '41.2900, 36.3300',
        'notification_email' => null,
        'slot_minutes' => 30,
        'booking_days' => 45,
        'booking_notice' => 120,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        2 => ['opens_at' => '09:00', 'closes_at' => '20:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        3 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        4 => ['opens_at' => '09:00', 'closes_at' => '20:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        5 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        6 => ['opens_at' => '10:00', 'closes_at' => '14:00'],
        7 => [],
    ],

    'services' => [
        [
            'slug' => ['en' => 'check-up', 'tr' => 'kontrol'],
            'category' => $care,
            'image' => 'check-up.webp',
            'title' => ['en' => 'Check-up', 'tr' => 'Kontrol'],
            'summary' => ['en' => 'One visit. We look at every tooth and tell you what we see.', 'tr' => 'Tek seans. Her dişe tek tek bakar, gördüğümüzü söyleriz.'],
            'body' => [
                'en' => "## What happens\n\n- A look at teeth, gums, tongue and jaw\n- An X-ray only if something needs a closer look\n- A plan on paper: what is urgent, what can wait, what is fine\n\n## How often\n\nMost people do well with one visit every six to twelve months. Your dentist tells you what suits you.\n\nTell us about medicines you take, a pregnancy or a heart condition before we start.",
                'tr' => "## Neler yapılır\n\n- Dişlere, diş etlerine, dile ve çeneye bakılır\n- Yalnız yakından bakmak gereken bir yer varsa röntgen çekilir\n- Yazılı bir plan alırsınız: ne acil, ne bekleyebilir, ne yolunda\n\n## Ne sıklıkla\n\nÇoğu kişiye altı ile on iki ayda bir yeter. Size uygun aralığı diş hekiminiz söyler.\n\nKullandığınız ilaçları, gebeliği ya da kalp rahatsızlığınızı başlamadan önce söyleyin.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'cleaning', 'tr' => 'dis-tasi-temizligi'],
            'category' => $care,
            'image' => 'cleaning.webp',
            'title' => ['en' => 'Cleaning', 'tr' => 'Diş taşı temizliği'],
            'summary' => ['en' => 'One visit. Removes what the brush can no longer reach.', 'tr' => 'Tek seans. Fırçanın artık yetişemediğini alır.'],
            'body' => [
                'en' => "Tartar is hardened plaque. A toothbrush does not remove it, and gums bleed around it.\n\n## What happens\n\nWe loosen the tartar, polish the teeth and show you the two or three places your brush keeps missing.\n\n## Afterwards\n\nTeeth can be sensitive to cold for a few days. If your gums still bleed after two weeks, let us have a look.",
                'tr' => "Diş taşı sertleşmiş plaktır. Fırçayla çıkmaz, çevresindeki diş eti kanar.\n\n## Neler yapılır\n\nTaşı temizler, dişleri parlatır ve fırçanızın hep atladığı iki üç yeri gösteririz.\n\n## Sonrasında\n\nDişler birkaç gün soğuğa duyarlı olabilir. Diş etiniz iki hafta sonra hâlâ kanıyorsa bir bakalım.",
            ],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'first-visit-for-children', 'tr' => 'cocugun-ilk-muayenesi'],
            'category' => $care,
            'image' => 'children.webp',
            'title' => ['en' => 'First visit for children', 'tr' => 'Çocuğun ilk muayenesi'],
            'summary' => ['en' => 'One visit. The crocodile goes first.', 'tr' => 'Tek seans. Önce timsah muayene olur.'],
            'body' => [
                'en' => "A good moment is around the first birthday, or when the first teeth are there. The chair is still a rocket then.\n\n## What happens\n\nYour child sits on your lap or alone, counts the fish and shows us their teeth. More than that we do not plan.\n\n## How you can help\n\nSay \"the dentist counts your teeth\". Leave out \"it will not hurt\", because then every child asks what will not hurt.",
                'tr' => "İlk doğum günü civarı ya da ilk dişler çıkınca uygun zamandır. O yaşta koltuk hâlâ rokettir.\n\n## Neler yapılır\n\nÇocuğunuz kucağınızda ya da tek başına oturur, balıkları sayar ve dişlerini gösterir. Bundan fazlasını planlamayız.\n\n## Siz ne yapabilirsiniz\n\n\"Diş hekimi dişlerini sayacak\" deyin. \"Acımayacak\" demeyin, çünkü her çocuk o zaman neyin acımayacağını sorar.",
            ],
            'duration' => 30,
            'by' => ['Dt. Ege Karamuk'],
        ],
        [
            'slug' => ['en' => 'filling', 'tr' => 'dolgu'],
            'category' => $repair,
            'image' => 'filling.webp',
            'title' => ['en' => 'Filling', 'tr' => 'Dolgu'],
            'summary' => ['en' => 'One visit. In the colour of your tooth.', 'tr' => 'Tek seans. Dişinizin renginde.'],
            'body' => [
                'en' => "## What happens\n\nThe tooth is numbed, the decayed part removed and the hole closed with a tooth-coloured filling.\n\n## Afterwards\n\nWait until the numbness is gone before you eat, usually two to three hours. If the tooth feels too high when you bite, call us. That is quickly put right.",
                'tr' => "## Neler yapılır\n\nDiş uyuşturulur, çürük bölüm temizlenir ve boşluk diş renginde dolguyla kapatılır.\n\n## Sonrasında\n\nYemek için uyuşukluğun geçmesini bekleyin, genellikle iki üç saat sürer. Isırınca dolgu yüksek geliyorsa arayın, düzeltmesi kısa sürer.",
            ],
            'duration' => 60,
            'by' => ['Dt. Ayla Çınarsoy', 'Dt. Hikmet Doruksu'],
        ],
        [
            'slug' => ['en' => 'root-canal', 'tr' => 'kanal-tedavisi'],
            'category' => $repair,
            'image' => 'root-canal.webp',
            'title' => ['en' => 'Root canal treatment', 'tr' => 'Kanal tedavisi'],
            'summary' => ['en' => 'One to three visits. To keep a tooth that would otherwise go.', 'tr' => 'Bir ile üç seans. Yoksa çekilecek bir dişi yerinde tutmak için.'],
            'body' => [
                'en' => "When the nerve inside a tooth is inflamed, it can be removed and the tooth can stay.\n\n## What happens\n\nThe tooth is numbed. We clean the fine canals in the root, fill them and close the tooth. Back teeth often need a crown afterwards.\n\n## Afterwards\n\nThe tooth may be tender for a few days. Not every tooth can be saved. If we doubt it, we tell you before we start.",
                'tr' => "Dişin içindeki sinir iltihaplanınca sinir alınıp diş yerinde bırakılabilir.\n\n## Neler yapılır\n\nDiş uyuşturulur. Kökteki ince kanallar temizlenir, doldurulur ve diş kapatılır. Arka dişlere sonrasında çoğu zaman kaplama gerekir.\n\n## Sonrasında\n\nDiş birkaç gün hassas olabilir. Her diş kurtarılamaz. Kuşkumuz varsa başlamadan önce söyleriz.",
            ],
            'duration' => 90,
            'by' => ['Dt. Hikmet Doruksu'],
        ],
        [
            'slug' => ['en' => 'crown', 'tr' => 'kaplama'],
            'category' => $repair,
            'image' => 'crown.webp',
            'title' => ['en' => 'Crown', 'tr' => 'Kaplama'],
            'summary' => ['en' => 'Two to three visits. A cap for a tooth that lost too much.', 'tr' => 'İki ile üç seans. Çok kayıp vermiş dişe bir başlık.'],
            'body' => [
                'en' => "## What happens\n\nOn the first visit we shape the tooth and take an impression. You leave with a temporary crown. On the second we try the new one, check the bite and fix it.\n\n## Good to know\n\nA crown needs brushing and flossing like any other tooth, most of all along the gum.",
                'tr' => "## Neler yapılır\n\nİlk seansta dişi hazırlar ve ölçü alırız. Geçici bir kaplamayla gidersiniz. İkincide yenisini dener, kapanışı kontrol eder ve yapıştırırız.\n\n## Bilmekte fayda var\n\nKaplama da öbür dişler gibi fırça ve diş ipi ister, en çok da diş eti kenarında.",
            ],
            'duration' => 60,
            'by' => ['Dt. Ayla Çınarsoy'],
        ],
    ],

    'team' => [
        [
            'name' => 'Dt. Ayla Çınarsoy',
            'slug' => ['en' => 'ayla-cinarsoy', 'tr' => 'ayla-cinarsoy'],
            'photo' => 'cinarsoy.webp',
            'title' => ['en' => 'Dentist, crowns', 'tr' => 'Diş hekimi, kaplama'],
            'bio' => [
                'en' => 'Used to be afraid of dentists and became one to find out why. Explains every step before she does it, and again if you like.',
                'tr' => 'Eskiden diş hekiminden korkardı, nedenini anlamak için diş hekimi oldu. Her adımı yapmadan önce anlatır, isterseniz bir daha.',
            ],
            'credentials' => ['en' => "Faculty of dentistry, made-up university\n14 years in practice", 'tr' => "Diş hekimliği fakültesi, uydurma üniversite\n14 yıllık diş hekimi"],
        ],
        [
            'name' => 'Dt. Hikmet Doruksu',
            'slug' => ['en' => 'hikmet-doruksu', 'tr' => 'hikmet-doruksu'],
            'photo' => 'doruksu.webp',
            'title' => ['en' => 'Dentist, root canals', 'tr' => 'Diş hekimi, kanal tedavisi'],
            'bio' => [
                'en' => 'Repairs clocks at the weekend and roots during the week. Works slowly on purpose, and hums while doing it.',
                'tr' => 'Hafta sonu saat, hafta içi kök onarır. Bilerek yavaş çalışır, çalışırken de mırıldanır.',
            ],
            'credentials' => ['en' => "Faculty of dentistry, made-up university\n31 years in practice", 'tr' => "Diş hekimliği fakültesi, uydurma üniversite\n31 yıllık diş hekimi"],
        ],
        [
            'name' => 'Dt. Ege Karamuk',
            'slug' => ['en' => 'ege-karamuk', 'tr' => 'ege-karamuk'],
            'photo' => 'karamuk.webp',
            'title' => ['en' => 'Dentist, children', 'tr' => 'Diş hekimi, çocuklar'],
            'bio' => [
                'en' => 'Works with a crocodile called Fikret who has had every treatment at least twice.',
                'tr' => 'Fikret adında bir timsahla çalışır. Fikret her tedaviyi en az iki kez olmuştur.',
            ],
            'credentials' => ['en' => "Faculty of dentistry, made-up university\n6 years in practice", 'tr' => "Diş hekimliği fakültesi, uydurma üniversite\n6 yıllık diş hekimi"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'I have not been to a dentist for years. Is that a problem?', 'tr' => 'Yıllardır diş hekimine gitmedim. Sorun olur mu?'],
            'answer' => ['en' => 'No. It happens to many people, and we start with a look, nothing else. You decide what comes next.', 'tr' => 'Hayır. Çok kişinin başına geliyor. Yalnız bakarak başlarız, sonrasına siz karar verirsiniz.'],
        ],
        [
            'question' => ['en' => 'I am scared. What can I do?', 'tr' => 'Korkuyorum, ne yapabilirim?'],
            'answer' => ['en' => 'Write "nervous" in the note when you book, and we plan more time. During the visit a raised hand means stop, every time.', 'tr' => 'Randevu alırken nota "çekiniyorum" yazın, daha çok vakit ayıralım. Muayenede elinizi kaldırmanız her seferinde dur demektir.'],
        ],
        [
            'question' => ['en' => 'What will it cost?', 'tr' => 'Ne kadar tutar?'],
            'answer' => ['en' => 'That depends on what we find, so we do not guess here. After the check-up you get a written plan with the cost of every step, and nothing starts before you agree.', 'tr' => 'Ne bulduğumuza bağlı, o yüzden burada tahmin yürütmüyoruz. Kontrolden sonra her adımın ücreti yazılı bir planla elinize geçer, siz onaylamadan hiçbir şey başlamaz.'],
        ],
        [
            'question' => ['en' => 'Can I eat before I come?', 'tr' => 'Gelmeden yemek yiyebilir miyim?'],
            'answer' => ['en' => 'Yes, please do. You may be numb for a few hours afterwards. Brush your teeth, and take your usual medicines unless your doctor said otherwise.', 'tr' => 'Evet, lütfen yiyin. Sonrasında birkaç saat uyuşuk kalabilirsiniz. Dişlerinizi fırçalayın, hekiminiz başka bir şey söylemediyse her zamanki ilaçlarınızı alın.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'toothache-at-night', 'tr' => 'gece-dis-agrisi'],
            'image' => 'toothache.webp',
            'title' => ['en' => 'Toothache at three in the morning', 'tr' => 'Gece üçte diş ağrısı'],
            'summary' => ['en' => 'How to get through until we open.', 'tr' => 'Biz açılana kadar nasıl idare edilir.'],
            'body' => [
                'en' => "Teeth like to start at night. Lying down brings more blood to the head, and there is nothing to take your mind off it.\n\n## What often helps\n\n- **Raise your head** with a second pillow.\n- **Cool the cheek** from outside, ten minutes at a time, with a cloth in between.\n- **Rinse gently** with lukewarm salt water and floss around the tooth. Sometimes it is only a piece of food.\n- **A painkiller you know and tolerate**, as the leaflet says. Ask a pharmacist if you take other medicines or are pregnant.\n\n## What does not\n\nAn aspirin placed on the gum burns the skin. Alcohol and heat make it worse.\n\n## When not to wait\n\nGo to the emergency department if your face is swelling, you have a fever, or you have trouble swallowing, breathing or opening your mouth.\n\nEven if the pain is gone in the morning, call us. A nerve that stops hurting has not always healed.",
                'tr' => "Diş geceyi sever. Yatınca başa daha çok kan gider, aklınızı dağıtacak bir şey de yoktur.\n\n## Çoğu zaman işe yarayanlar\n\n- İkinci bir yastıkla **başınızı yükseltin**.\n- Yanağı dışarıdan, araya bez koyarak onar dakika **soğutun**.\n- Ilık tuzlu suyla **hafifçe çalkalayın**, dişin çevresini diş ipiyle temizleyin. Bazen yalnız bir yemek parçasıdır.\n- **Bildiğiniz, size dokunmayan bir ağrı kesiciyi** prospektüsündeki gibi alın. Başka ilaç kullanıyorsanız ya da gebeyseniz eczacıya sorun.\n\n## İşe yaramayanlar\n\nDiş etine konan aspirin deriyi yakar. Alkol ve sıcak, ağrıyı artırır.\n\n## Beklemeyin\n\nYüzünüz şişiyorsa, ateşiniz varsa, yutkunmakta, nefes almakta ya da ağzınızı açmakta zorlanıyorsanız acil servise gidin.\n\nAğrı sabaha geçse de bizi arayın. Ağrısı kesilen sinir her zaman iyileşmiş olmaz.",
            ],
            'published_at' => '2026-11-24 09:00',
        ],
        [
            'slug' => ['en' => 'brushing-with-children', 'tr' => 'cocukla-dis-fircalamak'],
            'image' => 'brushing.webp',
            'title' => ['en' => 'Brushing teeth without a fight', 'tr' => 'Kavga etmeden diş fırçalamak'],
            'summary' => ['en' => 'Four things that work better than "open your mouth".', 'tr' => '"Aç ağzını" demekten daha iyi işleyen dört şey.'],
            'body' => [
                'en' => "1. **Do it together.** Children copy. Stand side by side in front of the mirror.\n2. **Swap roles.** First they brush your teeth, then you brush theirs.\n3. **Take one song.** Two minutes are long. A song has an end.\n4. **Finish the job.** Until they can write neatly, usually around seven or eight, an adult goes over it once more.\n\n## How much toothpaste\n\nWith fluoride, twice a day: a smear like a grain of rice up to three years, the size of a pea after that. Spit out, do not rinse much.\n\nAsk us at the next visit which one suits your child.",
                'tr' => "1. **Birlikte yapın.** Çocuk taklit eder. Aynanın önünde yan yana durun.\n2. **Yer değiştirin.** Önce o sizin dişinizi fırçalasın, sonra siz onunkini.\n3. **Bir şarkı seçin.** İki dakika uzundur. Şarkının ise bir sonu vardır.\n4. **Siz tamamlayın.** Düzgün yazı yazana kadar, genellikle yedi sekiz yaşa dek, bir yetişkin üzerinden bir kez daha geçsin.\n\n## Ne kadar macun\n\nFlorürlü macunla günde iki kez: üç yaşa kadar pirinç tanesi kadar, sonra bezelye kadar. Tükürsün, çok çalkalamasın.\n\nÇocuğunuza hangisinin uygun olduğunu bir sonraki gelişinizde sorun.",
            ],
            'published_at' => '2026-10-20 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book or send a message we store your name, phone number, email address if you give one, the time and the reason you chose, and what you wrote. Please leave out health details. We ask about them during the visit and keep them in the patient records, not on this website.\n\n## Why\n\nOnly to answer you and to keep your appointment. We do not sell your details or use them for advertising.\n\n## How long\n\nAppointments and messages on this website are deleted automatically after the retention period set by the practice.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nRandevu aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz saati ve geliş nedenini, bir de yazdıklarınızı saklarız. Lütfen sağlık bilgisi yazmayın. Bunları muayenede sorar, bu sitede değil hasta kayıtlarında tutarız.\n\n## Neden\n\nYalnız size dönmek ve randevunuzu ayırmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki randevular ve mesajlar, muayenehanenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
