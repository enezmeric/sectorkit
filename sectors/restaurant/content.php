<?php

/*
| Demo content. Every person, address, number and price here is made up.
| The pictures in media/ were made with an image generator.
*/

$cold = ['en' => 'Cold meze', 'tr' => 'Soğuk mezeler'];
$warm = ['en' => 'Warm plates', 'tr' => 'Ara sıcaklar'];
$main = ['en' => 'Mains', 'tr' => 'Ana yemekler'];
$sweet = ['en' => 'Something sweet', 'tr' => 'Tatlılar'];
$drinks = ['en' => 'To drink', 'tr' => 'İçecekler'];

return [

    'settings' => [
        'name' => ['en' => 'Seven Tables', 'tr' => 'Yedi Masa'],
        'tagline' => ['en' => 'Aegean kitchen in Ayvalık', 'tr' => 'Ayvalık\'ta Ege mutfağı'],
        'intro' => [
            'en' => 'A small Aegean kitchen with seven tables. This is the room, seen from the ceiling lamp. Pick yours.',
            'tr' => 'Yedi masalık küçük bir Ege mutfağı. Salon, tavandaki lambadan böyle görünüyor. Masanızı seçin.',
        ],
        'meta_description' => [
            'en' => 'Small Aegean restaurant in Ayvalık with seven tables. Meze, fish and lamb, menu with prices. Choose your table and reserve online.',
            'tr' => 'Ayvalık\'ta yedi masalık Ege lokantası. Mezeler, balık ve kuzu, fiyatlı menü. Masanızı seçin, internetten ayırtın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 7, Ayvalık, Balıkesir', 'tr' => 'Örnek Mah. Deneme Sok. No: 7, Ayvalık, Balıkesir'],
        'directions' => [
            'en' => 'Two streets up from the harbour. Cars cannot enter the street, the nearest car park is a five-minute walk.',
            'tr' => 'Limandan iki sokak yukarıda. Sokağa araba girmez, en yakın otopark yürüyerek beş dakika.',
        ],
        'about' => [
            'en' => 'The house was a soap workshop. We painted the floor, put in a kitchen without a door and stopped at seven tables, because that is how many we can cook for properly.',
            'tr' => 'Burası eskiden sabunhaneydi. Yerleri boyadık, kapısı olmayan bir mutfak kurduk ve yedi masada durduk, çünkü hakkıyla ancak bu kadarına pişirebiliyoruz.',
        ],
        'cover_image' => 'feast.webp',
        'place_image' => 'room.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Ask on WhatsApp', 'tr' => 'WhatsApp\'tan sorun'],
        'whatsapp_text' => ['en' => 'Hello, I have a question about a table.', 'tr' => 'Merhaba, masa için bir şey sormak istiyorum.'],
        'email' => 'hello@example.com',
        'locality' => 'Ayvalık',
        'region' => 'Balıkesir',
        'country' => 'TR',
        'coordinates' => '39.3190, 26.6930',
        'notification_email' => null,
        'slot_minutes' => 30,
        'visit_minutes' => 120,
        'booking_days' => 28,
        'booking_notice' => 60,
        'retention_months' => 3,
        // The room plan at the top already shows the tables.
        'home_sections' => ['team' => ['on' => false, 'position' => 3]],
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => [],
        2 => ['opens_at' => '12:00', 'closes_at' => '23:00', 'break_starts_at' => '16:00', 'break_ends_at' => '18:00'],
        3 => ['opens_at' => '12:00', 'closes_at' => '23:00', 'break_starts_at' => '16:00', 'break_ends_at' => '18:00'],
        4 => ['opens_at' => '12:00', 'closes_at' => '23:00', 'break_starts_at' => '16:00', 'break_ends_at' => '18:00'],
        5 => ['opens_at' => '12:00', 'closes_at' => '23:30', 'break_starts_at' => '16:00', 'break_ends_at' => '18:00'],
        6 => ['opens_at' => '12:00', 'closes_at' => '23:30'],
        7 => ['opens_at' => '12:00', 'closes_at' => '22:00'],
    ],

    // The menu. "category" is the part of the menu a dish belongs to.
    'services' => [
        [
            'slug' => ['en' => 'fava', 'tr' => 'fava'],
            'category' => $cold,
            'image' => 'fava.webp',
            'title' => ['en' => 'Fava', 'tr' => 'Fava'],
            'summary' => ['en' => 'Broad bean purée, set overnight, with dill and olive oil.', 'tr' => 'Bir gece dinlenmiş kuru bakla ezmesi, dereotu ve zeytinyağıyla.'],
            'body' => [
                'en' => "Dried broad beans, an onion and a lot of patience. We cook it in the evening and let it set until the next day.\n\nEat it with bread, not with a fork.\n\n**Vegan.** Contains no nuts or milk.",
                'tr' => "Kuru bakla, bir soğan ve bolca sabır. Akşamdan pişirir, ertesi güne kadar dinlendiririz.\n\nÇatalla değil, ekmekle yenir.\n\n**Vegan.** Süt ve kuruyemiş içermez.",
            ],
            'price' => ['en' => '₺220', 'tr' => '220 TL'],
        ],
        [
            'slug' => ['en' => 'wild-greens', 'tr' => 'ege-otlari'],
            'category' => $cold,
            'image' => 'wild-greens.webp',
            'title' => ['en' => 'Wild greens with yoghurt', 'tr' => 'Yoğurtlu Ege otları'],
            'summary' => ['en' => 'Whatever the market women picked that morning.', 'tr' => 'O sabah pazardaki kadınlar ne topladıysa.'],
            'body' => [
                'en' => "Chard, nettle, mallow or chicory, depending on the week. Blanched, turned once in olive oil, with garlic yoghurt and pepper butter on top.\n\n**Vegetarian.** Contains milk.",
                'tr' => "Haftasına göre pazı, ısırgan, ebegümeci ya da hindiba. Haşlanır, zeytinyağında bir kez çevrilir, üzerine sarımsaklı yoğurt ve biberli tereyağı gelir.\n\n**Vejetaryen.** Süt içerir.",
            ],
            'price' => ['en' => '₺240', 'tr' => '240 TL'],
        ],
        [
            'slug' => ['en' => 'cretan-cheese-paste', 'tr' => 'girit-ezmesi'],
            'category' => $cold,
            'title' => ['en' => 'Cretan cheese paste', 'tr' => 'Girit ezmesi'],
            'summary' => ['en' => 'White cheese, pistachio, basil and garlic.', 'tr' => 'Beyaz peynir, Antep fıstığı, fesleğen ve sarımsak.'],
            'body' => [
                'en' => "Pounded, not blended, so you still find a whole pistachio now and then.\n\n**Vegetarian.** Contains milk and nuts.",
                'tr' => "Makineden geçmez, havanda dövülür. Arada bütün bir fıstığa rastlarsınız.\n\n**Vejetaryen.** Süt ve kuruyemiş içerir.",
            ],
            'price' => ['en' => '₺260', 'tr' => '260 TL'],
        ],
        [
            'slug' => ['en' => 'stuffed-zucchini-flowers', 'tr' => 'kabak-cicegi-dolmasi'],
            'category' => $warm,
            'image' => 'zucchini-flowers.webp',
            'title' => ['en' => 'Stuffed zucchini flowers', 'tr' => 'Kabak çiçeği dolması'],
            'summary' => ['en' => 'Picked before sunrise, while they are still open.', 'tr' => 'Gün doğmadan, çiçekler daha açıkken toplanır.'],
            'body' => [
                'en' => "Rice, mint, dill and a little lemon, folded into the flower and steamed. Five to a plate, which starts arguments at tables for four.\n\nFrom May to September. In winter we make stuffed chard instead.\n\n**Vegetarian.** The yoghurt on the side contains milk.",
                'tr' => "Pirinç, nane, dereotu ve biraz limon; çiçeğin içine sarılıp buharda pişer. Tabakta beş tane var, dört kişilik masalarda tartışma çıkarır.\n\nMayıstan eylüle kadar. Kışın yerine pazı sarma yaparız.\n\n**Vejetaryen.** Yanındaki yoğurt süt içerir.",
            ],
            'price' => ['en' => '₺290', 'tr' => '290 TL'],
        ],
        [
            'slug' => ['en' => 'grilled-octopus', 'tr' => 'izgara-ahtapot'],
            'category' => $warm,
            'image' => 'octopus.webp',
            'title' => ['en' => 'Grilled octopus', 'tr' => 'Izgara ahtapot'],
            'summary' => ['en' => 'Cooked slowly first, then five minutes over coals.', 'tr' => 'Önce ağır ağır pişer, sonra beş dakika kömürde.'],
            'body' => [
                'en' => "One arm per plate, with oregano, lemon and our own oil. When the boats do not go out, it is not on the menu.\n\nContains molluscs.",
                'tr' => "Tabakta bir kol, yanında kekik, limon ve kendi zeytinyağımız. Tekneler denize çıkmadıysa menüde yoktur.\n\nYumuşakça içerir.",
            ],
            'price' => ['en' => '₺620', 'tr' => '620 TL'],
        ],
        [
            'slug' => ['en' => 'sea-bass', 'tr' => 'levrek'],
            'category' => $main,
            'image' => 'sea-bass.webp',
            'title' => ['en' => 'Whole sea bass', 'tr' => 'Bütün levrek'],
            'summary' => ['en' => 'Off the grill, with rocket and grilled lemon.', 'tr' => 'Izgaradan, roka ve közlenmiş limonla.'],
            'body' => [
                'en' => "About 400 grams, on the bone. If you would rather not deal with the bones, say so and we fillet it at the table.\n\nContains fish.",
                'tr' => "Yaklaşık 400 gram, kılçığıyla. Kılçıkla uğraşmak istemezseniz söyleyin, masada ayıklarız.\n\nBalık içerir.",
            ],
            'price' => ['en' => '₺780', 'tr' => '780 TL'],
        ],
        [
            'slug' => ['en' => 'lamb-with-artichokes', 'tr' => 'enginarli-kuzu'],
            'category' => $main,
            'image' => 'lamb.webp',
            'title' => ['en' => 'Lamb with artichokes', 'tr' => 'Enginarlı kuzu'],
            'summary' => ['en' => 'Five hours in the oven, one minute off the bone.', 'tr' => 'Beş saat fırında, bir dakikada kemikten ayrılır.'],
            'body' => [
                'en' => "Shank, artichoke hearts, small potatoes and dill in one pan. We make twelve portions a day. When you reserve, you can ask us in the note to keep one.\n\nContains celery.",
                'tr' => "İncik, enginar, küçük patates ve dereotu tek tepside. Günde on iki porsiyon yaparız. Masa ayırtırken nota yazarsanız birini size saklarız.\n\nKereviz içerir.",
            ],
            'price' => ['en' => '₺850', 'tr' => '850 TL'],
        ],
        [
            'slug' => ['en' => 'imam-bayildi', 'tr' => 'imambayildi'],
            'category' => $main,
            'title' => ['en' => 'İmam bayıldı', 'tr' => 'İmambayıldı'],
            'summary' => ['en' => 'Aubergine, onion, tomato and more olive oil than you think.', 'tr' => 'Patlıcan, soğan, domates ve sandığınızdan çok zeytinyağı.'],
            'body' => [
                'en' => "The name means \"the imam fainted\". Nobody agrees whether it was the taste or the price of the oil. Served lukewarm, as it should be.\n\n**Vegan.**",
                'tr' => "İmam tadından mı bayılmış, yağın fiyatından mı, kimse bilmez. Olması gerektiği gibi ılık gelir.\n\n**Vegan.**",
            ],
            'price' => ['en' => '₺420', 'tr' => '420 TL'],
        ],
        [
            'slug' => ['en' => 'baked-lor', 'tr' => 'lor-tatlisi'],
            'category' => $sweet,
            'image' => 'baked-lor.webp',
            'title' => ['en' => 'Baked lor with mastic ice cream', 'tr' => 'Sakızlı dondurmalı lor tatlısı'],
            'summary' => ['en' => 'Fresh cheese, syrup and sour cherries.', 'tr' => 'Taze lor, şerbet ve vişne.'],
            'body' => [
                'en' => "Ayvalık's own dessert. Warm from below, cold from the side.\n\n**Vegetarian.** Contains milk, egg and gluten.",
                'tr' => "Ayvalık'ın kendi tatlısı. Altı sıcak, yanı soğuk.\n\n**Vejetaryen.** Süt, yumurta ve gluten içerir.",
            ],
            'price' => ['en' => '₺280', 'tr' => '280 TL'],
        ],
        [
            'slug' => ['en' => 'fruit-of-the-season', 'tr' => 'mevsim-meyvesi'],
            'category' => $sweet,
            'title' => ['en' => 'Fruit of the season', 'tr' => 'Mevsim meyvesi'],
            'summary' => ['en' => 'Peeled and sliced. You have done enough today.', 'tr' => 'Soyulmuş, dilimlenmiş. Bugün yeterince yoruldunuz.'],
            'body' => [
                'en' => "Figs in August, quince in November, oranges in January.\n\n**Vegan.**",
                'tr' => "Ağustosta incir, kasımda ayva, ocakta portakal.\n\n**Vegan.**",
            ],
            'price' => ['en' => '₺160', 'tr' => '160 TL'],
        ],
        [
            'slug' => ['en' => 'lemonade', 'tr' => 'limonata'],
            'category' => $drinks,
            'title' => ['en' => 'Lemonade with mint', 'tr' => 'Naneli limonata'],
            'summary' => ['en' => 'Squeezed when you order it.', 'tr' => 'Siz isteyince sıkılır.'],
            'body' => ['en' => 'Lemons from behind the house, very little sugar. Ask for more if you like it sweet.', 'tr' => 'Limonlar evin arkasından, şekeri az. Tatlı seviyorsanız söyleyin.'],
            'price' => ['en' => '₺110', 'tr' => '110 TL'],
        ],
        [
            'slug' => ['en' => 'turkish-coffee', 'tr' => 'turk-kahvesi'],
            'category' => $drinks,
            'title' => ['en' => 'Turkish coffee', 'tr' => 'Türk kahvesi'],
            'summary' => ['en' => 'On sand, with a piece of lokum.', 'tr' => 'Kumda pişer, yanında bir lokum.'],
            'body' => ['en' => 'Tell us how sweet when you order. It cannot be stirred in later.', 'tr' => 'Şekerini sipariş verirken söyleyin, sonradan karıştırılmaz.'],
            'price' => ['en' => '₺90', 'tr' => '90 TL'],
        ],
    ],

    // The tables. Online reservations offer a table to parties up to "seats".
    'team' => [
        [
            'name' => 'No. 1',
            'slug' => ['en' => 'no-1', 'tr' => 'no-1'],
            'seats' => 2,
            'title' => ['en' => 'At the window, for two', 'tr' => 'Pencere önü, iki kişilik'],
            'bio' => ['en' => 'You see the street, the street sees you. Good for people who like to watch cats.', 'tr' => 'Siz sokağı görürsünüz, sokak da sizi. Kedi seyretmeyi sevenlere.'],
            'credentials' => ['en' => "Evening sun until eight in summer\nThe window opens", 'tr' => "Yazın sekize kadar akşam güneşi\nPencere açılır"],
        ],
        [
            'name' => 'No. 2',
            'slug' => ['en' => 'no-2', 'tr' => 'no-2'],
            'seats' => 2,
            'title' => ['en' => 'In the corner, for two', 'tr' => 'Köşede, iki kişilik'],
            'bio' => ['en' => 'The quietest table we have. Half of our proposals happened here, the other half at the harbour.', 'tr' => 'En sessiz masamız. Evlenme tekliflerinin yarısı burada edildi, öbür yarısı limanda.'],
            'credentials' => ['en' => "Farthest from the kitchen\nSoft light", 'tr' => "Mutfağa en uzak masa\nIşığı yumuşak"],
        ],
        [
            'name' => 'No. 3',
            'slug' => ['en' => 'no-3', 'tr' => 'no-3'],
            'seats' => 4,
            'title' => ['en' => 'Middle of the room, for four', 'tr' => 'Salonun ortası, dört kişilik'],
            'bio' => ['en' => 'Every plate that leaves the kitchen passes this table. You will order more than you planned.', 'tr' => 'Mutfaktan çıkan her tabak bu masanın yanından geçer. Düşündüğünüzden fazlasını söylersiniz.'],
            'credentials' => ['en' => 'Room for a pram', 'tr' => 'Bebek arabasına yer var'],
        ],
        [
            'name' => 'No. 4',
            'slug' => ['en' => 'no-4', 'tr' => 'no-4'],
            'seats' => 4,
            'title' => ['en' => 'Next to the kitchen, for four', 'tr' => 'Mutfağın yanı, dört kişilik'],
            'bio' => ['en' => 'Warm in winter, loud all year. You can ask the cook things while you eat.', 'tr' => 'Kışın sıcak, yıl boyu gürültülü. Yerken aşçıya soru sorabilirsiniz.'],
            'credentials' => ['en' => 'Best place to learn recipes', 'tr' => 'Tarif almak için en iyi yer'],
        ],
        [
            'name' => 'No. 5',
            'slug' => ['en' => 'no-5', 'tr' => 'no-5'],
            'seats' => 5,
            'title' => ['en' => 'By the door, for five', 'tr' => 'Kapı yanı, beş kişilik'],
            'bio' => ['en' => 'No step on the way and enough room for a wheelchair. Children can go out and look at the cats.', 'tr' => 'Girişte basamak yok, tekerlekli sandalyeye yer var. Çocuklar çıkıp kedilere bakabilir.'],
            'credentials' => ['en' => "No steps\nHigh chair on request", 'tr' => "Basamaksız\nİsteyene mama sandalyesi"],
        ],
        [
            'name' => 'No. 6',
            'slug' => ['en' => 'no-6', 'tr' => 'no-6'],
            'seats' => 6,
            'title' => ['en' => 'Along the wall, for six', 'tr' => 'Duvar boyu, altı kişilik'],
            'bio' => ['en' => 'A long bench on one side. Whoever sits in the middle has to be nice to everybody.', 'tr' => 'Bir yanı boydan boya sedir. Ortada oturan herkesle iyi geçinmek zorunda.'],
            'credentials' => ['en' => 'Bench with cushions', 'tr' => 'Minderli sedir'],
        ],
        [
            'name' => 'No. 7',
            'slug' => ['en' => 'no-7', 'tr' => 'no-7'],
            'seats' => 8,
            'title' => ['en' => 'The long one, for eight', 'tr' => 'Uzun masa, sekiz kişilik'],
            'bio' => ['en' => 'Made from the old door of the soap workshop. Birthdays, reunions and one very long family meeting took place here.', 'tr' => 'Sabunhanenin eski kapısından yapıldı. Doğum günleri, kavuşmalar ve çok uzun süren bir aile toplantısı gördü.'],
            'credentials' => ['en' => 'Can be extended for bigger parties, by phone', 'tr' => 'Kalabalık gruplar için uzatılır, telefonla sorun'],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Do I need a reservation?', 'tr' => 'Rezervasyon şart mı?'],
            'answer' => ['en' => 'For dinner from Thursday to Saturday, yes. At lunchtime just come in.', 'tr' => 'Perşembeden cumartesiye akşam yemeği için evet. Öğlen doğrudan gelin.'],
        ],
        [
            'question' => ['en' => 'I have an allergy. What now?', 'tr' => 'Alerjim var, ne yapmalıyım?'],
            'answer' => ['en' => 'Tell us by phone before you come and again at the table. The menu names the main allergens, but everything is cooked in one small kitchen and traces are always possible.', 'tr' => 'Gelmeden telefonla, masada da bir kez daha söyleyin. Menüde başlıca alerjenler yazar ama her şey küçük tek bir mutfakta pişer, eser miktarda bulaşma her zaman mümkündür.'],
        ],
        [
            'question' => ['en' => 'What if we are late?', 'tr' => 'Geç kalırsak?'],
            'answer' => ['en' => 'We keep the table for twenty minutes. Call us and we keep it longer.', 'tr' => 'Masayı yirmi dakika bekletiriz. Ararsanız daha uzun bekletiriz.'],
        ],
        [
            'question' => ['en' => 'Do you charge for bread or service?', 'tr' => 'Kuver ya da servis ücreti var mı?'],
            'answer' => ['en' => 'No. Bread, water and olives are on the table anyway. The prices on the menu include tax.', 'tr' => 'Hayır. Ekmek, su ve zeytin zaten masadadır. Menüdeki fiyatlara KDV dahildir.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'new-olive-oil', 'tr' => 'yeni-zeytinyagi'],
            'image' => 'olive-harvest.webp',
            'title' => ['en' => 'The new oil is here', 'tr' => 'Yeni yağ geldi'],
            'summary' => ['en' => 'Green, sharp and gone by February.', 'tr' => 'Yeşil, genzi yakan ve şubatta biten.'],
            'body' => [
                'en' => "For three weeks in November nobody in Ayvalık talks about anything else.\n\n## What is different\n\nFresh oil is cloudy, green and a little bitter, and it scratches in the throat. That scratch is a good sign. It fades within months, so eat it now.\n\n## How we use it\n\nNever for frying. On fava, on tomatoes, on warm bread with a pinch of salt. That last one is not on the menu, just ask.\n\n## If you take some home\n\nKeep it dark, cool and closed. A bottle on the windowsill looks pretty and tastes tired after a month.",
                'tr' => "Kasımda üç hafta Ayvalık'ta başka bir şey konuşulmaz.\n\n## Farkı ne\n\nTaze yağ bulanık, yeşil ve hafif acıdır, genzi de yakar. O yakma iyiye işarettir. Birkaç ayda geçer, onun için şimdi yiyin.\n\n## Nerede kullanıyoruz\n\nKızartmada asla. Favanın, domatesin, bir tutam tuzla sıcak ekmeğin üzerinde. Bu sonuncusu menüde yazmaz, isteyin yeter.\n\n## Eve götürürseniz\n\nKaranlık, serin ve kapalı yerde saklayın. Pencere önündeki şişe güzel görünür ama bir ayda yorulur.",
            ],
            'published_at' => '2026-11-18 10:00',
        ],
        [
            'slug' => ['en' => 'how-to-choose-fish', 'tr' => 'balik-nasil-secilir'],
            'image' => 'fish-stall.webp',
            'title' => ['en' => 'How we choose fish', 'tr' => 'Balığı nasıl seçiyoruz'],
            'summary' => ['en' => 'Eyes, gills, and a question for the fisherman.', 'tr' => 'Göz, solungaç ve balıkçıya bir soru.'],
            'body' => [
                'en' => "We go to the harbour at six. You can do the same at any stall, a little later.\n\n1. **Look it in the eye.** Clear and round is fresh, flat and grey is not.\n2. **Lift the gills.** They should be bright red.\n3. **Press it.** The flesh comes back at once.\n4. **Smell it.** Fresh fish smells of the sea, not of fish.\n5. **Ask when it was caught**, not whether it is fresh. The answer to the second question is always yes.\n\nIf nothing passes, we buy nothing and cook more vegetables that day.",
                'tr' => "Saat altıda limandayız. Aynısını siz de herhangi bir tezgâhta, biraz daha geç yapabilirsiniz.\n\n1. **Gözüne bakın.** Berrak ve bombeliyse taze, çökük ve griyse değil.\n2. **Solungacını kaldırın.** Canlı kırmızı olmalı.\n3. **Bastırın.** Et hemen geri gelmeli.\n4. **Koklayın.** Taze balık balık değil, deniz kokar.\n5. **Taze mi diye değil, ne zaman tutuldu diye sorun.** İlkinin cevabı hep evettir.\n\nHiçbiri geçemezse almayız, o gün daha çok sebze pişer.",
            ],
            'published_at' => '2026-10-14 10:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you reserve a table or send a message we store your name, phone number, email address if you give one, the table, the time, the number of guests and what you wrote. Please tell us about allergies by phone or at the table, not in the form.\n\n## Why\n\nOnly to answer you and to keep your table. We do not sell your details or use them for advertising.\n\n## How long\n\nReservations and messages are deleted automatically after the retention period set by the restaurant.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nMasa ayırttığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz masayı, saati ve kişi sayısını, bir de yazdıklarınızı saklarız. Alerjilerinizi lütfen forma yazmayın, telefonda ya da masada söyleyin.\n\n## Neden\n\nYalnız size dönmek ve masanızı ayırmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nRezervasyonlar ve mesajlar, işletmenin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
