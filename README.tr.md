# SectorKit

**Yerel işletmeler için ücretsiz, açık kaynak web sitesi: internetten randevu, fiyat listesi, yönetim paneli ve hazır sektör paketleri. Şimdilik berber, kuaför ve güzellik salonu, restoran, diş hekimi, veteriner, oto tamirci, hukuk bürosu, nakliyat firması, temizlik şirketi, tadilat ve teknik servis, doktor ve klinikler için. Laravel ile yazıldı. Türkçe ve İngilizce.**

**[Canlı demoyu deneyin](https://enezmeric.github.io/sectorkit/tr/)** · [English](README.md) · [Sektör paketi hazırlama](docs/creating-a-sector-pack.tr.md) · [Katkı verin](CONTRIBUTING.md)

| Berber sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/barber/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/barber/admin-tr/) | Güzellik salonu sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/beauty-salon/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/beauty-salon/admin-tr/) | Doktor ve klinik sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/doctor/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/doctor/admin-tr/) |
| --- | --- | --- |
| ![Berber paketinin ana sayfası: çalışan berber, çizgili direk, randevu düğmesi](docs/images/barber-home-tr.webp) | ![Güzellik salonu paketinin ana sayfası: her bakım için bir tane, on ojeli tırnak](docs/images/salon-home-tr.webp) | ![Doktor ve klinik paketinin ana sayfası](docs/images/home-tr.webp) |
| **Restoran sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/restaurant/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/restaurant/admin-tr/)** | **Diş hekimi sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/dentist/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/dentist/admin-tr/)** | **Veteriner sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/veterinarian/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/veterinarian/admin-tr/)** |
| ![Restoran paketinin ana sayfası: yukarıdan görünen yedi masa](docs/images/restaurant-home-tr.webp) | ![Diş hekimi paketinin ana sayfası: otuz iki dişli kocaman bir gülüş](docs/images/dentist-home-tr.webp) | ![Veteriner paketinin ana sayfası: çoban köpeğinden muhabbet kuşuna yan yana hayvanlar](docs/images/veterinarian-home-tr.webp) |
| **Oto tamir sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/car-repair/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/car-repair/admin-tr/)** | **Hukuk bürosu sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/law-firm/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/law-firm/admin-tr/)** | **Nakliyat sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/moving-company/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/moving-company/admin-tr/)** |
| ![Oto tamir paketinin ana sayfası: vitesleri işleri açan bir vites kolu](docs/images/car-repair-home-tr.webp) | ![Hukuk bürosu paketinin ana sayfası: büyüyen küçük yazı, son sözcükler sarıyla işaretli](docs/images/law-firm-home-tr.webp) | ![Nakliyat paketinin ana sayfası: katları hizmetler olan bir ev, dışında asansör](docs/images/moving-company-home-tr.webp) |
| **Temizlik şirketi sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/cleaning-company/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/cleaning-company/admin-tr/)** | **Tadilat ve teknik servis sitesi: [demo](https://enezmeric.github.io/sectorkit/demo/home-repair/tr/), [panel](https://enezmeric.github.io/sectorkit/demo/home-repair/admin-tr/)** | **Sizin işiniz? [Paketini yapın](docs/creating-a-sector-pack.tr.md)** |
| ![Temizlik paketinin ana sayfası: tozlu cama parmakla yazılmış ad ve bir çekçek](docs/images/cleaning-company-home-tr.webp) | ![Tadilat paketinin ana sayfası: her hizmet için bir alet asılı delikli pano](docs/images/home-repair-home-tr.webp) | |

**Kurduğunuzda bu siteyi elde edersiniz**; örnek içerikle dolu gelir, panelden kendinizinkiyle değiştirirsiniz. Kişiler, adresler ve telefonlar uydurmadır, fotoğraflar yapay zekâyla üretildi.

| Yönetim paneli | Ayarlar: bölümleri açın, kapatın, yerini değiştirin |
| --- | --- |
| ![Randevular ve yapılacaklar listesiyle yönetim paneli](docs/images/panel.webp) | ![Ana sayfanın her bölümü için anahtar](docs/images/panel-settings.webp) |
| **Hizmetler** | **Randevu: hizmet, kişi, boş saatler** |
| ![Fotoğraflı hizmet listesi](docs/images/panel-services.webp) | ![Hizmetleri, fiyatları, berberleri ve boş saatleri gösteren randevu sayfası](docs/images/booking.webp) |

Panel Türkçe de kullanılır.

<details>
<summary>Sayfaların tamamı ve telefondaki hâli</summary>

<img src="docs/images/barber-full.webp" width="560" alt="Fiyat listesiyle berber ana sayfasının tamamı"> <img src="docs/images/barber-phone.webp" width="230" alt="Telefonda berber ana sayfası">

<img src="docs/images/salon-full.webp" width="560" alt="Renk kartelası gibi dizilmiş bakımlarla güzellik salonu ana sayfasının tamamı"> <img src="docs/images/salon-phone.webp" width="230" alt="Telefonda güzellik salonu ana sayfası">

<img src="docs/images/restaurant-full.webp" width="560" alt="Menüsüyle restoran ana sayfasının tamamı"> <img src="docs/images/restaurant-phone.webp" width="230" alt="Telefonda restoran ana sayfası">

<img src="docs/images/dentist-full.webp" width="560" alt="Diş hekimi ana sayfasının tamamı"> <img src="docs/images/dentist-phone.webp" width="230" alt="Telefonda diş hekimi ana sayfası">

<img src="docs/images/veterinarian-full.webp" width="560" alt="Veteriner ana sayfasının tamamı"> <img src="docs/images/veterinarian-phone.webp" width="230" alt="Telefonda veteriner ana sayfası">

<img src="docs/images/car-repair-full.webp" width="560" alt="Oto tamir ana sayfasının tamamı"> <img src="docs/images/car-repair-phone.webp" width="230" alt="Telefonda oto tamir ana sayfası">

<img src="docs/images/law-firm-full.webp" width="560" alt="Hukuk bürosu ana sayfasının tamamı"> <img src="docs/images/law-firm-phone.webp" width="230" alt="Telefonda hukuk bürosu ana sayfası">

<img src="docs/images/moving-company-full.webp" width="560" alt="Nakliyat ana sayfasının tamamı"> <img src="docs/images/moving-company-phone.webp" width="230" alt="Telefonda nakliyat ana sayfası">

<img src="docs/images/cleaning-company-full.webp" width="560" alt="Temizlik şirketi ana sayfasının tamamı"> <img src="docs/images/cleaning-company-phone.webp" width="230" alt="Telefonda temizlik şirketi ana sayfası">

<img src="docs/images/home-repair-full.webp" width="560" alt="Tadilat ana sayfasının tamamı"> <img src="docs/images/home-repair-phone.webp" width="230" alt="Telefonda tadilat ana sayfası">

<img src="docs/images/home-full.webp" width="560" alt="Ana sayfanın tamamı"> <img src="docs/images/phone.webp" width="230" alt="Telefonda ana sayfa"> <img src="docs/images/phone-panel.webp" width="230" alt="Telefonda yönetim paneli">

</details>

## Kurulum

### 1. PHP ve Composer

PHP 8.3 ya da üstü (SQLite eklentisiyle) ve [Composer](https://getcomposer.org) yeterli. Node, derleme adımı ya da veritabanı sunucusu gerekmez.

İlk kez mi kuruyorsunuz? [Laravel Herd](https://herd.laravel.com) ikisini de macOS ve Windows'a normal bir program gibi kurar. `php -v` ve `composer -V` yazarak kontrol edin.

### 2. İndirin ve başlatın

```bash
git clone https://github.com/enezmeric/sectorkit.git
cd sectorkit
composer setup
php artisan serve
```

`composer setup` doktor paketiyle başlar. Başka bir paket için, örneğin `barber`, `beauty-salon`, `restaurant`, `dentist`, `veterinarian`, `car-repair`, `law-firm`, `moving-company`, `cleaning-company` ya da `home-repair`, bir kez şunu çalıştırın:

```bash
php artisan sector:use barber
```

### 3. Açın

| | Adres |
| --- | --- |
| Site | <http://localhost:8000> |
| Yönetim paneli | <http://localhost:8000/admin> |

**Deneme girişi: `admin` / `admin`**

Bu şifreyi herkes bilir, o yüzden yalnız kendi bilgisayarınızda çalışır; gerçek sunucuda kabul edilmez. Kendi şifrenizi panelde **Hesap** bölümünden ya da `php artisan sector:admin` komutuyla belirleyin.

### 4. Kendinize uyarlayın

Panel kısa bir listeyle açılır: şifreniz, işletme adı, fotoğraflar, e-posta ve aydınlatma metni.

## Yapay zekâ asistanına yaptırın

Bunlardan birini Claude Code, Codex, Cursor ya da bilgisayarınızda çalışabilen başka bir asistana yapıştırın. Önce köşeli parantezleri doldurun. Projenin nasıl çalıştığını [AGENTS.md](AGENTS.md) dosyasından öğrenir.

**Bir işletme için site kurun**

```text
https://github.com/enezmeric/sectorkit adresindeki SectorKit'i bilgisayarıma kur, önce AGENTS.md dosyasını oku.
İşletmem [berber], adı [ad], yeri [şehir]. Uygun sektör paketini seç ve siteyi başlat.
Sonra fotoğrafları, fiyatları ve çalışma saatlerini nereden değiştireceğimi ve yayına almadan önce ne kaldığını göster.
```

**Yeni bir meslek için paket hazırlayın**

```text
https://github.com/enezmeric/sectorkit deposunu klonla, AGENTS.md ve docs/creating-a-sector-pack.tr.md dosyalarını oku.
[Fırın] için Türkçe ve İngilizce bir sektör paketi hazırla. php artisan sector:make [firin] ile başla.
Bu mesleğin ziyaretçisi önce neyi arar, düşün; ana sayfanın üst bölümünü buna göre tasarla.
Yalnız uydurma kişiler ve kendi ya da özgür lisanslı görseller kullan. composer test çalıştır, pull request'ten önce sonucu bana göster.
```

## Neler var

- **İnternetten randevu.** Boş saatler çalışma saatlerinden, aralardan ve kapalı günlerden hesaplanır. İki saatlik hizmet iki saat yer tutar; çakışan randevuyu veritabanı kabul etmez. Ziyaretçi randevusunu takvimine ekleyebilir.
- **Doğru kişi.** Bir hizmeti kimin yaptığını seçin, randevuda yalnız o kişiler çıksın.
- **Masa rezervasyonu.** Restoran salonunu gösterir, misafir kişi sayısına uyan masayı ayırtır.
- **Teklif talepleri.** Sabit fiyatı olmayan işler için: Ziyaretçi işi anlatır, siz panelden fiyatı yazıp e-postayla ya da WhatsApp'tan gönderirsiniz. Soruları siz belirlersiniz.
- **Fiyat listesi.** Her hizmetin fiyatı ve süresi sitede ve randevu alırken görünür.
- **Her şeyi yöneten panel.** Randevular, teklif talepleri, mesajlar, hizmetler, ekip, yazılar, sorular, sayfalar, çalışma saatleri ve panele girebilecek kişiler. Telefonda da kullanılır.
- **Aç / kapat anahtarları.** Ana sayfa bölümleri ve sırası, menü bağlantıları, internetten randevu, mesaj formu, diller, bayraklar, renk, logo, fotoğraflar ve metinler. Kod gerekmez.
- **WhatsApp butonu.** Her sayfada sabit durur, numaranız ve hazır yazılmış mesajınızla açılır.
- **İki dil.** Her dilin kendi adresi var (`/tr/hizmetler`, `/en/services`), sayfalar `hreflang` ile birbirine bağlı, menüde bayraklar görünür.
- **Arama motorları ve yapay zekâ asistanları için hazır.** Site haritası, schema.org verisi ve içeriğinizden üretilen `llms.txt`.
- **Yerel arama.** Harita, yol tarifi, hizmet bölgeleri, Google İşletme Profili ve sosyal medya bağlantıları; arama motorları hepsini okuyabilir. Paneldeki kontrol listesi neyin eksik olduğunu gösterir.
- **Gizlilik.** Takip kodu ve dışarıya giden istek yok. Harita ancak ziyaretçi açınca yüklenir. Eski talepler kendiliğinden silinir.
- **Hızlı ve sade sayfalar.** Yalın HTML ve CSS. Ziyaretçi tarafı hiç JavaScript istemez.

## Sektör paketleri

Paket tek bir klasördür: metinler, örnek içerik, fotoğraflar, renkler ve istenirse özel sayfa tasarımı. Çekirdek ve yönetim paneli her sektörde aynıdır.

| Paket | Durum |
| --- | --- |
| [Berber / kuaför](sectors/barber): fiyat tabelası, koltuklar, damat ve çocuk tıraşı | Hazır |
| [Kuaför ve güzellik salonu](sectors/beauty-salon): on oje renginde on bakım, işin ustaları | Hazır |
| [Restoran / kafe](sectors/restaurant): masaları seçilen salon planı, bölümlü menü | Hazır |
| [Diş hekimi](sectors/dentist): otuz iki diş, diş ağrısı notu, seans sayıları | Hazır |
| [Veteriner](sectors/veterinarian): yan yana hayvanlar, acil notu, hangi hayvanın geldiğini sorar | Hazır |
| [Oto tamirci](sectors/car-repair): vites kolu, yolda kalanlar için not, marka, model ve plaka sorusu | Hazır |
| [Hukuk bürosu](sectors/law-firm): numaralı maddeleriyle bir sözleşme, süre notu, karşı tarafı sorar | Hazır |
| [Nakliyat firması](sectors/moving-company): dışında asansörü olan bir ev; kat, oda ve taşınma günü soran teklif formu | Hazır |
| [Temizlik şirketi](sectors/cleaning-company): tozlu cama parmakla yazılmış ad; metrekare ve sıklık soran teklif formu | Hazır |
| [Tadilat ve teknik servis](sectors/home-repair): her hizmete bir alet asılı pano, su kaçağı notu, hem randevu hem teklif | Hazır |
| [Doktor / klinik](sectors/doctor): ilk boş saatler, acil durum notu | Hazır |
| Fırın, terzi, çiçekçi, spor salonu, sizinki? | [Katkıya açık](https://github.com/enezmeric/sectorkit/issues) |

```bash
php artisan sector:use barber    # paketi değiştirir, şu anki içeriğin yerine geçer
php artisan sector:make firin    # yeni paket başlatır
```

Yeni paket için: [Sektör paketi hazırlama](docs/creating-a-sector-pack.tr.md). Çekirdeğe dokunmadan paket yapabilirsiniz.

## Yayına alma

1. Web sunucusunu `public` klasörüne yönlendirin.
2. `.env` içinde `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ve `MAIL_*` bilgilerini girin. Girene kadar e-postalar yalnız günlüğe yazılır.
3. `php artisan sector:admin` ile kendi e-posta ve şifrenizi belirleyin. Deneme girişi de silinir.
4. `php artisan optimize` çalıştırın ve eski taleplerin silinmesi için zamanlayıcıyı ekleyin:
   `* * * * * cd /sitenin/yolu && php artisan schedule:run`
5. Örnek içeriği ve fotoğrafları değiştirin, sonra paneldeki **Yerel arama** listesini tamamlayın. Aydınlatma metnini hukukçuya, sağlık yazılarını hekime kontrol ettirin.

Tek işletme için SQLite yeter. MySQL ya da PostgreSQL için kurulumdan önce `DB_CONNECTION` değerini değiştirin. Test paketi CI'da SQLite, MySQL 8 ve PostgreSQL üzerinde çalışır.

## Bilmeniz gerekenler

- Randevu yalnız ad ve telefon saklar. Hasta kayıt sistemi değildir.
- İnternetten ödeme yoktur. Fiyatlar görünür, müşteri size doğrudan öder.
- Güvenlik açığı bulduysanız [SECURITY.md](SECURITY.md) dosyasındaki yoldan, herkese açık yazmadan bildirin.

## Katkı verin

Yeni paketler, çeviriler, düzeltmeler ve tasarım fikirleri bekliyoruz; ilk kez katkı verecekler de dahil. [CONTRIBUTING.md](CONTRIBUTING.md) ya da [başlangıç görevleri](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue) iyi bir başlangıç. Türkçe yazabilirsiniz. İşinize yaradıysa yıldız vermeniz başkalarının da bulmasını sağlar.

| Vaktim | Nereden başlamalı |
| --- | --- |
| 10 dakika | [Demoyu](https://enezmeric.github.io/sectorkit/tr/) telefonunuzda deneyin, anlaşılmayan yeri [yazın](https://github.com/enezmeric/sectorkit/issues/new/choose) |
| Bir akşam | [Başlangıç görevi](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue) ya da yeni bir dil |
| Bir hafta sonu | [Sektör paketi](https://github.com/enezmeric/sectorkit/labels/sector%20pack). Proje sitesinde kendi sayfası ve canlı demosu olur |

### Katkı verenler

[![Katkı verenler](https://contrib.rocks/image?repo=enezmeric/sectorkit)](https://github.com/enezmeric/sectorkit/graphs/contributors)

## Lisans

[MIT](LICENSE). Müşteri işlerinde ve ticari projelerde kullanabilirsiniz. Örnek fotoğrafları da kullanabilirsiniz, gerçek kimseyi göstermezler. Familjen Grotesk, Hanken Grotesk, Sofia Sans, Yeseva One, Sansita, Baloo 2, Coustard, Saira Condensed, Newsreader, Big Shoulders Stencil, Playpen Sans ve Bricolage Grotesque yazı tipleri SIL Open Font License ile gelir.
