# [ADR-0005] Seitenwechsel zentral über `Livewire.navigate`

* **Status:** Akzeptiert
* **Datum:** 2026-11-28
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Jeder Klick lud die ganze Seite neu: weißes Aufblitzen, Skripte und Schriften jedes Mal neu. `wire:navigate` an jeden einzelnen Link zu schreiben wären Hunderte Stellen gewesen, und jede vergessene ein Bruch.

## Betrachtete Optionen
* **Option 1:** Zentraler Klick-Handler, der alle Links durch `Livewire.navigate` schickt
* **Option 2:** `wire:navigate` an jeden einzelnen Link
* **Option 3:** View-Transitions zwischen den Seiten
* **Option 4:** Bestehende Lösung beibehalten – volles Neuladen bei jedem Klick

## Entscheidung
**Gewählte Option:** "Zentraler Klick-Handler", weil er alle Links auf einmal erfasst und keiner vergessen werden kann.

Der Handler steht in `resources/js/seitenwechsel.js`. Dauert eine Seite länger als 400 ms, erscheint ein Platzhalter passend zur Seitenart. Downloads, Dateien und Fernwartungs-Links (`kindFor` → `null`) und Links mit `data-no-skeleton` laden klassisch. View-Transitions flackerten auf schnellen Leitungen; `@persist` wird nicht verwendet.

## Konsequenzen
* Neue Datei- oder Download-Adressen müssen in `kindFor` als „keine Seite“ erkannt werden, sonst würde eine Datei als Seite eingetauscht.
* Livewire-Updates prüfen nur `auth`/`can:` erneut, nicht `isAdmin`/`isCustomer`: Livewire-Seiten im Admin-Bereich prüfen ihre Rechte selbst (Trait `AdminArea`).

### Positiv
* Kein weißes Aufblitzen, Skripte und Schriften werden nicht bei jedem Klick neu geladen.
* Eine Stelle statt Hunderter Link-Attribute.

### Negativ / Risiken (Trade-offs)
* Alles, was nur beim ersten Laden eingerichtet wurde, muss nach dem Tausch neu gesetzt werden: Hell/Dunkel (`applyTheme` per `onSwap`, mit abgeschalteten Übergängen), Flowbite, der Theme-Schalter.
* Livewire übernimmt die Attribute des neuen `<html>`-Tags – was dort per Skript gesetzt war, ist danach weg.
