<?php

/*
| Demo content. Every person, address, number and price here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
*/

return [

    'settings' => [
        'name' => ['en' => 'Ten Fingers', 'tr' => 'On Parmak'],
        'tagline' => ['en' => 'Hair and beauty salon in Nilüfer, Bursa', 'tr' => 'Nilüfer, Bursa\'da kuaför ve güzellik salonu'],
        'intro' => [
            'en' => 'Hair, nails, brows and bridal styling under one roof. Pick a colour and see what is behind it.',
            'tr' => 'On parmağında on marifet: saç, tırnak, kaş ve gelin hazırlığı tek çatı altında. Bir renk seçin, ardında ne var görün.',
        ],
        'meta_description' => [
            'en' => 'Hair and beauty salon in Nilüfer, Bursa. Haircuts, colour, highlights, manicure, gel polish, brows and bridal styling, with prices. Book online.',
            'tr' => 'Nilüfer, Bursa\'da kuaför ve güzellik salonu. Saç kesimi, boya, röfle, manikür, kalıcı oje, kaş ve gelin hazırlığı, fiyatlarıyla. İnternetten randevu alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 10, Nilüfer, Bursa', 'tr' => 'Örnek Mah. Deneme Sok. No: 10, Nilüfer, Bursa'],
        'directions' => [
            'en' => 'Ground floor, no steps at the door. The tram stop is a five-minute walk away.',
            'tr' => 'Zemin kat, girişte basamak yok. Tramvay durağı yürüyerek beş dakika.',
        ],
        'about' => [
            'en' => 'Three red chairs, a manicure table at the window and tea that is always on. We set aside the time a job really takes, so nobody has to hurry out with wet nails.',
            'tr' => 'Üç kırmızı koltuk, pencere önünde bir manikür masası ve hep demli çay. İşin süresini baştan doğru ayırırız, kimse ojesi kurumadan kapıya koşmaz.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'salon.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Write on WhatsApp', 'tr' => 'WhatsApp\'tan yazın'],
        'whatsapp_text' => ['en' => 'Hello, I would like to ask about hair colour.', 'tr' => 'Merhaba, saç boyası hakkında bir şey sormak istiyorum.'],
        'email' => 'hello@example.com',
        'locality' => 'Nilüfer',
        'region' => 'Bursa',
        'country' => 'TR',
        'coordinates' => '40.2150, 28.9800',
        'notification_email' => null,
        'slot_minutes' => 30,
        'booking_days' => 28,
        'booking_notice' => 120,
        'retention_months' => 6,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '10:00', 'closes_at' => '19:00'],
        2 => ['opens_at' => '10:00', 'closes_at' => '19:00'],
        3 => ['opens_at' => '10:00', 'closes_at' => '19:00'],
        4 => ['opens_at' => '10:00', 'closes_at' => '20:00'],
        5 => ['opens_at' => '10:00', 'closes_at' => '20:00'],
        6 => ['opens_at' => '09:00', 'closes_at' => '20:00'],
        7 => [],
    ],

    // Online booking keeps "duration" minutes free and offers only the people in "by".
    'services' => [
        [
            'slug' => ['en' => 'cut-and-blow-dry', 'tr' => 'kesim-ve-fon'],
            'image' => 'cut-and-blow-dry.webp',
            'title' => ['en' => 'Cut and blow-dry', 'tr' => 'Kesim ve fön'],
            'summary' => ['en' => 'Washed, cut and dried, so you see how it really falls.', 'tr' => 'Yıkama, kesim ve fön. Saçın nasıl durduğunu gerçekten görürsünüz.'],
            'body' => [
                'en' => "We look at your hair dry first, the way you wear it. Then we agree on the length and show it with a comb before anything comes off.\n\n## Included\n\n- A talk about length, shape and how much time you have in the morning\n- Wash and cut\n- Blow-dry, with the brush you have at home if you bring it",
                'tr' => "Saçınıza önce kuruyken, her gün kullandığınız haliyle bakarız. Uzunlukta anlaşır, makas değmeden önce tarakla gösteririz.\n\n## Neler dahil\n\n- Uzunluk, şekil ve sabahları ne kadar vaktiniz olduğu üzerine kısa bir konuşma\n- Yıkama ve kesim\n- Fön, isterseniz evden getirdiğiniz fırçayla",
            ],
            'price' => ['en' => '₺900', 'tr' => '900 TL'],
            'duration' => 60,
            'by' => ['Leyla Örsan', 'Baran Tekindal'],
        ],
        [
            'slug' => ['en' => 'colour', 'tr' => 'sac-boyasi'],
            'image' => 'colour.webp',
            'title' => ['en' => 'Hair colour', 'tr' => 'Saç boyası'],
            'summary' => ['en' => 'Roots or the whole length, chosen in daylight.', 'tr' => 'Dip ya da bütün boy, rengi gün ışığında seçeriz.'],
            'body' => [
                'en' => "Colour looks different under a lamp, so we choose it at the window.\n\n## Before your first visit\n\nHair dye can cause allergic reactions. Come by two days earlier for a small skin test. It takes five minutes and costs nothing. If you have ever reacted to hair dye or a black henna tattoo, call us before you book.\n\n## Good to know\n\n- The price is for roots. For the whole length we give you a price before we start\n- A change from dark to light may need more than one visit",
                'tr' => "Renk lambanın altında başka görünür, bu yüzden pencerenin önünde seçeriz.\n\n## İlk gelişinizden önce\n\nSaç boyası alerji yapabilir. İki gün önce uğrayın, küçük bir deri testi yapalım. Beş dakika sürer, ücretsizdir. Daha önce saç boyasına ya da siyah kına dövmesine tepki verdiyseniz randevudan önce arayıp söyleyin.\n\n## Aklınızda bulunsun\n\n- Fiyat dip boyası içindir. Bütün boy için başlamadan önce fiyat veririz\n- Koyudan açığa geçmek birden fazla randevu isteyebilir",
            ],
            'price' => ['en' => 'from ₺1,800', 'tr' => '1.800 TL\'den'],
            'duration' => 120,
            'by' => ['Leyla Örsan'],
        ],
        [
            'slug' => ['en' => 'highlights', 'tr' => 'rofle'],
            'image' => 'highlights.webp',
            'title' => ['en' => 'Highlights', 'tr' => 'Röfle'],
            'summary' => ['en' => 'Fine strands in foil, with toner and blow-dry.', 'tr' => 'Folyoyla ince tutamlar, ton ve fön dahil.'],
            'body' => [
                'en' => "Fine strands grow out softly, so you decide when to come back, not your roots.\n\nPlan for three hours. Bring something to read, tea is on us. Lightening is hard on hair: if yours is not up to it, we say so and suggest care first.\n\nThe skin test two days before applies here too, because we finish with a toner.",
                'tr' => "İnce tutamlar uzarken yumuşak geçer. Ne zaman geleceğinize dipler değil, siz karar verirsiniz.\n\nÜç saat ayırın. Okuyacak bir şey getirin, çaylar bizden. Açma işlemi saçı yorar: saçınız hazır değilse söyler, önce bakım öneririz.\n\nSonunda ton uyguladığımız için iki gün önceki deri testi burada da gerekli.",
            ],
            'price' => ['en' => 'from ₺3,200', 'tr' => '3.200 TL\'den'],
            'duration' => 180,
            'by' => ['Leyla Örsan'],
        ],
        [
            'slug' => ['en' => 'blow-dry', 'tr' => 'fon'],
            'image' => 'blow-dry.webp',
            'title' => ['en' => 'Blow-dry', 'tr' => 'Fön'],
            'summary' => ['en' => 'Straight, wavy or just big.', 'tr' => 'Düz, dalgalı ya da bol hacimli.'],
            'body' => [
                'en' => 'Wash and blow-dry before a dinner, an interview or an ordinary Tuesday. Very long or very thick hair? Book a cut and blow-dry instead, then we have a full hour.',
                'tr' => 'Yemekten, görüşmeden ya da sıradan bir salıdan önce yıkama ve fön. Saçınız çok uzun ya da çok gürse kesim ve fön randevusu alın, o zaman tam bir saatimiz olur.',
            ],
            'price' => ['en' => '₺400', 'tr' => '400 TL'],
            'duration' => 30,
            'by' => ['Baran Tekindal', 'Leyla Örsan'],
        ],
        [
            'slug' => ['en' => 'hair-mask', 'tr' => 'sac-bakimi'],
            'image' => 'hair-mask.webp',
            'title' => ['en' => 'Hair mask', 'tr' => 'Saç bakımı'],
            'summary' => ['en' => 'Moisture, warmth and a slow head massage.', 'tr' => 'Nem, ılık havlu ve yavaş bir baş masajı.'],
            'body' => [
                'en' => "For hair that feels like straw after summer or lightening.\n\n1. Mild wash\n2. A mask that suits your hair, worked in by hand\n3. Twenty minutes under a warm towel\n4. Rinse and blow-dry\n\nA mask makes hair softer and easier to comb. It cannot repair split ends, only scissors can.",
                'tr' => "Yazdan ya da açmadan sonra saman gibi olan saçlar için.\n\n1. Yumuşak bir yıkama\n2. Saçınıza uyan maske, elle yedirilir\n3. Ilık havlu altında yirmi dakika\n4. Durulama ve fön\n\nMaske saçı yumuşatır, taramayı kolaylaştırır. Kırık uçları onarmaz, onun çaresi makastır.",
            ],
            'price' => ['en' => '₺850', 'tr' => '850 TL'],
            'duration' => 60,
            'by' => ['Baran Tekindal', 'Leyla Örsan'],
        ],
        [
            'slug' => ['en' => 'manicure', 'tr' => 'manikur'],
            'image' => 'manicure.webp',
            'title' => ['en' => 'Manicure', 'tr' => 'Manikür'],
            'summary' => ['en' => 'Shape, cuticles, hand cream. Polish if you like.', 'tr' => 'Şekil, tırnak eti, el kremi. İsterseniz oje.'],
            'body' => [
                'en' => "Clean, short and cared for, or with colour. Both are the same price.\n\nMetal tools are cleaned and sterilised after every customer, and the packet is opened in front of you. Files are new, and you can take yours home.",
                'tr' => "Temiz, kısa ve bakımlı ya da ojeli. İkisinin fiyatı da aynı.\n\nMetal aletler her müşteriden sonra temizlenip sterilize edilir, paketi gözünüzün önünde açılır. Törpü yenidir, sizinkini eve götürebilirsiniz.",
            ],
            'price' => ['en' => '₺500', 'tr' => '500 TL'],
            'duration' => 60,
            'by' => ['Mine Soyluer', 'Ece Varolan'],
        ],
        [
            'slug' => ['en' => 'gel-polish', 'tr' => 'kalici-oje'],
            'image' => 'gel-polish.webp',
            'title' => ['en' => 'Gel polish', 'tr' => 'Kalıcı oje'],
            'summary' => ['en' => 'With manicure. Old polish comes off first, gently.', 'tr' => 'Manikür dahil. Eskisi önce, tırnağı yormadan çıkar.'],
            'body' => [
                'en' => "Most people wear it for two to three weeks. We take the old polish off for free, whoever put it on.\n\nPlease do not peel it off at home, a layer of your nail comes with it. If your fingers itch or the skin around the nails turns red, come by to have it removed and take a break. That can be an allergy, and a doctor can find out.",
                'tr' => "Çoğu kişide iki üç hafta dayanır. Eski ojeyi, kim sürmüş olursa olsun, ücretsiz çıkarırız.\n\nLütfen evde soymayın, tırnağınızın bir katı da onunla gelir. Parmaklarınız kaşınır ya da tırnak çevresi kızarırsa uğrayın, çıkaralım ve ara verin. Alerji olabilir, bunu hekim anlar.",
            ],
            'price' => ['en' => '₺800', 'tr' => '800 TL'],
            'duration' => 90,
            'by' => ['Mine Soyluer'],
        ],
        [
            'slug' => ['en' => 'pedicure', 'tr' => 'pedikur'],
            'image' => 'pedicure.webp',
            'title' => ['en' => 'Pedicure', 'tr' => 'Pedikür'],
            'summary' => ['en' => 'Warm foot bath, nails, heels and a short massage.', 'tr' => 'Ilık ayak banyosu, tırnak, topuk ve kısa bir masaj.'],
            'body' => [
                'en' => "Shoes off, feet in warm water, phone away if you like.\n\nThis is care, not medical treatment. With diabetes, poor circulation, an ingrown nail or an open wound, please see a doctor or podiatrist first.",
                'tr' => "Ayakkabılar çıksın, ayaklar ılık suya, isterseniz telefon da çantaya.\n\nBu bir bakımdır, tedavi değildir. Şeker hastalığınız, dolaşım sorununuz, batık tırnağınız ya da açık yaranız varsa önce hekime görünün.",
            ],
            'price' => ['en' => '₺700', 'tr' => '700 TL'],
            'duration' => 60,
            'by' => ['Mine Soyluer'],
        ],
        [
            'slug' => ['en' => 'brows', 'tr' => 'kas'],
            'image' => 'brows.webp',
            'title' => ['en' => 'Brows', 'tr' => 'Kaş alımı'],
            'summary' => ['en' => 'Shaped with thread or tweezers, never thinner than you want.', 'tr' => 'İple ya da cımbızla, istediğinizden ince olmadan.'],
            'body' => [
                'en' => 'We draw the shape first and hand you the mirror. Only when you nod do we start. The skin can stay red for an hour or two, so do not book it right before a photo.',
                'tr' => 'Önce şekli çizer, aynayı elinize veririz. Siz tamam deyince başlarız. Cilt bir iki saat kızarık kalabilir, fotoğraftan hemen önceye randevu almayın.',
            ],
            'price' => ['en' => '₺300', 'tr' => '300 TL'],
            'duration' => 30,
            'by' => ['Ece Varolan'],
        ],
        [
            'slug' => ['en' => 'bride', 'tr' => 'gelin'],
            'image' => 'bride.webp',
            'title' => ['en' => 'Bride', 'tr' => 'Gelin'],
            'summary' => ['en' => 'Hair and make-up, with a trial a few weeks before.', 'tr' => 'Saç ve makyaj, birkaç hafta önce denemesiyle.'],
            'body' => [
                'en' => "Four hours that belong only to you.\n\n- A trial three to four weeks before, included in the price\n- Hair and make-up on the day\n- A small bag with lipstick, pins and blotting paper to take along\n\nBring a photo of the dress. For the trial, call us and we find a time together.",
                'tr' => "Yalnız size ayrılmış dört saat.\n\n- Üç dört hafta önce deneme, fiyata dahil\n- Düğün günü saç ve makyaj\n- Yanınıza ruj, toka ve kâğıt mendil koyduğumuz küçük bir çanta\n\nGelinliğin fotoğrafını getirin. Deneme için arayın, saati birlikte bulalım.",
            ],
            'price' => ['en' => '₺9,500', 'tr' => '9.500 TL'],
            'duration' => 240,
            'by' => ['Ece Varolan'],
        ],
    ],

    'team' => [
        [
            'name' => 'Leyla Örsan',
            'slug' => ['en' => 'leyla-orsan', 'tr' => 'leyla-orsan'],
            'photo' => 'leyla-orsan.webp',
            'title' => ['en' => 'Colour and cuts', 'tr' => 'Boya ve kesim'],
            'bio' => [
                'en' => 'Leyla Örsan mixes colour by eye and then checks it by the window. She will talk you out of a shade that needs more work than you have time for.',
                'tr' => 'Leyla Örsan boyayı göz kararı karıştırır, sonra pencerenin önünde bir daha bakar. Vaktinizin yetmeyeceği bir renkse sizi vazgeçirir.',
            ],
            'credentials' => [
                'en' => "Master hairdresser certificate (demo entry)\nColour, highlights and grey coverage",
                'tr' => "Kuaförlük ustalık belgesi (örnek kayıt)\nBoya, röfle ve beyaz kapatma",
            ],
        ],
        [
            'name' => 'Baran Tekindal',
            'slug' => ['en' => 'baran-tekindal', 'tr' => 'baran-tekindal'],
            'photo' => 'baran-tekindal.webp',
            'title' => ['en' => 'Cuts and blow-dry', 'tr' => 'Kesim ve fön'],
            'bio' => [
                'en' => 'Baran Tekindal cuts for the second day, when no one is there to blow-dry it for you. Good with curls and with people who say they have "no idea, really".',
                'tr' => 'Baran Tekindal saçı ertesi gün için keser, fön çekecek kimse yokken de dursun diye. Kıvırcık saçla ve "valla hiç bilmiyorum" diyenlerle arası iyidir.',
            ],
            'credentials' => [
                'en' => "Master hairdresser certificate (demo entry)\nCuts, curls and blow-dry",
                'tr' => "Kuaförlük ustalık belgesi (örnek kayıt)\nKesim, kıvırcık saç ve fön",
            ],
        ],
        [
            'name' => 'Mine Soyluer',
            'slug' => ['en' => 'mine-soyluer', 'tr' => 'mine-soyluer'],
            'photo' => 'mine-soyluer.webp',
            'title' => ['en' => 'Hands and feet', 'tr' => 'El ve ayak bakımı'],
            'bio' => [
                'en' => 'Mine Soyluer has the table at the window and more than two hundred bottles of polish. She remembers which one you had last time.',
                'tr' => 'Pencere önündeki masa ve iki yüzden fazla oje Mine Soyluer\'in. Geçen sefer hangisini sürdüğünüzü hatırlar.',
            ],
            'credentials' => [
                'en' => "Manicure and pedicure certificate (demo entry)\nGel polish and natural nails",
                'tr' => "Manikür ve pedikür belgesi (örnek kayıt)\nKalıcı oje ve doğal tırnak",
            ],
        ],
        [
            'name' => 'Ece Varolan',
            'slug' => ['en' => 'ece-varolan', 'tr' => 'ece-varolan'],
            'photo' => 'ece-varolan.webp',
            'title' => ['en' => 'Brows, make-up and brides', 'tr' => 'Kaş, makyaj ve gelin'],
            'bio' => [
                'en' => 'Ece Varolan likes faces that still look like themselves. On wedding days she comes early and stays calm for two.',
                'tr' => 'Ece Varolan makyajdan sonra da kendine benzeyen yüzleri sever. Düğün günü erken gelir, iki kişilik sakin kalır.',
            ],
            'credentials' => [
                'en' => "Beautician certificate (demo entry)\nBrows, make-up and bridal hair",
                'tr' => "Güzellik uzmanlığı belgesi (örnek kayıt)\nKaş, makyaj ve gelin saçı",
            ],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'Why a skin test before colour?', 'tr' => 'Boyadan önce neden deri testi?'],
            'answer' => [
                'en' => 'Because hair dye can cause allergic reactions, even if it went well for years. Come by two days before. It takes five minutes and is free.',
                'tr' => 'Saç boyası, yıllarca sorun çıkarmamış olsa bile alerji yapabilir. İki gün önce uğrayın, beş dakika sürer ve ücretsizdir.',
            ],
        ],
        [
            'question' => ['en' => 'Can I book two treatments at once?', 'tr' => 'Aynı anda iki bakım için randevu alabilir miyim?'],
            'answer' => [
                'en' => 'Online you book one at a time. For hair and nails together, call us and we put the two next to each other.',
                'tr' => 'İnternetten her seferinde bir bakım seçilir. Saç ve tırnağı aynı güne istiyorsanız arayın, ikisini yan yana koyalım.',
            ],
        ],
        [
            'question' => ['en' => 'What if I have to cancel?', 'tr' => 'İptal etmem gerekirse?'],
            'answer' => [
                'en' => 'Tell us the day before, by phone or WhatsApp. Then somebody from the waiting list is happy.',
                'tr' => 'Bir gün önceden telefonla ya da WhatsApp\'tan haber verin. Sırada bekleyen biri sevinir.',
            ],
        ],
        [
            'question' => ['en' => 'How do I pay?', 'tr' => 'Nasıl öderim?'],
            'answer' => [
                'en' => 'In the salon, by cash or card, when you have looked in the mirror. Nothing is charged online.',
                'tr' => 'Aynaya baktıktan sonra salonda, nakit ya da kartla. İnternetten ödeme alınmaz.',
            ],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'before-your-first-colour', 'tr' => 'ilk-boyadan-once'],
            'image' => 'before-colour.webp',
            'title' => ['en' => 'Before your first colour', 'tr' => 'İlk boyadan önce'],
            'summary' => ['en' => 'Four things to do in the week before, and one not to do.', 'tr' => 'Bir hafta önce yapılacak dört şey, yapılmayacak bir şey.'],
            'body' => [
                'en' => "A good colour starts a few days before the chair.\n\n## Have the skin test\n\nTwo days before, a drop on the skin and nothing else. If it itches, swells or turns red, we do not colour, and you ask a doctor what caused it. A test that went well lowers the risk, it does not rule a reaction out.\n\n## Collect photos\n\nTwo of colours you like, one of a colour you do not like. The third is often the most useful.\n\n## Remember what is on your hair\n\nBox dye, henna, a toner from last spring: it all matters, because old colour changes the new one. Tell us even if it feels embarrassing.\n\n## Think about afterwards\n\nRoots show after four to six weeks. If you do not want to come that often, ask for something close to your own colour.\n\n## Do not scratch\n\nLeave your scalp alone in the days before, and do not come with sunburn or small wounds. We would have to send you home.",
                'tr' => "İyi bir renk, koltuğa oturmadan birkaç gün önce başlar.\n\n## Deri testini yaptırın\n\nİki gün önce deriye bir damla, hepsi bu. Kaşınır, şişer ya da kızarırsa boyamayız, nedenini hekime sorarsınız. Testin temiz çıkması riski azaltır, tepki olmayacağını garanti etmez.\n\n## Fotoğraf biriktirin\n\nİki tane beğendiğiniz, bir tane beğenmediğiniz renk. En çok işe yarayan çoğu zaman üçüncüsüdür.\n\n## Saçınızda ne olduğunu hatırlayın\n\nKutu boya, kına, geçen bahardan kalan ton: hepsi önemli, çünkü eski renk yenisini değiştirir. Söylemeye çekinseniz de söyleyin.\n\n## Sonrasını düşünün\n\nDipler dört altı haftada belli olur. O kadar sık gelmek istemiyorsanız kendi renginize yakın bir ton isteyin.\n\n## Kaşımayın\n\nÖnceki günlerde saç derinizi rahat bırakın; güneş yanığıyla ya da küçük yaralarla gelmeyin. Sizi eve göndermek zorunda kalırız.",
            ],
            'published_at' => '2026-12-02 10:00',
        ],
        [
            'slug' => ['en' => 'making-polish-last', 'tr' => 'oje-nasil-dayanir'],
            'image' => 'polish-care.webp',
            'title' => ['en' => 'Making polish last', 'tr' => 'Oje nasıl dayanır?'],
            'summary' => ['en' => 'Gloves, hand cream and no peeling.', 'tr' => 'Eldiven, el kremi ve soymamak.'],
            'body' => [
                'en' => "Polish rarely gives up on its own. It is usually the washing-up.\n\n## The first day\n\nNormal polish feels dry long before it is. Keep away from hot water for the evening.\n\n## Every day\n\n- Gloves for washing-up and cleaning\n- Hand cream after washing, a drop of oil around the nails at night\n- Open cans with a spoon, not with a nail\n\n## When a corner chips\n\nFile it smooth and put a thin layer over it. With gel polish, come by.\n\n## Taking it off\n\nNever peel gel polish. The top layer of the nail comes off with it, and that takes months to grow out. If your nails feel thin, leave them bare for a while.",
                'tr' => "Oje çoğu zaman kendiliğinden değil, bulaşıktan bozulur.\n\n## İlk gün\n\nNormal oje, kurumadan çok önce kurumuş gibi gelir. O akşam sıcak sudan uzak durun.\n\n## Her gün\n\n- Bulaşık ve temizlikte eldiven\n- El yıkadıktan sonra krem, gece tırnak çevresine bir damla yağ\n- Kutu kapağını tırnakla değil kaşıkla açın\n\n## Köşesi kalkınca\n\nTörpüyle düzeltip üzerine ince bir kat sürün. Kalıcı ojeyse bize uğrayın.\n\n## Çıkarırken\n\nKalıcı ojeyi asla soymayın. Tırnağın üst katı da onunla gelir, yenisinin uzaması aylar sürer. Tırnaklarınız inceldiyse bir süre ojesiz bırakın.",
            ],
            'published_at' => '2026-11-11 10:00',
        ],
        [
            'slug' => ['en' => 'a-blow-dry-at-home', 'tr' => 'evde-fon'],
            'image' => 'home-blow-dry.webp',
            'title' => ['en' => 'A blow-dry at home', 'tr' => 'Evde fön'],
            'summary' => ['en' => 'Less heat, fewer strands at a time, and an old T-shirt.', 'tr' => 'Daha az ısı, daha ince tutamlar ve eski bir tişört.'],
            'body' => [
                'en' => "The trick is not in the dryer.\n\n1. Press the water out with an old cotton T-shirt. Rubbing with a towel makes hair frizzy.\n2. Comb with wide teeth, from the ends upwards.\n3. Let it dry in the air until it is only damp. That saves half the time and most of the heat.\n4. Pin the top up with clips and start below. Take strands no wider than the brush.\n5. Point the air from the roots to the ends, a hand's width away, and keep it moving.\n6. Finish each strand with cold air.\n\nTen calm minutes beat five hot ones. If you smell your hair, it is too hot.",
                'tr' => "İşin sırrı makinede değil.\n\n1. Suyu eski bir pamuklu tişörtle bastırarak alın. Havluyla ovmak saçı kabartır.\n2. Seyrek dişli tarakla, uçlardan yukarı doğru tarayın.\n3. Yalnız nemli kalana kadar kendi kendine kurusun. Sürenin yarısını, ısının çoğunu böyle azaltırsınız.\n4. Üst kısmı tokalarla toplayın, alttan başlayın. Tutamlar fırçadan geniş olmasın.\n5. Havayı bir karış uzaktan, dipten uca doğru verin ve hep hareket ettirin.\n6. Her tutamı soğuk havayla bitirin.\n\nSakin on dakika, kızgın beş dakikadan iyidir. Saçınızın kokusunu alıyorsanız fazla sıcaktır.",
            ],
            'published_at' => '2026-10-07 10:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book or send a message we store your name, phone number, email address if you give one, the time and treatment you chose and what you wrote. Please do not write about allergies or illnesses in the form. Tell us in person or by phone.\n\n## Why\n\nOnly to answer you and to keep your time free. We do not sell your details or use them for advertising.\n\n## How long\n\nBookings and messages are deleted automatically after the retention period set by the salon.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nRandevu aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz saati ve bakımı, bir de yazdıklarınızı saklarız. Alerji ve hastalık bilgilerini lütfen forma yazmayın, yüz yüze ya da telefonla söyleyin.\n\n## Neden\n\nYalnız size dönmek ve saatinizi ayırmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nRandevular ve mesajlar, salonun belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
