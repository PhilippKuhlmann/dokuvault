# 0006. Demo-Reset im Wartungsmodus statt Blue-Green

- **Status:** Angenommen
- **Datum:** 31.10.2026

## Kontext

Die öffentliche Demo baut ihre Datenbank jede Stunde neu auf (`demo:reset`, `migrate:fresh` samt Demo-Daten). Anfragen mitten hinein trafen auf halb fertige Tabellen und bekamen Fehler 500.

## Entscheidung

Der Reset läuft hinter der Wartungsseite. Gemessen sind das rund 17 Sekunden 503 pro Stunde – abgenommen.

Bewusst nicht: eine zweite Datenbank daneben aufbauen und umschalten (Blue-Green). Für eine Demo zu viel Maschinerie.

## Konsequenzen

- Die 17 Sekunden sind kein Fehler. Erst wenn der Reset deutlich länger dauert (etwa weil die Demo-Daten wachsen), wird es wieder ein Thema – dann mit gemessener Zahl.
- Geplante Aufgaben laufen auf der Demo nicht zur vollen Stunde, sondern zur Minute 20.
