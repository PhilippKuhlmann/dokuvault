# [ADR-0008] Tests auf SQLite, Produktion auf MySQL

* **Status:** Akzeptiert
* **Datum:** 2026-12-02 (aufgeschrieben; gilt seit Beginn)
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Die Testsuite (über 2000 Tests) läuft mit SQLite im Speicher – schnell, ohne Datenbankserver, parallel in rund 20 Sekunden. Produktion und Demo laufen auf MySQL. Die beiden unterscheiden sich in Einzelheiten: `LIKE` mit Unterstrich und `ESCAPE`, Sortierung, Datumsfunktionen, strikte Typen.

## Betrachtete Optionen
* **Option 1:** Tests auf SQLite im Speicher, datenbanknahe Änderungen zusätzlich gegen MySQL prüfen
* **Option 2:** Die Suite auf MySQL umstellen

## Entscheidung
**Gewählte Option:** "SQLite im Speicher", weil die Suite so schnell bleibt und ohne Datenbankserver in CI läuft.

Datenbanknahe Änderungen (Migrationen, rohe Abfragen, `LIKE`, Datumsvergleiche) werden zusätzlich gegen MySQL geprüft – lokal per `tinker` oder vor dem Deploy.

## Konsequenzen
* Abfragen, die auf beiden unterschiedlich laufen, über gemeinsame Helfer schreiben (z. B. `whereEnthaelt` für die Suche mit `ESCAPE`).

### Positiv
* Rund 20 Sekunden für die ganze Suite, parallel, ohne Server.
* CI braucht keine Datenbank.

### Negativ / Risiken (Trade-offs)
* Eine grüne Suite beweist nicht, dass eine Abfrage auf MySQL läuft.
* Die Prüfung gegen MySQL ist Handarbeit und kann vergessen werden.
