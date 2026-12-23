# Creating a sector pack

[Türkçe](creating-a-sector-pack.tr.md)

A pack turns the core into a website for one trade. Start with:

```bash
php artisan sector:make bakery
```

```text
sectors/bakery/
  sector.php          name, schema.org type, modules, wording
  content.php         demo content in English and Turkish
  media/              optional demo pictures
  public/theme.css    colours and extra styles
  public/icon.svg     browser tab icon
  views/              optional page designs
```

To see it, switch to it. **This erases the content of your local site.** Admin accounts stay.

```bash
php artisan sector:use bakery
```

After changing files in `public/`, run `php artisan sector:publish`.

## Wording

Any text in `lang/en/site.php` can be replaced under `labels`. Use the dotted key:

```php
'labels' => [
    'en' => ['team' => 'Bakers', 'services' => 'From the oven'],
    'tr' => ['team' => 'Ustalarımız', 'services' => 'Fırından çıkanlar'],
],
```

## Modules

`appointments` is the only module today. Remove it and the booking pages, buttons and panel entry disappear.

## Prices and length

A service can have a `price` (free text in each language) and a `duration` in minutes. Online booking keeps that much time free, so choose lengths that fit `slot_minutes`.

If not everybody offers a service, list their names in `by`, for example `'by' => ['Mine Soyluer']`. Booking then shows only these people. Leave it out when everybody does it. The owner can change it in the panel.

## Colours

`theme.css` sets the variables that `public/css/site.css` uses. Often that is all you need. Keep text contrast at 4.5:1 or better.

## Pictures

Put demo pictures in `media/` (WebP, under 200 KB if you can) and use the file name in `content.php`: `image` for services and articles, `photo` for the team, and the settings `cover_image` and `place_image`. The installer copies them to the uploads, so owners can replace them in the panel.

## Page designs

A view in `views/` replaces the shared one with the same name in `resources/views/site/`. Replace a small part when you can: `views/partials/hero.blade.php` is the top of the home page, `views/partials/member.blade.php` one person. The home page itself puts the sections in the order the owner chose in the panel, so keep that file. [The doctor pack](../sectors/doctor) replaces those two parts. [The barber pack](../sectors/barber) also turns `partials/service-list.blade.php` into a price board and brings its own font in `public/fonts/`. [The beauty salon pack](../sectors/beauty-salon) gives every service its own colour in `theme.css`.

Two rules:

- No inline `<script>` or `style=""`. The security policy blocks them.
- Pages must work without JavaScript.

## What makes a good pack

Think about what is special to the trade. The doctor pack looks like the enamel plate beside a practice door, shows the next free times first, and tells people to call 112 in an emergency. The barber pack has the striped pole outside and a letter board with prices inside. The beauty salon opens with ten painted nails, one for each treatment. A law firm needs something else.

## On the project website

A merged pack gets its own page and live demo on [the project website](https://enezmeric.github.io/sectorkit/). If you like, add its texts to `packs` in `website/content.php`.

## Before you open a pull request

- Everything is your own work, or its licence allows MIT redistribution. Say where it came from, pictures included, and whether an image generator made them. No paid themes, no code from resold scripts.
- People, addresses and phone numbers are made up and look it. Use `example.com` for email. No invented customer reviews.
- Both languages are complete.
- You looked at it on a phone and on a desktop.
- `composer test` and `vendor/bin/pint --test` pass.
