# [ADR-0015] Larastan mit Baseline

* **Status:** Akzeptiert
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Fehler wie „diese Methode gibt es nicht“ oder „hier kommt null an“ fallen bisher nur auf, wenn ein Test genau die Stelle durchläuft – oder beim Kunden. Die Suite ist groß (rund 2300 Tests), deckt aber nicht jeden Zweig ab. Ein Werkzeug, das den ganzen Code liest, ohne ihn auszuführen, schaut auch dorthin.

Beim ersten Lauf kamen auf der untersten Stufe 87 Meldungen, fast alle derselben Ursache: Die Beziehungen in den Models (`permissions()`, `site()` …) hatten keinen Rückgabetyp, Larastan erkannte sie deshalb nicht als Beziehung. Auf Stufe 5 standen danach noch rund 600 Meldungen, ganz überwiegend Grenzen der Typerkennung (Felder aus der Datenbank, magische Eigenschaften), keine Fehler.

## Betrachtete Optionen
* **Option 1:** Larastan auf Stufe 5, bestehende Meldungen in einer Baseline einfrieren, in der CI nur Neues melden.
* **Option 2:** Erst alle Meldungen beheben, dann einführen – Wochen Arbeit an Stellen, die funktionieren, bevor das Werkzeug überhaupt hilft.
* **Option 3:** Stufe 6 oder höher – meldet zusätzlich jede Liste ohne Angabe ihres Inhalts (über 2200 Meldungen), viel Lärm für wenig Fehler.

## Entscheidung
**Gewählte Option:** "Option 1", weil das Werkzeug sofort für neuen Code wirkt und die Altlasten nicht im Weg stehen.

* **Stufe 5:** Aufrufe ins Leere, unbekannte Klassen, falsche Argumente und Rückgabewerte. Geprüft werden `app`, `config`, `database`, `routes`.
* **Rückgabetypen der Beziehungen:** Alle 188 Beziehungsmethoden in `app/Models` tragen ihren Typ (`: HasMany`, `: BelongsTo` …). Damit sind die 87 Meldungen der untersten Stufe weg, und neue Beziehungen schreibt man gleich so.
* **Baseline:** `phpstan-baseline.neon` hält 614 bestehende Meldungen fest. Behebt jemand eine davon, meldet Larastan den veralteten Eintrag (`reportUnmatchedIgnoredErrors`) – die Baseline wird mit `vendor/bin/phpstan analyse --generate-baseline` neu erzeugt und schrumpft so mit der Zeit.
* **CI:** eigener Job „Statische Analyse“ im Workflow `tests`, neben dem Code-Stil. Er läuft ohne `.env` und ohne Datenbank, braucht aber einen `APP_KEY` – Larastan startet die Anwendung; der Job setzt einen Wegwerfwert.
* **Gleich behoben:** `MailboxProvider::all()->count()` lud alle Einträge nur zum Zählen; zwei Factories und ein Kommentar verwiesen auf Klassen, die es nicht mehr gibt.

## Konsequenzen

### Positiv
* Neuer Code wird überall geprüft, nicht nur dort, wo ein Test hinkommt.
* Beziehungen sind im Code als solche erkennbar – auch für Editor und Agents.

### Negativ / Risiken (Trade-offs)
* Die Baseline ist eine Liste geduldeter Meldungen; darunter können echte Fehler stecken. Sie gehört schrittweise abgebaut, wenn man die Stellen ohnehin anfasst.
* Lokal braucht Larastan etwa eine Minute und bis zu 2 GB Speicher (`--memory-limit=2G`).
* Die CI prüft mit PHP 8.3, lokal läuft 8.5 – meldet eins etwas, das andere nicht, gilt die CI.

## Links & Referenzen (optional)
* `phpstan.neon`, `phpstan-baseline.neon`, `.github/workflows/tests.yml`
