# Sektör paketi hazırlama

[English](creating-a-sector-pack.md)

Paket, çekirdeği tek bir mesleğin sitesine dönüştürür. Şununla başlayın:

```bash
php artisan sector:make firin
```

```text
sectors/firin/
  sector.php          ad, schema.org türü, modüller, metinler
  content.php         İngilizce ve Türkçe örnek içerik
  media/              isteğe bağlı örnek görseller
  public/theme.css    renkler ve ek stiller
  public/icon.svg     tarayıcı sekmesi simgesi
  lang/               panel ve e-postalar için isteğe bağlı metinler
  views/              isteğe bağlı sayfa tasarımları
```

Görmek için o pakete geçin. **Bu komut yerel sitenizin içeriğini siler**, yönetici hesapları kalır.

```bash
php artisan sector:use firin
```

`public/` içindeki dosyaları değiştirince `php artisan sector:publish` çalıştırın.

## Metinler

`lang/en/site.php` içindeki her metin `labels` altında değiştirilebilir. Noktalı anahtarı kullanın:

```php
'labels' => [
    'en' => ['team' => 'Bakers', 'services' => 'From the oven'],
    'tr' => ['team' => 'Ustalarımız', 'services' => 'Fırından çıkanlar'],
],
```

Panelin ve e-postaların metinleri de değişebilir: yalnız değiştirdiğiniz anahtarları `lang/tr/admin.php`, `lang/tr/mail.php` ve aynı biçimde `lang/en/` içine yazın. Örnek: "randevu" yerine "rezervasyon" diyen [restoran paketi](../sectors/restaurant/lang).

## Modüller

Şimdilik tek modül `appointments`. Kaldırırsanız randevu sayfaları, düğmeleri ve paneldeki bölüm kaybolur.

## Fiyat ve süre

Hizmete `price` (her dilde serbest metin) ve dakika olarak `duration` verebilirsiniz. İnternetten randevu bu kadar zamanı boş tutar, süreyi `slot_minutes` değerine uygun seçin.

Bir hizmeti herkes yapmıyorsa yapanların adını `by` içine yazın, örneğin `'by' => ['Mine Soyluer']`. Randevuda yalnız bu kişiler çıkar. Herkes yapıyorsa hiç yazmayın. İşletme sahibi bunu panelden değiştirebilir.

`category` (her dilde metin) hizmetleri bir başlık altında toplar. Aynı başlığı taşıyanlar, menüdeki gibi bir arada durur.

## Masa rezervasyonu

`sector.php` içindeki `'booking' => 'tables'` randevuyu masa rezervasyonuna çevirir: ziyaretçi kaç kişi olduğunu söyler, hizmet seçmeden yeterince büyük bir masa alır. Ekip kayıtları masalardır, her birinin sandalye sayısı `seats` alanındadır. `visit_minutes` ayarı masanın ne kadar ayrılacağını belirler.

## Kendi randevu sorunuz

`booking_question` (her dilde metin) ve `booking_question_required` ayarları randevu formuna bir soru ekler. Veteriner hangi hayvanın geldiğini sorar. Yanıt panelde randevunun yanında durur, işletme sahibi soruyu değiştirebilir.

## Acil durumlar

`'urgent' => true` pakete "Acil durumda 112'yi arayın" gibi bir not ekler, `'urgent' => 'call'` yanına telefon numarasını da koyar. Metni `urgent.title` ve `urgent.text` etiketlerine yazın, yerine `@include('site.partials.urgent')` koyun. İşletme sahibi notu değiştirebilir ya da kapatabilir.

## Arama motorları

`schema_type`, schema.org'daki bir türdür. `schema` altındaki bir fonksiyon buna bilgi ekleyebilir:

```php
'schema' => fn () => ['hasMenu' => lroute('services.index')],
```

## Renkler

`theme.css`, `public/css/site.css` dosyasının kullandığı değişkenleri belirler. Çoğu zaman bu yeter. Metin karşıtlığı en az 4.5:1 olsun.

## Görseller

Örnek görselleri `media/` klasörüne koyun (WebP, mümkünse 200 KB altı) ve dosya adını `content.php` içinde kullanın: hizmet ve yazılarda `image`, ekipte `photo`, ayarlarda `cover_image` ve `place_image`. Kurulum bunları yüklenen dosyaların arasına kopyalar, işletme sahibi panelden değiştirebilir.

## Sayfa tasarımları

`views/` içindeki bir dosya, `resources/views/site/` içindeki aynı adlı ortak dosyanın yerine geçer. Mümkünse küçük bir parçayı değiştirin: `views/partials/hero.blade.php` ana sayfanın üst bölümü, `views/partials/member.blade.php` ekipten bir kişidir. Ana sayfa bölümleri panelde seçilen sıraya göre dizer, o dosyayı olduğu gibi bırakın. [Doktor paketi](../sectors/doctor) bu iki parçayı değiştiriyor. [Berber paketi](../sectors/barber) ayrıca `partials/service-list.blade.php` dosyasını fiyat tabelasına çeviriyor ve kendi yazı tipini `public/fonts/` içinde getiriyor. [Güzellik salonu paketi](../sectors/beauty-salon) `theme.css` içinde her hizmete kendi rengini veriyor.

İki kural:

- Satır içi `<script>` ve `style=""` yok. Güvenlik ilkesi engeller.
- Sayfalar JavaScript olmadan çalışmalı.

## İyi bir paket

Mesleğe özgü olanı düşünün. Doktor paketi muayenehane kapısındaki emaye tabelaya benziyor, önce boş saatleri gösteriyor ve acil durumda 112'yi aramayı söylüyor. Berber paketinde dışarıda çizgili direk, içeride fiyat tabelası var. Güzellik salonu, her bakım için bir tane, on ojeli tırnakla açılıyor. Restoran salonunu yukarıdan gösteriyor, her masaya tıklanabiliyor. Diş hekimi otuz iki dişli bir gülüşle açılıyor. Veterinerde hayvanlar yan yana duruyor, sayfada pati izleri var. Oto tamircide vites kolu işleri açıyor, geri vites atölyeyi arıyor. Hukuk bürosu sözleşme gibi okunuyor, maddeleri numaralı, sarı bir işaret kalemi var. Fırının ihtiyacı başka.

## Proje sitesinde

Kabul edilen paketin [proje sitesinde](https://enezmeric.github.io/sectorkit/tr/) kendi sayfası ve canlı demosu olur. İsterseniz metinlerini `website/content.php` içindeki `packs` bölümüne ekleyin.

## Pull request açmadan önce

- Her şey sizin emeğiniz ya da lisansı MIT ile dağıtıma izin veriyor. Kaynağını yazın; görseller de dahil, yapay zekâyla üretildiyse belirtin. Ücretli tema ve elden ele satılan script kodu kabul edilmez.
- Kişiler, adresler, telefonlar uydurma ve öyle olduğu belli. E-posta için `example.com` kullanın. Uydurma müşteri yorumu koymayın.
- İki dil de eksiksiz.
- Telefonda ve bilgisayarda baktınız.
- `composer test` ve `vendor/bin/pint --test` geçiyor.
