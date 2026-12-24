<?php

/*
| Demo content. Every person, address, price and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| The first five services are the floors of the house on the home page, from the top down.
*/

return [

    'settings' => [
        'name' => ['en' => 'Fourth Floor', 'tr' => 'Dördüncü Kat'],
        'tagline' => ['en' => 'Moving company in İzmir', 'tr' => 'İzmir\'de nakliyat'],
        'intro' => [
            'en' => 'No lift? That is what the name is about. We carry homes, offices and single wardrobes, for the price you were told.',
            'tr' => 'Asansör yok mu? Adımız oradan geliyor. Ev, ofis ya da tek bir gardırop taşırız, hem de söylediğimiz fiyata.',
        ],
        'meta_description' => [
            'en' => 'Moving company in İzmir: home and office moves, single items, packing, outside lift and storage. Answer a few questions online and get a fixed price.',
            'tr' => 'İzmir\'de evden eve ve ofis nakliyatı, tek parça taşıma, paketleme, dış cephe asansörü ve eşya depolama. Birkaç soruyu yanıtlayın, sabit fiyatınızı alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Cad. No: 4, Bornova, İzmir', 'tr' => 'Örnek Mah. Deneme Cad. No: 4, Bornova, İzmir'],
        'directions' => [
            'en' => 'The yard with the white truck. The office is on the ground floor, we have climbed enough.',
            'tr' => 'Beyaz kamyonun durduğu avlu. Ofis giriş katta, yeterince merdiven çıktık.',
        ],
        'about' => [
            'en' => 'Every wardrobe gets a blanket and every box gets a room written on it. Our lift stands outside your window, so the stairs of the house stay quiet and clean. We come with our own people, not with whoever was free that morning.',
            'tr' => 'Her gardıroba bir battaniye, her kolinin üstüne bir oda adı. Asansörümüz pencerenizin dışında durur, apartmanın merdiveni sessiz ve temiz kalır. O sabah kim boşsa onunla değil, kendi ekibimizle geliriz.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'truck.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Send a video of the rooms', 'tr' => 'Odaların videosunu gönderin'],
        'whatsapp_text' => ['en' => 'Hello, I am moving. Here is a video of the rooms: ', 'tr' => 'Merhaba, taşınıyorum. Odaların videosu: '],
        'email' => 'hello@example.com',
        'locality' => 'Bornova',
        'region' => 'İzmir',
        'country' => 'TR',
        'coordinates' => '38.4600, 27.2200',
        'service_areas' => ['en' => "Bornova\nKarşıyaka\nKonak\nBuca", 'tr' => "Bornova\nKarşıyaka\nKonak\nBuca"],
        'notification_email' => null,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        2 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        3 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        4 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        5 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        6 => ['opens_at' => '08:00', 'closes_at' => '19:00'],
        7 => ['opens_at' => '10:00', 'closes_at' => '16:00'],
    ],

    // What the quote form asks. The owner can change it under "Quote form".
    'questions' => [
        [
            'question' => ['en' => 'Moving from', 'tr' => 'Nereden'],
            'hint' => ['en' => 'Neighbourhood and district', 'tr' => 'Mahalle ve ilçe'],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Moving to', 'tr' => 'Nereye'],
            'hint' => ['en' => 'Neighbourhood and district', 'tr' => 'Mahalle ve ilçe'],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Floor of the old place', 'tr' => 'Eski yer kaçıncı katta?'],
            'hint' => ['en' => '0 is the ground floor', 'tr' => 'Giriş katı 0'],
            'kind' => 'number',
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Floor of the new place', 'tr' => 'Yeni yer kaçıncı katta?'],
            'hint' => ['en' => '0 is the ground floor', 'tr' => 'Giriş katı 0'],
            'kind' => 'number',
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Do both houses have a lift that fits a sofa?', 'tr' => 'İki binada da koltuk sığacak asansör var mı?'],
            'kind' => 'yes_no',
        ],
        [
            'question' => ['en' => 'How much is there?', 'tr' => 'Ne kadar eşya var?'],
            'kind' => 'choice',
            'choices' => ['en' => "One or two rooms\nThree rooms\nFour rooms or more\nAn office\nOnly a few pieces", 'tr' => "1+0 ya da 1+1\n2+1\n3+1 ya da daha büyük\nBir ofis\nYalnız birkaç parça"],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Moving day', 'tr' => 'Taşınma günü'],
            'hint' => ['en' => 'A guess is fine', 'tr' => 'Tahmini de olur'],
            'kind' => 'date',
        ],
        [
            'question' => ['en' => 'Big, heavy or delicate things', 'tr' => 'Büyük, ağır ya da narin eşyalar'],
            'kind' => 'long',
        ],
    ],

    'services' => [
        [
            'slug' => ['en' => 'home-moves', 'tr' => 'evden-eve-tasima'],
            'image' => 'home.webp',
            'title' => ['en' => 'Home moves', 'tr' => 'Evden eve taşıma'],
            'summary' => ['en' => 'Out in the morning, beds standing in the evening.', 'tr' => 'Sabah çıkar, akşam yatağınız kurulu olur.'],
            'body' => [
                'en' => "## What happens on the day\n\n1. We put down floor mats and cover the door frames.\n2. We take apart beds, wardrobes and tables. The screws travel in a labelled bag.\n3. Everything goes into blankets, onto the lift and into the truck.\n4. At the new place we build it all up again, where you want it.\n\n## Included\n\n- Blankets, straps, tape and wardrobe boxes\n- Taking furniture apart and putting it together\n- Transport insurance, the certificate comes with the offer\n\n## Not included\n\nConnecting gas. That is a job for the gas company.",
                'tr' => "## Taşınma günü nasıl geçer\n\n1. Yerlere örtü serer, kapı kasalarını sararız.\n2. Yatak, dolap ve masaları sökeriz. Vidalar etiketli bir torbada gider.\n3. Her şey battaniyeye, asansöre, oradan kamyona.\n4. Yeni evde hepsini istediğiniz yere kurarız.\n\n## Neler dahil\n\n- Battaniye, kayış, bant ve askılı koliler\n- Mobilyanın sökülmesi ve kurulması\n- Taşıma sigortası, belgesi teklifle birlikte gelir\n\n## Dahil olmayan\n\nDoğal gaz bağlantısı. O iş gaz şirketinindir.",
            ],
            'price' => ['en' => 'from 14,000 TL', 'tr' => '14.000 TL\'den'],
        ],
        [
            'slug' => ['en' => 'office-moves', 'tr' => 'ofis-tasima'],
            'image' => 'office.webp',
            'title' => ['en' => 'Office moves', 'tr' => 'Ofis taşıma'],
            'summary' => ['en' => 'Friday evening to Sunday. On Monday the coffee machine works.', 'tr' => 'Cuma akşamı başlar, pazar biter. Pazartesi kahve makinesi çalışır.'],
            'body' => [
                'en' => "Every desk gets a number, and the same number is on its boxes, its chair and its screen. A plan of the new office hangs at the door.\n\n## How we work\n\n- Survey and plan two weeks before\n- Lockable crates for files\n- Cables photographed before we unplug them\n- We work at the weekend, for the same price\n\nYour own IT people are welcome to be there. We carry, they plug in.",
                'tr' => "Her masanın bir numarası olur; aynı numara kolilerinde, sandalyesinde ve ekranında da yazar. Yeni ofisin planı kapıya asılır.\n\n## Nasıl çalışıyoruz\n\n- İki hafta önceden keşif ve plan\n- Dosyalar için kilitli kasalar\n- Kablolar sökülmeden önce fotoğraflanır\n- Hafta sonu aynı fiyata çalışırız\n\nBilgi işlemciniz de gelsin. Biz taşırız, o takar.",
            ],
            'price' => ['en' => 'from 22,000 TL', 'tr' => '22.000 TL\'den'],
        ],
        [
            'slug' => ['en' => 'single-items', 'tr' => 'tek-parca-tasima'],
            'image' => 'single.webp',
            'title' => ['en' => 'Single items', 'tr' => 'Tek parça taşıma'],
            'summary' => ['en' => 'One sofa, one washing machine, one piano.', 'tr' => 'Bir koltuk, bir çamaşır makinesi, bir piyano.'],
            'body' => [
                'en' => "Bought second-hand, inherited, or simply too heavy: we fetch it and bring it where it belongs.\n\n- Usually within two days\n- Two people and a van\n- For a piano we come with four people and look at the staircase first\n\nTell us the width, the height and the floor. A photo helps.",
                'tr' => "İkinci el aldınız, miras kaldı ya da yalnızca çok ağır: Alır, yerine götürürüz.\n\n- Çoğu zaman iki gün içinde\n- İki kişi ve bir kamyonetle\n- Piyano için dört kişi gelir, önce merdivene bakarız\n\nEnini, boyunu ve katını söyleyin. Fotoğraf da işe yarar.",
            ],
            'price' => ['en' => 'from 2,500 TL', 'tr' => '2.500 TL\'den'],
        ],
        [
            'slug' => ['en' => 'packing', 'tr' => 'paketleme'],
            'image' => 'packing.webp',
            'title' => ['en' => 'Packing', 'tr' => 'Paketleme'],
            'summary' => ['en' => 'We wrap the plates. You find them again.', 'tr' => 'Tabakları biz sararız, siz kolayca bulursunuz.'],
            'body' => [
                'en' => "Two packers do a kitchen in a morning.\n\n## You choose\n\n- **Everything:** we come the day before and pack the whole home.\n- **Only the kitchen:** the part nobody likes.\n- **Only the material:** boxes, paper and tape to your door, and we take back what you did not use.\n\nEvery box says which room it goes to and what is in it. Boxes marked with a red dot are opened first.",
                'tr' => "İki kişi bir mutfağı bir sabahta toplar.\n\n## Seçim sizin\n\n- **Hepsi:** Bir gün önce gelir, bütün evi toplarız.\n- **Yalnız mutfak:** Kimsenin sevmediği kısım.\n- **Yalnız malzeme:** Koli, kâğıt ve bant kapınıza gelir, kullanmadığınızı geri alırız.\n\nHer kolinin üstünde hangi odaya gideceği ve içinde ne olduğu yazar. Kırmızı noktalı koliler önce açılır.",
            ],
            'price' => ['en' => 'from 4,500 TL', 'tr' => '4.500 TL\'den'],
        ],
        [
            'slug' => ['en' => 'outside-lift', 'tr' => 'dis-cephe-asansoru'],
            'image' => 'lift.webp',
            'title' => ['en' => 'Outside lift', 'tr' => 'Dış cephe asansörü'],
            'summary' => ['en' => 'Through the window, up to the tenth floor.', 'tr' => 'Pencereden, onuncu kata kadar.'],
            'body' => [
                'en' => "The lift stands on the street and leans on your balcony. A wardrobe is up in one minute.\n\n- With an operator, by the hour\n- Up to the tenth floor and 400 kg\n- We ask the municipality for the parking space\n\nIn strong wind the lift stays down. If that happens we agree on a new time with you, free of charge.",
                'tr' => "Asansör sokakta durur, balkonunuza yaslanır. Bir gardırop bir dakikada yukarıdadır.\n\n- Operatörüyle, saatlik\n- Onuncu kata ve 400 kiloya kadar\n- Park yeri iznini belediyeden biz alırız\n\nSert rüzgârda asansör çalışmaz. Öyle olursa ücretsiz olarak yeni bir saat kararlaştırırız.",
            ],
            'price' => ['en' => '1,800 TL an hour', 'tr' => 'Saati 1.800 TL'],
        ],
        [
            'slug' => ['en' => 'storage', 'tr' => 'esya-depolama'],
            'image' => 'storage.webp',
            'title' => ['en' => 'Storage', 'tr' => 'Eşya depolama'],
            'summary' => ['en' => 'When the new home is not ready yet.', 'tr' => 'Yeni ev henüz hazır değilse.'],
            'body' => [
                'en' => "Your things stand in a wooden crate of their own, closed in front of you and opened only with you.\n\n- By the month, no minimum time\n- Dry, heated and watched day and night\n- A list of everything that is inside\n\nA home with three rooms fills about four crates.",
                'tr' => "Eşyanız kendi ahşap kasasında durur; sizin yanınızda kapanır, yalnız sizinle açılır.\n\n- Aylık, en az süre yok\n- Kuru, ısıtmalı, gece gündüz izlenir\n- İçindekilerin listesi sizde\n\n2+1 bir ev yaklaşık dört kasa doldurur.",
            ],
            'price' => ['en' => '1,200 TL a crate and month', 'tr' => 'Kasası ayda 1.200 TL'],
        ],
    ],

    'team' => [
        [
            'name' => 'Halil Koli',
            'slug' => ['en' => 'halil-koli', 'tr' => 'halil-koli'],
            'photo' => 'koli.webp',
            'title' => ['en' => 'Foreman', 'tr' => 'Ekip başı'],
            'bio' => [
                'en' => 'Looks at a sofa, looks at the staircase, says "third landing, on its side". Has been wrong twice.',
                'tr' => 'Koltuğa bakar, merdivene bakar, "üçüncü sahanlıkta yan çevireceğiz" der. İki kere yanılmıştır.',
            ],
            'credentials' => ['en' => "24 years in the trade\nTrained lift operator", 'tr' => "24 yıldır bu işte\nAsansör operatörü belgesi"],
        ],
        [
            'name' => 'Nergis Bantlı',
            'slug' => ['en' => 'nergis-bantli', 'tr' => 'nergis-bantli'],
            'photo' => 'bantli.webp',
            'title' => ['en' => 'Packing and planning', 'tr' => 'Paketleme ve planlama'],
            'bio' => [
                'en' => 'Works out your price and packs your glasses. Knows on the evening before which box will be missed first.',
                'tr' => 'Fiyatınızı çıkarır, bardaklarınızı sarar. İlk hangi kolinin aranacağını bir gün önceden bilir.',
            ],
            'credentials' => ['en' => "Logistics, vocational college\n11 years in the trade", 'tr' => "Lojistik, meslek yüksekokulu\n11 yıldır bu işte"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Does the price change on the day?', 'tr' => 'Fiyat taşınma günü değişir mi?'],
            'answer' => ['en' => 'Not if what we find is what you told us. If there is a second cellar, we tell you the difference before we carry anything.', 'tr' => 'Anlattığınızla bulduğumuz aynıysa değişmez. Bir depo daha çıkarsa farkı, hiçbir şey taşımadan önce söyleriz.'],
        ],
        [
            'question' => ['en' => 'How early should I ask?', 'tr' => 'Ne kadar önceden aramalıyım?'],
            'answer' => ['en' => 'Three weeks is comfortable. The end of the month and the summer fill up first.', 'tr' => 'Üç hafta rahattır. Önce ay sonları ve yaz dolar.'],
        ],
        [
            'question' => ['en' => 'What if something breaks?', 'tr' => 'Bir şey kırılırsa?'],
            'answer' => ['en' => 'We write it down together, take a photo and report it to the insurance the same day.', 'tr' => 'Birlikte tutanak tutar, fotoğrafını çeker, aynı gün sigortaya bildiririz.'],
        ],
        [
            'question' => ['en' => 'Do you move to other cities?', 'tr' => 'Şehirler arası taşıyor musunuz?'],
            'answer' => ['en' => 'Yes, with the same people at both ends.', 'tr' => 'Evet, iki uçta da aynı ekiple.'],
        ],
        [
            'question' => ['en' => 'What should I carry myself?', 'tr' => 'Neyi kendim taşımalıyım?'],
            'answer' => ['en' => 'Papers, jewellery, medicine and whatever you would cry about.', 'tr' => 'Evrakı, takıyı, ilaçları ve kaybolsa ağlayacağınız her şeyi.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'pack-the-kettle-last', 'tr' => 'caydanligi-en-son-toplayin'],
            'image' => 'kettle.webp',
            'title' => ['en' => 'Pack the kettle last', 'tr' => 'Çaydanlığı en son toplayın'],
            'summary' => ['en' => 'The one box you open on the first evening.', 'tr' => 'İlk akşam açacağınız tek koli.'],
            'body' => [
                'en' => "On the first evening you will not want to open thirty boxes. You will want this one.\n\n## In the first-evening box\n\n- Kettle or teapot, tea, two glasses\n- Toilet paper, soap, a towel for everybody\n- Phone chargers and one lamp\n- A knife, scissors, a screwdriver\n- Bed linen\n- Medicine that you take every day\n- Food for the cat\n\nWrite \"first\" on all four sides and give it to us last. It then comes out of the truck first.\n\n## The rest\n\nStart three weeks before with what you do not use: books, winter clothes, the good plates. Heavy things go into small boxes, light things into large ones. A box you cannot lift yourself is too full.",
                'tr' => "İlk akşam otuz koli açmak istemezsiniz. Yalnız şunu açmak istersiniz.\n\n## İlk akşam kolisinde ne olmalı\n\n- Çaydanlık, çay, iki bardak\n- Tuvalet kâğıdı, sabun, kişi başı bir havlu\n- Telefon şarjları ve bir lamba\n- Bıçak, makas, tornavida\n- Çarşaf ve nevresim\n- Her gün aldığınız ilaçlar\n- Kedinin maması\n\nDört yanına \"ilk\" yazın ve bize en son verin. Kamyondan da ilk o çıkar.\n\n## Gerisi\n\nÜç hafta önce kullanmadıklarınızdan başlayın: kitaplar, kışlıklar, misafir tabakları. Ağır şeyler küçük koliye, hafifler büyük koliye. Sizin kaldıramadığınız koli fazla doludur.",
            ],
            'published_at' => '2026-10-06 09:00',
        ],
        [
            'slug' => ['en' => 'a-price-that-holds', 'tr' => 'degismeyen-fiyat'],
            'image' => 'measure.webp',
            'title' => ['en' => 'How to get a price that holds', 'tr' => 'Değişmeyen bir fiyat nasıl alınır'],
            'summary' => ['en' => 'Five things to tell a mover, us or anybody else.', 'tr' => 'Nakliyeciye söylenecek beş şey, bize ya da başkasına.'],
            'body' => [
                'en' => "Most arguments on moving day begin with something nobody mentioned.\n\n1. **Both floors and both lifts.** Measure the lift door, not only the cabin.\n2. **How far the truck has to stand away.** Twenty metres are nothing, eighty are an hour.\n3. **The biggest piece.** Width, height, depth, and whether it comes apart.\n4. **What is in the cellar, on the balcony and at your mother's.**\n5. **The day the keys change hands.** If the new home is not free yet, you need storage for a night.\n\nWalk through the rooms with your phone and open the cupboards while you film. Two minutes of video tell us more than twenty questions.\n\nAsk every company for the price in writing, with what is included.",
                'tr' => "Taşınma günü çıkan tartışmaların çoğu, kimsenin söylemediği bir şeyle başlar.\n\n1. **İki kat, iki asansör.** Yalnız kabini değil, asansör kapısını da ölçün.\n2. **Kamyon ne kadar uzakta duracak.** Yirmi metre bir şey değil, seksen metre bir saattir.\n3. **En büyük parça.** Eni, boyu, derinliği ve sökülüp sökülmediği.\n4. **Depoda, balkonda ve annenizde ne var.**\n5. **Anahtarın teslim günü.** Yeni ev boş değilse bir gecelik depo gerekir.\n\nTelefonunuzla odaları dolaşın, çekerken dolapları açın. İki dakikalık video yirmi sorudan fazlasını anlatır.\n\nHangi firma olursa olsun fiyatı, içinde neler olduğuyla birlikte yazılı isteyin.",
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
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you ask for a price or send a message we store your name, phone number, email address if you give one, your answers about the move and what you wrote.\n\n## Why\n\nOnly to work out your price, to answer you and to do the job. We do not sell your details or use them for advertising.\n\n## How long\n\nRequests and messages on this website are deleted automatically after the retention period set by the company.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nFiyat istediğinizde ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, taşınmayla ilgili yanıtlarınızı ve yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız fiyatınızı çıkarmak, size dönmek ve işi yapmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki talepler ve mesajlar, işletmenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
