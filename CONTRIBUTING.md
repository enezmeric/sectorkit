# Contributing

Thank you for helping. You can write in English or Turkish. (*Türkçe yazabilirsiniz.*)

## Ways to help

- **Add a sector pack.** The most useful contribution, and it needs no change to the core. See [the guide](docs/creating-a-sector-pack.md).
- **Fix or improve something.** Issues marked [good first issue](https://github.com/enezmeric/sectorkit/labels/good%20first%20issue) are small and explained.
- **Improve the wording** in either language, or test with a screen reader or an old phone and tell us what broke.

For a larger change to the core, open an issue first, so that nobody writes code that cannot be merged.

## Set up

```bash
git clone https://github.com/YOUR-NAME/sectorkit.git
cd sectorkit
composer setup
php artisan serve
```

## Before you open a pull request

```bash
composer test
vendor/bin/pint
```

- One subject per pull request.
- Behaviour changes come with a test.
- Text shown to people exists in `lang/en` and `lang/tr`. If you do not speak one of them, say so and somebody will help.
- Changed a page? Add a phone and a desktop screenshot.
- Send only work you are allowed to publish under the MIT licence.

Work written with an AI assistant is fine, as long as you have read, run and understood it. [AGENTS.md](AGENTS.md) tells assistants how the project is built.

Merged contributors are listed on the [contributors page](https://github.com/enezmeric/sectorkit/graphs/contributors). Be kind to each other; insults and harassment get people removed.
