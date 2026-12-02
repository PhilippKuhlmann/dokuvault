# [ADR-0003] Ein Agent ist grün, wenn er Daten liefert

* **Status:** Akzeptiert
* **Datum:** 2026-11-14
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Die Agenten-Liste zeigte „Veeam Backup ✕“ in Rot, weil der Agent ein fehlgeschlagenes Backup gemeldet hatte. Der Agent selbst hatte aber einwandfrei gearbeitet – rot sah aus, als müsse man am Agenten etwas reparieren.

## Betrachtete Optionen
* **Option 1:** Der Agent-Status sagt nur, ob Daten ankommen
* **Option 2:** Der Agent-Status spiegelt das fachliche Ergebnis (Backup fehlgeschlagen → rot)

## Entscheidung
**Gewählte Option:** "Status = Daten kommen an", weil Rot eindeutig heißen soll: am Agenten ist etwas zu reparieren.

Liefert ein Agent Daten, ist er grün – egal, ob der Inhalt gut oder schlecht ist. Rot nur, wenn er schweigt oder das Script abbricht.

## Konsequenzen
* Agent-Scripte enden nur bei eigenen Fehlern mit Exit-Code ≠ 0; fachliche Fehler melden sie als Daten.

### Positiv
* Ein roter Agent ist immer ein Fall für den Agenten selbst, nie für das, was er meldet.

### Negativ / Risiken (Trade-offs)
* Fachliche Ergebnisse (Backup fehlgeschlagen, Zertifikat läuft ab) sieht man nicht in der Agenten-Liste; sie gehören auf ihre eigenen Seiten und ins Dashboard und müssen dort auch auftauchen.

## Links & Referenzen (optional)
* Verwandt: [ADR-0002](0002-dokumentation-kein-monitoring.md)
