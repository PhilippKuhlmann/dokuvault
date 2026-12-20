# [ADR-0018] Räume je Standort, optional am Gerät

* **Status:** Akzeptiert
* **Datum:** 2026-12-20
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Ein Gerät gehört bisher zu einem Standort. In welchem Raum es steht, ließ sich nur als Freitext festhalten, und das auch nur an wenigen Stellen. Damit gibt es keine Antwort auf „Was steht im Serverraum?“.

## Betrachtete Optionen
* **Option 1:** Freitextfeld „Raum“ an jedem Gerät
* **Option 2:** Räume als eigene Einträge je Standort, am Gerät auswählbar
* **Option 3:** Beliebig tiefe Ortsstruktur (Gebäude, Etage, Raum, Schrank)

## Entscheidung
**Gewählte Option:** "Räume als eigene Einträge je Standort", weil derselbe Raum dann überall gleich heißt und umgekehrt zeigt, was in ihm steht. Die Etage ist ein Feld am Raum, keine eigene Ebene.

* Das Feld `room_id` ist überall leer erlaubt. Wer keine Räume pflegt, merkt nichts davon.
* Ein eingebautes Gerät steht im Raum seines Schranks. Ein Eintrag am Gerät selbst geht vor.
* Ein Raum gehört zu genau einem Standort. Zieht ein Gerät an einen anderen Standort, wird sein Raum geleert – egal ob Browser, App oder Agent es umzieht (`HasRoom`). Wird der Standort eines Raums korrigiert, wandert sein Inhalt mit.
* Ein Raum im Papierkorb zählt als kein Raum. Wird er wiederhergestellt, stehen die Geräte wieder darin.
* Rechte: Räume haben eigene Rechte (`room_*`). Beim Update bekommt sie jede Rolle, die das entsprechende Recht für Standorte hat.

## Konsequenzen

### Positiv
* Suche, PDF, Export und App kennen den Raum.
* Fehlt ein Raum, lässt er sich direkt im Geräteformular anlegen.

### Negativ / Risiken
* 20 Tabellen haben eine Spalte mehr. Ein neuer Gerätetyp braucht sie ebenfalls; `RoomTest` prüft, dass Spalte, Trait, Regel und Formularfeld zusammenpassen.
* Die Freitexte „Montageort“ und „Ort“ bleiben für die genaue Stelle im Raum. Sie werden nicht automatisch in Räume umgewandelt.
* Der Raum an der Netzwerkdose bleibt Freitext: Er steht so auf dem Patchplan.
