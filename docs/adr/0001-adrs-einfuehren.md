# 0001. Architekturentscheidungen als ADRs festhalten

- **Status:** Angenommen
- **Datum:** 02.12.2026

## Kontext

Begründungen für Entscheidungen standen bisher verstreut: in Commit-Nachrichten, in langen Code-Kommentaren und im Changelog. Wer wissen wollte, *warum* etwas so ist (warum kein Monitoring, warum Alpine so eingeschränkt, warum die Demo stündlich kurz weg ist), musste die richtige Stelle schon kennen.

## Entscheidung

Architekturentscheidungen kommen als kurze Markdown-Dateien nach `docs/adr/`, eine Datei je Entscheidung, nummeriert, im Format Kontext – Entscheidung – Konsequenzen (`vorlage.md`). Sie liegen im Repository neben dem Code und gehen mit ihm durch Git.

Die wichtigsten bereits getroffenen Entscheidungen sind rückwirkend als 0002–0008 aufgeschrieben, mit dem Datum, an dem sie gefallen sind.

## Konsequenzen

- Bei jeder Änderung, die unter „Wann ein ADR?“ in der README fällt, gehört ein ADR dazu – im selben Commit.
- Angenommene ADRs bleiben stehen; Änderungen laufen über ein neues ADR, das das alte ablöst.
- Code-Kommentare dürfen kürzer werden und auf das ADR verweisen („siehe docs/adr/0004“).
