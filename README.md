# SectorKit

**A free, open source website for local businesses, with online booking, an admin panel and ready-made sector packs. Built with Laravel. English and Turkish.**

[Türkçe](README.tr.md) · [Create a sector pack](docs/creating-a-sector-pack.md) · [Contribute](CONTRIBUTING.md)

[![Tests](https://github.com/enezmeric/sectorkit/actions/workflows/tests.yml/badge.svg)](https://github.com/enezmeric/sectorkit/actions/workflows/tests.yml)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

![Home page of the doctor and clinic pack](docs/images/doctor-home.png)

The first pack is a **doctor and clinic website**. The person, address and phone number in the picture are made up.

## Install

You need PHP 8.3 or newer (with the SQLite extension) and [Composer](https://getcomposer.org). No Node, no build step, no database server.

```bash
git clone https://github.com/enezmeric/sectorkit.git
cd sectorkit
composer setup
php artisan serve
```

`composer setup` asks for an admin email and password; there is no default account. The site opens at `http://localhost:8000`, the panel at `/admin`.

## What you get

- **Online booking.** Real free times from opening hours, breaks and closed days. The database refuses a second booking of the same time.
- **Admin panel.** Appointments, messages, services, team, articles, questions, pages, opening hours and settings. Works on a phone.
- **Two languages.** Separate addresses for each (`/en/services`, `/tr/hizmetler`), linked with `hreflang`.
- **Found by search engines and assistants.** Sitemap, schema.org data and an `llms.txt` made from your content.
- **Privacy by default.** No trackers and no outside requests. Old requests are deleted automatically.
- **Fast and simple pages.** Plain HTML and CSS. The public site needs no JavaScript at all.

| Booking | Admin panel |
| --- | --- |
| ![Booking page](docs/images/booking.png) | ![Editing a service in both languages](docs/images/admin.png) |

## Sector packs

A pack is one folder with wording, demo content, colours and optional page designs. The core stays the same.

| Pack | Status |
| --- | --- |
| Doctor / clinic | Ready |
| Barber, law firm, restaurant, repair shop, yours? | [Open for contributors](https://github.com/enezmeric/sectorkit/issues) |

```bash
php artisan sector:make barber
```

Then follow [Creating a sector pack](docs/creating-a-sector-pack.md). You can make one without touching the core.

## Going live

1. Point the web server at the `public` folder.
2. In `.env` set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, and your `MAIL_*` details. Emails are only written to the log until you do.
3. Run `php artisan optimize`, and add the scheduler so that old requests are deleted:
   `* * * * * cd /path/to/sectorkit && php artisan schedule:run`
4. Replace the demo content. Have the privacy notice, and any health text, checked by a professional.

SQLite is enough for a single business. For MySQL or PostgreSQL change `DB_CONNECTION` before installing. The test suite runs on SQLite.

## Good to know

- Booking stores a name and phone number, not medical records. It is not a patient record system.
- There is no online payment.
- Found a security problem? Please read [SECURITY.md](SECURITY.md) and report it privately.

## Contribute

New packs, translations, fixes and design ideas are all welcome, first-timers included. Start with [CONTRIBUTING.md](CONTRIBUTING.md) or a [good first issue](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue). If SectorKit saves you time, a star helps other people find it.

## License

[MIT](LICENSE). Use it for clients and commercial work. The fonts, Familjen Grotesk and Hanken Grotesk, are under the [SIL Open Font License](public/fonts).
