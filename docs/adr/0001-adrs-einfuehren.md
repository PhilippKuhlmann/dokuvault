# [ADR-0001] Architekturentscheidungen als ADRs festhalten

* **Status:** Akzeptiert
* **Datum:** 2026-12-02
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Begründungen für Entscheidungen standen bisher verstreut: in Commit-Nachrichten, in langen Code-Kommentaren und im Changelog. Wer wissen wollte, *warum* etwas so ist (warum kein Monitoring, warum Alpine so eingeschränkt, warum die Demo stündlich kurz weg ist), musste die richtige Stelle schon kennen.

## Betrachtete Optionen
* **Option 1:** ADRs als Markdown-Dateien in `docs/adr/`, im Repository neben dem Code
* **Option 2:** Bestehende Lösung beibehalten – Begründungen in Commits, Kommentaren und Changelog

## Entscheidung
**Gewählte Option:** "ADRs in `docs/adr/`", weil die Begründungen dann an einer Stelle stehen und mit dem Code durch Git gehen.

Eine Datei je Entscheidung, fortlaufend nummeriert, nach `vorlage.md`. Die wichtigsten bereits getroffenen Entscheidungen sind rückwirkend als 0002–0008 aufgeschrieben, mit dem Datum, an dem sie gefallen sind.

## Konsequenzen
* Bei jeder Änderung, die unter „Wann ein ADR?“ in der README fällt, gehört ein ADR dazu – im selben Commit.
* Akzeptierte ADRs bleiben stehen; Änderungen laufen über ein neues ADR, das das alte ersetzt.

### Positiv
* Das *Warum* ist auffindbar, ohne die richtige Commit-Nachricht kennen zu müssen.
* Code-Kommentare dürfen kürzer werden und auf das ADR verweisen („siehe docs/adr/0004“).

### Negativ / Risiken (Trade-offs)
* Etwas Mehraufwand je Entscheidung.
* ADRs veralten unbemerkt, wenn eine Entscheidung im Code geändert wird, ohne ein neues ADR zu schreiben.

## Links & Referenzen (optional)
* [README mit Ablauf und Liste](README.md)
