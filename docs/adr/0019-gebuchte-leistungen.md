# [ADR-0019] Gebuchte Leistungen beim Kunden anhaken

* **Status:** Akzeptiert
* **Datum:** 2026-12-20
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Als MSP bieten wir feste Leistungen an, etwa Patch-Management, Monitoring und Backup-Prüfung. Ob ein Kunde sie gebucht hat, stand nirgends.

## Betrachtete Optionen
* **Option 1:** Feste Schalter am Kunden im Code
* **Option 2:** Katalog im Adminbereich, beim Kunden anhaken
* **Option 3:** Zusätzlich Verträge mit Laufzeit, Kündigungsfrist und Erinnerung

## Entscheidung
**Gewählte Option:** "Katalog im Adminbereich, beim Kunden anhaken", weil die Leistungen ohne Programmierung änderbar sein müssen und DokuVault nur beantworten soll: Hat der Kunde das oder nicht? Verträge und Fristen gehören nicht in die Dokumentation.

* `managed_services` ist der Katalog (Admin › Auswahlmenüs › Leistungen). Er gilt für die ganze Installation. Er heißt nicht `services`: Das sind die Dienste eines Servers.
* `booked_services` ist der Haken. Keine Zeile heißt: nicht gebucht.
* Eine Leistung lässt sich erst löschen, wenn kein Kunde sie mehr hat.
* Zwei Rechte: `bookedservice_view` (sehen) und `bookedservice_manage` (anhaken). Beim Update bekommt „sehen“ jede Rolle, die Software-Lizenzen sieht, „anhaken“ nur die Techniker (`see_hidden`).

## Konsequenzen

### Positiv
* Wer die Kundenseite öffnet, sieht die gebuchten Leistungen sofort.
* Im Katalog steht zu jeder Leistung, welcher Kunde sie hat und welcher nicht.

### Negativ / Risiken
* Ein Haken sagt, dass etwas vereinbart ist, nicht, dass es erledigt wurde.
