**Deutsch** · [English](CONTRIBUTING.md)

# Mitwirken

Danke für dein Interesse, zu diesem Projekt beizutragen!

## Entwicklungsumgebung einrichten

```bash
git clone <repo-url>
cd dokuvault
composer install
npm install
cp .env.example .env
php artisan key:generate
# .env: Datenbank-Zugangsdaten eintragen
php artisan migrate:fresh --seed   # legt Demo-Daten inkl. Kunde "Mustermann" an
npm run dev
```

Demo-Logins nach dem Seeding: `admin` / `password` (Admin), `techniker` / `password` (Techniker).

Wer PHP und Node gar nicht erst installieren will: `docker compose up` bringt eine laufende
Instanz – siehe [README](README.de.md).

## Tests

```bash
php artisan test
```

Die Tests laufen gegen SQLite in-memory (siehe `phpunit.xml`) — es ist keine eigene
Test-Datenbank nötig. Die CI führt dieselbe Suite gegen PHP 8.3, 8.4 und 8.5 aus, jeweils mit SQLite
und MariaDB. Bitte stelle sicher, dass vor einem Pull Request **alle Tests grün** sind,
und ergänze für neue Features passende Tests (Muster: `tests/Feature/ComputerCrudTest.php`).

## Code-Stil

Das Projekt nutzt [Laravel Pint](https://laravel.com/docs/pint) (`pint.json`, Laravel-Preset):

```bash
./vendor/bin/pint --dirty
```

`--dirty` beschränkt den Lauf auf die geänderten Dateien. Die CI prüft mit
`./vendor/bin/pint --test`, ob das Repository dem Standard entspricht – ein Beitrag mit
abweichender Formatierung wird also rot, statt später in einem fremden Diff aufzutauchen.

## Übersetzungen

Die Oberfläche ist übersetzbar. Deutsch ist die Ausgangssprache: `__('Speichern')` liefert ohne
Übersetzung den deutschen Text, es fällt also nie ein Platzhalter durch.

- Sichtbaren Text in `__()` fassen.
- Die englische Formulierung in `lang/en.json` ergänzen, mit dem deutschen Text als Schlüssel.
- Beschriftungen aus `config/custom.php` werden an der Ausgabestelle übersetzt, nicht in der
  Konfiguration selbst – die wird gecacht, bevor die Sprache feststeht.

Ein Test hält fest, dass kein Eintrag in `lang/en.json` verwaist. Eine neue Sprache braucht einen
Eintrag in `config/custom.php` unter `locales` und eine Datei `lang/<code>.json`.

## Changelog & Versionierung

Versionen zählen als `HAUPT.NEBEN.FEHLER`: die letzte Stelle für behobene Fehler, die mittlere für
Neues, die erste für große Umbauten oder alles, was beim Update Handarbeit verlangt. Bis Dezember
2026 waren es Datumsangaben (`26.12.20`); diese Einträge bleiben, wie sie sind.

Jede Änderung ergänzt ihren Punkt unter `## In Arbeit` oben in `changelog.md` – mit den Abschnitten
`### Added` / `### Changed` / `### Fixed` / `### Security` / `### Internal`. Einträge kurz halten:
ein bis zwei Sätze je Punkt, die ausführliche Begründung gehört in die Commit-Nachricht.

**Veröffentlichen** heißt: diese Überschrift in `## 1.2.0 (20.12.2026)` umbenennen und auf `main`
pushen. Sind die Tests grün, legt [`release.yml`](.github/workflows/release.yml) daraus den Tag
`v1.2.0` und das Release auf GitHub an. Installationen, die sich selbst aktualisieren, bekommen
genau diesen Stand; was unter `## In Arbeit` steht, erreicht sie nicht. Die im Footer angezeigte
Version ist die oberste Nummer.

## Pull Requests

- Ein Thema pro PR, mit kurzer Beschreibung (Was & Warum).
- Neue Objekttypen folgen dem bestehenden Muster (Migration, Model mit `TracksChanges` und
  `OwnedByCustomer`, Factory, FormRequest mit `BelongsToCustomer`-Rule, Karte oder Tabellenzeile der Liste
  (`_karte.blade.php` bzw. `_zeile.blade.php`), Eintrag in `config/forms.php` und in
  `config/custom.php` unter `permissions` und ggf. `trashables`). Policy, Controller,
  Listenseite und Route ergeben sich aus diesen Einträgen (`ResourcePolicy`,
  `ObjectListController`).
- Sicherheitslücken bitte **nicht** als Issue melden — siehe [SECURITY.de.md](SECURITY.de.md).
