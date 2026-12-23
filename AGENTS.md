# SectorKit for coding assistants

Laravel 13 business website with booking, an admin panel and swappable sector packs. PHP 8.3+, SQLite by default, Blade, plain CSS, no Node.

## Commands

- Install without prompts: `composer setup -- --no-interaction` (set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` first to get an admin)
- Test: `composer test`
- Format: `vendor/bin/pint`
- New sector pack: `php artisan sector:make <name>`
- Copy a pack's public files after changing them: `php artisan sector:publish`

## Where things are

- `sectors/<name>/`: a pack. Its `views/` replace files of the same name in `resources/views/site/`.
- `app/Support/Availability.php`: free appointment times.
- `app/Admin/ContentTypes.php`: fields of everything the panel edits. Add a content type here, not a new controller.
- `config/sector.php`: languages and their URL words.
- `lang/{en,tr}/`: all interface text.

## Rules

- Put trade-specific things in a pack, never in the core.
- Read interface text with `label('key')`, so packs can replace it. Read settings with `setting('key')`. Link to public pages with `lroute('name')`.
- Keep `lang/en` and `lang/tr` in step; a test checks the keys.
- No inline scripts or styles and no outside assets: the Content Security Policy is `default-src 'self'`.
- Render admin-written text with `markdown()` or `{{ }}`, never raw.
- Do not put personal details in emails to the business or on the public appointment status page.
- Demo people, addresses and numbers are made up.
