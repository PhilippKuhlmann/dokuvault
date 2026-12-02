# 0003. Ein Agent ist grün, wenn er Daten liefert

- **Status:** Angenommen
- **Datum:** 14.11.2026

## Kontext

Die Agenten-Liste zeigte „Veeam Backup ✕“ in Rot, weil der Agent ein fehlgeschlagenes Backup gemeldet hatte. Der Agent selbst hatte aber einwandfrei gearbeitet – rot sah aus, als müsse man am Agenten etwas reparieren.

## Entscheidung

Der Status eines Agenten sagt nur, ob er **Daten bekommt**. Liefert er Daten, ist er grün – egal, ob der Inhalt gut oder schlecht ist. Rot nur, wenn er schweigt oder das Script abbricht.

## Konsequenzen

- Fachliche Ergebnisse (Backup fehlgeschlagen, Zertifikat läuft ab) gehören auf ihre eigenen Seiten und ins Dashboard, nicht in den Agent-Status.
- Agent-Scripte enden nur bei eigenen Fehlern mit Exit-Code ≠ 0; fachliche Fehler melden sie als Daten.
- Verwandt: [0002](0002-dokumentation-kein-monitoring.md).
