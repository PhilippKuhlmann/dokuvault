# [ADR-0004] Alpine im CSP-Build, Richtlinie ohne `unsafe-eval`

* **Status:** Akzeptiert
* **Datum:** 2026-10-29
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Alpine wertet seine Ausdrücke im Standard-Build mit `new Function()` aus. Dafür brauchte die Content-Security-Policy `unsafe-eval` – und damit hätte auch eingeschleuster Code zur Laufzeit JavaScript aus Text erzeugen dürfen. Das Security-Audit hat das als Lücke geführt.

## Betrachtete Optionen
* **Option 1:** CSP-Build von Livewire/Alpine, Richtlinie ohne `unsafe-eval`
* **Option 2:** Standard-Build beibehalten, `unsafe-eval` in der Richtlinie erlauben

## Entscheidung
**Gewählte Option:** "CSP-Build", weil die Richtlinie dann `eval` ganz verbieten kann und die Audit-Lücke geschlossen ist.

`resources/js/app.js` lädt `livewire.csp.esm`, die Richtlinie (`SecurityHeaders`) verbietet `eval`.

## Konsequenzen
* Alpine-Attribute enthalten nur **einen** einfachen Ausdruck: keine Pfeilfunktionen, kein `;`, kein `?.`/`??`, keine Template-Strings, keine globalen Namen wie `window` oder `JSON`.
* Logik gehört als `Alpine.data` nach `resources/js/alpine/komponenten.js` oder als Magic nach `resources/js/alpine/hilfen.js`.
* Arrays und Objekte gehen per `@alpineJson(...)` ins Attribut, nicht per `@js`.

### Positiv
* Eingeschleuster Code kann zur Laufzeit kein JavaScript aus Text erzeugen.
* Logik steht in JavaScript-Dateien statt verstreut in Blade-Attributen.

### Negativ / Risiken (Trade-offs)
* Mehr Aufwand für kleine Interaktionen, die vorher ein Einzeiler im Attribut waren.
* Pest prüft kein JavaScript: Fehler zeigen sich nur als „Alpine Expression Error“ in der Browser-Konsole. Nach Änderungen an Alpine-Stellen die Seite im Browser öffnen.
