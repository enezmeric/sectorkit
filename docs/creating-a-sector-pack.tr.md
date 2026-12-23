# Sektör paketi hazırlama

[English](creating-a-sector-pack.md)

Paket, çekirdeği tek bir mesleğin sitesine dönüştürür. Şununla başlayın:

```bash
php artisan sector:make berber
```

```text
sectors/berber/
  sector.php          ad, schema.org türü, modüller, metinler
  content.php         İngilizce ve Türkçe örnek içerik
  media/              isteğe bağlı örnek görseller
  public/theme.css    renkler ve ek stiller
  public/icon.svg     tarayıcı sekmesi simgesi
  views/              isteğe bağlı sayfa tasarımları
```

Görmek için `.env` içinde `SECTOR=berber` yazıp aşağıdaki iki komutu çalıştırın. **İlki yerel sitenizin içeriğini siler.**

```bash
php artisan migrate:fresh
php artisan sector:install
```

`public/` içindeki dosyaları değiştirince `php artisan sector:publish` çalıştırın.

## Metinler

`lang/en/site.php` içindeki her metin `labels` altında değiştirilebilir. Noktalı anahtarı kullanın:

```php
'labels' => [
    'en' => ['team' => 'Barbers', 'appointment.who' => 'Which barber?'],
    'tr' => ['team' => 'Berberlerimiz', 'appointment.who' => 'Hangi berber?'],
],
```

## Modüller

Şimdilik tek modül `appointments`. Kaldırırsanız randevu sayfaları, düğmeleri ve paneldeki bölüm kaybolur.

## Renkler

`theme.css`, `public/css/site.css` dosyasının kullandığı değişkenleri belirler. Çoğu zaman bu yeter. Metin karşıtlığı en az 4.5:1 olsun.

## Görseller

Örnek görselleri `media/` klasörüne koyun (WebP, mümkünse 200 KB altı) ve dosya adını `content.php` içinde kullanın: hizmet ve yazılarda `image`, ekipte `photo`, ayarlarda `cover_image` ve `place_image`. Kurulum bunları yüklenen dosyaların arasına kopyalar, işletme sahibi panelden değiştirebilir.

## Sayfa tasarımları

`views/` içindeki bir dosya, `resources/views/site/` içindeki aynı adlı ortak dosyanın yerine geçer. Mümkünse küçük bir parçayı değiştirin: `views/partials/hero.blade.php` ana sayfanın üst bölümü, `views/partials/member.blade.php` ekipten bir kişidir. Ana sayfa bölümleri panelde seçilen sıraya göre dizer, o dosyayı olduğu gibi bırakın. [Doktor paketi](../sectors/doctor) bu iki parçayı değiştiriyor.

İki kural:

- Satır içi `<script>` ve `style=""` yok. Güvenlik ilkesi engeller.
- Sayfalar JavaScript olmadan çalışmalı.

## İyi bir paket

Mesleğe özgü olanı düşünün. Doktor paketi muayenehane kapısındaki emaye tabelaya benziyor, önce boş saatleri gösteriyor ve acil durumda 112'yi aramayı söylüyor. Berberin ya da hukuk bürosunun ihtiyacı başka.

## Pull request açmadan önce

- Her şey sizin emeğiniz ya da lisansı MIT ile dağıtıma izin veriyor. Kaynağını yazın; görseller de dahil, yapay zekâyla üretildiyse belirtin. Ücretli tema ve elden ele satılan script kodu kabul edilmez.
- Kişiler, adresler, telefonlar uydurma ve öyle olduğu belli. E-posta için `example.com` kullanın. Uydurma müşteri yorumu koymayın.
- İki dil de eksiksiz.
- Telefonda ve bilgisayarda baktınız.
- `composer test` ve `vendor/bin/pint --test` geçiyor.
