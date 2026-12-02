# [ADR-0009] Löschen heißt Papierkorb

* **Status:** Akzeptiert
* **Datum:** 2026-12-02
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Fast alles, was dokumentiert wird, landete beim Löschen im Papierkorb des Kunden und ließ sich von dort wiederherstellen. Zwei Arten nicht: Dateien (Eintrag und Datei auf der Platte sofort weg) und Checklisten (samt aller abgehakten Punkte, Freigaben und Antrag). Ein falscher Klick war dort endgültig – ausgerechnet bei hochgeladenen Verträgen und Unterlagen und bei Checklisten, deren Verlauf belegt, wer wann was eingerichtet hat.

## Betrachtete Optionen
* **Option 1:** Jede Art, die ein Benutzer löschen kann, geht in den Papierkorb (`SoftDeletes` und Eintrag in `config('custom.trashables')`); endgültig gelöscht wird nur unter Admin › Papierkorb.
* **Option 2:** Ausnahmen je Art zulassen und nur die Rückfrage deutlicher machen.

## Entscheidung
**Gewählte Option:** "Option 1", weil ein Benutzer nicht wissen muss, welche Art sich zurückholen lässt und welche nicht – „Löschen“ bedeutet überall dasselbe.

* Neue Arten mit Löschknopf bekommen `SoftDeletes` und einen Eintrag in `custom.trashables`.
* Endgültiges Löschen (auch der Datei auf der Platte und anhängender Daten) passiert an einer Stelle: `AdminTrash::endgueltig()`.
* Wiederherstellen verlangt das Recht `{art}_delete` – wer nicht löschen darf, darf es auch nicht rückgängig machen.

## Konsequenzen

### Positiv
* Ein versehentliches Löschen ist für Kunden und Techniker ohne Backup rückholbar.
* Papierkorb, Datenwachstum, „Zuletzt geändert“ und Statistik kennen die Arten automatisch über dieselbe Liste.

### Negativ / Risiken (Trade-offs)
* Gelöschte Dateien belegen weiter Platz, bis der Admin-Papierkorb geleert wird.
* Abfragen ohne Eloquent (`DB::table`, Joins) sehen Gelöschtes weiterhin und müssen `deleted_at` selbst prüfen.
* Hängende Daten bleiben bis zum endgültigen Löschen stehen (z. B. Checklisten-Punkte) – gewollt, damit sie mit zurückkommen.
