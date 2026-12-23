# SectorKit

**Yerel işletmeler için ücretsiz, açık kaynak web sitesi: internetten randevu, yönetim paneli ve hazır sektör paketleri. Laravel ile yazıldı. Türkçe ve İngilizce.**

[English](README.md) · [Sektör paketi hazırlama](docs/creating-a-sector-pack.tr.md) · [Katkı verin](CONTRIBUTING.md)

![Doktor ve klinik paketinin ana sayfası](docs/images/doctor-home-tr.png)

İlk paket bir **doktor ve klinik sitesi**. Görseldeki kişi, adres ve telefon uydurmadır.

## Kurulum

PHP 8.3 ya da üstü (SQLite eklentisiyle) ve [Composer](https://getcomposer.org) yeterli. Node, derleme adımı ya da veritabanı sunucusu gerekmez.

```bash
git clone https://github.com/enezmeric/sectorkit.git
cd sectorkit
composer setup
php artisan serve
```

`composer setup` yönetici e-postası ve şifresi sorar; hazır bir hesap yoktur. Site `http://localhost:8000`, panel `/admin` adresinde açılır.

## Neler var

- **İnternetten randevu.** Boş saatler çalışma saatlerinden, aralardan ve kapalı günlerden hesaplanır. Aynı saate ikinci randevuyu veritabanı kabul etmez.
- **Yönetim paneli.** Randevular, mesajlar, hizmetler, ekip, yazılar, sorular, sayfalar, çalışma saatleri ve ayarlar. Telefonda da kullanılır.
- **İki dil.** Her dilin kendi adresi var (`/tr/hizmetler`, `/en/services`) ve sayfalar `hreflang` ile birbirine bağlı.
- **Arama motorları ve yapay zekâ asistanları için hazır.** Site haritası, schema.org verisi ve içeriğinizden üretilen `llms.txt`.
- **Gizlilik.** Takip kodu ve dışarıya giden istek yok. Eski talepler kendiliğinden silinir.
- **Hızlı ve sade sayfalar.** Yalın HTML ve CSS. Ziyaretçi tarafı hiç JavaScript istemez.

| Randevu | Yönetim paneli |
| --- | --- |
| ![Randevu sayfası](docs/images/booking.png) | ![Bir hizmeti iki dilde düzenleme](docs/images/admin.png) |

## Sektör paketleri

Paket tek bir klasördür: metinler, örnek içerik, renkler ve istenirse özel sayfa tasarımı. Çekirdek hep aynı kalır.

| Paket | Durum |
| --- | --- |
| Doktor / klinik | Hazır |
| Berber, hukuk bürosu, restoran, tamirci, sizinki? | [Katkıya açık](https://github.com/enezmeric/sectorkit/issues) |

```bash
php artisan sector:make berber
```

Sonrası için: [Sektör paketi hazırlama](docs/creating-a-sector-pack.tr.md). Çekirdeğe dokunmadan paket yapabilirsiniz.

## Yayına alma

1. Web sunucusunu `public` klasörüne yönlendirin.
2. `.env` içinde `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ve `MAIL_*` bilgilerini girin. Girene kadar e-postalar yalnız günlüğe yazılır.
3. `php artisan optimize` çalıştırın ve eski taleplerin silinmesi için zamanlayıcıyı ekleyin:
   `* * * * * cd /sitenin/yolu && php artisan schedule:run`
4. Örnek içeriği değiştirin. Aydınlatma metnini hukukçuya, sağlık yazılarını hekime kontrol ettirin.

Tek işletme için SQLite yeter. MySQL ya da PostgreSQL için kurulumdan önce `DB_CONNECTION` değerini değiştirin. Testler SQLite üzerinde koşar.

## Bilmeniz gerekenler

- Randevu yalnız ad ve telefon saklar. Hasta kayıt sistemi değildir.
- İnternetten ödeme yoktur.
- Güvenlik açığı bulduysanız [SECURITY.md](SECURITY.md) dosyasındaki yoldan, herkese açık yazmadan bildirin.

## Katkı verin

Yeni paketler, çeviriler, düzeltmeler ve tasarım fikirleri bekliyoruz; ilk kez katkı verecekler de dahil. [CONTRIBUTING.md](CONTRIBUTING.md) ya da [başlangıç görevleri](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue) iyi bir başlangıç. Türkçe yazabilirsiniz. İşinize yaradıysa yıldız vermeniz başkalarının da bulmasını sağlar.

## Lisans

[MIT](LICENSE). Müşteri işlerinde ve ticari projelerde kullanabilirsiniz. Familjen Grotesk ve Hanken Grotesk yazı tipleri [SIL Open Font License](public/fonts) ile gelir.
