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
  lang/               optional wording of the panel and emails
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

The panel and the emails can be reworded too: put only the keys you change into `lang/en/admin.php`, `lang/en/mail.php` and the same in `lang/tr/`. See [the restaurant pack](../sectors/restaurant/lang), which says "reservations" instead of "appointments".

## Modules

A pack names what visitors can do online. The first one gets the button in the header.

- `appointments`: visitors book a free time.
- `quotes`: visitors describe a job and ask what it costs. Right for trades without a price list, such as movers.

Use one, both or none. What you leave out has no page, no button and no entry in the panel.

## Prices and length

A service can have a `price` (free text in each language) and a `duration` in minutes. Online booking keeps that much time free, so choose lengths that fit `slot_minutes`.

If not everybody offers a service, list their names in `by`, for example `'by' => ['Mine Soyluer']`. Booking then shows only these people. Leave it out when everybody does it. The owner can change it in the panel.

A `category` (text in each language) puts services under a heading. Services with the same category stand together, as in a menu.

## Booking a table

`'booking' => 'tables'` in `sector.php` turns booking into a reservation: visitors say how many they are and get a table that is big enough, without choosing a service. The team entries are the tables, with a number of `seats` each. The setting `visit_minutes` says how long one is kept.

## Your own booking question

The settings `booking_question` (text in each language) and `booking_question_required` add one question to the booking form. The vet asks which animal is coming. The answer stands with the appointment in the panel, and the owner can change the question.

## The quote form

With `quotes` the form asks for the service, your own questions, and a name and phone number. List the questions under `questions` in `content.php`:

```php
'questions' => [
    [
        'question' => ['en' => 'How much is there?', 'tr' => 'Ne kadar eşya var?'],
        'hint' => ['en' => 'A guess is fine', 'tr' => 'Tahmini de olur'],
        'kind' => 'choice',
        'choices' => ['en' => "One room\nTwo rooms", 'tr' => "1+0\n1+1"],
        'is_required' => true,
    ],
],
```

`kind` is `text` (when you leave it out), `long`, `number`, `date`, `yes_no` or `choice`. Write the choices one per line, in the same order in every language. Ask for what changes the price and nothing else: a district is enough, a full address can wait.

The owner sees each request in the panel, writes a price, and the visitor gets it by email or WhatsApp. The questions can be changed under "Quote form".

For the live demo on the project website add a few made-up requests in `demo-quotes.php`, as in [the moving company pack](../sectors/moving-company/demo-quotes.php).

## Urgent cases

`'urgent' => true` lets the pack show a note such as "In an emergency call 112", with `'urgent' => 'call'` the phone number stands beside it. Write the text under the labels `urgent.title` and `urgent.text`, and put `@include('site.partials.urgent')` where it belongs. The owner can change it or switch it off.

## Search engines

`schema_type` is a type from schema.org. A function under `schema` can add more to it:

```php
'schema' => fn () => ['hasMenu' => lroute('services.index')],
```

Address, map point, areas and profiles come from the panel. In `content.php` give the demo business a `locality`, `region`, `country` and `coordinates`, and `service_areas` when the trade goes to its customers. `'item_type' => 'MenuItem'` in `sector.php` says that the entries under services are something else than a `Service`.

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

Think about what is special to the trade. The doctor pack looks like the enamel plate beside a practice door, shows the next free times first, and tells people to call 112 in an emergency. The barber pack has the striped pole outside and a letter board with prices inside. The beauty salon opens with ten painted nails, one for each treatment. The restaurant shows its room from above, and every table can be clicked. The dentist opens with a smile of thirty-two teeth. The vet has a row of animals and paw prints across the page. At the car repair shop a gear lever opens the jobs, and reverse calls the workshop. The law firm reads like a contract, with numbered articles and a yellow marker. The moving company is a house with a floor for each service, and a lift that goes up outside. The cleaning company has a dusty window with its name wiped into it. The home repair pack hangs a tool on a pegboard for every service. A bakery needs something else.

## On the project website

A merged pack gets its own page and live demo on [the project website](https://enezmeric.github.io/sectorkit/). If you like, add its texts to `packs` in `website/content.php`.

## Before you open a pull request

- Everything is your own work, or its licence allows MIT redistribution. Say where it came from, pictures included, and whether an image generator made them. No paid themes, no code from resold scripts.
- People, addresses and phone numbers are made up and look it. Use `example.com` for email. No invented customer reviews.
- Both languages are complete.
- You looked at it on a phone and on a desktop.
- `composer test` and `vendor/bin/pint --test` pass.
