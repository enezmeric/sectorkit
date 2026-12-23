# Creating a sector pack

[Türkçe](creating-a-sector-pack.tr.md)

A pack turns the core into a website for one trade. Start with:

```bash
php artisan sector:make barber
```

```text
sectors/barber/
  sector.php          name, schema.org type, modules, wording
  content.php         demo content in English and Turkish
  media/              optional demo pictures
  public/theme.css    colours and extra styles
  public/icon.svg     browser tab icon
  views/              optional page designs
```

To see it, set `SECTOR=barber` in `.env` and run the two commands below. **The first one erases the content of your local site.**

```bash
php artisan migrate:fresh
php artisan sector:install
```

After changing files in `public/`, run `php artisan sector:publish`.

## Wording

Any text in `lang/en/site.php` can be replaced under `labels`. Use the dotted key:

```php
'labels' => [
    'en' => ['team' => 'Barbers', 'appointment.who' => 'Which barber?'],
    'tr' => ['team' => 'Berberlerimiz', 'appointment.who' => 'Hangi berber?'],
],
```

## Modules

`appointments` is the only module today. Remove it and the booking pages, buttons and panel entry disappear.

## Colours

`theme.css` sets the variables that `public/css/site.css` uses. Often that is all you need. Keep text contrast at 4.5:1 or better.

## Pictures

Put demo pictures in `media/` (WebP, under 200 KB if you can) and use the file name in `content.php`: `image` for services and articles, `photo` for the team, and the settings `cover_image` and `place_image`. The installer copies them to the uploads, so owners can replace them in the panel.

## Page designs

A view in `views/` replaces the shared one with the same name in `resources/views/site/`. Replace a small part when you can: `views/partials/hero.blade.php` is the top of the home page, `views/partials/member.blade.php` one person. The home page itself puts the sections in the order the owner chose in the panel, so keep that file. [The doctor pack](../sectors/doctor) replaces those two parts.

Two rules:

- No inline `<script>` or `style=""`. The security policy blocks them.
- Pages must work without JavaScript.

## What makes a good pack

Think about what is special to the trade. The doctor pack looks like the enamel plate beside a practice door, shows the next free times first, and tells people to call 112 in an emergency. A barber or a law firm needs something else.

## Before you open a pull request

- Everything is your own work, or its licence allows MIT redistribution. Say where it came from, pictures included, and whether an image generator made them. No paid themes, no code from resold scripts.
- People, addresses and phone numbers are made up and look it. Use `example.com` for email. No invented customer reviews.
- Both languages are complete.
- You looked at it on a phone and on a desktop.
- `composer test` and `vendor/bin/pint --test` pass.
