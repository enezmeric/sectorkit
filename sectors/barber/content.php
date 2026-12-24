<?php

/*
| Demo content. Every person, address, number and price here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
*/

return [

    'settings' => [
        'name' => ['en' => 'Three Chairs', 'tr' => 'Üç Koltuk'],
        'tagline' => ['en' => 'Barbershop in Kadıköy, Istanbul', 'tr' => 'Kadıköy, İstanbul\'da berber'],
        'intro' => [
            'en' => 'Haircuts, beards and hot towel shaves. Book a time with your barber, or walk in and take the chair that is free.',
            'tr' => 'Saç, sakal ve sıcak havlulu tıraş. Berberinizden saat alın ya da uğrayın, boş koltuk sizin olsun.',
        ],
        'meta_description' => [
            'en' => 'Barbershop in Kadıköy, Istanbul. Haircuts, beard trims, hot towel shaves and kids\' haircuts, with a clear price list. Book your barber online.',
            'tr' => 'Kadıköy, İstanbul\'da berber. Saç kesimi, sakal düzeltme, sıcak havlulu tıraş ve çocuk tıraşı, açık fiyat listesiyle. Berberinizden internetten randevu alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 3, Kadıköy, İstanbul', 'tr' => 'Örnek Mah. Deneme Sok. No: 3, Kadıköy, İstanbul'],
        'directions' => [
            'en' => 'Street level, look for the striped pole. The ferry is a ten-minute walk away.',
            'tr' => 'Sokakla aynı seviyede, çizgili direği arayın. Vapur iskelesi yürüyerek on dakika.',
        ],
        'about' => [
            'en' => 'Green tiles, a checkered floor and three old chairs that have been repaired more than once. We take one customer per chair at a time, so nobody waits with half a haircut.',
            'tr' => 'Yeşil fayanslar, damalı zemin ve birkaç kez elden geçmiş üç eski koltuk. Her koltuk aynı anda tek müşteriye bakar, kimse yarım tıraşla beklemez.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'shop.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Write on WhatsApp', 'tr' => 'WhatsApp\'tan yazın'],
        'whatsapp_text' => ['en' => 'Hello, is there a free chair today?', 'tr' => 'Merhaba, bugün boş koltuk var mı?'],
        'email' => 'hello@example.com',
        'locality' => 'Kadıköy',
        'region' => 'İstanbul',
        'country' => 'TR',
        'coordinates' => '40.9900, 29.0250',
        'notification_email' => null,
        'slot_minutes' => 30,
        'booking_days' => 21,
        'booking_notice' => 60,
        'retention_months' => 6,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '20:00'],
        2 => ['opens_at' => '09:00', 'closes_at' => '20:00'],
        3 => ['opens_at' => '09:00', 'closes_at' => '20:00'],
        4 => ['opens_at' => '09:00', 'closes_at' => '20:00'],
        5 => ['opens_at' => '09:00', 'closes_at' => '21:00'],
        6 => ['opens_at' => '09:00', 'closes_at' => '21:00'],
        7 => [],
    ],

    // Online booking keeps "duration" minutes free, so a long visit cannot run into the next one.
    'services' => [
        [
            'slug' => ['en' => 'haircut', 'tr' => 'sac-kesimi'],
            'image' => 'haircut.webp',
            'title' => ['en' => 'Haircut', 'tr' => 'Saç kesimi'],
            'summary' => ['en' => 'Scissors or clippers, washed and dried before you go.', 'tr' => 'Makas ya da makine, yıkama ve fön dahil.'],
            'body' => [
                'en' => "We talk about the length first, then we cut. A photo on your phone helps more than a number on the clippers.\n\n## Included\n\n- A short talk about what you want and how much time you spend on your hair\n- Cut with scissors, clippers or both\n- Neck and edges cleaned up\n- Wash and blow-dry",
                'tr' => "Önce uzunluğu konuşuruz, sonra keseriz. Telefonunuzdaki bir fotoğraf, makine numarasından daha çok işe yarar.\n\n## Neler dahil\n\n- Ne istediğinize ve saçınıza ne kadar vakit ayırdığınıza dair kısa bir sohbet\n- Makas, makine ya da ikisiyle kesim\n- Ense ve kenar temizliği\n- Yıkama ve fön",
            ],
            'price' => ['en' => '₺600', 'tr' => '600 TL'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'haircut-and-beard', 'tr' => 'sac-ve-sakal'],
            'image' => 'haircut-and-beard.webp',
            'title' => ['en' => 'Haircut and beard', 'tr' => 'Saç ve sakal'],
            'summary' => ['en' => 'Both in one visit, matched to each other.', 'tr' => 'İkisi bir arada, birbirine uyacak şekilde.'],
            'body' => [
                'en' => "Hair and beard meet at the sideburns, so it makes sense to do them together.\n\n- Haircut with wash and blow-dry\n- Beard trimmed to length, cheeks and neck shaved clean\n- Warm towel at the end\n\nPlan for a full hour. Online booking keeps the chair free for that long.",
                'tr' => "Saç ile sakal favoride buluşur, bu yüzden birlikte yapmak daha doğru olur.\n\n- Yıkama ve fön dahil saç kesimi\n- Sakalın boyu alınır, yanaklar ve boyun temizlenir\n- Sonunda sıcak havlu\n\nTam bir saat ayırın. İnternetten randevu aldığınızda koltuk bu süre boyunca sizin.",
            ],
            'price' => ['en' => '₺850', 'tr' => '850 TL'],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'beard-trim', 'tr' => 'sakal-duzeltme'],
            'image' => 'beard-trim.webp',
            'title' => ['en' => 'Beard trim', 'tr' => 'Sakal düzeltme'],
            'summary' => ['en' => 'Shape, length and clean lines on cheek and neck.', 'tr' => 'Şekil, boy, yanakta ve boyunda temiz çizgi.'],
            'body' => [
                'en' => "Growing a beard? Come after three or four weeks, before the first trim at home goes wrong. We find the neckline together, and you can follow it yourself afterwards.\n\nIncludes a warm towel and a little beard oil. Tell us if your skin does not like perfume.",
                'tr' => "Sakal mı uzatıyorsunuz? Evdeki ilk düzeltme ters gitmeden, üç dört hafta sonra gelin. Boyun çizgisini birlikte buluruz, sonra onu kendiniz takip edersiniz.\n\nSıcak havlu ve biraz sakal yağı dahil. Cildiniz parfüm sevmiyorsa söyleyin.",
            ],
            'price' => ['en' => '₺350', 'tr' => '350 TL'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'hot-towel-shave', 'tr' => 'sicak-havlulu-tiras'],
            'image' => 'hot-towel-shave.webp',
            'title' => ['en' => 'Hot towel shave', 'tr' => 'Sıcak havlulu tıraş'],
            'summary' => ['en' => 'Brush, foam and a new blade for every customer.', 'tr' => 'Fırça, köpük ve her müşteriye yeni jilet.'],
            'body' => [
                'en' => "The classic. Lean back, there is nothing for you to do.\n\n1. Hot towel, to soften the beard\n2. Foam, worked in with the brush\n3. Two passes with the razor, with a new blade that we open in front of you\n4. Cold towel and balm\n\nPlease wait a few days if your skin is sunburnt or irritated.",
                'tr' => "Klasik olan. Arkanıza yaslanın, size düşen bir şey yok.\n\n1. Sakalı yumuşatmak için sıcak havlu\n2. Fırçayla yedirilen köpük\n3. Gözünüzün önünde açtığımız yeni jiletle iki geçiş\n4. Soğuk havlu ve balsam\n\nCildiniz güneşten yanmışsa ya da tahriş olmuşsa birkaç gün bekleyin.",
            ],
            'price' => ['en' => '₺450', 'tr' => '450 TL'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'kids-haircut', 'tr' => 'cocuk-tirasi'],
            'image' => 'kids-haircut.webp',
            'title' => ['en' => 'Kids\' haircut', 'tr' => 'Çocuk tıraşı'],
            'summary' => ['en' => 'Up to twelve years. Bring a favourite toy.', 'tr' => 'On iki yaşına kadar. Sevdiği oyuncağı getirsin.'],
            'body' => [
                'en' => "A board across the armrests, a small cape and a barber who is not in a hurry.\n\nFirst haircut? Weekday mornings are the quietest. Children who do not like the sound of the clippers get a scissor cut.",
                'tr' => "Kolçakların üstüne bir tahta, küçük bir önlük ve acelesi olmayan bir berber.\n\nİlk tıraş mı? En sakin zaman hafta içi sabahları. Makine sesini sevmeyen çocukların saçını makasla keseriz.",
            ],
            'price' => ['en' => '₺450', 'tr' => '450 TL'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'wash-and-style', 'tr' => 'yikama-ve-fon'],
            'image' => 'wash-and-style.webp',
            'title' => ['en' => 'Wash and style', 'tr' => 'Yıkama ve fön'],
            'summary' => ['en' => 'For the evening, without a cut.', 'tr' => 'Akşama hazırlık, kesim yok.'],
            'body' => [
                'en' => 'Wash, blow-dry and styling with whatever suits your hair. We show you how to do it again at home with half the product.',
                'tr' => 'Yıkama, fön ve saçınıza uyan ürünle şekil verme. Aynısını evde yarısı kadar ürünle nasıl yapacağınızı da gösteririz.',
            ],
            'price' => ['en' => '₺250', 'tr' => '250 TL'],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'groom', 'tr' => 'damat-tirasi'],
            'image' => 'groom.webp',
            'title' => ['en' => 'Groom', 'tr' => 'Damat tıraşı'],
            'summary' => ['en' => 'Haircut, shave and styling on the big day. Friends welcome.', 'tr' => 'Büyük günde saç, tıraş ve şekil. Arkadaşlar da gelsin.'],
            'body' => [
                'en' => "We block the chair for two hours, because friends come along and everybody takes photos.\n\n- Haircut and hot towel shave\n- Skin care and styling that lasts until the last dance\n- A short visit two weeks before to try things out, at no extra charge\n\nBook early for summer weekends.",
                'tr' => "Koltuğu iki saat size ayırırız, çünkü arkadaşlar da gelir ve herkes fotoğraf çeker.\n\n- Saç kesimi ve sıcak havlulu tıraş\n- Cilt bakımı ve son dansa kadar dayanan şekil\n- İki hafta önce, ek ücret almadan kısa bir deneme\n\nYaz hafta sonları için erken randevu alın.",
            ],
            'price' => ['en' => '₺2,500', 'tr' => '2.500 TL'],
            'duration' => 120,
        ],
    ],

    'team' => [
        [
            'name' => 'Rıza Kanat',
            'slug' => ['en' => 'riza-kanat', 'tr' => 'riza-kanat'],
            'photo' => 'riza-kanat.webp',
            'title' => ['en' => 'Master barber', 'tr' => 'Usta berber'],
            'bio' => [
                'en' => 'Rıza Kanat has the first chair and the steadiest razor in the shop. Scissor cuts, classic partings and hot towel shaves. Talks about football only if you start.',
                'tr' => 'İlk koltuk ve dükkânın en sakin usturası Rıza Kanat\'ta. Makas kesimi, klasik ayrımlar ve sıcak havlulu tıraş. Futbolu siz açmazsanız o da açmaz.',
            ],
            'credentials' => [
                'en' => "Master barber certificate (demo entry)\nScissor cuts and hot towel shaves",
                'tr' => "Ustalık belgesi (örnek kayıt)\nMakas kesimi ve sıcak havlulu tıraş",
            ],
            'room' => '1',
        ],
        [
            'name' => 'Emre Solmaz',
            'slug' => ['en' => 'emre-solmaz', 'tr' => 'emre-solmaz'],
            'photo' => 'emre-solmaz.webp',
            'title' => ['en' => 'Barber, fades', 'tr' => 'Berber, fade kesim'],
            'bio' => [
                'en' => 'Emre Solmaz does skin fades and short cuts, and takes the time to blend them properly. Bring a photo, he will tell you honestly whether it suits your hair.',
                'tr' => 'Emre Solmaz fade ve kısa kesimlerin ustası, geçişlere gereken zamanı ayırır. Fotoğraf getirin, saçınıza uyup uymayacağını dürüstçe söyler.',
            ],
            'credentials' => [
                'en' => "Journeyman certificate (demo entry)\nFades, short cuts and kids' haircuts",
                'tr' => "Kalfalık belgesi (örnek kayıt)\nFade, kısa kesim ve çocuk tıraşı",
            ],
            'room' => '2',
        ],
        [
            'name' => 'Selin Aras',
            'slug' => ['en' => 'selin-aras', 'tr' => 'selin-aras'],
            'photo' => 'selin-aras.webp',
            'title' => ['en' => 'Barber, beards and curls', 'tr' => 'Berber, sakal ve kıvırcık saç'],
            'bio' => [
                'en' => 'Selin Aras shapes beards and cuts curly and longer hair the way it falls, not the way it looks when it is wet.',
                'tr' => 'Selin Aras sakala şekil verir; kıvırcık ve uzun saçı ıslakken göründüğü gibi değil, kuruyunca duracağı gibi keser.',
            ],
            'credentials' => [
                'en' => "Master barber certificate (demo entry)\nBeards, curls and longer hair",
                'tr' => "Ustalık belgesi (örnek kayıt)\nSakal, kıvırcık ve uzun saç",
            ],
            'room' => '3',
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Do I need an appointment?', 'tr' => 'Randevu şart mı?'],
            'answer' => [
                'en' => 'No. If a chair is free, sit down. On Fridays and Saturdays you wait less with an appointment.',
                'tr' => 'Hayır. Koltuk boşsa buyurun oturun. Cuma ve cumartesi günleri randevuyla daha az beklersiniz.',
            ],
        ],
        [
            'question' => ['en' => 'How do I pay?', 'tr' => 'Nasıl öderim?'],
            'answer' => [
                'en' => 'In the shop, by cash or card, after the haircut. Nothing is charged online.',
                'tr' => 'Tıraştan sonra dükkânda, nakit ya da kartla. İnternetten ödeme alınmaz.',
            ],
        ],
        [
            'question' => ['en' => 'What if I am late?', 'tr' => 'Geç kalırsam ne olur?'],
            'answer' => [
                'en' => 'Give us a call. We hold the chair for ten minutes, then the next person may sit down.',
                'tr' => 'Bizi arayın. Koltuğu on dakika tutarız, sonra sıradaki oturabilir.',
            ],
        ],
        [
            'question' => ['en' => 'Are the tools clean?', 'tr' => 'Aletler temiz mi?'],
            'answer' => [
                'en' => 'Every customer gets a new blade, a fresh towel and a clean cape. Combs, scissors and clippers are disinfected after each haircut.',
                'tr' => 'Her müşteriye yeni jilet, temiz havlu ve temiz önlük. Tarak, makas ve makineler her tıraştan sonra dezenfekte edilir.',
            ],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'what-to-tell-your-barber', 'tr' => 'berbere-ne-soylemeli'],
            'image' => 'before-the-cut.webp',
            'title' => ['en' => 'What to tell your barber', 'tr' => 'Berbere ne söylemeli?'],
            'summary' => ['en' => '"Just a trim" means something different to everybody.', 'tr' => '"Az alın" herkes için başka bir şey demek.'],
            'body' => [
                'en' => "Good haircuts start with a good minute of talking. These four things help.\n\n## Say how much should come off\n\nShow it with your fingers. One centimetre is one centimetre, \"a little\" is not.\n\n## Bring a photo\n\nBest of all one of yourself, from a day when you liked your hair. With photos of other people, look for hair that is like yours.\n\n## Tell the truth about your mornings\n\nIf you have two minutes and a towel, say so. There is a haircut for that.\n\n## Speak up in the middle\n\nTaking more off is easy. If something looks wrong in the mirror, say it right away. We would rather hear it now than read it later.",
                'tr' => "İyi tıraş, bir dakikalık iyi bir konuşmayla başlar. Şu dört şey işe yarar.\n\n## Ne kadar kısalacağını söyleyin\n\nParmağınızla gösterin. Bir santim bir santimdir, \"az\" ise herkese göre değişir.\n\n## Fotoğraf getirin\n\nEn iyisi, saçınızı beğendiğiniz bir günden kendi fotoğrafınız. Başkasının fotoğrafıysa saçı sizinkine benzesin.\n\n## Sabahlarınızı olduğu gibi anlatın\n\nİki dakikanız ve bir havlunuz varsa öyle söyleyin. Ona göre de bir kesim var.\n\n## Yarı yolda konuşun\n\nBiraz daha kısaltmak kolay. Aynada gözünüze takılan bir şey varsa hemen söyleyin. Sonradan okumaktansa o an duymayı tercih ederiz.",
            ],
            'published_at' => '2026-11-25 09:00',
        ],
        [
            'slug' => ['en' => 'looking-after-a-beard', 'tr' => 'sakal-bakimi'],
            'image' => 'beard-care.webp',
            'title' => ['en' => 'Looking after a beard', 'tr' => 'Sakal bakımı'],
            'summary' => ['en' => 'Wash, dry, comb, and leave the neckline to somebody who can see it.', 'tr' => 'Yıka, kurula, tara; boyun çizgisini de onu görebilen birine bırak.'],
            'body' => [
                'en' => "A beard needs less than the shelf in the shop suggests.\n\n## Every day\n\n- Rinse with lukewarm water and pat dry, do not rub\n- Comb downwards, first with your fingers, then with a wide comb\n- Two or three drops of oil, worked down to the skin\n\n## Two or three times a week\n\nWash it with a mild shampoo. Too often makes the skin underneath dry and itchy.\n\n## The first weeks\n\nItching is normal while the hair is short. It usually settles after a few weeks.\n\n## The neckline\n\nMost home trims go too high. The line runs about two fingers above the Adam's apple, not along the jaw. If in doubt, leave it and drop by.\n\nTry a new oil on the inside of your arm first and wait a day.",
                'tr' => "Sakal, raftaki ürünlerin düşündürdüğünden azını ister.\n\n## Her gün\n\n- Ilık suyla durulayın, ovmadan havluyla kurulayın\n- Aşağı doğru tarayın; önce parmakla, sonra seyrek dişli tarakla\n- İki üç damla yağı cilde kadar yedirin\n\n## Haftada iki üç kez\n\nYumuşak bir şampuanla yıkayın. Fazlası alttaki cildi kurutur ve kaşındırır.\n\n## İlk haftalar\n\nKıllar kısayken kaşınması normaldir. Genellikle birkaç haftada geçer.\n\n## Boyun çizgisi\n\nEvde yapılan düzeltmelerin çoğu fazla yukarı çıkar. Çizgi çene boyunca değil, âdemelmasının yaklaşık iki parmak üstünden geçer. Emin değilseniz dokunmayın, bize uğrayın.\n\nYeni bir yağı önce kolunuzun iç kısmında deneyip bir gün bekleyin.",
            ],
            'published_at' => '2026-10-14 09:00',
        ],
        [
            'slug' => ['en' => 'a-shave-without-the-burn', 'tr' => 'yanmayan-tiras'],
            'image' => 'after-shave.webp',
            'title' => ['en' => 'A shave without the burn', 'tr' => 'Yanmayan tıraş'],
            'summary' => ['en' => 'Warm water before, light pressure during, patience after.', 'tr' => 'Öncesinde ılık su, sırasında hafif el, sonrasında sabır.'],
            'body' => [
                'en' => "Redness after shaving mostly comes from a dull blade and too much pressure.\n\n## Before\n\nShave after the shower, or hold a warm wet towel to your face for two minutes.\n\n## During\n\n- Use foam or gel and give it a minute\n- Shave with the grain, in short strokes\n- Let the blade do the work and rinse it often\n- Change it as soon as it starts to pull\n\n## After\n\nRinse with cold water, pat dry and use a balm without alcohol.\n\n## Bumps that keep coming back\n\nCurly beard hair can grow back into the skin. Give your face a few days off, and use a trimmer instead of a blade. If spots are painful, hot or full of pus, show them to a doctor.",
                'tr' => "Tıraş sonrası kızarıklık çoğunlukla körelmiş jiletten ve fazla bastırmaktan olur.\n\n## Önce\n\nDuştan sonra tıraş olun ya da yüzünüze iki dakika ılık, ıslak bir havlu tutun.\n\n## Tıraş sırasında\n\n- Köpük ya da jel kullanın, bir dakika bekletin\n- Kılın çıktığı yönde, kısa hareketlerle gidin\n- Bastırmayın, jileti sık sık durulayın\n- Çekmeye başladığı an değiştirin\n\n## Sonra\n\nSoğuk suyla durulayın, havluyla hafifçe kurulayın, alkolsüz balsam sürün.\n\n## Geçmeyen kabarcıklar\n\nKıvırcık sakal kılı cildin içine doğru büyüyebilir. Yüzünüze birkaç gün ara verin, jilet yerine makine kullanın. Ağrılı, sıcak ya da iltihaplı sivilceleri hekime gösterin.",
            ],
            'published_at' => '2026-09-09 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book a chair or send a message we store your name, phone number, email address if you give one, the time and service you chose and what you wrote.\n\n## Why\n\nOnly to answer you and to keep your chair free. We do not sell your details or use them for advertising.\n\n## How long\n\nBookings and messages are deleted automatically after the retention period set by the shop.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nRandevu aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz saati ve hizmeti, bir de yazdıklarınızı saklarız.\n\n## Neden\n\nYalnız size dönmek ve koltuğunuzu ayırmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nRandevular ve mesajlar, dükkânın belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
