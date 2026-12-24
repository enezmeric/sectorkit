<?php

/*
| Demo content. Every person, animal, address and number here is made up.
| The pictures in media/ were made with an image generator; the people and animals in them do not exist.
| The pages about care and the articles hold general information only; have a vet review them before real use.
*/

$year = ['en' => 'Every year', 'tr' => 'Her yıl'];
$sometimes = ['en' => 'Once in a while', 'tr' => 'Arada bir'];
$special = ['en' => 'A little different', 'tr' => 'Biraz farklı olanlar'];

return [

    'settings' => [
        'name' => ['en' => 'Four Paws', 'tr' => 'Dört Pati'],
        'tagline' => ['en' => 'Veterinary clinic in Eskişehir', 'tr' => 'Eskişehir\'de veteriner kliniği'],
        'intro' => [
            'en' => 'Vets for everyone from forty kilos down to thirty-five grams.',
            'tr' => 'Kırk kilodan otuz beş grama kadar herkesin veteriner hekimi.',
        ],
        'meta_description' => [
            'en' => 'Veterinary clinic in Eskişehir for dogs, cats, rabbits, birds and tortoises: check-ups, vaccination, microchips, teeth and neutering. Book online.',
            'tr' => 'Eskişehir\'de veteriner kliniği: köpek, kedi, tavşan, kuş ve kaplumbağa için muayene, aşı, mikroçip, diş bakımı ve kısırlaştırma. İnternetten randevu.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Sok. No: 4, Tepebaşı, Eskişehir', 'tr' => 'Örnek Mah. Deneme Sok. No: 4, Tepebaşı, Eskişehir'],
        'directions' => [
            'en' => 'On the ground floor, next to the park. You can stop in front of the door to unload a carrier.',
            'tr' => 'Zemin katta, parkın yanında. Taşıma çantasını indirmek için kapının önünde durabilirsiniz.',
        ],
        'about' => [
            'en' => 'Cats wait on the left, dogs on the right, and a wall stands between them. That was the first thing we built. Big dogs are examined on the floor, because nobody likes being lifted onto a table. You can stay with your animal the whole time, except during an operation.',
            'tr' => 'Kediler solda, köpekler sağda bekler, aralarında bir duvar var. İlk yaptığımız şey o duvardı. Büyük köpekleri yerde muayene ederiz, çünkü kimse masaya kaldırılmaktan hoşlanmaz. Ameliyat dışında hep hayvanınızın yanında kalabilirsiniz.',
        ],
        'cover_image' => 'hero.webp',
        'place_image' => 'waiting-room.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => '+90 555 000 00 00',
        'whatsapp_label' => ['en' => 'Write on WhatsApp', 'tr' => 'WhatsApp\'tan yazın'],
        'whatsapp_text' => ['en' => 'Hello, I have a question about my animal.', 'tr' => 'Merhaba, hayvanım için bir şey sormak istiyorum.'],
        'email' => 'hello@example.com',
        'locality' => 'Tepebaşı',
        'region' => 'Eskişehir',
        'country' => 'TR',
        'coordinates' => '39.7800, 30.5100',
        'notification_email' => null,
        'booking_question' => ['en' => 'What animal is it, and what is its name?', 'tr' => 'Hangi hayvan ve adı ne?'],
        'booking_question_required' => true,
        'slot_minutes' => 30,
        'booking_days' => 30,
        'booking_notice' => 60,
        'retention_months' => 12,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '19:00'],
        2 => ['opens_at' => '09:00', 'closes_at' => '19:00'],
        3 => ['opens_at' => '09:00', 'closes_at' => '19:00'],
        4 => ['opens_at' => '09:00', 'closes_at' => '19:00'],
        5 => ['opens_at' => '09:00', 'closes_at' => '19:00'],
        6 => ['opens_at' => '10:00', 'closes_at' => '17:00'],
        7 => [],
    ],

    'services' => [
        [
            'slug' => ['en' => 'check-up', 'tr' => 'genel-muayene'],
            'category' => $year,
            'image' => 'check-up.webp',
            'title' => ['en' => 'Check-up', 'tr' => 'Genel muayene'],
            'summary' => ['en' => 'From nose to tail, on the floor if need be.', 'tr' => 'Burundan kuyruğa, gerekirse yerde.'],
            'body' => [
                'en' => "## What we look at\n\nWeight, teeth, ears, eyes, skin, heart, belly and joints. Then you tell us what is different at home. That is often the most useful part.\n\n## Please bring\n\n- The vaccination booklet, if there is one\n- The names of medicines and the food\n- A short video if the problem only shows at home",
                'tr' => "## Nelere bakarız\n\nKilo, diş, kulak, göz, deri, kalp, karın ve eklemler. Sonra evde neyin değiştiğini siz anlatırsınız. Çoğu zaman en işe yarayan kısım odur.\n\n## Yanınızda getirin\n\n- Varsa aşı karnesi\n- Kullandığı ilaçların ve mamanın adı\n- Sorun yalnız evde görülüyorsa kısa bir video",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'vaccination-and-microchip', 'tr' => 'asi-ve-mikrocip'],
            'category' => $year,
            'image' => 'vaccination.webp',
            'title' => ['en' => 'Vaccination and microchip', 'tr' => 'Aşı ve mikroçip'],
            'summary' => ['en' => 'A sniff, a small jab, a treat. In that order.', 'tr' => 'Bir koklama, küçük bir iğne, bir ödül. Bu sırayla.'],
            'body' => [
                'en' => "Which vaccines make sense depends on the animal, its age and how it lives. We plan them with you and write the next date in the booklet.\n\n## Microchip\n\nThe chip is as big as a grain of rice and sits under the skin at the neck. It has a number, no GPS. A found animal can be brought home with it. In Türkiye it is required for cats, dogs and ferrets.\n\n## Afterwards\n\nA tired day is normal. Call us if the face swells or breathing gets difficult.",
                'tr' => "Hangi aşının gerektiği hayvana, yaşına ve nasıl yaşadığına bağlıdır. Birlikte planlar, sonraki tarihi karneye yazarız.\n\n## Mikroçip\n\nÇip pirinç tanesi kadardır, ensede derinin altında durur. İçinde bir numara vardır, konum göstermez. Kaybolan hayvan bu numarayla evine döner. Türkiye'de kedi, köpek ve gelincik için zorunludur.\n\n## Sonrasında\n\nBir gün yorgun olması olağandır. Yüzü şişerse ya da zor nefes alırsa bizi arayın.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'teeth', 'tr' => 'dis-bakimi'],
            'category' => $sometimes,
            'image' => 'teeth.webp',
            'title' => ['en' => 'Teeth', 'tr' => 'Diş bakımı'],
            'summary' => ['en' => 'Bad breath is not just "how dogs are".', 'tr' => 'Kötü koku "köpek işte" demek değildir.'],
            'body' => [
                'en' => "Animals hide toothache. Many keep eating and only turn a little quieter.\n\n## What happens\n\nAt this visit we look at teeth and gums and tell you what is needed. Cleaning is done under anaesthesia on another day, after a check of the heart and, for older animals, the blood.\n\n## At home\n\nWe show you how brushing works. It takes a week of patience and a toothpaste made for animals. Never use your own.",
                'tr' => "Hayvanlar diş ağrısını saklar. Çoğu yemeye devam eder, yalnız biraz sessizleşir.\n\n## Neler yapılır\n\nBu gelişte dişlere ve diş etlerine bakar, ne gerektiğini söyleriz. Temizlik başka bir gün, anestezi altında yapılır. Öncesinde kalbi, yaşlılarda kanı da kontrol ederiz.\n\n## Evde\n\nNasıl fırçalanacağını gösteririz. Bir hafta sabır ve hayvanlara özel macun ister. Kendi macununuzu kullanmayın.",
            ],
            'duration' => 30,
        ],
        [
            'slug' => ['en' => 'neutering', 'tr' => 'kisirlastirma'],
            'category' => $sometimes,
            'image' => 'operation.webp',
            'title' => ['en' => 'Neutering', 'tr' => 'Kısırlaştırma'],
            'summary' => ['en' => 'Morning in, usually home by evening.', 'tr' => 'Sabah gelir, çoğu zaman akşam evindedir.'],
            'body' => [
                'en' => "This appointment is for the talk and the examination before the operation. We choose the right time together, because it depends on species, breed and age.\n\n## On the day\n\nYou get exact fasting times from us, because they differ. Rabbits, for example, must not fast. You leave a phone number, and we call as soon as your animal is awake.\n\n## At home\n\nA warm quiet corner, no jumping, and a look at the wound twice a day.",
                'tr' => "Bu randevu ameliyattan önceki konuşma ve muayene içindir. Uygun zamanı birlikte seçeriz, çünkü türüne, ırkına ve yaşına göre değişir.\n\n## Ameliyat günü\n\nNe zamandan beri aç kalacağını biz söyleriz, hayvana göre değişir. Tavşan örneğin aç bırakılmaz. Telefonunuzu bırakırsınız, uyanır uyanmaz ararız.\n\n## Evde\n\nSıcak ve sakin bir köşe, zıplamak yok, günde iki kez yaraya bakın.",
            ],
            'duration' => 30,
            'by' => ['Vet. Hek. Nazlı Yelkovan'],
        ],
        [
            'slug' => ['en' => 'rabbits-birds-tortoises', 'tr' => 'tavsan-kus-kaplumbaga'],
            'category' => $special,
            'image' => 'small-animals.webp',
            'title' => ['en' => 'Rabbits, birds and tortoises', 'tr' => 'Tavşan, kuş ve kaplumbağa'],
            'summary' => ['en' => 'Small patients who never complain. That is the problem.', 'tr' => 'Hiç şikâyet etmeyen küçük hastalar. Sorun da bu.'],
            'body' => [
                'en' => "Small animals show illness late. A rabbit that has not eaten for half a day, or a bird that sits fluffed up at the bottom of its cage, should be seen the same day.\n\n## Please bring\n\n- The animal in its own cage or a small dark box\n- A photo of the place where it lives\n- A little of its food\n\nMost questions are about food, light and temperature, and those are easy to change.",
                'tr' => "Küçük hayvanlar hastalığı geç belli eder. Yarım gündür yemeyen tavşan ya da kafesin dibinde tüylerini kabartmış oturan kuş aynı gün görülmeli.\n\n## Yanınızda getirin\n\n- Hayvanı kendi kafesinde ya da küçük, karanlık bir kutuda\n- Yaşadığı yerin fotoğrafını\n- Yeminden bir avuç\n\nSoruların çoğu yem, ışık ve sıcaklıkla ilgilidir, bunları değiştirmek de kolaydır.",
            ],
            'duration' => 30,
            'by' => ['Vet. Hek. Turgut Camgöz'],
        ],
        [
            'slug' => ['en' => 'older-animals', 'tr' => 'yasli-hayvanlar'],
            'category' => $special,
            'image' => 'old-dog.webp',
            'title' => ['en' => 'Older animals', 'tr' => 'Yaşlı hayvanlar'],
            'summary' => ['en' => 'A double appointment, because they are slow and so are we.', 'tr' => 'İki randevu uzunluğunda, çünkü onlar yavaş, biz de öyle.'],
            'body' => [
                'en' => "From seven or eight years on, a visit every six months makes sense.\n\n## What we talk about\n\n- Stairs, jumping, getting up in the morning\n- Drinking more, eating less, sleeping differently\n- What still gives them joy\n\n## And at the end\n\nIf it is time to say goodbye, we tell you honestly and take the time you need. We can also come to your home.",
                'tr' => "Yedi sekiz yaşından sonra altı ayda bir gelmek iyi olur.\n\n## Neleri konuşuruz\n\n- Merdiven, zıplama, sabah ayağa kalkma\n- Daha çok su içmesi, daha az yemesi, farklı uyuması\n- Onu hâlâ neyin sevindirdiği\n\n## Ve sonunda\n\nVedalaşma zamanı geldiyse bunu açıkça söyler, size gereken vakti ayırırız. Evinize de gelebiliriz.",
            ],
            'duration' => 60,
        ],
    ],

    'team' => [
        [
            'name' => 'Vet. Hek. Nazlı Yelkovan',
            'slug' => ['en' => 'nazli-yelkovan', 'tr' => 'nazli-yelkovan'],
            'photo' => 'yelkovan.webp',
            'title' => ['en' => 'Vet, operations and cats', 'tr' => 'Veteriner hekim, ameliyat ve kediler'],
            'bio' => [
                'en' => 'Lets cats leave the carrier by themselves and waits as long as that takes. Her record is nineteen minutes.',
                'tr' => 'Kedilerin çantadan kendileri çıkmasını bekler, ne kadar sürerse sürsün. Rekoru on dokuz dakika.',
            ],
            'credentials' => ['en' => "Faculty of veterinary medicine, made-up university\n11 years in practice", 'tr' => "Veteriner fakültesi, uydurma üniversite\n11 yıllık veteriner hekim"],
        ],
        [
            'name' => 'Vet. Hek. Turgut Camgöz',
            'slug' => ['en' => 'turgut-camgoz', 'tr' => 'turgut-camgoz'],
            'photo' => 'camgoz.webp',
            'title' => ['en' => 'Vet, dogs and small animals', 'tr' => 'Veteriner hekim, köpekler ve küçük hayvanlar'],
            'bio' => [
                'en' => 'Grew up in a village with eleven dogs and one tortoise. The tortoise is still alive and comes in every spring.',
                'tr' => 'On bir köpekli, bir kaplumbağalı bir köyde büyüdü. Kaplumbağa hâlâ yaşıyor ve her bahar kontrole geliyor.',
            ],
            'credentials' => ['en' => "Faculty of veterinary medicine, made-up university\n28 years in practice", 'tr' => "Veteriner fakültesi, uydurma üniversite\n28 yıllık veteriner hekim"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => 'My cat will not go into the carrier.', 'tr' => 'Kedim taşıma çantasına girmiyor.'],
            'answer' => ['en' => 'Leave it open in the living room for a week, with a blanket inside. We have written down how it goes under "For the people". If nothing helps, call us.', 'tr' => 'Çantayı bir hafta salonda açık bırakın, içine bir battaniye koyun. Nasıl yapıldığını "İnsanları için" bölümünde yazdık. Olmazsa bizi arayın.'],
        ],
        [
            'question' => ['en' => 'My dog is afraid of other dogs.', 'tr' => 'Köpeğim öbür köpeklerden korkuyor.'],
            'answer' => ['en' => 'Write it in the note. You can wait in the car, and we call when the room is free.', 'tr' => 'Nota yazın. Arabada bekleyebilirsiniz, oda boşalınca ararız.'],
        ],
        [
            'question' => ['en' => 'What does it cost?', 'tr' => 'Ne kadar tutar?'],
            'answer' => ['en' => 'We tell you before we do anything. If there is a simpler way, we tell you that too.', 'tr' => 'Herhangi bir şey yapmadan önce söyleriz. Daha kolay bir yolu varsa onu da söyleriz.'],
        ],
        [
            'question' => ['en' => 'I found an injured street animal. Can I bring it?', 'tr' => 'Yaralı bir sokak hayvanı buldum, getirebilir miyim?'],
            'answer' => ['en' => 'Yes. Please call on the way so that we can get ready, and use a blanket, because pain makes even friendly animals bite.', 'tr' => 'Evet. Yola çıkınca arayın ki hazırlanalım. Battaniyeyle tutun, canı yanan uysal hayvan da ısırabilir.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'cat-in-the-carrier', 'tr' => 'kedi-tasima-cantasi'],
            'image' => 'carrier.webp',
            'title' => ['en' => 'How a cat gets into a carrier', 'tr' => 'Bir kedi çantaya nasıl girer'],
            'summary' => ['en' => 'Without gloves, plasters or tears.', 'tr' => 'Eldivensiz, yara bandısız, gözyaşısız.'],
            'body' => [
                'en' => "If the carrier only comes out before a visit to the vet, your cat knows exactly what it means.\n\n1. **Leave it out.** Door open, in a room your cat likes, for at least a week.\n2. **Make it smell like home.** A blanket your cat has slept on.\n3. **Feed next to it, then in it.** One step closer every day.\n4. **Close the door for a moment.** A treat, open again. Then a little longer.\n5. **On the day,** cover the carrier with a cloth and hold it from below, not by the handle.\n\n## If there is no time\n\nStand the carrier upright, opening on top, wrap your cat in a towel and lower it in backwards. Not elegant, but quick.",
                'tr' => "Çanta yalnız veterinere giderken ortaya çıkıyorsa kediniz ne demek olduğunu çok iyi bilir.\n\n1. **Ortada bırakın.** Kapağı açık, sevdiği bir odada, en az bir hafta.\n2. **Ev gibi koksun.** Üstünde uyuduğu bir battaniye koyun.\n3. **Önce yanında, sonra içinde besleyin.** Her gün bir adım yakın.\n4. **Kapağı bir an kapatın.** Ödül verin, açın. Sonra biraz daha uzun.\n5. **O gün** çantanın üstünü bezle örtün ve sapından değil altından tutun.\n\n## Vakit yoksa\n\nÇantayı ağzı yukarı gelecek biçimde dikin, kediyi havluya sarıp arkasıyla içeri indirin. Zarif değil ama hızlı.",
            ],
            'published_at' => '2026-11-17 09:00',
        ],
        [
            'slug' => ['en' => 'dogs-in-the-heat', 'tr' => 'sicakta-kopek'],
            'image' => 'summer.webp',
            'title' => ['en' => 'Dogs do not sweat like you do', 'tr' => 'Köpek sizin gibi terlemez'],
            'summary' => ['en' => 'What to do on hot days, and when it is an emergency.', 'tr' => 'Sıcak günlerde ne yapmalı, ne zaman acildir.'],
            'body' => [
                'en' => "Dogs cool themselves by panting. On a hot, humid day that is not always enough.\n\n## On hot days\n\n- Walk early and late. Put the back of your hand on the pavement: if you cannot hold it there for seven seconds, it is too hot for paws.\n- Shade and fresh water, everywhere.\n- **Never leave a dog in a car**, not even with the window open.\n\nFlat-nosed, old and heavy dogs have it hardest.\n\n## Heatstroke\n\nHeavy panting that does not stop, staggering, vomiting, dark red gums. Bring the dog into the shade, wet it with cool water, not ice, let air move over it, and call us while you are on your way. Every minute counts.",
                'tr' => "Köpek soluyarak serinler. Sıcak ve nemli günde bu her zaman yetmez.\n\n## Sıcak günlerde\n\n- Sabah erken, akşam geç gezdirin. Elinizin tersini asfalta koyun: yedi saniye tutamıyorsanız pati için de fazla sıcaktır.\n- Her yerde gölge ve taze su.\n- **Köpeği arabada bırakmayın**, camı açık olsa bile.\n\nBasık burunlu, yaşlı ve kilolu köpekler en çok zorlananlardır.\n\n## Sıcak çarpması\n\nDurmayan şiddetli soluma, sendeleme, kusma, koyu kırmızı diş etleri. Köpeği gölgeye alın, buzla değil serin suyla ıslatın, üstünden hava geçsin ve yola çıkarken bizi arayın. Her dakika önemlidir.",
            ],
            'published_at' => '2026-07-07 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Have it checked by a lawyer before you publish it.**\n\n## What we store\n\nWhen you book or send a message we store your name, phone number, email address if you give one, what you tell us about your animal, the time you chose and what you wrote.\n\n## Why\n\nOnly to answer you and to keep your appointment. We do not sell your details or use them for advertising.\n\n## How long\n\nAppointments and messages on this website are deleted automatically after the retention period set by the clinic.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce bir hukukçuya kontrol ettirin.**\n\n## Hangi bilgileri saklıyoruz\n\nRandevu aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, hayvanınız hakkında yazdıklarınızı, seçtiğiniz saati ve mesajınızı saklarız.\n\n## Neden\n\nYalnız size dönmek ve randevunuzu ayırmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki randevular ve mesajlar, kliniğin belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
