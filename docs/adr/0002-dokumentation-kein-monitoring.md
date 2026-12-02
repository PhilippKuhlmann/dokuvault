# [ADR-0002] DokuVault dokumentiert, es überwacht nicht

* **Status:** Akzeptiert
* **Datum:** 2026-11-14
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Mit dem Netzwerk-Scan per SNMP lag es nahe, auch Zustandswerte mitzunehmen: Tonerstand, Seitenzähler, Akkuzustand der USV, dazu Alarme. Damit wäre DokuVault zum Monitoring-Werkzeug geworden – mit Erwartungen an Verfügbarkeit, Schwellwerte und Benachrichtigungen, die es nicht erfüllen soll.

## Betrachtete Optionen
* **Option 1:** Agents und Scans pflegen nur Stammdaten
* **Option 2:** Zustands- und Verbrauchswerte per SNMP mitnehmen, samt Alarmen

## Entscheidung
**Gewählte Option:** "Nur Stammdaten", weil DokuVault eine Dokumentation ist und keine Erwartungen an Überwachung wecken soll.

Agents und Scans liefern, was eine Dokumentation braucht: IP-Adresse, Modell, Seriennummer, Firmware, Betriebssystem, Rollen. Keine Zustands- oder Verbrauchswerte, keine Alarme dazu.

## Konsequenzen
* Neue Agent- oder Scan-Funktionen liefern Felder, die man auch von Hand dokumentieren würde – nichts, was sich stündlich ändert.
* Von Hand gepflegte Felder (Standort, Notizen, Zugangsdaten) fasst ein Agent nie an.
* Ablauffristen (Zertifikate, Lizenzen, Garantien) sind Dokumentation, kein Monitoring: Sie bleiben, samt Ablauf-Mail.

### Positiv
* Klare Grenze: keine Schwellwerte, Benachrichtigungen oder Verfügbarkeitszusagen zu pflegen.
* Die Daten ändern sich selten und bleiben überschaubar.

### Negativ / Risiken (Trade-offs)
* Wer Toner- oder Akkustände sehen will, braucht ein eigenes Monitoring-Werkzeug daneben.
* Bei jeder neuen Agent- oder Scan-Funktion muss die Grenze neu gezogen werden.

## Links & Referenzen (optional)
* Verwandt: [ADR-0003](0003-agent-gruen-heisst-daten.md)
