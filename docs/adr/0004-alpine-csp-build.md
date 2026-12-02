# 0004. Alpine im CSP-Build, Richtlinie ohne `unsafe-eval`

- **Status:** Angenommen
- **Datum:** 29.10.2026

## Kontext

Alpine wertet seine Ausdrücke im Standard-Build mit `new Function()` aus. Dafür brauchte die Content-Security-Policy `unsafe-eval` – und damit hätte auch eingeschleuster Code zur Laufzeit JavaScript aus Text erzeugen dürfen. Das Security-Audit hat das als Lücke geführt.

## Entscheidung

`resources/js/app.js` lädt den CSP-Build von Livewire/Alpine (`livewire.csp.esm`), die Richtlinie (`SecurityHeaders`) verbietet `eval` ganz.

## Konsequenzen

- Alpine-Attribute enthalten nur **einen** einfachen Ausdruck: keine Pfeilfunktionen, kein `;`, kein `?.`/`??`, keine Template-Strings, keine globalen Namen wie `window` oder `JSON`.
- Logik gehört als `Alpine.data` nach `resources/js/alpine/komponenten.js` oder als Magic nach `resources/js/alpine/hilfen.js`.
- Arrays und Objekte gehen per `@alpineJson(...)` ins Attribut, nicht per `@js`.
- Pest prüft kein JavaScript: Fehler zeigen sich nur als „Alpine Expression Error“ in der Browser-Konsole. Nach Änderungen an Alpine-Stellen die Seite im Browser öffnen.
