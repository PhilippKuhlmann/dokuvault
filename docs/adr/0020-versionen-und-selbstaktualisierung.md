# [ADR-0020] Versionsnummern ab 1.0.0 und Aktualisierung durch einen Cronjob

* **Status:** Akzeptiert
* **Datum:** 2026-12-20
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Die Version war das Datum der letzten Änderung. Sie sagte nicht, ob ein Update Fehler behebt oder etwas umbaut, und jede Änderung war eine neue Version. Außerdem wurde die Produktion von Hand aktualisiert; sie soll sich selbst aktualisieren können, einstellbar und auch bei anderen, die DokuVault betreiben.

## Betrachtete Optionen
* **Option 1:** GitHub deployt bei jedem Push per SSH auf die Produktion, wie bei der Demo
* **Option 2:** Die Webanwendung aktualisiert sich selbst
* **Option 3:** Ein Cronjob von root installiert veröffentlichte Versionen, die Anwendung sagt nur wann

## Entscheidung
**Gewählte Option:** "Ein Cronjob von root installiert veröffentlichte Versionen". Option 1 verlangt, dass GitHub jeden Server erreicht, und bringt an manchen Tagen über zehn Wartungsfenster. Option 2 verlangt, dass die Webseite ihren eigenen Code schreiben darf; wer sie übernimmt, tauscht dann das Programm aus.

* Versionen heißen `HAUPT.NEBEN.FEHLER`, Quelle bleibt das Changelog. Unveröffentlichtes steht unter `## In Arbeit`.
* `release.yml` macht aus einer neuen Nummer nach grünen Tests Tag und Release.
* `update.sh` traut der Anwendung nicht: Es nimmt von ihr nur eine Versionsnummer an, und nur eine, deren Tag den installierten Stand enthält. Eine ältere Version lässt sich so nicht unterschieben.
* `deploy.sh` und `update.sh` führen Laravel als Webserver-Benutzer aus. Artisan lädt `bootstrap/cache/*.php`, und das darf die Webseite schreiben.
* Vorher läuft eine volle Sicherung, nicht nur die Datenbank: Die Aufbewahrung behält die jüngste Sicherung des Tages, eine reine Datenbanksicherung verdrängte die volle.
* Voreingestellt ist „nur Bescheid geben“. Die Seite darf nur die Admin-Rolle öffnen.

## Konsequenzen

### Positiv
* Ein Push mit neuer Nummer genügt, um alle Installationen zu versorgen, die das wollen.
* Bricht der Einbau vor den Migrationen ab, läuft die vorherige Version weiter.

### Negativ / Risiken
* Wer das GitHub-Konto übernimmt, bestimmt, was sich automatisch installiert. Zwei-Faktor-Anmeldung dort ist Pflicht.
* Scheitert eine Migration, gibt es keinen automatischen Weg zurück, nur die Sicherung.
* Jeder Server braucht einmalig den Cronjob.
