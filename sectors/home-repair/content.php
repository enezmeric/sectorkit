<?php

/*
| Demo content. Every person, address, price and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| The first six services hang on the pegboard of the home page. Their tool is chosen from the words in the title, see views/partials/tool.blade.php.
*/

return [

    'settings' => [
        'name' => ['en' => 'Half a Turn', 'tr' => 'Yarım Tur'],
        'tagline' => ['en' => 'Home repairs in Adana', 'tr' => 'Adana\'da ev tadilatı ve teknik servis'],
        'intro' => [
            'en' => 'Hand tight, then half a turn. Most things in a home need no more than that, and somebody who knows when to stop.',
            'tr' => 'Elle sık, sonra yarım tur. Evdeki çoğu iş bundan fazlasını istemez; bir de nerede duracağını bilen birini.',
        ],
        'meta_description' => [
            'en' => 'Home repairs in Adana: plumbing, electrics, appliances, mounting, painting and tiles. Book a visit online or ask for one price for a bigger job.',
            'tr' => 'Adana\'da ev tadilatı ve teknik servis: su tesisatı, elektrik, beyaz eşya, montaj, boya ve fayans. İnternetten usta çağırın ya da büyük iş için fiyat alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 2, Seyhan, Adana', 'tr' => 'Örnek Mah. Deneme Sok. No: 2, Seyhan, Adana'],
        'directions' => [
            'en' => 'The workshop with the open door. If it is shut, we are standing on somebody\'s ladder.',
            'tr' => 'Kapısı açık duran atölye. Kapalıysa birinin merdivenindeyizdir.',
        ],
        'about' => [
            'en' => 'You can bring small things to the workshop: lamps, toasters, chairs with three legs. We repair before we replace, and if a new one would be cheaper, we tell you that too. The coffee is free, the advice as well.',
            'tr' => 'Ufak şeyleri atölyeye getirebilirsiniz: lamba, tost makinesi, üç ayaklı sandalye. Değiştirmeden önce onarmayı deneriz, yenisi daha ucuza gelecekse onu da söyleriz. Çay ücretsiz, akıl da.',
        ],
        'cover_image' => 'toolbox.webp',
        'place_image' => 'workshop.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Send a photo of it', 'tr' => 'Fotoğrafını gönderin'],
        'whatsapp_text' => ['en' => 'Hello, this is broken: ', 'tr' => 'Merhaba, şu bozuldu: '],
        'email' => 'hello@example.com',
        'locality' => 'Seyhan',
        'region' => 'Adana',
        'country' => 'TR',
        'coordinates' => '36.9900, 35.3200',
        'service_areas' => ['en' => "Seyhan\nÇukurova\nYüreğir", 'tr' => "Seyhan\nÇukurova\nYüreğir"],
        'notification_email' => null,
        'booking_question' => ['en' => 'Street, number and floor', 'tr' => 'Sokak, numara ve kat'],
        'booking_question_required' => true,
        'slot_minutes' => 60,
        'booking_days' => 21,
        'booking_notice' => 180,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '08:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        2 => ['opens_at' => '08:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        3 => ['opens_at' => '08:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        4 => ['opens_at' => '08:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        5 => ['opens_at' => '08:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        6 => ['opens_at' => '09:00', 'closes_at' => '14:00'],
        7 => [],
    ],

    // What the form for bigger jobs asks. The owner can change it under "Quote form".
    'questions' => [
        [
            'question' => ['en' => 'What should be done?', 'tr' => 'Ne yapılacak?'],
            'hint' => ['en' => 'A list is perfect', 'tr' => 'Liste yazmanız yeter'],
            'kind' => 'long',
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'Where is it?', 'tr' => 'Nerede?'],
            'hint' => ['en' => 'Neighbourhood and district', 'tr' => 'Mahalle ve ilçe'],
            'is_required' => true,
        ],
        [
            'question' => ['en' => 'How many square metres?', 'tr' => 'Kaç metrekare?'],
            'hint' => ['en' => 'For painting and tiles, a guess is fine', 'tr' => 'Boya ve fayans için, tahmini de olur'],
            'kind' => 'number',
        ],
        [
            'question' => ['en' => 'Is the place lived in?', 'tr' => 'Evde oturan var mı?'],
            'kind' => 'choice',
            'choices' => ['en' => "Yes, we live there\nIt is empty\nIt is a shop or office", 'tr' => "Evet, içinde yaşıyoruz\nBoş\nDükkân ya da ofis"],
        ],
        [
            'question' => ['en' => 'Do you already have the material?', 'tr' => 'Malzeme hazır mı?'],
            'kind' => 'yes_no',
        ],
        [
            'question' => ['en' => 'When should it be finished?', 'tr' => 'Ne zaman bitmeli?'],
            'kind' => 'date',
        ],
    ],

    'services' => [
        [
            'slug' => ['en' => 'plumbing', 'tr' => 'su-tesisati'],
            'category' => ['en' => 'Small jobs, one visit', 'tr' => 'Ufak işler, tek ziyaret'],
            'image' => 'plumbing.webp',
            'title' => ['en' => 'Plumbing', 'tr' => 'Su tesisatı'],
            'summary' => ['en' => 'Whatever drips, gurgles or does not drain.', 'tr' => 'Damlayan, guruldayan ya da gitmeyen ne varsa.'],
            'body' => [
                'en' => "- Taps, toilet cisterns, siphons and shower heads\n- Blocked drains, with a spiral and not with chemicals\n- Washing machine and dishwasher connections\n- Finding a leak before we open the wall\n\nBring the number from your water meter in the evening and the one from the morning. If it moved while everybody slept, something is leaking.",
                'tr' => "- Musluk, rezervuar, sifon ve duş başlığı\n- Tıkanıklık açma, kimyasalla değil spiralle\n- Çamaşır ve bulaşık makinesi bağlantısı\n- Duvarı açmadan önce kaçağı bulma\n\nSu sayacının akşamki ve sabahki değerini yazın. Herkes uyurken ilerlediyse bir yer kaçırıyordur.",
            ],
            'price' => ['en' => 'from 950 TL', 'tr' => '950 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'electrics', 'tr' => 'elektrik'],
            'category' => ['en' => 'Small jobs, one visit', 'tr' => 'Ufak işler, tek ziyaret'],
            'image' => 'socket.webp',
            'title' => ['en' => 'Electrics', 'tr' => 'Elektrik'],
            'summary' => ['en' => 'Sockets, switches, lamps and the fuse that keeps jumping.', 'tr' => 'Priz, anahtar, lamba ve ikide bir atan sigorta.'],
            'body' => [
                'en' => "Done by a licensed electrician, always with the power off and measured.\n\n- New sockets and switches\n- Hanging lamps, also the heavy ones\n- Residual current devices, fitted and tested\n- Finding out why the fuse trips\n\nA socket that is warm, brown or crackling cannot wait. Switch off its fuse and call us.",
                'tr' => "Yetki belgeli elektrikçi yapar; her zaman elektrik kesilip ölçülerek.\n\n- Yeni priz ve anahtar\n- Lamba ve avize asma, ağır olanlar da\n- Kaçak akım rölesi takma ve deneme\n- Sigortanın neden attığını bulma\n\nIsınan, kararan ya da çıtırdayan priz beklemez. Sigortasını indirin ve arayın.",
            ],
            'price' => ['en' => 'from 900 TL', 'tr' => '900 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'appliances', 'tr' => 'beyaz-esya-tamiri'],
            'category' => ['en' => 'Small jobs, one visit', 'tr' => 'Ufak işler, tek ziyaret'],
            'image' => 'washer.webp',
            'title' => ['en' => 'Appliances', 'tr' => 'Beyaz eşya tamiri'],
            'summary' => ['en' => 'Washing machines, dishwashers, ovens and fridges.', 'tr' => 'Çamaşır ve bulaşık makinesi, fırın, buzdolabı.'],
            'body' => [
                'en' => "Tell us the make and the model. It is written on a small plate, usually behind the door. Then we bring the right part on the first visit.\n\n- Pumps, seals, heaters, belts and thermostats\n- Twelve months of guarantee on parts we fit\n- If the repair costs more than half of a new one, we advise against it\n\nAn appliance that is still under guarantee belongs with the manufacturer. We tell you if you ask.",
                'tr' => "Marka ve modeli yazın. Çoğu zaman kapağın arkasındaki küçük etikette yazar. Böylece doğru parçayla ilk seferde geliriz.\n\n- Pompa, conta, rezistans, kayış ve termostat\n- Taktığımız parçaya on iki ay garanti\n- Tamir, yenisinin yarısını geçiyorsa önermeyiz\n\nGarantisi süren cihaz üreticinin servisine gitmeli. Sorarsanız söyleriz.",
            ],
            'price' => ['en' => 'from 850 TL', 'tr' => '850 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'mounting', 'tr' => 'montaj'],
            'category' => ['en' => 'Small jobs, one visit', 'tr' => 'Ufak işler, tek ziyaret'],
            'image' => 'shelf.webp',
            'title' => ['en' => 'Mounting', 'tr' => 'Montaj'],
            'summary' => ['en' => 'Shelves, curtains, mirrors, flat packs and the leftover screw.', 'tr' => 'Raf, perde, ayna, kutudan çıkan dolap ve artan vida.'],
            'body' => [
                'en' => "- Shelves, curtain rails, mirrors and pictures\n- Television on the wall, cables out of sight\n- Furniture from a box\n- Wall fixings so that a cupboard cannot tip over\n\nWe look for cables and pipes before we drill, and we vacuum afterwards.",
                'tr' => "- Raf, perde kornişi, ayna ve tablo\n- Televizyonu duvara asma, kabloları gizleme\n- Kutudan çıkan mobilya\n- Dolap devrilmesin diye duvara sabitleme\n\nDelmeden önce kablo ve boru ararız, sonra da süpürürüz.",
            ],
            'price' => ['en' => 'from 700 TL', 'tr' => '700 TL\'den'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'painting', 'tr' => 'boya-badana'],
            'category' => ['en' => 'Bigger jobs, after a look', 'tr' => 'Büyük işler, önce bakarız'],
            'image' => 'painting.webp',
            'title' => ['en' => 'Painting', 'tr' => 'Boya badana'],
            'summary' => ['en' => 'A room in two days, with straight edges.', 'tr' => 'Bir oda iki günde, kenarları düzgün.'],
            'body' => [
                'en' => "1. Furniture to the middle, everything covered\n2. Holes and cracks filled, sanded, primed\n3. Two coats, with the window open\n4. Tape off, furniture back, brushes gone\n\nFirst we come for half an hour, look at the walls and measure. That visit costs nothing if you give us the job.\n\nA damp stain comes back through every paint. We look for the reason first.",
                'tr' => "1. Eşya ortaya alınır, her yer örtülür\n2. Delik ve çatlak dolar, zımpara, astar\n3. İki kat boya, pencere açık\n4. Bant sökülür, eşya yerine döner, fırçalar gider\n\nÖnce yarım saatliğine gelir, duvarlara bakar, ölçeriz. İşi bize verirseniz bu ziyaret ücretsizdir.\n\nRutubet lekesi her boyanın altından geri gelir. Önce nedenini ararız.",
            ],
            'price' => ['en' => 'from 120 TL a m²', 'tr' => 'm² 120 TL\'den'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'tiles', 'tr' => 'fayans'],
            'category' => ['en' => 'Bigger jobs, after a look', 'tr' => 'Büyük işler, önce bakarız'],
            'image' => 'tiles.webp',
            'title' => ['en' => 'Tiles', 'tr' => 'Fayans ve seramik'],
            'summary' => ['en' => 'One cracked tile or the whole bathroom.', 'tr' => 'Çatlak bir fayans ya da banyonun tamamı.'],
            'body' => [
                'en' => "- Single tiles replaced. Keep the spare ones from the last builder, they are worth gold\n- New joints and new silicone\n- Whole bathrooms and kitchens, sealed underneath\n\nThe adhesive needs a day and the joints another one. A bathroom is out of use for about five days. We plan that with you, and with the neighbour who has a shower.",
                'tr' => "- Tek fayans değişimi. Eski ustadan kalan yedekleri atmayın, altın değerindedir\n- Yeni derz, yeni silikon\n- Komple banyo ve mutfak, altı su yalıtımlı\n\nYapıştırıcı bir gün, derz bir gün daha ister. Banyo yaklaşık beş gün kullanılamaz. Bunu sizinle planlarız, duşu olan komşuyla da.",
            ],
            'price' => ['en' => 'from 380 TL a m²', 'tr' => 'm² 380 TL\'den'],
            'duration' => 30,
        ],
    ],

    'team' => [
        [
            'name' => 'Nuri Dübel',
            'slug' => ['en' => 'nuri-dubel', 'tr' => 'nuri-dubel'],
            'photo' => 'dubel.webp',
            'title' => ['en' => 'Plumbing, tiles and paint', 'tr' => 'Tesisat, fayans ve boya'],
            'bio' => [
                'en' => 'Knocks on a wall and knows what is behind it. Repaired his first tap at eleven, his mother still uses it.',
                'tr' => 'Duvara vurur, arkasında ne var bilir. İlk musluğunu on bir yaşında onardı, annesi hâlâ kullanıyor.',
            ],
            'credentials' => ['en' => "Master certificate in plumbing\n33 years in the trade", 'tr' => "Sıhhi tesisat ustalık belgesi\n33 yıldır bu işte"],
        ],
        [
            'name' => 'Derya Vida',
            'slug' => ['en' => 'derya-vida', 'tr' => 'derya-vida'],
            'photo' => 'vida.webp',
            'title' => ['en' => 'Electrics, appliances and mounting', 'tr' => 'Elektrik, beyaz eşya ve montaj'],
            'bio' => [
                'en' => 'Measures twice, even when the lamp is already hanging. Collects the screws that are left over from flat packs.',
                'tr' => 'Lamba asılmış olsa bile iki kere ölçer. Kutudan çıkan mobilyalardan artan vidaları biriktirir.',
            ],
            'credentials' => ['en' => "Licensed electrician\nTraining in appliance repair", 'tr' => "Yetki belgeli elektrikçi\nBeyaz eşya tamir eğitimi"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'What does a visit cost if you cannot repair it?', 'tr' => 'Onaramazsanız ziyaret ne tutar?'],
            'answer' => ['en' => 'The way to you and the first half hour. You then know what is wrong, and that is worth something too.', 'tr' => 'Yol ve ilk yarım saat. Sorunun ne olduğunu öğrenmiş olursunuz, o da bir şeydir.'],
        ],
        [
            'question' => ['en' => 'Will you do several small things in one visit?', 'tr' => 'Bir gelişte birkaç ufak iş yapar mısınız?'],
            'answer' => ['en' => 'Gladly. Write a list and choose "Several small things" when you book.', 'tr' => 'Seve seve. Bir liste yapın, saat alırken "Birkaç ufak iş"i seçin.'],
        ],
        [
            'question' => ['en' => 'Do I buy the material?', 'tr' => 'Malzemeyi ben mi alıyorum?'],
            'answer' => ['en' => 'As you like. If we bring it, you pay what is on the receipt.', 'tr' => 'Nasıl isterseniz. Biz getirirsek fişte yazanı ödersiniz.'],
        ],
        [
            'question' => ['en' => 'Is there a guarantee?', 'tr' => 'Garanti var mı?'],
            'answer' => ['en' => 'Twelve months on our work. If it drips again, we come again.', 'tr' => 'İşçiliğimize on iki ay. Yine damlarsa yine geliriz.'],
        ],
        [
            'question' => ['en' => 'Do you work on gas?', 'tr' => 'Doğal gaz işi yapıyor musunuz?'],
            'answer' => ['en' => 'No. If you smell gas, open the windows, touch no switch, go outside and call the gas emergency line: 187 in Türkiye.', 'tr' => 'Hayır. Gaz kokusu alırsanız pencereleri açın, hiçbir düğmeye dokunmayın, dışarı çıkın ve 187\'yi arayın.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'find-your-main-water-valve', 'tr' => 'ana-su-vanasini-bulun'],
            'image' => 'valve.webp',
            'title' => ['en' => 'Find your main water valve today', 'tr' => 'Ana su vananızı bugün bulun'],
            'summary' => ['en' => 'Five minutes on a dry day save a ceiling on a wet one.', 'tr' => 'Kuru bir günde beş dakika, ıslak bir günde tavanı kurtarır.'],
            'body' => [
                'en' => "When a pipe bursts, nobody has time to look for the valve. Look now.\n\n## Where it usually is\n\n- Behind a small door in the bathroom, kitchen or hallway\n- Next to the water meter, often in the stairwell or the cellar\n- In a house, where the pipe comes in from the street\n\n## How to close it\n\n- **A lever:** a quarter turn. Across the pipe means closed.\n- **A round handle:** clockwise until it stops. Then do not force it.\n\nOpen a tap. If the water stops after a few seconds, you have the right one.\n\n## Then\n\nHang a label on it and show everybody at home. Close and open it once a year, otherwise it sticks on the day you need it. If it is stuck already, do not use a pipe as a lever. Have it replaced.",
                'tr' => "Boru patlayınca kimsenin vana arayacak vakti olmaz. Şimdi arayın.\n\n## Çoğu zaman nerededir\n\n- Banyo, mutfak ya da koridorda küçük bir kapağın arkasında\n- Su sayacının yanında, merdiven boşluğunda ya da bodrumda\n- Müstakil evde borunun sokaktan girdiği yerde\n\n## Nasıl kapatılır\n\n- **Kollu vana:** çeyrek tur. Kol boruya dik duruyorsa kapalıdır.\n- **Yuvarlak vana:** saat yönünde, durana kadar. Sonra zorlamayın.\n\nBir musluk açın. Birkaç saniye sonra su kesiliyorsa doğru vanadır.\n\n## Sonra\n\nÜstüne bir etiket asın, evdeki herkese gösterin. Yılda bir kapatıp açın, yoksa lazım olduğu gün sıkışır. Şimdiden sıkıştıysa boruyla zorlamayın, değiştirtin.",
            ],
            'published_at' => '2026-10-20 09:00',
        ],
        [
            'slug' => ['en' => 'which-wall-plug', 'tr' => 'hangi-dubel'],
            'image' => 'plugs.webp',
            'title' => ['en' => 'Which plug for which wall', 'tr' => 'Hangi duvara hangi dübel'],
            'summary' => ['en' => 'Knock first. The wall tells you.', 'tr' => 'Önce vurun. Duvar söyler.'],
            'body' => [
                'en' => "## Knock\n\n- **A dull thud:** concrete or solid brick. An ordinary plastic plug holds well. Concrete needs a hammer drill.\n- **A lighter sound, red dust:** hollow brick. Take a long plug that spreads or knots itself, and drill without hammering.\n- **Like a box:** plasterboard. Use a hollow wall anchor, or screw into the frame behind it.\n\n## Match the numbers\n\nPlug 8, drill bit 8. The screw is about two millimetres thinner than the plug and goes a little further than its end. Mark the depth on the bit with tape.\n\n## Before you drill\n\nCables usually run straight up, down or sideways from sockets and switches, pipes from taps. Stay away from those lines, use a detector, and switch off the fuse if in doubt.\n\n## And then\n\nTurn the screw until it is hand tight. Then half a turn. If it keeps turning, the hole is too big and no strength in the world will help.",
                'tr' => "## Vurun\n\n- **Tok ses:** beton ya da dolu tuğla. Sıradan plastik dübel iyi tutar. Beton darbeli matkap ister.\n- **Daha tiz ses, kırmızı toz:** delikli tuğla. Açılan ya da düğümlenen uzun dübel alın, darbesiz delin.\n- **Kutu gibi:** alçıpan. Alçıpan dübeli kullanın ya da arkadaki profile vidalayın.\n\n## Sayılar tutsun\n\nDübel 8 ise matkap ucu 8. Vida dübelden yaklaşık iki milimetre incedir ve ucundan biraz dışarı çıkar. Derinliği matkap ucuna bantla işaretleyin.\n\n## Delmeden önce\n\nKablolar çoğu zaman priz ve anahtarlardan, borular musluklardan dümdüz yukarı, aşağı ya da yana gider. O hatlardan uzak durun, dedektör kullanın, emin değilseniz sigortayı indirin.\n\n## Ve sonra\n\nVidayı elle sıkana kadar çevirin. Sonra yarım tur. Boşa dönüyorsa delik büyüktür, dünyanın gücü yetmez.",
            ],
            'published_at' => '2026-11-24 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book a visit, ask for a price or send a message we store your name, phone number, email address if you give one, the address of the job and what you wrote.\n\n## Why\n\nOnly to come to you, to work out your price and to answer you. We do not sell your details or use them for advertising.\n\n## How long\n\nVisits, requests and messages on this website are deleted automatically after the retention period set by the company.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nUsta çağırdığınızda, fiyat istediğinizde ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, işin adresini ve yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız size gelmek, fiyatınızı çıkarmak ve size dönmek için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki ziyaretler, talepler ve mesajlar, işletmenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
