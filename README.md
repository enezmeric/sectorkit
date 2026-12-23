# SectorKit

**A free, open source website for local businesses, with online booking, an admin panel and ready-made sector packs. Built with Laravel. English and Turkish.**

[Türkçe](README.tr.md) · [Create a sector pack](docs/creating-a-sector-pack.md) · [Contribute](CONTRIBUTING.md)

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

![Home page of the doctor and clinic pack](docs/images/home.webp)

**Install it and this is the site you get**, filled with demo content that you replace in the panel. The first pack is a doctor and clinic website. The people, address and phone number are made up, and the photos were made with an image generator.

| Admin panel | Settings: switch sections on, off or move them |
| --- | --- |
| ![Admin panel with appointments and a checklist](docs/images/panel.webp) | ![Settings with a switch for every home page section](docs/images/panel-settings.webp) |
| **Services** | **Booking** |
| ![List of services with photos](docs/images/panel-services.webp) | ![Booking page with free times](docs/images/booking.webp) |

<details>
<summary>See the whole home page and the phone version</summary>

<img src="docs/images/home-full.webp" width="560" alt="The whole home page"> <img src="docs/images/phone.webp" width="230" alt="Home page on a phone"> <img src="docs/images/phone-panel.webp" width="230" alt="Admin panel on a phone">

</details>

## Install

### 1. Get PHP and Composer

You need PHP 8.3 or newer (with the SQLite extension) and [Composer](https://getcomposer.org). No Node, no build step, no database server.

New to this? [Laravel Herd](https://herd.laravel.com) installs both on macOS and Windows with a normal installer. Check with `php -v` and `composer -V`.

### 2. Download and start

```bash
git clone https://github.com/enezmeric/sectorkit.git
cd sectorkit
composer setup
php artisan serve
```

### 3. Open it

| | Address |
| --- | --- |
| Site | <http://localhost:8000> |
| Admin panel | <http://localhost:8000/admin> |

**Trial login: `admin` / `admin`**

Everybody knows this password, so it works only on your own computer. On a real server it is refused. Set your own under **Account** in the panel, or run `php artisan sector:admin`.

### 4. Make it yours

The panel starts with a short checklist: your password, business name, photos, email and privacy notice.

**Using an AI assistant?** Give it this link and say: *"Install SectorKit and set it up for my business."* [AGENTS.md](AGENTS.md) tells it how.

## What you get

- **Online booking.** Real free times from opening hours, breaks and closed days. The database refuses a second booking of the same time.
- **An admin panel for everything.** Appointments, messages, services, team, articles, questions, pages, opening hours and several people who can sign in. Works on a phone.
- **On/off switches.** Home page sections and their order, menu links, online booking, message form, languages, flags, colour, logo, photos and texts. No code needed.
- **WhatsApp button** on every page, with your number and a message that is already typed.
- **Two languages.** Separate addresses for each (`/en/services`, `/tr/hizmetler`), linked with `hreflang`, with flags in the menu.
- **Found by search engines and assistants.** Sitemap, schema.org data and an `llms.txt` made from your content.
- **Privacy by default.** No trackers and no outside requests. Old requests are deleted automatically.
- **Fast and simple pages.** Plain HTML and CSS. The public site needs no JavaScript at all.

## Sector packs

A pack is one folder with wording, demo content, photos, colours and optional page designs. The core and the admin panel stay the same for every trade.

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
3. Run `php artisan sector:admin` to set your own email and password. This also removes the trial login.
4. Run `php artisan optimize`, and add the scheduler so that old requests are deleted:
   `* * * * * cd /path/to/sectorkit && php artisan schedule:run`
5. Replace the demo content and photos. Have the privacy notice, and any health text, checked by a professional.

SQLite is enough for a single business. For MySQL or PostgreSQL change `DB_CONNECTION` before installing. The test suite runs on SQLite.

## Good to know

- Booking stores a name and phone number, not medical records. It is not a patient record system.
- There is no online payment.
- Found a security problem? Please read [SECURITY.md](SECURITY.md) and report it privately.

## Contribute

New packs, translations, fixes and design ideas are all welcome, first-timers included. Start with [CONTRIBUTING.md](CONTRIBUTING.md) or a [good first issue](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue). If SectorKit saves you time, a star helps other people find it.

## License

[MIT](LICENSE). Use it for clients and commercial work. The demo photos may be used as well, they show nobody real. The fonts, Familjen Grotesk and Hanken Grotesk, are under the [SIL Open Font License](public/fonts).
