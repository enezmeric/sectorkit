<?php

/*
| Demo content. Every person, address, price and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| The first five services become the gears of the lever on the home page.
*/

return [

    'settings' => [
        'name' => ['en' => 'Fifth Gear', 'tr' => 'Beşinci Vites'],
        'tagline' => ['en' => 'Car repair in Ankara', 'tr' => 'Ankara\'da oto tamir'],
        'intro' => [
            'en' => 'Two mechanics, two lifts, every make. We show you the old part before we throw it away.',
            'tr' => 'İki usta, iki lift, her marka. Eski parçayı atmadan önce size gösteririz.',
        ],
        'meta_description' => [
            'en' => 'Independent car repair shop in Ankara: service, brakes, tyres, fault finding, battery and inspection check. Prices online. Book a drop-off time.',
            'tr' => 'Ankara\'da özel oto servis: yağ bakımı, fren, lastik, arıza tespiti, akü ve muayene hazırlığı. Fiyatlar sitede. Araç bırakma saatinizi internetten alın.',
        ],
        'address' => ['en' => 'Örnek Sanayi Sitesi, Deneme Sok. No: 5, Yenimahalle, Ankara', 'tr' => 'Örnek Sanayi Sitesi, Deneme Sok. No: 5, Yenimahalle, Ankara'],
        'directions' => [
            'en' => 'The two orange lifts can be seen from the street. The metro is seven minutes on foot, and we drive you there.',
            'tr' => 'İki turuncu lift sokaktan görünür. Metro yürüyerek yedi dakika, biz bırakırız.',
        ],
        'about' => [
            'en' => 'You get a phone call before every job that was not agreed, with a price. If something can wait until next year, we say so and write it down. The kettle is on the left, the cat on the chair is called Sparky and does not work here.',
            'tr' => 'Konuşulmamış her iş için önce arar, fiyatını söyleriz. Bir şey seneye kadar bekleyebiliyorsa bunu da söyler, not alırız. Çaydanlık solda. Sandalyedeki kedinin adı Buji, burada çalışmıyor.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'workshop.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Send a photo', 'tr' => 'Fotoğraf gönderin'],
        'whatsapp_text' => ['en' => 'Hello, I am sending you a photo of my car. The problem is: ', 'tr' => 'Merhaba, aracımın fotoğrafını gönderiyorum. Sorun şu: '],
        'email' => 'hello@example.com',
        'locality' => 'Yenimahalle',
        'region' => 'Ankara',
        'country' => 'TR',
        'coordinates' => '39.9700, 32.7500',
        'notification_email' => null,
        'booking_question' => ['en' => 'Make, model, year and number plate', 'tr' => 'Marka, model, yıl ve plaka'],
        'booking_question_required' => true,
        'slot_minutes' => 30,
        'booking_days' => 21,
        'booking_notice' => 120,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '08:30', 'closes_at' => '18:30', 'break_starts_at' => '12:30', 'break_ends_at' => '13:00'],
        2 => ['opens_at' => '08:30', 'closes_at' => '18:30', 'break_starts_at' => '12:30', 'break_ends_at' => '13:00'],
        3 => ['opens_at' => '08:30', 'closes_at' => '18:30', 'break_starts_at' => '12:30', 'break_ends_at' => '13:00'],
        4 => ['opens_at' => '08:30', 'closes_at' => '18:30', 'break_starts_at' => '12:30', 'break_ends_at' => '13:00'],
        5 => ['opens_at' => '08:30', 'closes_at' => '18:30', 'break_starts_at' => '12:30', 'break_ends_at' => '13:00'],
        6 => ['opens_at' => '08:30', 'closes_at' => '14:00'],
        7 => [],
    ],

    'services' => [
        [
            'slug' => ['en' => 'oil-and-filters', 'tr' => 'yag-ve-filtre'],
            'image' => 'oil.webp',
            'title' => ['en' => 'Oil and filters', 'tr' => 'Yağ ve filtre'],
            'summary' => ['en' => 'With the oil your manufacturer asks for. You can wait here.', 'tr' => 'Üreticinin istediği yağla. Beklerken biter.'],
            'body' => [
                'en' => "## Included\n\n- Engine oil and oil filter\n- Air filter and cabin filter\n- A look at brakes, tyres, belts, lights and fluids\n\n## How often\n\nYour service book says it best. As a rule of thumb, once a year or every 10,000 to 15,000 km, whichever comes first.\n\nWe write the kilometres and the date on a card for you.",
                'tr' => "## Neler dahil\n\n- Motor yağı ve yağ filtresi\n- Hava filtresi ve polen filtresi\n- Fren, lastik, kayış, far ve sıvılara bir bakış\n\n## Ne sıklıkla\n\nEn doğrusunu bakım kitapçığınız söyler. Kabaca yılda bir ya da 10.000 ile 15.000 km arasında, hangisi önce gelirse.\n\nKilometreyi ve tarihi bir karta yazıp veririz.",
            ],
            'price' => ['en' => 'from 3,900 TL', 'tr' => '3.900 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'brakes', 'tr' => 'fren'],
            'image' => 'brakes.webp',
            'title' => ['en' => 'Brakes', 'tr' => 'Fren'],
            'summary' => ['en' => 'Pads, discs and fluid. Per axle, always both sides.', 'tr' => 'Balata, disk ve hidrolik. Aks başına, hep iki taraf birden.'],
            'body' => [
                'en' => "## Come soon if\n\n- it squeals or grinds\n- the pedal feels soft or goes down further than before\n- the car pulls to one side\n- the steering wheel shakes when you brake\n\n## What we do\n\nWe measure the discs and pads and show you the numbers. Often only the pads are due. Brake fluid is changed about every two years.\n\n**If the red brake light is on, do not drive. Call us.**",
                'tr' => "## Şu durumlarda beklemeyin\n\n- Ötüyor ya da sürtme sesi geliyorsa\n- Pedal yumuşadıysa ya da eskisinden derine iniyorsa\n- Araç bir yana çekiyorsa\n- Frene basınca direksiyon titriyorsa\n\n## Ne yaparız\n\nDiskleri ve balataları ölçer, rakamları gösteririz. Çoğu zaman yalnız balata gerekir. Fren hidroliği yaklaşık iki yılda bir değişir.\n\n**Kırmızı fren ışığı yanıyorsa aracı kullanmayın, bizi arayın.**",
            ],
            'price' => ['en' => 'from 4,500 TL', 'tr' => '4.500 TL\'den'],
            'duration' => 90,
        ],
        [
            'slug' => ['en' => 'tyres', 'tr' => 'lastik'],
            'image' => 'tyres.webp',
            'title' => ['en' => 'Tyres', 'tr' => 'Lastik'],
            'summary' => ['en' => 'Changing, balancing, and a shelf for the other set.', 'tr' => 'Değişim, balans ve öbür takım için bir raf.'],
            'body' => [
                'en' => "## Included\n\nTaking off, fitting, balancing, pressure, and wheel nuts tightened with a torque wrench. Come back after 50 km and we check them again for free.\n\n## Storage\n\nWe keep your other set until next season, washed and labelled with your number plate.\n\n## When to change\n\nThe coin trick is nice, a gauge is better. We measure and tell you how many millimetres are left.",
                'tr' => "## Neler dahil\n\nSökme, takma, balans, hava ve tork anahtarıyla sıkılmış bijonlar. 50 km sonra uğrayın, ücretsiz yeniden bakalım.\n\n## Saklama\n\nÖbür takımı yıkar, plakanızla etiketler, gelecek mevsime kadar saklarız.\n\n## Ne zaman değişmeli\n\nBozuk parayla bakmak güzeldir, ölçü aleti daha iyi. Kaç milimetre kaldığını ölçüp söyleriz.",
            ],
            'price' => ['en' => 'from 1,600 TL', 'tr' => '1.600 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'fault-finding', 'tr' => 'ariza-tespiti'],
            'image' => 'diagnosis.webp',
            'title' => ['en' => 'Fault finding', 'tr' => 'Arıza tespiti'],
            'summary' => ['en' => 'A light is on, or something sounds wrong. We look for the cause.', 'tr' => 'Bir ışık yanıyor ya da ses geliyor. Nedenini ararız.'],
            'body' => [
                'en' => "The computer gives a code, not an answer. A code for the oxygen sensor can mean a sensor, a cable or a hole in the exhaust.\n\n## What happens\n\nWe read the memory, measure, and take the car for a drive, with you if you like. Then you hear what it is and what it costs. If you have it repaired here, the fault finding is free.\n\n## You can help\n\nTell us when it happens. A phone video with the sound is worth a lot.",
                'tr' => "Bilgisayar kod verir, cevap vermez. Oksijen sensörü kodu sensör de olabilir, kablo da, egzozdaki bir delik de.\n\n## Neler yapılır\n\nHafızayı okur, ölçer, isterseniz sizinle birlikte aracı yolda deneriz. Sonra ne olduğunu ve ne tutacağını söyleriz. Onarımı burada yaptırırsanız tespit ücreti alınmaz.\n\n## Siz de yardım edin\n\nNe zaman olduğunu anlatın. Sesi duyulan bir telefon videosu çok işe yarar.",
            ],
            'price' => ['en' => '950 TL', 'tr' => '950 TL'],
            'duration' => 60,
            'by' => ['Sevda Çarklı'],
        ],
        [
            'slug' => ['en' => 'battery-and-starting', 'tr' => 'aku-ve-mars'],
            'image' => 'battery.webp',
            'title' => ['en' => 'Battery and starting', 'tr' => 'Akü ve marş'],
            'summary' => ['en' => 'We test first. Half the batteries people want to replace are fine.', 'tr' => 'Önce test ederiz. Değiştirilmek istenen akülerin yarısı sağlamdır.'],
            'body' => [
                'en' => "## What we test\n\nBattery, alternator, starter, and whether something draws power while you sleep. That takes twenty minutes.\n\n## If it needs a new one\n\nCars with start-stop need a special type, and many have to be told that a new battery is in. We do both and take the old one back for recycling.",
                'tr' => "## Neyi test ederiz\n\nAkü, şarj dinamosu, marş motoru ve siz uyurken akım çeken bir şey var mı. Yirmi dakika sürer.\n\n## Yenisi gerekiyorsa\n\nStart-stop özellikli araçlar özel tip ister, çoğuna yeni akünün takıldığını da tanıtmak gerekir. İkisini de yapar, eskisini geri dönüşüm için alırız.",
            ],
            'price' => ['en' => 'test free, battery from 4,200 TL', 'tr' => 'test ücretsiz, akü 4.200 TL\'den'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'inspection-check', 'tr' => 'muayene-hazirligi'],
            'image' => 'inspection.webp',
            'title' => ['en' => 'Inspection check', 'tr' => 'Muayene hazırlığı'],
            'summary' => ['en' => 'We look at what the inspector looks at, a week earlier.', 'tr' => 'Muayenede neye bakılıyorsa bir hafta önce biz bakarız.'],
            'body' => [
                'en' => "## What we check\n\n- Lights and their height\n- Brakes, including the handbrake\n- Tyres, joints and shock absorbers\n- Leaks, exhaust and rust\n- Triangle and first aid kit\n\nYou get a list: has to be done, should be done, can wait. Small things such as a bulb we change right away.",
                'tr' => "## Nelere bakarız\n\n- Farlar ve ayarları\n- El freniyle birlikte frenler\n- Lastik, rot ve amortisörler\n- Kaçak, egzoz ve pas\n- Reflektör ve ilk yardım çantası\n\nBir liste alırsınız: şart, iyi olur, bekler. Ampul gibi küçük şeyleri hemen değiştiririz.",
            ],
            'price' => ['en' => '1,200 TL', 'tr' => '1.200 TL'],
            'duration' => 60,
        ],
    ],

    'team' => [
        [
            'name' => 'Rıza Kavrama',
            'slug' => ['en' => 'riza-kavrama', 'tr' => 'riza-kavrama'],
            'photo' => 'kavrama.webp',
            'title' => ['en' => 'Master mechanic', 'tr' => 'Usta'],
            'bio' => [
                'en' => 'Hears a worn bearing from across the street. Has driven the same car for thirty-one years, partly out of stubbornness.',
                'tr' => 'Biten rulmanı sokağın karşısından duyar. Otuz bir yıldır aynı arabaya biniyor, biraz da inattan.',
            ],
            'credentials' => ['en' => "Master craftsman's certificate\n40 years in the trade", 'tr' => "Ustalık belgesi\n40 yıldır bu işte"],
        ],
        [
            'name' => 'Sevda Çarklı',
            'slug' => ['en' => 'sevda-carkli', 'tr' => 'sevda-carkli'],
            'photo' => 'carkli.webp',
            'title' => ['en' => 'Mechanic, electrics and fault finding', 'tr' => 'Usta, elektrik ve arıza tespiti'],
            'bio' => [
                'en' => 'Finds the one broken wire among four hundred. Explains it so that you could tell somebody else.',
                'tr' => 'Dört yüz kablonun içinden kopuk olanı bulur. Size öyle anlatır ki siz de başkasına anlatabilirsiniz.',
            ],
            'credentials' => ['en' => "Automotive electronics, vocational college\n12 years in the trade", 'tr' => "Otomotiv elektroniği, meslek yüksekokulu\n12 yıldır bu işte"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Do I lose my warranty if I come to you?', 'tr' => 'Size gelirsem garantim bozulur mu?'],
            'answer' => ['en' => 'That depends on your warranty terms. Bring the booklet and we look at it together before we start. We note every part and its number on the invoice.', 'tr' => 'Garanti şartlarınıza bağlı. Kitapçığı getirin, başlamadan önce birlikte bakalım. Her parçayı ve numarasını faturaya yazarız.'],
        ],
        [
            'question' => ['en' => 'Can I bring my own parts?', 'tr' => 'Parçayı ben getirebilir miyim?'],
            'answer' => ['en' => 'Yes. We then guarantee our work, but not the part.', 'tr' => 'Evet. O zaman işçiliğe garanti veririz, parçaya veremeyiz.'],
        ],
        [
            'question' => ['en' => 'How do I get home without a car?', 'tr' => 'Araç sizdeyken nasıl döneceğim?'],
            'answer' => ['en' => 'We take you to the metro and fetch you there again.', 'tr' => 'Metroya bırakır, dönüşte oradan alırız.'],
        ],
        [
            'question' => ['en' => 'Do you repair electric cars?', 'tr' => 'Elektrikli araca bakıyor musunuz?'],
            'answer' => ['en' => 'Brakes, tyres, suspension and the 12 volt side, yes. For the high-voltage battery we send you to a workshop that is trained for it.', 'tr' => 'Fren, lastik, yürüyen aksam ve 12 volt tarafına evet. Yüksek gerilim bataryası için eğitimini almış bir servise yönlendiririz.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'warning-lights', 'tr' => 'ikaz-isiklari'],
            'image' => 'warning-light.webp',
            'title' => ['en' => 'Red means stop, yellow means soon', 'tr' => 'Kırmızı dur demek, sarı yakında gel'],
            'summary' => ['en' => 'What the lights on the dashboard want from you.', 'tr' => 'Göstergedeki ışıklar sizden ne istiyor.'],
            'body' => [
                'en' => "Dashboard lights follow the same idea as traffic lights.\n\n## Red: stop where it is safe\n\n- **Oil can:** engine off at once. Every further minute can cost the engine.\n- **Thermometer:** engine off, let it cool. Never open the cap while it is hot.\n- **Brake:** check that the handbrake is down. If it is, do not drive on.\n- **Battery:** the alternator is not charging. You have a few kilometres, so switch off what you do not need.\n\n## Yellow: come within days\n\n- **Engine, steady:** have it read soon.\n- **Engine, blinking:** ease off and come today, or the catalytic converter suffers.\n- **Tyre:** check the pressure at the next petrol station, also in the spare.\n\n## Green and blue\n\nSomething is switched on. All good.",
                'tr' => "Göstergedeki ışıklar trafik ışığı gibi düşünülmüştür.\n\n## Kırmızı: güvenli bir yerde durun\n\n- **Yağdanlık:** Motoru hemen kapatın. Fazladan her dakika motora mal olabilir.\n- **Termometre:** Motoru kapatın, soğusun. Sıcakken kapağı açmayın.\n- **Fren:** El freni inik mi bakın. İnikse yola devam etmeyin.\n- **Akü:** Dinamo şarj etmiyor. Birkaç kilometreniz var, gerekmeyen her şeyi kapatın.\n\n## Sarı: birkaç gün içinde gelin\n\n- **Motor, sürekli yanıyor:** Yakında okutun.\n- **Motor, yanıp sönüyor:** Gazı azaltın ve bugün gelin, yoksa katalizör zarar görür.\n- **Lastik:** İlk benzinlikte havasına bakın, stepneyi de unutmayın.\n\n## Yeşil ve mavi\n\nBir şey açık, o kadar. Sorun yok.",
            ],
            'published_at' => '2026-10-13 09:00',
        ],
        [
            'slug' => ['en' => 'before-the-first-frost', 'tr' => 'ilk-dondan-once'],
            'image' => 'winter.webp',
            'title' => ['en' => 'Ten minutes before the first frost', 'tr' => 'İlk dondan önce on dakika'],
            'summary' => ['en' => 'Five things you can check yourself in the car park.', 'tr' => 'Otoparkta kendi başınıza bakabileceğiniz beş şey.'],
            'body' => [
                'en' => "1. **Washer fluid:** add antifreeze before the hoses freeze.\n2. **Battery:** if it turns slowly in autumn, it will not turn at all in January. Have it tested.\n3. **Tyres:** below about seven degrees winter tyres grip better, even without snow.\n4. **Coolant:** if you only topped up with water in summer, we measure for free how much frost it can take.\n5. **Rubber seals:** a little silicone, and the doors do not freeze shut.\n\n## In the boot\n\nScraper, gloves, blanket, torch, jump leads. And something to eat. In a traffic jam on a snowy road that is what people miss the most.",
                'tr' => "1. **Cam suyu:** Hortumlar donmadan antifrizli olanından koyun.\n2. **Akü:** Sonbaharda ağır dönüyorsa ocakta hiç dönmez. Test ettirin.\n3. **Lastik:** Yaklaşık yedi derecenin altında kış lastiği kar olmasa da daha iyi tutar.\n4. **Motor suyu:** Yazın yalnız su eklediyseniz kaç dereceye kadar dayanacağını ücretsiz ölçeriz.\n5. **Kapı lastikleri:** Biraz silikon sürün, kapılar donup yapışmasın.\n\n## Bagajda\n\nBuz kazıyıcı, eldiven, battaniye, fener, takviye kablosu. Bir de yiyecek bir şey. Karlı yolda trafikte kalınca en çok o aranır.",
            ],
            'published_at' => '2026-11-10 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book or send a message we store your name, phone number, email address if you give one, the details of your car including the number plate, the time you chose and what you wrote.\n\n## Why\n\nOnly to answer you and to do the job. We do not sell your details or use them for advertising.\n\n## How long\n\nAppointments and messages on this website are deleted automatically after the retention period set by the workshop.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nSaat aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, plakasıyla birlikte araç bilgilerinizi, seçtiğiniz saati ve yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız size dönmek ve işi yapmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki randevular ve mesajlar, işletmenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
