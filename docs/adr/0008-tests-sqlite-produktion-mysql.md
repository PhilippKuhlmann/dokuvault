# 0008. Tests auf SQLite, Produktion auf MySQL

- **Status:** Angenommen
- **Datum:** 02.12.2026 (aufgeschrieben; gilt seit Beginn)

## Kontext

Die Testsuite (über 2000 Tests) läuft mit SQLite im Speicher – schnell, ohne Datenbankserver, parallel in rund 20 Sekunden. Produktion und Demo laufen auf MySQL. Die beiden unterscheiden sich in Einzelheiten: `LIKE` mit Unterstrich und `ESCAPE`, Sortierung, Datumsfunktionen, strikte Typen.

## Entscheidung

Die Tests bleiben auf SQLite. Datenbanknahe Änderungen (Migrationen, rohe Abfragen, `LIKE`, Datumsvergleiche) werden zusätzlich gegen MySQL geprüft – lokal per `tinker` oder vor dem Deploy.

Bewusst nicht: die Suite auf MySQL umstellen – langsamer und braucht einen Server in CI.

## Konsequenzen

- Eine grüne Suite beweist nicht, dass eine Abfrage auf MySQL läuft.
- Abfragen, die auf beiden unterschiedlich laufen, über gemeinsame Helfer schreiben (z. B. `whereEnthaelt` für die Suche mit `ESCAPE`).
