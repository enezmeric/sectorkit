<?php

/*
| Demo content. Every person, address, price and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| The cover picture is shown under a layer of dust, with the business name wiped into it. Bright pictures work best.
*/

return [

    'settings' => [
        'name' => ['en' => 'Zero Dust', 'tr' => 'Sıfır Toz'],
        'tagline' => ['en' => 'Cleaning company in Antalya', 'tr' => 'Antalya\'da temizlik şirketi'],
        'intro' => [
            'en' => 'We clean homes, offices and what the builders left behind. You come back, run a finger over the shelf and find nothing.',
            'tr' => 'Evleri, ofisleri ve ustaların geride bıraktıklarını temizleriz. Dönünce parmağınızı rafta gezdirin, bir şey bulamazsınız.',
        ],
        'meta_description' => [
            'en' => 'Cleaning company in Antalya: homes, offices, windows, sofas, cleaning after builders and before you hand over the keys. Ask for one price online.',
            'tr' => 'Antalya\'da temizlik şirketi: ev, ofis, cam, koltuk yıkama, inşaat sonrası ve taşınma temizliği. İnternetten tek fiyat isteyin.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 10, Muratpaşa, Antalya', 'tr' => 'Örnek Mah. Deneme Sok. No: 10, Muratpaşa, Antalya'],
        'directions' => [
            'en' => 'There is a bell, but we are rarely in. We are at somebody\'s place, cleaning. Call first.',
            'tr' => 'Zil var ama biz çoğu zaman yokuz, birinin evini temizliyoruzdur. Önce arayın.',
        ],
        'about' => [
            'en' => 'We started with one bucket and somebody else\'s stairwell. Today we are eight, and all of us are employed and insured. We work from the ceiling down and from the window to the door, because dust falls and people walk.',
            'tr' => 'Bir kova ve başkasının merdiveniyle başladık. Bugün sekiz kişiyiz, hepimiz sigortalıyız. Tavandan aşağı, pencereden kapıya doğru çalışırız; çünkü toz düşer, insan yürür.',
        ],
        'cover_image' => 'living.webp',
        'place_image' => null,
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Send a photo of the mess', 'tr' => 'Dağınıklığın fotoğrafını atın'],
        'whatsapp_text' => ['en' => 'Hello, this is what it looks like: ', 'tr' => 'Merhaba, durum şöyle: '],
        'email' => 'hello@example.com',
        'locality' => 'Muratpaşa',
        'region' => 'Antalya',
        'country' => 'TR',
        'coordinates' => '36.8850, 30.7050',
        'service_areas' => ['en' => "Muratpaşa\nKonyaaltı\nKepez", 'tr' => "Muratpaşa\nKonyaaltı\nKepez"],
        'notification_email' => null,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '08:00', 'closes_at' => '18:00'],
        2 => ['opens_at' => '08:00', 'closes_at' => '18:00'],
        3 => ['opens_at' => '08:00', 'closes_at' => '18:00'],
        4 => ['opens_at' => '08:00', 'closes_at' => '18:00'],
        5 => ['opens_at' => '08:00', 'closes_at' => '18:00'],
        6 => ['opens_at' => '09:00', 'closes_at' => '16:00'],
        7 => [],
    ],

    // What the quote form asks. The owner can change it under "Quote form".
    'questions' => [
        [
            'question' => ['en' => 'Where is it?', 'tr' => 'Nerede?'],
            'hint' => ['en' => 'Neighbourhood and district', 'tr' => 'Mahalle ve ilçe'],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'How big is it?', 'tr' => 'Ne kadar büyük?'],
            'hint' => ['en' => 'Square metres, a guess is fine', 'tr' => 'Metrekare, tahmini de olur'],
            'kind' => 'number',
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'How often?', 'tr' => 'Ne sıklıkla?'],
            'kind' => 'choice',
            'choices' => ['en' => "Once\nEvery week\nEvery two weeks\nOnce a month\nSeveral times a week", 'tr' => "Bir kere\nHer hafta\nİki haftada bir\nAyda bir\nHaftada birkaç gün"],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'How bad is it?', 'tr' => 'Durum nasıl?'],
            'kind' => 'choice',
            'choices' => ['en' => "Ordinary week\nIt has been a while\nBuilders were here", 'tr' => "Sıradan bir hafta\nEpeydir el sürülmedi\nUstalar buradaydı"],
        ],
        [
            'question' => ['en' => 'Are there water and electricity?', 'tr' => 'Su ve elektrik var mı?'],
            'kind' => 'yes_no',
        ],
        [
            'question' => ['en' => 'Does an animal live there?', 'tr' => 'Evde hayvan var mı?'],
            'kind' => 'yes_no',
        ],
        [
            'question' => ['en' => 'Which day would suit you?', 'tr' => 'Hangi gün uygun?'],
            'kind' => 'date',
        ],
        [
            'question' => ['en' => 'What bothers you most?', 'tr' => 'En çok ne canınızı sıkıyor?'],
            'hint' => ['en' => 'We start there', 'tr' => 'Oradan başlarız'],
            'kind' => 'long',
        ],
    ],

    'services' => [
        [
            'slug' => ['en' => 'home-cleaning', 'tr' => 'ev-temizligi'],
            'image' => 'home.webp',
            'title' => ['en' => 'Home cleaning', 'tr' => 'Ev temizliği'],
            'summary' => ['en' => 'Once, or every Tuesday at nine.', 'tr' => 'Bir kere ya da her salı saat dokuzda.'],
            'body' => [
                'en' => "Two people, half a day, every room.\n\n## Always included\n\n- Dust off shelves, lamps, door frames and skirting boards\n- Bathroom and toilet, tiles and joints included\n- Kitchen: worktop, hob, sink and the front of every cupboard\n- Floors vacuumed and wiped\n\n## If you ask for it\n\n- Oven and fridge from the inside\n- Ironing\n- Inside of the cupboards\n\nWith a weekly visit you always get the same two people. They leave a note if something is running out.",
                'tr' => "İki kişi, yarım gün, bütün odalar.\n\n## Her zaman dahil\n\n- Raf, lamba, kapı kasası ve süpürgeliklerin tozu\n- Banyo ve tuvalet, fayans aralarıyla birlikte\n- Mutfak: tezgâh, ocak, evye ve bütün dolap kapakları\n- Yerler süpürülür, silinir\n\n## İsterseniz\n\n- Fırın ve buzdolabının içi\n- Ütü\n- Dolap içleri\n\nHaftalık temizlikte hep aynı iki kişi gelir. Bitmek üzere olan bir şey varsa not bırakırlar.",
            ],
            'price' => ['en' => 'from 2,400 TL', 'tr' => '2.400 TL\'den'],
        ],
        [
            'slug' => ['en' => 'after-builders', 'tr' => 'insaat-sonrasi-temizlik'],
            'image' => 'after.webp',
            'title' => ['en' => 'After the builders', 'tr' => 'İnşaat sonrası temizlik'],
            'summary' => ['en' => 'Plaster, paint spots and dust that comes back three times.', 'tr' => 'Alçı, boya lekesi ve üç kere geri gelen toz.'],
            'body' => [
                'en' => "Fine dust settles again after an hour. So we do the whole place twice, and vacuum with a filter that keeps the dust inside.\n\n## The order\n\n1. Rubble bags out, rough vacuum\n2. Paint, silicone and stickers off glass and frames\n3. Cupboards, sockets, radiators, lamps\n4. Everything a second time, then the floor\n\nThere must be water and electricity, and the painter must be gone. Truly gone.",
                'tr' => "İnce toz bir saat sonra yeniden çöker. Bu yüzden her yeri iki kere geçer, tozu içinde tutan filtreli makineyle süpürürüz.\n\n## Sırası\n\n1. Moloz torbaları çıkar, kaba süpürme\n2. Cam ve çerçevelerdeki boya, silikon ve etiketler\n3. Dolaplar, prizler, petekler, lambalar\n4. Hepsi ikinci kez, sonra yerler\n\nSu ve elektrik olmalı, boyacı da gitmiş olmalı. Gerçekten gitmiş.",
            ],
            'price' => ['en' => 'from 45 TL a m²', 'tr' => 'm² 45 TL\'den'],
        ],
        [
            'slug' => ['en' => 'windows', 'tr' => 'cam-temizligi'],
            'image' => 'windows.webp',
            'title' => ['en' => 'Windows', 'tr' => 'Cam temizliği'],
            'summary' => ['en' => 'Inside, outside, frames and the sill nobody looks at.', 'tr' => 'İçi, dışı, çerçevesi ve kimsenin bakmadığı denizlik.'],
            'body' => [
                'en' => "- Glass on both sides, frames, seals and sills\n- Insect screens washed and put back\n- Shop windows by contract, before you open\n\nWe reach outside with a pole, from the inside or from a lift. Nobody stands on a window sill, ever.\n\nRain on the next day? Clean glass dries without marks. If it does not, we come back.",
                'tr' => "- Camın iki yüzü, çerçeve, fitil ve denizlik\n- Sineklikler yıkanıp yerine takılır\n- Vitrinler sözleşmeli, siz açmadan önce\n\nDış yüze teleskopik sapla, içeriden ya da sepetli araçla ulaşırız. Kimse pencere pervazına çıkmaz, hiçbir zaman.\n\nErtesi gün yağmur mu yağdı? Temiz cam iz bırakmadan kurur. Kurumazsa yine geliriz.",
            ],
            'price' => ['en' => 'from 1,100 TL', 'tr' => '1.100 TL\'den'],
        ],
        [
            'slug' => ['en' => 'sofas-and-carpets', 'tr' => 'koltuk-ve-hali-yikama'],
            'image' => 'sofa.webp',
            'title' => ['en' => 'Sofas and carpets', 'tr' => 'Koltuk ve halı yıkama'],
            'summary' => ['en' => 'You will be surprised what colour it used to be.', 'tr' => 'Eskiden ne renkmiş, şaşıracaksınız.'],
            'body' => [
                'en' => "We wash at your place with water that is sprayed in and sucked out at once.\n\n- Sofas, armchairs, mattresses and fitted carpets\n- Dry again after four to six hours\n- We try every product on a hidden corner first\n\nRed wine, coffee and ink: tell us what it was and how long ago. Fresh stains come out, old ones become smaller. We say so beforehand.",
                'tr' => "Yerinde yıkarız; su püskürtülür ve aynı anda geri çekilir.\n\n- Koltuk, berjer, yatak ve duvardan duvara halı\n- Dört ile altı saat içinde kurur\n- Her ürünü önce görünmeyen bir köşede deneriz\n\nKırmızı şarap, kahve, mürekkep: Ne olduğunu ve ne zaman döküldüğünü söyleyin. Yeni leke çıkar, eskisi küçülür. Bunu da önceden söyleriz.",
            ],
            'price' => ['en' => 'from 1,600 TL', 'tr' => '1.600 TL\'den'],
        ],
        [
            'slug' => ['en' => 'offices', 'tr' => 'ofis-temizligi'],
            'image' => 'office.webp',
            'title' => ['en' => 'Offices', 'tr' => 'Ofis temizliği'],
            'summary' => ['en' => 'After you leave, before you are back.', 'tr' => 'Siz çıktıktan sonra, dönmeden önce.'],
            'body' => [
                'en' => "Daily, twice a week or once, in the evening or early in the morning.\n\n- Desks, screens and phones, without moving your papers\n- Kitchen, toilets, bins and refills\n- Meeting rooms ready for the first guest\n\nYou get a monthly invoice and one person to call. Keys and alarm codes are written into the contract.",
                'tr' => "Her gün, haftada iki gün ya da bir kere; akşam ya da sabah erken.\n\n- Masa, ekran ve telefonlar; kâğıtlarınızın yeri değişmez\n- Mutfak, tuvaletler, çöpler ve eksikler\n- Toplantı odaları ilk misafire hazır\n\nAylık fatura ve arayacağınız tek kişi. Anahtar ve alarm şifresi sözleşmeye yazılır.",
            ],
            'price' => ['en' => 'from 6,500 TL a month', 'tr' => 'Ayda 6.500 TL\'den'],
        ],
        [
            'slug' => ['en' => 'moving-out', 'tr' => 'tasinma-temizligi'],
            'image' => 'handover.webp',
            'title' => ['en' => 'Moving out', 'tr' => 'Taşınma temizliği'],
            'summary' => ['en' => 'So that the deposit comes back too.', 'tr' => 'Depozito da geri gelsin diye.'],
            'body' => [
                'en' => "The home is empty, so every corner shows. We clean it the way the next person would like to find it.\n\n- Oven, fridge and cupboards inside and out\n- Lime in the bathroom, marks on doors and switches\n- Windows, balcony and cellar\n\nWe take photos when we have finished. They help when you hand over the keys. If the landlord finds something, we come back the same week, free of charge.",
                'tr' => "Ev boşalınca her köşe görünür. Bir sonraki kişi nasıl bulmak isterse öyle temizleriz.\n\n- Fırın, buzdolabı ve dolapların içi dışı\n- Banyodaki kireç, kapı ve anahtarlardaki izler\n- Camlar, balkon ve depo\n\nBitince fotoğraf çekeriz, anahtar tesliminde işe yarar. Ev sahibi bir şey bulursa aynı hafta ücretsiz geliriz.",
            ],
            'price' => ['en' => 'from 3,200 TL', 'tr' => '3.200 TL\'den'],
        ],
    ],

    'team' => [
        [
            'name' => 'Suna Pırıl',
            'slug' => ['en' => 'suna-piril', 'tr' => 'suna-piril'],
            'photo' => 'piril.webp',
            'title' => ['en' => 'Homes and handovers', 'tr' => 'Evler ve teslimler'],
            'bio' => [
                'en' => 'Begins every room at the lamp. Checks the top of the fridge first, because that is where the truth is.',
                'tr' => 'Her odaya lambadan başlar. Önce buzdolabının üstüne bakar, çünkü gerçek oradadır.',
            ],
            'credentials' => ['en' => "16 years in the trade\nCertified cleaning supervisor", 'tr' => "16 yıldır bu işte\nTemizlik şefi belgesi"],
        ],
        [
            'name' => 'Kerem Silecek',
            'slug' => ['en' => 'kerem-silecek', 'tr' => 'kerem-silecek'],
            'photo' => 'silecek.webp',
            'title' => ['en' => 'Glass and offices', 'tr' => 'Camlar ve ofisler'],
            'bio' => [
                'en' => 'One pull from top to bottom, no drops, no second try. Looks at buildings and counts windows.',
                'tr' => 'Yukarıdan aşağı tek çekiş; damla yok, ikinci deneme yok. Binalara bakınca camlarını sayar.',
            ],
            'credentials' => ['en' => "9 years in the trade\nTrained for work at height", 'tr' => "9 yıldır bu işte\nYüksekte çalışma eğitimi"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Do I have to be at home?', 'tr' => 'Evde olmam gerekir mi?'],
            'answer' => ['en' => 'No. Many people give us a key. It gets a number, not your name, and you sign for it.', 'tr' => 'Hayır. Çoğu kişi anahtar bırakır. Anahtarın üstünde adınız değil bir numara yazar, teslimi imzayla olur.'],
        ],
        [
            'question' => ['en' => 'Do I need to buy anything?', 'tr' => 'Malzeme almam gerekir mi?'],
            'answer' => ['en' => 'Nothing. If you prefer your own products, put them on the table and we use those.', 'tr' => 'Hayır. Kendi ürünlerinizi tercih ederseniz masaya koyun, onları kullanırız.'],
        ],
        [
            'question' => ['en' => 'What if something breaks?', 'tr' => 'Bir şey kırılırsa?'],
            'answer' => ['en' => 'We tell you the same day and our insurance pays. Nobody sweeps it under the carpet, we clean there too.', 'tr' => 'Aynı gün söyleriz, sigortamız öder. Halının altına süpürmeyiz, orayı da temizliyoruz.'],
        ],
        [
            'question' => ['en' => 'I am not happy with a room. What now?', 'tr' => 'Bir odadan memnun kalmadım, ne olacak?'],
            'answer' => ['en' => 'Tell us within two days. We come back and do it again, free of charge.', 'tr' => 'İki gün içinde söyleyin. Yeniden gelir, ücretsiz bir daha yaparız.'],
        ],
        [
            'question' => ['en' => 'Should I tidy up before you come?', 'tr' => 'Siz gelmeden toplamalı mıyım?'],
            'answer' => ['en' => 'Clothes and toys, yes. Then we clean and do not sort. Please do not clean before the cleaners come.', 'tr' => 'Kıyafet ve oyuncakları evet. O zaman ayıklamaz, temizleriz. Temizlikçi gelmeden temizlik yapmayın lütfen.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'lime-and-a-lemon', 'tr' => 'kirec-ve-bir-limon'],
            'image' => 'tap.webp',
            'title' => ['en' => 'Lime on the tap, and half a lemon', 'tr' => 'Musluktaki kireç ve yarım limon'],
            'summary' => ['en' => 'Twenty minutes, no scrubbing. And the one thing you must never mix.', 'tr' => 'Yirmi dakika, ovmak yok. Bir de asla karıştırmamanız gereken şey.'],
            'body' => [
                'en' => "The white crust on your tap is lime, and lime gives way to acid. You do not need force, you need time.\n\n1. Rub half a lemon over the tap, or soak a cloth in vinegar and wrap it around.\n2. Wait twenty minutes. Make tea.\n3. Wipe with a soft cloth, rinse with plenty of water, dry.\n\n## Not on these\n\nMarble, limestone and other natural stone. Acid leaves dull spots that stay. Be careful with coloured or gold taps too, and try a hidden spot first.\n\n## Never mix\n\nBleach must not meet vinegar, lemon or a lime remover. Together they make a gas that harms your lungs. One product at a time, rinse in between, window open.\n\n## So that it does not come back\n\nWipe the tap dry in the evening. It takes four seconds.",
                'tr' => "Musluktaki beyaz kabuk kireçtir, kireç de aside dayanamaz. Güç değil, zaman gerekir.\n\n1. Yarım limonu musluğa sürün ya da sirkeli bezi etrafına sarın.\n2. Yirmi dakika bekleyin. Çay demleyin.\n3. Yumuşak bezle silin, bol suyla durulayın, kurulayın.\n\n## Bunlarda yapmayın\n\nMermer, traverten ve diğer doğal taşlar. Asit, çıkmayan mat lekeler bırakır. Renkli ya da altın rengi musluklarda da dikkat edin, önce görünmeyen bir yerde deneyin.\n\n## Asla karıştırmayın\n\nÇamaşır suyu; sirke, limon ya da kireç çözücüyle bir araya gelmemeli. Birlikte akciğere zarar veren bir gaz çıkarırlar. Her seferinde tek ürün, arada durulama, pencere açık.\n\n## Geri gelmesin diye\n\nAkşamları musluğu kurulayın. Dört saniye sürer.",
            ],
            'published_at' => '2026-10-13 09:00',
        ],
        [
            'slug' => ['en' => 'four-cloths', 'tr' => 'dort-bez'],
            'image' => 'cloths.webp',
            'title' => ['en' => 'Why we carry four colours of cloth', 'tr' => 'Neden dört renk bez taşıyoruz'],
            'summary' => ['en' => 'The red one never sees your kitchen.', 'tr' => 'Kırmızı bez mutfağınızı hiç görmez.'],
            'body' => [
                'en' => "A cloth does two things: it picks up dirt and it carries it somewhere else. Colours stop the second part.\n\n- **Red:** the toilet, and only the toilet\n- **Yellow:** washbasin, bath and tiles\n- **Green:** kitchen, everything that touches food\n- **Blue:** desks, shelves, doors and glass\n\nThe exact colours differ from company to company. What matters is that everybody in the house knows them.\n\n## At home\n\nTwo colours are enough. Fold the cloth twice and you have eight clean sides. Wash microfibre at 60 degrees and without softener, which clogs the fibres.\n\nAnd the sponge by the sink? Replace it more often than you think.",
                'tr' => "Bez iki iş yapar: kiri alır ve başka yere taşır. Renkler ikincisini engeller.\n\n- **Kırmızı:** tuvalet, yalnız tuvalet\n- **Sarı:** lavabo, küvet ve fayans\n- **Yeşil:** mutfak, yemeğe değen her yer\n- **Mavi:** masa, raf, kapı ve cam\n\nRenkler firmadan firmaya değişebilir. Önemli olan, evdeki herkesin bilmesi.\n\n## Evde\n\nİki renk yeter. Bezi iki kere katlayın, sekiz temiz yüzünüz olur. Mikrofiber bezi 60 derecede, yumuşatıcısız yıkayın; yumuşatıcı lifleri tıkar.\n\nYa evyedeki sünger? Sandığınızdan daha sık değiştirin.",
            ],
            'published_at' => '2026-11-17 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you ask for a price or send a message we store your name, phone number, email address if you give one, your answers about the place and what you wrote.\n\n## Why\n\nOnly to work out your price, to answer you and to do the job. We do not sell your details or use them for advertising.\n\n## How long\n\nRequests and messages on this website are deleted automatically after the retention period set by the company.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nFiyat istediğinizde ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, temizlenecek yerle ilgili yanıtlarınızı ve yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız fiyatınızı çıkarmak, size dönmek ve işi yapmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki talepler ve mesajlar, işletmenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
