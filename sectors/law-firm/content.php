<?php

/*
| Demo content. Every person, address and number here is made up.
| The pictures in media/ were made with an image generator; the people in them do not exist.
| Pages and articles hold general information only and are no legal advice. Have a lawyer review them before real use.
| There are no prices, success rates, promises or client reviews on purpose: many countries, Türkiye included,
| restrict advertising by lawyers. Check the rules of your bar before you add any.
*/

return [

    'settings' => [
        'name' => ['en' => 'Article One', 'tr' => 'Birinci Madde'],
        'tagline' => ['en' => 'Law office, Ankara', 'tr' => 'Hukuk bürosu, Ankara'],
        'intro' => [
            'en' => 'What matters is in the small print. We read it, explain it and stand beside you.',
            'tr' => 'İşin aslı küçük yazıdadır. Biz okur, size anlatır ve yanınızda dururuz.',
        ],
        'meta_description' => [
            'en' => 'Law office in Ankara for renting, work, family, inheritance and contracts. Fees agreed in writing beforehand. Book a first meeting online.',
            'tr' => 'Ankara\'da hukuk bürosu: kira, iş, aile, miras ve sözleşmeler. Ücret önceden yazılı kararlaştırılır. İlk görüşme için internetten saat alın.',
        ],
        'address' => ['en' => 'Örnek Mah. Deneme Cad. No: 1, Çankaya, Ankara', 'tr' => 'Örnek Mah. Deneme Cad. No: 1, Çankaya, Ankara'],
        'directions' => [
            'en' => 'Second floor. The lift is old but it works. If stairs and old lifts are not for you, we come down or call.',
            'tr' => 'İkinci kat. Asansör eski ama çalışıyor. Merdiven de asansör de olmazsa biz ineriz ya da telefonda görüşürüz.',
        ],
        'about' => [
            'en' => 'A round table, four chairs that do not match, and a carafe of water. Nobody sits behind a desk here. We write our letters so that you understand them without us, and you get a copy of everything we send in your name.',
            'tr' => 'Yuvarlak bir masa, birbirine benzemeyen dört sandalye ve bir sürahi su. Burada kimse masanın arkasına geçmez. Yazılarımızı bize sormadan anlayacağınız gibi yazarız, adınıza gönderdiğimiz her şeyin bir örneği sizde olur.',
        ],
        'place_image' => 'office.webp',
        'phone' => '+90 555 000 00 00',
        'whatsapp' => null,
        'whatsapp_button' => false,
        'email' => 'hello@example.com',
        'locality' => 'Çankaya',
        'region' => 'Ankara',
        'country' => 'TR',
        'coordinates' => '39.9100, 32.8500',
        'notification_email' => null,
        'booking_question' => ['en' => 'Who is the other side?', 'tr' => 'Karşı taraf kim?'],
        'booking_question_required' => false,
        'slot_minutes' => 60,
        'booking_days' => 30,
        'booking_notice' => 240,
        'retention_months' => 6,
    ],

    // 1 = Monday ... 7 = Sunday
    'hours' => [
        1 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        2 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        3 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        4 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        5 => ['opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:00', 'break_ends_at' => '13:00'],
        6 => [],
        7 => [],
    ],

    'services' => [
        [
            'slug' => ['en' => 'renting', 'tr' => 'kira'],
            'title' => ['en' => 'Renting and owning a home', 'tr' => 'Kira ve konut'],
            'summary' => ['en' => 'Increases, deposits, repairs, moving out. For tenants and for landlords, never both in one case.', 'tr' => 'Artış, depozito, onarım, tahliye. Kiracıya da ev sahibine de bakarız, aynı işte ikisine birden asla.'],
            'body' => [
                'en' => "## Often asked\n\n- How far may the rent go up?\n- Who pays for the boiler?\n- What happens to the deposit?\n- Does the notice count?\n\n## Please bring\n\nThe contract with all its additions, payment slips of the last twelve months, letters and messages in the order they came.\n\n## Good to know\n\nIn Türkiye most rent disputes go to a mediator first. Many end there.",
                'tr' => "## Sık sorulanlar\n\n- Kira ne kadar artabilir?\n- Kombinin parasını kim öder?\n- Depozito ne olur?\n- Tahliye bildirimi geçerli mi?\n\n## Yanınızda getirin\n\nBütün ekleriyle sözleşme, son on iki ayın dekontları, yazılar ve mesajlar, geliş sırasıyla.\n\n## Bilmekte fayda var\n\nKira uyuşmazlıklarının çoğunda dava açmadan önce arabulucuya gidilir. Birçoğu orada biter.",
            ],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'work', 'tr' => 'is-hukuku'],
            'title' => ['en' => 'Work', 'tr' => 'İş hukuku'],
            'summary' => ['en' => 'Dismissal, overtime, a paper you are asked to sign today.', 'tr' => 'İşten çıkarma, fazla mesai, bugün imzalamanız istenen bir kâğıt.'],
            'body' => [
                'en' => "## If you were dismissed\n\nWrite down the date you were told and keep the letter. In Türkiye anyone who wants the job back has one month to go to a mediator.\n\n## If you are asked to sign\n\nYou may take a paper home to read. If you have to sign that you received it, write \"received\" and the date.\n\n## Please bring\n\nContract, payslips, bank statements, the letter, and a list of the hours you worked if you have one.",
                'tr' => "## İşten çıkarıldıysanız\n\nSize söylendiği günü yazın, bildirimi saklayın. İşe dönmek isteyen, arabulucuya bir ay içinde başvurmalıdır.\n\n## İmza isteniyorsa\n\nKâğıdı okumak için eve götürebilirsiniz. Aldığınıza dair imza gerekiyorsa \"tebellüğ ettim\" yazıp tarih atın.\n\n## Yanınızda getirin\n\nSözleşme, bordrolar, banka hesap özeti, bildirim, varsa çalıştığınız saatlerin listesi.",
            ],
            'duration' => 60,
            'by' => ['Av. Kerem Bent'],
        ],
        [
            'slug' => ['en' => 'family', 'tr' => 'aile-hukuku'],
            'title' => ['en' => 'Family', 'tr' => 'Aile hukuku'],
            'summary' => ['en' => 'Separation, children, maintenance. We speak quietly here.', 'tr' => 'Ayrılık, çocuklar, nafaka. Burada alçak sesle konuşuruz.'],
            'body' => [
                'en' => "You do not have to know yet what you want. The first meeting is there to sort things out.\n\n## What we talk about\n\n- Where the children live and when they see whom\n- Money for daily life\n- Home, savings and debts\n- Whether you can agree without a trial\n\n## If you are not safe\n\nCall 112, or 183 for the social support line in Türkiye. You do not need a lawyer for that, and it cannot wait for an appointment.",
                'tr' => "Ne istediğinizi şimdiden bilmek zorunda değilsiniz. İlk görüşme bunu toparlamak içindir.\n\n## Neleri konuşuruz\n\n- Çocuklar nerede kalacak, kimi ne zaman görecek\n- Günlük yaşam için para\n- Ev, birikim ve borçlar\n- Çekişmeden anlaşmak mümkün mü\n\n## Güvende değilseniz\n\n112'yi ya da ALO 183 Sosyal Destek Hattı'nı arayın. Bunun için avukat gerekmez, randevu da beklenmez.",
            ],
            'duration' => 60,
            'by' => ['Av. Nermin Fıkra'],
        ],
        [
            'slug' => ['en' => 'inheritance', 'tr' => 'miras'],
            'title' => ['en' => 'Inheritance', 'tr' => 'Miras'],
            'summary' => ['en' => 'Wills, shares, and what to do when debts are inherited too.', 'tr' => 'Vasiyet, paylar ve borç da miras kaldığında ne yapılacağı.'],
            'body' => [
                'en' => "## After a death\n\nDebts are inherited along with everything else. In Türkiye you can reject an inheritance within three months, so please do not leave this until the forty days and the paperwork are over.\n\n## Before\n\nA will can be short. It has to follow the form, or it may not count. We look at who has a share by law and what you may decide freely.\n\n## Please bring\n\nThe certificate of inheritance if there is one, title deeds, bank letters, known debts.",
                'tr' => "## Bir ölümden sonra\n\nMirasla birlikte borçlar da geçer. Miras üç ay içinde reddedilebilir, bu yüzden konuyu kırkı çıkana ve evrak bitene kadar bırakmayın.\n\n## Öncesinde\n\nVasiyetname kısa olabilir. Ama şekle uymazsa geçersiz sayılabilir. Yasaya göre kimin payı olduğuna ve neye serbestçe karar verebileceğinize bakarız.\n\n## Yanınızda getirin\n\nVarsa veraset ilamı, tapular, banka yazıları, bilinen borçlar.",
            ],
            'duration' => 60,
            'by' => ['Av. Nermin Fıkra'],
        ],
        [
            'slug' => ['en' => 'reading-a-contract', 'tr' => 'sozlesme-okuma'],
            'title' => ['en' => 'Reading a contract with you', 'tr' => 'Sözleşmeyi birlikte okumak'],
            'summary' => ['en' => 'We go through it line by line, with a yellow marker.', 'tr' => 'Satır satır, sarı bir kalemle.'],
            'body' => [
                'en' => "Rent, work, a loan, a building contractor, a franchise. Bring it before you sign.\n\n## What you get\n\n- What it says, in your own words\n- What is missing\n- What you should ask to have changed, and how to put it\n\nSometimes the answer is: this is fine, sign it.",
                'tr' => "Kira, iş, kredi, müteahhit, bayilik. İmzalamadan önce getirin.\n\n## Elinize ne geçer\n\n- Ne yazdığı, sizin sözlerinizle\n- Neyin eksik olduğu\n- Neyin değişmesini isteyeceğiniz ve bunu nasıl söyleyeceğiniz\n\nBazen yanıt şudur: Bunda sorun yok, imzalayın.",
            ],
            'duration' => 60,
        ],
        [
            'slug' => ['en' => 'small-businesses', 'tr' => 'kucuk-isletmeler'],
            'title' => ['en' => 'Small businesses', 'tr' => 'Küçük işletmeler'],
            'summary' => ['en' => 'Unpaid invoices, partners, staff, the lease of the shop.', 'tr' => 'Ödenmeyen fatura, ortaklık, çalışanlar, dükkânın kirası.'],
            'body' => [
                'en' => "## Often asked\n\n- A customer does not pay. What now?\n- We are friends and start a company. Do we need it in writing?\n- What has to be in an employment contract?\n- May the landlord of the shop do that?\n\nYou get templates you can use again without us.",
                'tr' => "## Sık sorulanlar\n\n- Müşteri ödemiyor, şimdi ne olacak?\n- Arkadaşız, birlikte şirket kuruyoruz. Yazılı olması gerekir mi?\n- İş sözleşmesinde neler bulunmalı?\n- Dükkân sahibi bunu yapabilir mi?\n\nBize ihtiyaç duymadan yeniden kullanabileceğiniz örnekler alırsınız.",
            ],
            'duration' => 60,
            'by' => ['Av. Kerem Bent'],
        ],
    ],

    'team' => [
        [
            'name' => 'Av. Nermin Fıkra',
            'slug' => ['en' => 'nermin-fikra', 'tr' => 'nermin-fikra'],
            'photo' => 'fikra.webp',
            'title' => ['en' => 'Lawyer, family and inheritance', 'tr' => 'Avukat, aile ve miras'],
            'bio' => [
                'en' => 'Lets people finish speaking. Writes with a fountain pen and has never used the word "hereinafter".',
                'tr' => 'İnsanların sözünü bitirmesini bekler. Dolma kalemle yazar, "işbu" sözcüğünü bugüne kadar hiç kullanmadı.',
            ],
            'credentials' => ['en' => "Faculty of law, made-up university\nMember of a made-up bar since 1998", 'tr' => "Hukuk fakültesi, uydurma üniversite\n1998'den beri uydurma bir baroya kayıtlı"],
        ],
        [
            'name' => 'Av. Kerem Bent',
            'slug' => ['en' => 'kerem-bent', 'tr' => 'kerem-bent'],
            'photo' => 'bent.webp',
            'title' => ['en' => 'Lawyer, work and business', 'tr' => 'Avukat, iş ve ticaret'],
            'bio' => [
                'en' => 'Worked in his parents\' grocery shop before he studied law. Still does sums in his head and reads every delivery note.',
                'tr' => 'Hukuk okumadan önce ailesinin bakkalında çalıştı. Hâlâ hesabı kafadan yapar, her irsaliyeyi okur.',
            ],
            'credentials' => ['en' => "Faculty of law, made-up university\nMember of a made-up bar since 2014", 'tr' => "Hukuk fakültesi, uydurma üniversite\n2014'ten beri uydurma bir baroya kayıtlı"],
        ],
    ],

    'faqs' => [
        [
            'question' => ['en' => '"Fee"', 'tr' => '"Ücret"'],
            'answer' => ['en' => 'What our work costs. It is agreed in writing before we start, together with court costs and what happens if things take longer. When you book we tell you what the first meeting costs.', 'tr' => 'İşimizin karşılığı. Başlamadan önce yazılı kararlaştırılır, yargılama giderleri ve iş uzarsa ne olacağı da yazılır. İlk görüşmenin ücretini saat alırken söyleriz.'],
        ],
        [
            'question' => ['en' => '"Secrecy"', 'tr' => '"Sır"'],
            'answer' => ['en' => 'Everything you tell us, also if you do not become a client. It stays here.', 'tr' => 'Bize anlattığınız her şey, işinizi bize vermeseniz bile. Burada kalır.'],
        ],
        [
            'question' => ['en' => '"The other side"', 'tr' => '"Karşı taraf"'],
            'answer' => ['en' => 'We ask for the name when you book, because we must not advise both sides. If we already know the other side, we tell you before you have told us anything.', 'tr' => 'Saat alırken adını sorarız, çünkü iki tarafa birden hizmet veremeyiz. Karşı tarafı zaten tanıyorsak, siz bir şey anlatmadan söyleriz.'],
        ],
        [
            'question' => ['en' => '"Winning"', 'tr' => '"Kazanmak"'],
            'answer' => ['en' => 'Nobody can promise that. We tell you what speaks for you, what speaks against you, and what we would do in your place.', 'tr' => 'Kimse söz veremez. Lehinize ne var, aleyhinize ne var, sizin yerinizde olsak ne yapardık, bunları söyleriz.'],
        ],
    ],

    'posts' => [
        [
            'slug' => ['en' => 'letter-from-the-court', 'tr' => 'resmi-zarf'],
            'image' => 'envelope.webp',
            'title' => ['en' => 'An official envelope: what to do first', 'tr' => 'Resmî bir zarf geldi: önce ne yapmalı'],
            'summary' => ['en' => 'Do not leave it lying there. The date counts, not the day you open it.', 'tr' => 'Kenara koymayın. Açtığınız gün değil, teslim aldığınız gün sayılır.'],
            'body' => [
                'en' => "Most people put an official letter aside, because it looks like trouble. That is understandable, and it is the most expensive mistake.\n\n1. **Write the date on the envelope.** The day it was handed over, not the day you opened it.\n2. **Keep the envelope.** It shows when and how the letter was delivered.\n3. **Look for three things:** who writes, what they want, by when.\n4. **Do not call the other side** while you are angry.\n5. **Show it to a lawyer the same week,** better the same day.\n\n## Why it is urgent\n\nIn Türkiye, for example, you have seven days to object to an ordinary payment order from the enforcement office. If you do nothing, the claim becomes final, even if you never owed the money.\n\n## Electronic notices\n\nIf you have an electronic notification address, a letter there counts as delivered after five days, whether you read it or not. Look in regularly.\n\n*This is general information and does not replace advice on your case.*",
                'tr' => "Çoğu kişi resmî yazıyı bir kenara koyar, çünkü dert gibi görünür. Anlaşılır bir şeydir, ama en pahalı hatadır.\n\n1. **Tarihi zarfın üstüne yazın.** Açtığınız günü değil, teslim aldığınız günü.\n2. **Zarfı saklayın.** Yazının ne zaman ve nasıl tebliğ edildiğini gösterir.\n3. **Üç şeye bakın:** Kim yazıyor, ne istiyor, ne zamana kadar.\n4. **Karşı tarafı** öfkeliyken aramayın.\n5. **Aynı hafta, mümkünse aynı gün** bir avukata gösterin.\n\n## Neden acele\n\nÖrneğin icra dairesinden gelen ilamsız takip ödeme emrine itiraz süresi yedi gündür. Hiçbir şey yapmazsanız, borcunuz hiç olmasa da takip kesinleşir.\n\n## Elektronik tebligat\n\nElektronik tebligat adresiniz varsa oraya gelen yazı, okumasanız da beşinci günün sonunda tebliğ edilmiş sayılır. Düzenli bakın.\n\n*Bu yazı genel bilgidir, sizin durumunuz için danışmanın yerini tutmaz.*",
            ],
            'published_at' => '2026-11-03 09:00',
        ],
        [
            'slug' => ['en' => 'handing-back-the-keys', 'tr' => 'anahtar-teslimi'],
            'image' => 'keys.webp',
            'title' => ['en' => 'Handing back the keys', 'tr' => 'Anahtarı teslim ederken'],
            'summary' => ['en' => 'Ten minutes with a phone and a pen save a lot of post.', 'tr' => 'Bir telefon ve bir kalemle on dakika, sonradan çok yazışmayı önler.'],
            'body' => [
                'en' => "The flat is empty, everyone is tired, and the keys change hands on the stairs. Months later nobody remembers what the wall looked like.\n\n## Before\n\n- Photograph every room, with daylight, and the meters with their numbers.\n- Pay the last bills or note the readings.\n\n## At the door\n\nWrite one page together:\n\n- date and address\n- number of keys\n- meter readings\n- what is damaged, and what is not\n- what happens with the deposit, and by when\n\nBoth sign, both get a copy.\n\n## If the other side does not come\n\nDo not simply leave the keys in the letterbox. Until they are handed over in a way you can prove, rent may still be due. Ask how to do it properly.\n\n*This is general information and does not replace advice on your case.*",
                'tr' => "Ev boş, herkes yorgun, anahtar merdivende el değiştirir. Aylar sonra duvarın nasıl olduğunu kimse hatırlamaz.\n\n## Öncesinde\n\n- Her odanın gün ışığında, sayaçların da rakamları görünecek biçimde fotoğrafını çekin.\n- Son faturaları ödeyin ya da endeksleri not edin.\n\n## Kapıda\n\nBirlikte bir sayfa yazın:\n\n- tarih ve adres\n- anahtar sayısı\n- sayaç endeksleri\n- neyin hasarlı olduğu, neyin olmadığı\n- depozitonun ne zaman, nasıl geri verileceği\n\nİkiniz de imzalayın, birer örneği sizde kalsın.\n\n## Karşı taraf gelmiyorsa\n\nAnahtarı posta kutusuna bırakıp gitmeyin. Teslim ettiğinizi ispatlayana kadar kira işlemeye devam edebilir. Doğrusunun nasıl yapıldığını sorun.\n\n*Bu yazı genel bilgidir, sizin durumunuz için danışmanın yerini tutmaz.*",
            ],
            'published_at' => '2026-09-15 09:00',
        ],
    ],

    'pages' => [
        [
            'key' => 'privacy',
            'slug' => ['en' => 'privacy', 'tr' => 'aydinlatma-metni'],
            'title' => ['en' => 'Privacy notice', 'tr' => 'Aydınlatma metni'],
            'body' => [
                'en' => "**This is a template. Check it before you publish it.**\n\n## What we store\n\nWhen you book or send a message we store your name, phone number, email address if you give one, the subject and time you chose, the name of the other side if you give it, and what you wrote. Please leave out details of your case.\n\n## Why\n\nOnly to answer you, to keep your appointment and to make sure that we do not already advise the other side. We do not sell your details or use them for advertising.\n\n## How long\n\nAppointments and messages on this website are deleted automatically after the retention period set by the office.\n\n## Map\n\nThe map comes from another service and loads only when you open it. That service then sees your IP address.\n\n## Your rights\n\nYou can ask to see, correct or delete your details at any time. Use the contact details on this site.",
                'tr' => "**Bu metin bir şablondur. Yayınlamadan önce kontrol edin.**\n\n## Hangi bilgileri saklıyoruz\n\nSaat aldığınızda ya da mesaj gönderdiğinizde adınızı, telefonunuzu, verdiyseniz e-posta adresinizi, seçtiğiniz konuyu ve saati, yazdıysanız karşı tarafın adını ve mesajınızı saklarız. Lütfen işinizin ayrıntılarını yazmayın.\n\n## Neden\n\nYalnız size dönmek, görüşmenizi ayırmak ve karşı tarafa zaten hizmet verip vermediğimize bakmak için. Bilgilerinizi satmaz, reklam için kullanmayız.\n\n## Ne kadar süre\n\nBu sitedeki randevular ve mesajlar, büronun belirlediği saklama süresi sonunda kendiliğinden silinir.\n\n## Harita\n\nHarita başka bir hizmetten gelir ve yalnız siz açınca yüklenir. O zaman bu hizmet IP adresinizi görür.\n\n## Haklarınız\n\n6698 sayılı Kanun kapsamında bilgilerinizi görmeyi, düzeltilmesini ya da silinmesini isteyebilirsiniz. Bunun için bu sitedeki iletişim bilgilerini kullanın.",
            ],
        ],
    ],
];
