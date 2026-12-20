[Deutsch](CONTRIBUTING.de.md) · **English**

# Contributing

Thanks for your interest in contributing to this project.

Issues, pull requests and discussions are welcome in **English or German** — whichever you are more
comfortable with. The code, comments and commit messages in this repository are German; you are not
expected to match that.

## Setting up a development environment

```bash
git clone <repo-url>
cd dokuvault
composer install
npm install
cp .env.example .env
php artisan key:generate
# .env: enter your database credentials
php artisan migrate:fresh --seed   # creates demo data incl. the customer "Mustermann"
npm run dev
```

Demo logins after seeding: `admin` / `password` (admin), `techniker` / `password` (technician).

If you would rather not install PHP and Node at all, `docker compose up` gets you a running
instance — see the [README](README.md).

## Tests

```bash
php artisan test
```

The tests run against in-memory SQLite (see `phpunit.xml`), so no separate test database is needed.
Please make sure **all tests pass** before opening a pull request, and add tests for new features
(pattern: `tests/Feature/ComputerCrudTest.php`).

CI runs the same suite against PHP 8.3, 8.4 and 8.5, each with SQLite and MariaDB.

## Code style

The project uses [Laravel Pint](https://laravel.com/docs/pint) (`pint.json`, Laravel preset):

```bash
./vendor/bin/pint --dirty
```

`--dirty` limits the run to the files you changed. CI checks with `./vendor/bin/pint --test` whether
the repository matches the standard — a contribution with different formatting turns the build red
rather than showing up later in someone else's diff.

## Translations

The interface is translatable. German is the source language: `__('Speichern')` returns the German
text when no translation exists, so nothing ever falls back to a placeholder.

- Wrap user-facing text in `__()`.
- Add the English wording to `lang/en.json`, keyed by the German text.
- Labels that come from `config/custom.php` are translated at the point of output, not in the config
  itself — the config is cached before the language is known.

A test makes sure no entry in `lang/en.json` is orphaned. A new language needs an entry in
`config/custom.php` under `locales` and a file `lang/<code>.json`.

## Changelog & versioning

Versions are numbered `MAJOR.MINOR.PATCH`: PATCH for fixes, MINOR for something new, MAJOR for a
large rebuild or anything that needs manual work when updating. Up to December 2026 they were dates
(`26.12.20`); those entries stay as they are.

Every change adds its point under `## In Arbeit` at the top of `changelog.md` — with the sections
`### Added` / `### Changed` / `### Fixed` / `### Security` / `### Internal`. Keep entries short: one
or two sentences per point; the long reasoning belongs in the commit message.

**Releasing** means renaming that heading to `## 1.2.0 (20.12.2026)` and pushing to `main`. Once the
tests are green, [`release.yml`](.github/workflows/release.yml) creates the tag `v1.2.0` and the
GitHub release from it. Installations that update themselves get exactly that state; what stands
under `## In Arbeit` never reaches them. The version shown in the footer is the topmost number.

## Pull requests

- One topic per PR, with a short description (what and why).
- New object types follow the existing pattern (migration, model with `TracksChanges` and
  `OwnedByCustomer`, factory,
  FormRequest with the `BelongsToCustomer` rule, the card or table row of the list
  (`_karte.blade.php` or `_zeile.blade.php`), an entry in `config/forms.php` and in
  `config/custom.php` under `permissions` and, where applicable, `trashables`). Policy, controller,
  list page and route follow from those entries (`ResourcePolicy`, `ObjectListController`).
- Please do **not** report security issues as an issue — see [SECURITY.md](SECURITY.md).
