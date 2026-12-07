# [ADR-0010] Dateiordner nur in der Datenbank

* **Status:** Akzeptiert
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Unter „Dateien“ lag bisher alles in einer flachen Liste. Wer für 50 Mitarbeiter VPN-OTP-Codes als PNG ablegt, hat danach 50 Zeilen zwischen Verträgen und Netzplänen. Gewünscht sind Ordner, auch verschachtelt (z. B. VPN › OTP-Codes), und dass sich Dateien hineinlegen und verschieben lassen.

Offen war, ob ein Ordner auch auf der Platte ein Verzeichnis ist und was mit dem Papierkorb geschieht (ADR-0009: Löschen heißt Papierkorb).

## Betrachtete Optionen
* **Option 1:** Ordner nur als Tabelle `file_folders` (`parent_id` für die Verschachtelung), Dateien zeigen per `file_folder_id` darauf; auf der Platte bleibt alles flach in `{kunde}/files/`.
* **Option 2:** Ordner als echte Verzeichnisse unter `{kunde}/files/`; Verschieben und Umbenennen bewegen Dateien auf der Platte.

## Entscheidung
**Gewählte Option:** "Option 1", weil Verschieben und Umbenennen dann nur eine Spalte ändern. Kein Dateisystem-Vorgang kann halb gelingen, und die Pfadprüfung (`StoragePath::belongsTo`, Schutz gegen `../`) bleibt, wie sie ist.

* Tiefe höchstens `FileFolder::MAX_DEPTH` (5) Ebenen; ein Ordner kommt nicht in sich selbst oder seinen Unterordner.
* **Nur ein leerer Ordner lässt sich löschen**, und zwar endgültig statt in den Papierkorb. Er hält nichts Eigenes, ein leerer Ordner nichts, das man zurückwollte. Das ist die eine Ausnahme von ADR-0009; die Dateien darin gehen wie bisher einzeln in den Papierkorb.
* Eine Datei im Papierkorb, deren Ordner gelöscht wird, kommt beim Wiederherstellen auf der obersten Ebene zurück (`nullOnDelete`).
* Rechte: Ordner anlegen = `file_create`, umbenennen und verschieben = `file_update`, löschen = `file_delete`.

## Konsequenzen

### Positiv
* Ordnen ist billig und kann nicht scheitern: keine Dateien, die beim Verschieben auf der Platte verloren gehen.
* Bestehende Dateien bleiben unverändert (oberste Ebene), keine Datenmigration auf der Platte.

### Negativ / Risiken (Trade-offs)
* Wer direkt auf dem Server in `storage/app/{kunde}/files/` schaut, sieht keine Ordner – nur die App kennt sie.
* Ein voller Ordner lässt sich nicht in einem Zug löschen; erst leeren.
