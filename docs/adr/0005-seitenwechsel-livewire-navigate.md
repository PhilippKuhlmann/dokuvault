# 0005. Seitenwechsel zentral über `Livewire.navigate`

- **Status:** Angenommen
- **Datum:** 28.11.2026

## Kontext

Jeder Klick lud die ganze Seite neu: weißes Aufblitzen, Skripte und Schriften jedes Mal neu. `wire:navigate` an jeden einzelnen Link zu schreiben wären Hunderte Stellen gewesen, und jede vergessene ein Bruch.

## Entscheidung

Ein zentraler Klick-Handler in `resources/js/seitenwechsel.js` schickt alle Links innerhalb der App durch `Livewire.navigate`. Dauert eine Seite länger als 400 ms, erscheint ein Platzhalter passend zur Seitenart. Downloads, Dateien und Fernwartungs-Links (`kindFor` → `null`) und Links mit `data-no-skeleton` laden klassisch.

Bewusst nicht: `wire:navigate` je Link, `@persist`, View-Transitions zwischen den Seiten (flackerten auf schnellen Leitungen).

## Konsequenzen

- Nach dem Tausch muss alles, was nur beim ersten Laden eingerichtet wurde, neu gesetzt werden: Hell/Dunkel (`applyTheme` per `onSwap`, mit abgeschalteten Übergängen), Flowbite, der Theme-Schalter.
- Livewire übernimmt die Attribute des neuen `<html>`-Tags – was dort per Skript gesetzt war, ist danach weg.
- Neue Datei- oder Download-Adressen müssen in `kindFor` als „keine Seite“ erkannt werden, sonst würde eine Datei als Seite eingetauscht.
- Livewire-Updates prüfen nur `auth`/`can:` erneut, nicht `isAdmin`/`isCustomer`: Livewire-Seiten im Admin-Bereich prüfen ihre Rechte selbst (Trait `AdminArea`).
