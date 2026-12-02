# 0002. DokuVault dokumentiert, es überwacht nicht

- **Status:** Angenommen
- **Datum:** 14.11.2026

## Kontext

Mit dem Netzwerk-Scan per SNMP lag es nahe, auch Zustandswerte mitzunehmen: Tonerstand, Seitenzähler, Akkuzustand der USV, dazu Alarme. Damit wäre DokuVault zum Monitoring-Werkzeug geworden – mit Erwartungen an Verfügbarkeit, Schwellwerte und Benachrichtigungen, die es nicht erfüllen soll.

## Entscheidung

Agents und Scans pflegen nur **Stammdaten**, die eine Dokumentation braucht: IP-Adresse, Modell, Seriennummer, Firmware, Betriebssystem, Rollen. Keine Zustands- oder Verbrauchswerte, keine Alarme dazu.

## Konsequenzen

- Neue Agent- oder Scan-Funktionen liefern Felder, die man auch von Hand dokumentieren würde – nichts, was sich stündlich ändert.
- Von Hand gepflegte Felder (Standort, Notizen, Zugangsdaten) fasst ein Agent nie an.
- Ablauffristen (Zertifikate, Lizenzen, Garantien) sind Dokumentation, kein Monitoring: Sie bleiben, samt Ablauf-Mail.
