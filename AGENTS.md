# SectorKit for coding assistants

Laravel 13 business website with booking, an admin panel and swappable sector packs. PHP 8.3+, SQLite by default, Blade, plain CSS, no Node.

## Set it up for somebody

1. Check `php -v` (8.3+) and `composer -V`.
2. `git clone https://github.com/enezmeric/sectorkit.git && cd sectorkit && composer setup` (asks nothing on a local computer)
3. Pick the pack for the trade: `php artisan sector:use barber`, `beauty-salon`, `restaurant`, `dentist`, `veterinarian`, `car-repair`, `law-firm`, `moving-company`, `cleaning-company`, `home-repair` or `doctor`. On a fresh install add `--force`. On a site that is in use never add it: the command erases the content, appointments and messages. No pack for the trade? Start from the closest one and change the texts in the panel, or make a new pack.
4. `php artisan serve`, then open `http://localhost:8000` and `http://localhost:8000/admin`.
5. The trial login is `admin` / `admin`. It works only when `APP_ENV=local`, `APP_URL` is a local address and the visitor is on the same computer.
6. Most wishes need no code. Send the person to the panel: business details, photos, colour, home page sections, menu, WhatsApp button, languages, booking and texts are under Settings, the questions of the quote form under Quote form.
7. Before going live follow "Going live" in the README. Ask the person to run `php artisan sector:admin` themselves, so that the password stays with them. Never weaken `app/Support/DemoLogin.php` to make the trial login work on a server.

## Commands

- Install: `composer setup`. Add `-- --no-interaction` where a prompt would hang, such as on a server. With `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` it creates that admin instead of the trial login.
- Create an admin or reset a password: `php artisan sector:admin`
- Test: `composer test`
- Format: `vendor/bin/pint`
- Switch the pack: `php artisan sector:use <name>` (erases content, keeps admin accounts)
- New sector pack: `php artisan sector:make <name>`
- Copy a pack's public files after changing them: `php artisan sector:publish`

## Where things are

- `sectors/<name>/`: a pack. Its `views/` replace files of the same name in `resources/views/site/`, its `lang/` rewords the panel and emails, `media/` holds demo pictures.
- `app/Support/Availability.php`: free appointment times. `Appointment` stores one `appointment_holds` row per five minutes, whose unique key stops overlaps.
- `Service::offeredBy()`: who offers a service. `team_ids` empty means everybody.
- `sector()->booksTables()`: true for a pack with `'booking' => 'tables'`. Visitors then reserve a table (`TeamMember` with `seats`) for a number of guests instead of choosing a service.
- `'modules' => ['quotes']`: visitors describe a job and ask for a price. `QuoteQuestion` holds the questions, `Quote` the request with its answers, status and price. `sector()->actions()` lists the buttons for what a pack offers.
- `setting('booking_question')`: one question the owner adds to the booking form. The answer is `appointments.answer`.
- `app/Admin/ContentTypes.php`: fields of everything the panel edits. Add a content type here, not a new controller.
- `app/Admin/SettingGroups.php`: every setting in the panel. Add a `Field` here and its label in `lang/*/admin.php`, then read it with `setting('name')`.
- `app/Support/Place.php`: map, directions and areas from the location settings. `Profiles.php` lists the pages elsewhere, `LocalSearch.php` the checklist in the panel, `Schema.php` what search engines read. A map from another host needs a `frame-src` in `SecurityHeaders`.
- `app/Support/HomeSections.php`: the home page sections the owner can hide and move.
- `tests/TestCase.php`: tests run on the doctor pack. Set `protected string $sector = 'barber';` in a test class for another one.
- `config/sector.php`: languages and their URL words.
- `lang/{en,tr}/`: all interface text.
- `website/`: the project website with the live demos, see `website/README.md`. Not part of an installed site.

## Rules

- Put trade-specific things in a pack, never in the core. The admin panel is shared by all packs.
- Anything an owner may want to change or switch off belongs in the panel, not in code.
- Read interface text with `label('key')`, so packs can replace it. Read settings with `setting('key')`. Link to public pages with `lroute('name')`.
- Keep `lang/en` and `lang/tr` in step; a test checks the keys.
- No inline scripts or styles and no outside assets: the Content Security Policy is `default-src 'self'`.
- Render admin-written text with `markdown()` or `{{ }}`, never raw.
- Do not put personal details in emails to the business or on the public appointment status page.
- Demo people, addresses and numbers are made up.
