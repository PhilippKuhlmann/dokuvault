# [ADR-0006] Demo-Reset im Wartungsmodus statt Blue-Green

* **Status:** Akzeptiert
* **Datum:** 2026-10-31
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Die öffentliche Demo baut ihre Datenbank jede Stunde neu auf (`demo:reset`, `migrate:fresh` samt Demo-Daten). Anfragen mitten hinein trafen auf halb fertige Tabellen und bekamen Fehler 500.

## Betrachtete Optionen
* **Option 1:** Reset hinter der Wartungsseite
* **Option 2:** Blue-Green – zweite Datenbank daneben aufbauen und umschalten
* **Option 3:** Bestehende Lösung beibehalten – Reset ohne Schutz

## Entscheidung
**Gewählte Option:** "Wartungsmodus", weil er die Fehler 500 beseitigt und Blue-Green für eine Demo zu viel Maschinerie wäre.

Gemessen sind das rund 17 Sekunden 503 pro Stunde – abgenommen.

## Konsequenzen
* Geplante Aufgaben laufen auf der Demo nicht zur vollen Stunde, sondern zur Minute 20.

### Positiv
* Keine Fehler 500 mehr während des Resets.
* Einfach: keine zweite Datenbank, kein Umschalten.

### Negativ / Risiken (Trade-offs)
* Rund 17 Sekunden pro Stunde ist die Demo nicht erreichbar. Das ist kein Fehler.
* Wächst der Reset deutlich (etwa mit mehr Demo-Daten), wird es wieder ein Thema – dann mit gemessener Zahl.
