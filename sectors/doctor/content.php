<?php

/*
| Demo content. Every person, address and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| Articles hold general information only; have a clinician review them before real use.
*/

return [

    'settings' => [
        'name' => ['en' => 'Aksoy Family Practice', 'tr' => 'Aksoy Aile Hekimliği'],
        'tagline' => ['en' => 'Family doctors in Karşıyaka, İzmir', 'tr' => 'Karşıyaka, İzmir\'de aile hekimleri'],
        'intro' => [
            'en' => 'Two doctors and a dietitian for the whole family, from the first vaccinations to blood pressure checks in later life.',
            'tr' => 'İlk aşılardan ileri yaştaki tansiyon takibine kadar bütün aile için iki hekim ve bir diyetisyen.',
        ],
        'meta_description' => [
            'en' => 'Family practice in Karşıyaka, İzmir. Check-ups, child health, chronic condition follow-up and nutrition advice. Book online.',
            'tr' => 'Karşıyaka, İzmir\'de aile hekimliği. Genel muayene, çocuk sağlığı, kronik hastalık takibi ve beslenme danışmanlığı. İnternetten randevu alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 12, Karşıyaka, İzmir', 'tr' => 'Örnek Mah. Deneme Sok. No: 12, Karşıyaka, İzmir'],
        'directions' => [
            'en' => 'Ground floor, step-free entrance. The tram stop is a five-minute walk away.',
            'tr' => 'Zemin kat, girişte basamak yok. Tramvay durağı beş dakika yürüme mesafesinde.',
        ],
        'about' => [
            'en' => 'A quiet waiting room, three consulting rooms and time to talk. Visits are planned for thirty minutes, so nobody has to rush through their questions.',
            'tr' => 'Sakin bir bekleme salonu, üç muayene odası ve konuşmaya yetecek zaman. Her muayeneye otuz dakika ayırıyoruz, kimse sorusunu aceleyle sormak zorunda kalmıyor.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'waiting-room.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Write on WhatsApp', 'tr' => 'WhatsApp\'tan yazın'],
        'whatsapp_text' => ['en' => 'Hello, I would like to ask about an appointment.', 'tr' => 'Merhaba, randevu hakkında bilgi almak istiyorum.'],
        'email' => 'hello@example.com',
        'locality' => 'Karşıyaka',
        'region' => 'İzmir',
        'country' => 'TR',
        'coordinates' => '38.4560, 27.1100',
        'notification_email' => null,
        'slot_minutes' => 30,
        'booking_days' => 30,
        'booking_notice' => 120,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        2 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        3 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        4 => ['opens_at' => '09:00', 'closes_at' => '20:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        5 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '13:30'],
        6 => ['opens_at' => '10:00', 'closes_at' => '14:00'],
        7 => [],
    ],

    'services' => [
        [
            'slug' => ['en' => 'general-check-up', 'tr' => 'genel-muayene'],
            'image' => 'general-check-up.webp',
            'title' => ['en' => 'General check-up', 'tr' => 'Genel muayene'],
            'summary' => ['en' => 'A full look at how you are doing, with the tests you actually need.', 'tr' => 'Genel durumunuza baştan sona bakış ve gerçekten gereken tetkikler.'],
            'body' => [
                'en' => "We start with a conversation: what bothers you, what runs in the family, which medicines you take. Then comes the examination.\n\n## What happens\n\n- Blood pressure, heart, lungs and abdomen\n- A review of your medicines and vaccinations\n- Blood tests only where they would change what we do\n\n## Afterwards\n\nWe go through the results with you, by phone or in person, and write down the next step.",
                'tr' => "Önce konuşuruz: sizi ne rahatsız ediyor, ailede hangi hastalıklar var, hangi ilaçları kullanıyorsunuz. Ardından muayeneye geçeriz.\n\n## Neler yapılır\n\n- Tansiyon, kalp, akciğer ve karın muayenesi\n- İlaçlarınızın ve aşılarınızın gözden geçirilmesi\n- Yalnız tedaviyi değiştirecekse kan tahlili\n\n## Sonrasında\n\nSonuçları telefonda ya da yüz yüze birlikte değerlendirir, sıradaki adımı yazılı veririz.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'child-health', 'tr' => 'cocuk-sagligi'],
            'image' => 'child-health.webp',
            'title' => ['en' => 'Child health', 'tr' => 'Çocuk sağlığı'],
            'summary' => ['en' => 'Growth checks, vaccinations and the coughs that come home from nursery.', 'tr' => 'Büyüme takibi, aşılar ve kreşten eve gelen öksürükler.'],
            'body' => [
                'en' => "Bring the vaccination card and, for babies, a spare set of clothes.\n\n## We look after\n\n- Growth and development checks\n- Vaccinations in line with the national schedule\n- Fever, cough, rashes and tummy aches\n\nChildren may bring a toy. It gets examined first.",
                'tr' => "Aşı kartını, bebekler için de yedek kıyafet getirin.\n\n## Neler için gelebilirsiniz\n\n- Büyüme ve gelişme takibi\n- Ulusal takvime uygun aşılar\n- Ateş, öksürük, döküntü ve karın ağrısı\n\nÇocuklar oyuncağını getirebilir. Önce onu muayene ederiz.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'long-term-conditions', 'tr' => 'kronik-hastalik-takibi'],
            'image' => 'long-term-conditions.webp',
            'title' => ['en' => 'Long-term conditions', 'tr' => 'Kronik hastalık takibi'],
            'summary' => ['en' => 'Regular follow-up for high blood pressure, diabetes, thyroid and asthma.', 'tr' => 'Yüksek tansiyon, şeker, tiroit ve astım için düzenli takip.'],
            'body' => [
                'en' => "A long-term condition is easier to live with when somebody keeps an eye on it with you.\n\n- A visit every three to six months, depending on how things are going\n- One written plan with your targets and medicines\n- Referral to a specialist when it is needed\n\nBring your home readings if you keep any.",
                'tr' => "Kronik bir hastalık, biri sizinle birlikte takip ettiğinde daha kolay yönetilir.\n\n- Durumunuza göre üç ila altı ayda bir kontrol\n- Hedeflerinizi ve ilaçlarınızı içeren tek bir yazılı plan\n- Gerektiğinde uzman hekime yönlendirme\n\nEvde ölçüm yapıyorsanız kayıtlarınızı getirin.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'vaccinations', 'tr' => 'asilar'],
            'image' => 'vaccinations.webp',
            'title' => ['en' => 'Vaccinations', 'tr' => 'Aşılar'],
            'summary' => ['en' => 'Seasonal flu, tetanus boosters and travel vaccinations for adults.', 'tr' => 'Yetişkinler için mevsimsel grip, tetanos hatırlatma ve seyahat aşıları.'],
            'body' => [
                'en' => "Tell us where you are travelling and when. Some vaccinations need several weeks before they protect you, so come early.\n\nPlease stay in the waiting room for fifteen minutes afterwards.",
                'tr' => "Nereye, ne zaman gideceğinizi söyleyin. Bazı aşıların koruması haftalar sonra başlar, bu yüzden erken gelin.\n\nAşıdan sonra on beş dakika bekleme salonunda kalmanızı rica ederiz.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'nutrition-advice', 'tr' => 'beslenme-danismanligi'],
            'image' => 'nutrition-advice.webp',
            'title' => ['en' => 'Nutrition advice', 'tr' => 'Beslenme danışmanlığı'],
            'summary' => ['en' => 'Eating plans that fit your kitchen, your budget and your blood results.', 'tr' => 'Mutfağınıza, bütçenize ve tahlillerinize uyan beslenme planı.'],
            'body' => [
                'en' => "The first meeting is about how you eat now, without judgement. Write down what you eat for three ordinary days and bring the list.\n\nWe then agree on two or three changes, not twenty.",
                'tr' => "İlk görüşmede bugün nasıl beslendiğinizi yargılamadan konuşuruz. Sıradan üç gün boyunca yediklerinizi yazın ve listeyi getirin.\n\nSonra yirmi değil, iki üç değişiklik üzerinde anlaşırız.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'home-visits', 'tr' => 'evde-muayene'],
            'image' => 'home-visits.webp',
            'title' => ['en' => 'Home visits', 'tr' => 'Evde muayene'],
            'summary' => ['en' => 'For patients in the neighbourhood who cannot come to us.', 'tr' => 'Bize gelemeyen, çevremizdeki hastalar için.'],
            'body' => [
                'en' => 'Home visits are arranged by phone, usually for the early afternoon. Tell us the floor and whether the building has a lift.',
                'tr' => 'Evde muayene telefonla planlanır, çoğunlukla öğleden sonranın ilk saatlerinde yapılır. Kaçıncı katta olduğunuzu ve asansör olup olmadığını söyleyin.',
            ],
        ],
    ],

    'team' => [
        [
            'name' => 'Dr. Deniz Aksoy',
            'slug' => ['en' => 'deniz-aksoy', 'tr' => 'deniz-aksoy'],
            'photo' => 'deniz-aksoy.webp',
            'title' => ['en' => 'Family physician', 'tr' => 'Aile hekimi'],
            'bio' => [
                'en' => 'Deniz Aksoy looks after adults of all ages, with a particular interest in blood pressure and diabetes. Expect plain words and a written plan at the end of the visit.',
                'tr' => 'Deniz Aksoy her yaştan yetişkine bakıyor; tansiyon ve şeker hastalığı özel ilgi alanı. Muayenede sade bir dil, sonunda da yazılı bir plan bulursunuz.',
            ],
            'credentials' => [
                'en' => "Medical degree (demo entry)\nFamily medicine residency (demo entry)\nSpeaks Turkish and English",
                'tr' => "Tıp fakültesi (örnek kayıt)\nAile hekimliği uzmanlığı (örnek kayıt)\nTürkçe ve İngilizce",
            ],
            'room' => '1',
        ],
        [
            'name' => 'Dr. Ege Tunalı',
            'slug' => ['en' => 'ege-tunali', 'tr' => 'ege-tunali'],
            'photo' => 'ege-tunali.webp',
            'title' => ['en' => 'Paediatrician', 'tr' => 'Çocuk hekimi'],
            'bio' => [
                'en' => 'Ege Tunalı sees children from birth to eighteen. Parents get time for their questions, and the examination table has seen plenty of teddy bears.',
                'tr' => 'Ege Tunalı doğumdan on sekiz yaşına kadar çocuklara bakıyor. Anne babaların sorularına zaman ayırıyor; muayene masasından da epey oyuncak ayı geçti.',
            ],
            'credentials' => [
                'en' => "Medical degree (demo entry)\nPaediatrics residency (demo entry)\nSpeaks Turkish and German",
                'tr' => "Tıp fakültesi (örnek kayıt)\nÇocuk sağlığı ve hastalıkları uzmanlığı (örnek kayıt)\nTürkçe ve Almanca",
            ],
            'room' => '2',
        ],
        [
            'name' => 'Derya Kılınç',
            'slug' => ['en' => 'derya-kilinc', 'tr' => 'derya-kilinc'],
            'photo' => 'derya-kilinc.webp',
            'title' => ['en' => 'Dietitian', 'tr' => 'Diyetisyen'],
            'bio' => [
                'en' => 'Derya Kılınç builds eating plans around what people already cook at home, and works closely with both doctors.',
                'tr' => 'Derya Kılınç beslenme planını evde zaten pişen yemekler üzerine kuruyor ve iki hekimle birlikte çalışıyor.',
            ],
            'credentials' => [
                'en' => 'Degree in nutrition and dietetics (demo entry)',
                'tr' => 'Beslenme ve diyetetik lisansı (örnek kayıt)',
            ],
            'room' => '3',
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'What should I bring?', 'tr' => 'Yanımda ne getirmeliyim?'],
            'answer' => [
                'en' => 'Your ID, a list of the medicines you take and any test results from the last year. For children, the vaccination card.',
                'tr' => 'Kimliğiniz, kullandığınız ilaçların listesi ve son bir yıla ait tahlil sonuçlarınız. Çocuklar için aşı kartı.',
            ],
        ],
        [
            'question' => ['en' => 'Do I have to come with an empty stomach?', 'tr' => 'Aç mı gelmeliyim?'],
            'answer' => [
                'en' => 'Not for a normal visit. If you need a fasting blood test we will tell you beforehand. Do not skip your medicines unless we ask you to.',
                'tr' => 'Normal bir muayene için gerekmez. Açlık tahlili gerekiyorsa önceden söyleriz. Biz istemedikçe ilaçlarınızı atlamayın.',
            ],
        ],
        [
            'question' => ['en' => 'How do I change or cancel?', 'tr' => 'Randevumu nasıl değiştirir ya da iptal ederim?'],
            'answer' => [
                'en' => 'Call us and tell us your reference. If you let us know a day ahead, somebody else can have the time.',
                'tr' => 'Bizi arayıp randevu kodunuzu söyleyin. Bir gün önceden haber verirseniz o saati başkasına verebiliriz.',
            ],
        ],
        [
            'question' => ['en' => 'Is the practice accessible?', 'tr' => 'Tekerlekli sandalyeyle girebilir miyim?'],
            'answer' => [
                'en' => 'Yes. We are on the ground floor, the entrance is step-free and the toilet is wheelchair accessible.',
                'tr' => 'Evet. Zemin kattayız, girişte basamak yok ve tuvaletimiz tekerlekli sandalyeye uygun.',
            ],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'measuring-blood-pressure-at-home', 'tr' => 'evde-tansiyon-olcumu'],
            'image' => 'blood-pressure.webp',
            'title' => ['en' => 'Measuring blood pressure at home', 'tr' => 'Evde tansiyon ölçümü'],
            'summary' => ['en' => 'Five minutes of rest matter more than an expensive device.', 'tr' => 'Beş dakika dinlenmek, pahalı bir aletten daha önemli.'],
            'body' => [
                'en' => "Readings taken at home often say more than a single one at the practice. A few habits make them reliable.\n\n## Before you start\n\n- Avoid coffee, tobacco and exercise for half an hour\n- Go to the toilet first\n- Sit still for five minutes, back supported, feet flat on the floor\n\n## While measuring\n\n- Put the cuff on bare skin, on the upper arm\n- Rest the arm on a table so that the cuff is level with your heart\n- Do not talk\n- Take two readings one minute apart and write both down\n\n## When to call us\n\nBring your notes to the next visit. Call sooner if the readings stay higher than the target we agreed on. If a high reading comes with chest pain, trouble breathing, weakness on one side or trouble speaking, call 112.",
                'tr' => "Evde yapılan ölçümler çoğu zaman muayenehanedeki tek ölçümden fazlasını anlatır. Birkaç alışkanlık onları güvenilir kılar.\n\n## Başlamadan önce\n\n- Yarım saat kahve, sigara ve egzersizden uzak durun\n- Önce tuvalete gidin\n- Sırtınız destekli, ayaklarınız yere basarak beş dakika sakin oturun\n\n## Ölçerken\n\n- Manşeti çıplak tene, üst kola takın\n- Kolunuzu masaya koyun; manşet kalp hizasında olsun\n- Konuşmayın\n- Bir dakika arayla iki ölçüm yapın, ikisini de yazın\n\n## Ne zaman aramalı\n\nNotlarınızı bir sonraki muayeneye getirin. Ölçümler birlikte belirlediğimiz hedefin üstünde kalıyorsa daha erken arayın. Yüksek tansiyona göğüs ağrısı, nefes darlığı, tek tarafta güçsüzlük ya da konuşma güçlüğü eşlik ediyorsa 112'yi arayın.",
            ],
            'published_at' => '2026-11-18 09:00',
        ],
        [
            'slug' => ['en' => 'getting-the-most-out-of-your-visit', 'tr' => 'muayeneden-en-iyi-sekilde-yararlanmak'],
            'image' => 'visit.webp',
            'title' => ['en' => 'Getting the most out of your visit', 'tr' => 'Muayeneden en iyi şekilde yararlanmak'],
            'summary' => ['en' => 'Three questions on a piece of paper go a long way.', 'tr' => 'Kâğıda yazılmış üç soru çok işe yarar.'],
            'body' => [
                'en' => "Most people remember their most important question on the way home. Write it down beforehand.\n\n1. What worries you most?\n2. When did it start, and what makes it better or worse?\n3. What would you like to know before you leave?\n\nBring somebody along if you like. Two people remember more than one.",
                'tr' => "Çoğu kişi en önemli sorusunu eve dönerken hatırlar. Önceden yazın.\n\n1. Sizi en çok ne endişelendiriyor?\n2. Ne zaman başladı, ne iyi geliyor, ne kötüleştiriyor?\n3. Çıkmadan önce neyi öğrenmiş olmak istersiniz?\n\nİsterseniz bir yakınınızla gelin. İki kişi bir kişiden fazlasını hatırlar.",
            ],
            'published_at' => '2026-10-07 09:00',
        ],
        [
            'slug' => ['en' => 'a-child-with-a-fever', 'tr' => 'atesli-cocuk'],
            'image' => 'fever.webp',
            'title' => ['en' => 'A child with a fever', 'tr' => 'Ateşli çocuk'],
            'summary' => ['en' => 'How the child behaves tells you more than the thermometer.', 'tr' => 'Çocuğun hâli, termometreden fazlasını söyler.'],
            'body' => [
                'en' => "A fever is a sign that the body is working against an infection. In most cases rest and plenty to drink are enough.\n\n## See a doctor the same day if\n\n- the baby is younger than three months\n- the fever lasts longer than three days\n- your child drinks very little or passes very little urine\n- something simply feels wrong to you\n\n## Call 112 if\n\nyour child is hard to wake, struggles to breathe, has a seizure, or has a rash that does not fade when you press a glass against it.\n\nAsk us or your pharmacist about the right dose before giving fever medicine. It depends on weight, not on age alone.",
                'tr' => "Ateş, vücudun bir enfeksiyonla savaştığını gösterir. Çoğu zaman dinlenmek ve bol sıvı almak yeter.\n\n## Aynı gün hekime başvurun\n\n- bebek üç aydan küçükse\n- ateş üç günden uzun sürüyorsa\n- çocuk çok az içiyor ya da çok az idrar yapıyorsa\n- içinize sinmeyen bir şey varsa\n\n## 112'yi arayın\n\nÇocuk zor uyanıyorsa, nefes almakta zorlanıyorsa, havale geçiriyorsa ya da bardakla bastırınca solmayan bir döküntüsü varsa beklemeyin.\n\nAteş düşürücü vermeden önce doğru dozu bize ya da eczacınıza sorun. Doz yalnız yaşa değil, kiloya göre belirlenir.",
            ],
            'published_at' => '2026-09-02 09:00',
        ],
        [
            'slug' => ['en' => 'cooking-with-less-salt', 'tr' => 'daha-az-tuzla-yemek'],
            'image' => 'salt.webp',
            'title' => ['en' => 'Cooking with less salt', 'tr' => 'Daha az tuzla yemek'],
            'summary' => ['en' => 'Lemon, garlic and herbs do more than the salt shaker.', 'tr' => 'Limon, sarımsak ve otlar tuzluktan fazlasını yapar.'],
            'body' => [
                'en' => "The World Health Organization advises adults to stay under 5 grams of salt a day, about one teaspoon. Most of what we eat is already in the food when we buy it.\n\n## Where it hides\n\n- Bread, cheese and olives\n- Pickles, tomato paste and ready-made sauces\n- Crisps, processed meat and instant soup\n\n## What helps\n\n- Taste before you salt, and take the shaker off the table\n- Rinse olives, brined cheese and tinned beans\n- Finish dishes with lemon, garlic, thyme or dill\n- Cut down in small steps, your taste adjusts within weeks\n\nSalt substitutes often contain potassium. Ask us first if you have kidney disease or take medicine for blood pressure.",
                'tr' => "Dünya Sağlık Örgütü yetişkinlere günde 5 gramdan, yani yaklaşık bir çay kaşığından az tuz öneriyor. Yediğimiz tuzun çoğu, satın aldığımızda yiyeceğin içinde zaten var.\n\n## Nerede saklanıyor\n\n- Ekmek, peynir ve zeytin\n- Turşu, salça ve hazır soslar\n- Cips, işlenmiş et ve hazır çorba\n\n## Ne işe yarar\n\n- Tatmadan tuz atmayın, tuzluğu sofradan kaldırın\n- Zeytini, salamura peyniri ve konserve baklagili yıkayın\n- Yemeği limon, sarımsak, kekik ya da dereotuyla tamamlayın\n- Yavaş yavaş azaltın, damak tadınız birkaç haftada alışır\n\nTuz yerine satılan ürünlerde çoğu zaman potasyum bulunur. Böbrek hastalığınız varsa ya da tansiyon ilacı kullanıyorsanız önce bize sorun.",
            ],
            'published_at' => '2026-08-12 09:00',
        ],
        [
            'slug' => ['en' => 'start-with-a-walk', 'tr' => 'yurumekle-baslayin'],
            'image' => 'walking.webp',
            'title' => ['en' => 'Start with a walk', 'tr' => 'Yürümekle başlayın'],
            'summary' => ['en' => 'Half an hour on five days a week is a good goal, and ten minutes is a good start.', 'tr' => 'Haftada beş gün yarım saat iyi bir hedef, on dakika iyi bir başlangıç.'],
            'body' => [
                'en' => "For adults, 150 minutes of moderate activity a week is the usual advice. Brisk walking counts: you can still talk, but no longer sing.\n\n## Make it easy\n\n- Leave your shoes by the door\n- Tie the walk to something you already do, such as the way home from work\n- Split it up, three times ten minutes also counts\n- Go with somebody, you will skip it less often\n\n## When to talk to us first\n\nCome and see us before you start if you have heart disease, get short of breath easily or have fallen recently. Stop and call 112 if you get chest pain that does not go away.",
                'tr' => "Yetişkinler için genel öneri haftada 150 dakika orta tempolu hareket. Tempolu yürüyüş de sayılır: konuşabilirsiniz ama şarkı söyleyemezsiniz.\n\n## Kolaylaştırın\n\n- Ayakkabınızı kapının yanında bırakın\n- Yürüyüşü zaten yaptığınız bir şeye bağlayın, örneğin iş dönüşüne\n- Bölün, üç kez on dakika da sayılır\n- Biriyle yürüyün, daha az aksatırsınız\n\n## Önce bize danışın\n\nKalp hastalığınız varsa, çabuk nefesiniz daralıyorsa ya da yakın zamanda düştüyseniz başlamadan önce bize gelin. Geçmeyen göğüs ağrısında durun ve 112'yi arayın.",
            ],
            'published_at' => '2026-07-08 09:00',
        ],
        [
            'slug' => ['en' => 'keeping-track-of-your-medicines', 'tr' => 'ilaclarinizi-takip-etmek'],
            'image' => 'medicines.webp',
            'title' => ['en' => 'Keeping track of your medicines', 'tr' => 'İlaçlarınızı takip etmek'],
            'summary' => ['en' => 'One list, one box and one pharmacist who knows you.', 'tr' => 'Tek liste, tek kutu ve sizi tanıyan bir eczacı.'],
            'body' => [
                'en' => "The more medicines you take, the easier it is to miss one or take it twice.\n\n## Keep one list\n\nWrite down the name, the dose, the time and the reason. Add vitamins and herbal products, because they can affect medicines too. Keep a copy in your wallet.\n\n## At home\n\n- Fill a weekly box on the same day each week\n- Keep medicines dry, cool and out of reach of children\n- Take old ones to a pharmacy that collects them\n\n## Please do not\n\nstop a medicine on your own because you feel better or because of a side effect. Call us, there is often another way.",
                'tr' => "İlaç sayısı arttıkça birini unutmak ya da iki kez almak kolaylaşır.\n\n## Tek liste tutun\n\nİlacın adını, dozunu, saatini ve neden kullandığınızı yazın. Vitamin ve bitkisel ürünleri de ekleyin, onlar da ilaçları etkileyebilir. Bir kopyasını cüzdanınızda taşıyın.\n\n## Evde\n\n- Haftalık ilaç kutusunu her hafta aynı gün doldurun\n- İlaçları kuru, serin ve çocukların ulaşamayacağı yerde saklayın\n- Eskiyen ilaçları toplayan bir eczaneye götürün\n\n## Lütfen\n\nkendinizi iyi hissettiğiniz ya da yan etki gördüğünüz için ilacı kendi başınıza bırakmayın. Bizi arayın, çoğu zaman başka bir yol vardır.",
            ],
            'published_at' => '2026-06-03 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you request an appointment or send a message we store your name, phone number, email address if you give one, the time you chose and what you wrote.\n\n## Why\n\nOnly to answer you and to arrange the visit. We do not sell your details or use them for advertising.\n\n## How long\n\nRequests and messages are deleted automatically after the retention period set by the practice.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nRandevu istediğinizde ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz saati ve yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız size dönmek ve randevunuzu düzenlemek için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nTalepler ve mesajlar, muayenehanenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
