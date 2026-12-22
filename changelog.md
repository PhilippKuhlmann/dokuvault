# Changelog

## 1.0.1 (22.12.2026)

### Added

- **Das Kunden-Dashboard zeigt ablaufende Domains und Firewall-Subscriptions.** Bisher standen sie nur in der Ablauf-Mail. Die App-Schnittstelle liefert sie ebenfalls.
- **Gebuchte Leistungen stehen unter „Zuletzt geändert“** und in den Rollen bei der Gruppe „Kunde“.

### Changed

- **Menü und Seiten benutzen dieselben Namen.** Zum Beispiel AD-Benutzer, WLAN-Netze und Mail-Anbieter; aus „Passwort“ ist überall „Kennwort“ geworden.
- **Logins und Postfächer brauchen einen Namen.** Bei Computern ist das Betriebssystem jetzt freiwillig.
- **Protokoll und Statistik nennen die Objektarten auf Deutsch.**
- **Hinweistexte haben mehr Kontrast,** Dialoge und Symbole sind für Vorleseprogramme benannt.

### Fixed

- **Ein Standort lässt sich nicht mehr samt seiner Geräte endgültig löschen.** Hängt noch etwas daran, bleibt er im Papierkorb, und DokuVault sagt, wie viele Einträge es sind.
- **Der IP-Plan öffnet sich auch, wenn der DHCP-Bereich direkt hinter dem Gateway beginnt.**
- **Was länger als ein Jahr abgelaufen ist, wird nicht mehr jeden Tag gemeldet.**
- **Archivierte Kunden bekommen keine Ablauf-Mails und keine nächtlichen Prüfungen mehr.**
- **Ein Update, das an GitHub oder an der Sicherung scheitert, wird in der nächsten Nacht noch einmal versucht.**
- **Lange Kundenexporte werden nicht mehr doppelt gestartet.**
- **Räume im Papierkorb gehen nicht mehr verloren,** wenn ein Gerät bearbeitet oder der Raum verschoben wird.
- **Die App zeigt verknüpfte Einträge wie Netz und AD-Gruppe mit Namen.**
- **Kleinere Fehler in der Anzeige:** toter Knopf „Neu“ beim Support-Ende, gequetschter Hinweis auf dem Handy, abgeschnittene Datumsangaben in der Statistik, halb verdeckter Bearbeiten-Knopf in breiten Tabellen, „1 Gruppen“.

### Security

- **Namen aus Checklisten können im AD-Skript keine Befehle mehr auslösen.** Bitte vorher heruntergeladene Skripte nicht mehr verwenden, sondern neu herunterladen.
- **phpseclib und commonmark aktualisiert.** Für beide waren Lücken gemeldet, eine davon kritisch.
- **Die zweite Stufe verlangt beim Einrichten das Kennwort, wenn der Zugang keine Mailadresse hat.** Das gilt auch für die App.
- **Der Kundenexport packt nur noch Dateien ein, die wirklich zum Kunden gehören.**

## 1.0.0 (20.12.2026)

Versionen zählen ab jetzt als 1.0.0 statt als Datum: die letzte Stelle für behobene Fehler, die mittlere für Neues, die erste für große Umbauten.

### Added

- **DokuVault kann sich selbst aktualisieren.** Unter Admin › Einstellungen › Aktualisierung: aus, nur Bescheid geben oder zur gewählten Uhrzeit installieren, dazu ein Knopf „Jetzt aktualisieren“. Vor jedem Update wird gesichert, bei einem Fehler kommt eine Mail.
- **Das Installieren braucht einmalig einen Cronjob auf dem Server.** Den fertigen Befehl zeigt die Seite. Voreingestellt ist „Nur Bescheid geben“; dafür fragt DokuVault stündlich bei GitHub nach.

### Changed

- **Neue Versionen erscheinen auf GitHub von selbst,** sobald eine neue Nummer im Changelog steht und die Tests grün sind.

### Security

- **`deploy.sh` führt Laravel nicht mehr als root aus.** Es lud dabei Dateien, die auch die Webseite schreiben darf.

## 26.12.20

### Added

- **Gebuchte Leistungen beim Kunden.** Unter Kunde › Leistungen lässt sich anhaken, was ein Kunde gebucht hat. Die gebuchten Leistungen stehen auch oben auf der Kundenseite.
- **Welche Leistungen es gibt, ist frei wählbar.** Der Katalog steht unter Admin › Auswahlmenüs › Leistungen; vorbelegt sind Patch-Management, Monitoring und Backup-Prüfung. Zu jeder Leistung zeigt er, welche Kunden sie haben und welche nicht.
- **Räume beim Kunden.** Unter Kunde › Räume lassen sich je Standort Räume anlegen, mit Etage und Notiz. An Servern, Access Points, Computern und allen anderen Geräten, an Serverschränken und Patchfeldern gibt es dafür das Feld „Raum“. Es ist überall freiwillig.
- **Der Raum zeigt, was in ihm steht.** Aufgeklappt listet er seine Geräte auf, jedes mit Link.
- **Eingebaute Geräte stehen im Raum ihres Schranks.** Am Gerät muss dafür nichts eingetragen werden.
- **Ein fehlender Raum lässt sich direkt im Geräteformular anlegen.**
- **Räume stehen auch in der Suche, im PDF, im Kundenexport und in der App-Schnittstelle.** Wer bisher Standorte bearbeiten durfte, darf nach dem Update auch Räume bearbeiten.

### Changed

- **Wechselt ein Gerät den Standort, wird sein Raum geleert.** Ein Raum gehört immer zu genau einem Standort.

### Security

- **Guzzle 8.8.1 schließt eine gemeldete Sicherheitslücke.** Guzzle ist die Bibliothek, über die DokuVault andere Server abruft.

## 26.12.16

### Changed

- **DokuVault steht jetzt unter der AGPL-3.0 statt der MIT-Lizenz.** Die Nutzung bleibt frei, auch gewerblich. Wer DokuVault ändert und weitergibt oder als Dienst anbietet, muss den geänderten Quellcode offenlegen. Was vorher veröffentlicht wurde, bleibt unter MIT.

### Fixed

- **Die IPAM-Seite ist auf Englisch vollständig übersetzt.** „von … Adressen belegt“, „belegt“, „frei“ und „DHCP-Bereich“ standen dort auch auf der englischen Oberfläche auf Deutsch.
- **Demodaten: „Letzter Erfolg“ ist bei den Backups gefüllt.** Die Spalte blieb bei Veeam und vzdump leer, obwohl es erfolgreiche Läufe gab.

### Internal

- **Das Screenshot-Werkzeug nimmt den Netzplan mit auf.**

### Security

- **Symfony 7.4.27** schließt 32 gemeldete Sicherheitslücken in 7 Paketen, einige davon mit der Einstufung „hoch“.

## 26.12.10

### Changed

- **Seitentitel sehen überall gleich aus.** Bisher gab es sie in zwei Größen und mehreren Farben. Auf dem Handy sind sie etwas kleiner. Die Seiten „Mail“ und „Fernwartung“ heißen jetzt auch oben so wie im Menü, statt beide „Einstellungen“.
- **Fehlermeldungen oben auf der Seite haben ein gemeinsames Aussehen** mit Symbol. In Formularen wie „Neuer Dienst“ stehen sie jetzt unter dem Titel statt ganz unten hinter den Knöpfen.

### Fixed

- **Das Benutzermenü ist am Handy wieder überall erreichbar.** Im Admin-Bereich war „DokuVault · Admin“ zu breit, auf mehreren Listen und Formularen die ganze Seite. Auch ein langer eigener Programmname verdrängt die Knöpfe nicht mehr.
- **Abgelaufene Exporte und PDFs verschwinden pünktlich.** Nach Ablauf der Frist sind sie weder zu sehen noch herunterzuladen, auch in der App und auch dann, wenn die geplante Aufgabe auf dem Server nicht läuft.
- **Englische Texte auf der deutschen Oberfläche.** Bei den Checklisten stand zum Beispiel „2 approvals pending“ statt „2 Freigaben offen“. Acht Texte waren betroffen.
- **Beschriftungen gehören jetzt zu ihrem Feld.** Ein Klick auf „Name“, „Standort“ oder „IP-Adresse“ setzt den Cursor ins Feld bzw. öffnet die Auswahl, und Vorleseprogramme sagen, wofür das Feld da ist. Das fehlte bei rund 50 Feldern, darunter im Formularfenster aller Objektarten, in der Erstaufnahme und in den Filterleisten. Auswahlfelder hatten für Vorleseprogramme bisher nirgends einen Namen, auch dort, wo die Beschriftung schon verknüpft war.
- **Fehlerhafte Felder sind jetzt überall rot umrandet.** In den Admin-Formularen, den Einstellungen und der Erstaufnahme stand bisher nur ein Text dabei, das Feld selbst blieb grau. Die Ecken dieser Felder sind jetzt so rund wie die der Auswahlfelder daneben.
- **Vorleseprogramme lesen die Fehlermeldung zusammen mit dem Feld vor.** Bisher stand sie nur daneben und wurde höchstens einmal angesagt. Im Profil werden fehlerhafte Felder jetzt auch rot umrandet.
- **Felder ohne Namen haben jetzt einen**, darunter die Suche in den Benachrichtigungen, die Seitensuche und die Tabelle der Patchfeld-Ports.

### Internal

- **Sporadisch rote Tests behoben.** Der Test zum Demo-Reset schaltete den Wartungsmodus für alle gleichzeitig laufenden Tests ein; hin und wieder bekam ein anderer dadurch eine 503-Seite.
- **Tests legen Dateien in einem eigenen Ordner ab**, nicht mehr in `storage/app`. Dort löschten sie auch echte Exporte.

### Security

- **Laravel 13.46.0 und phpseclib 3.0.59** schließen gemeldete Sicherheitslücken, darunter eine mit der Einstufung „hoch“ in phpseclib (SFTP-Verbindungen).

## 26.12.09

### Internal

- **Drei lange Methoden aufgeteilt.** `AppServiceProvider::boot`, die Annahme der Firewall-Meldung (`NetworkController::firewall`) und das Speichern aus dem Formular (`ObjectForm::save`) bestehen jetzt aus kurzen Methoden mit je einer Aufgabe. Am Verhalten ändert sich nichts.
- **Kein Fehlalarm bei gleichzeitigen Testläufen.** Zwei Testläufe zur selben Zeit schrieben die Demo-Statistik in denselben Temp-Ordner, und `DemoUsageTest` fiel um. Jeder Testprozess hat jetzt seinen eigenen Ordner.

## 26.12.08

### Added

- **Anmelden mit Passkey.** Auf der Anmeldeseite meldet „Mit Passkey anmelden“ ohne Benutzername und Kennwort an – Fingerabdruck, Gesicht oder die PIN des Geräts genügen, ein Einmalcode ist danach nicht nötig. Passkeys legt man im Profil unter *Passkeys* an (mit dem aktuellen Kennwort, bei AD-Konten dem AD-Kennwort) und entfernt sie dort wieder; nach dem Anlegen kommt eine Mail. Ein Passkey funktioniert nur auf dieser Adresse und lässt sich nicht abfangen. Verlangt der Administrator die zweite Stufe, erfüllt ein Passkey sie ebenfalls; ist er die einzige, genügt das Kennwort allein nicht mehr – auch nicht in der App, dort braucht es weiter den Einmalcode. Administratoren können im Benutzerformular alle Passkeys eines Benutzers entfernen, etwa bei einem verlorenen Gerät. Gesperrte und im AD beendete Konten kommen auch mit Passkey nicht herein. Nur über HTTPS.

### Changed

- **Profilseite neu: Ausweis links, Karten rechts.** Links steht, wer man ist – Name, Rolle, Benutzername, E-Mail, Sprache, letzte Anmeldung – und ein Kasten, der zeigt, wie der Zugang geschützt ist (grün mit Einmalcode oder Passkey, gelb wenn die verlangte zweite Stufe fehlt). Rechts je eine Karte für Angaben, Kennwort, Passkeys, Einmalcode und Ablauf-Mails mit ihrem Stand in einer Zeile; das Formular dahinter klappt erst auf Knopfdruck in der Karte auf, immer nur eines. Die Seite passt so ohne Scrollen auf einen Bildschirm. Nach dem Speichern oder bei einem Fehler ist die passende Karte schon offen, und Links wie `/profile#passkeys` öffnen sie direkt.

### Internal

- **Alle Admin-Seiten prüfen ihre Rechte gleich.** Die 17 älteren Livewire-Seiten im Admin-Bereich (Einstellungen, Statistik, Protokoll, Papierkorb, Backups, API-Token, Betriebssysteme) nutzen jetzt denselben Baustein `AdminArea` wie Kunden, Benutzer, Teams und Rollen: Bei jeder Aktion auf der offenen Seite wird erneut gefragt, ob man in den Admin-Bereich darf und das Recht der Seite hat – nicht nur beim ersten Aufruf. Die verstreuten Einzelprüfungen in den Methoden entfallen. Ein Test stellt sicher, dass jede neue Livewire-Seite unter `/admin` den Baustein nutzt.
- **Schnellere und gründlichere Prüfung bei GitHub.** Die Tests laufen parallel auf allen Kernen statt nacheinander. Neu geprüft wird, ob sich jede Blade-Vorlage übersetzen lässt (auch die, die kein Test aufruft), und ob eines der PHP-Pakete eine bekannte Sicherheitslücke hat (`composer audit`). Composer lädt seine Pakete aus einem Cache, solange sich `composer.lock` nicht ändert.
- **Gemeinsame Helfer heißen englisch.** `Setting::wert/setzen` heißen jetzt `Setting::read/write`, dazu 16 weitere Einstellungs-Abfragen (z. B. `seiteAdmin` → `adminPageSize`, `pdfStunden` → `pdfHours`) und die Such-Helfer `whereEnthaelt` → `whereContains`, `whereBeginntMit` → `whereStartsWith`. Rund 300 Aufrufstellen in 90 Dateien; am Verhalten ändert sich nichts.
- **Kommentare aufgeräumt.** Rund 45 Kommentare verwiesen auf Klassen und Methoden, die inzwischen anders heißen (z. B. `ObjektListe` → `ObjectList`, `GeheimFeld` → `SecretField`, `AnmeldungProtokollieren` → `LogLogin`) oder nicht mehr existieren (`TeamController`, `UserController`). Ein Dutzend Sätze war halb übersetzt, drei brachen mitten im Satz ab. Wo ein Kommentar dabei noch deutsch war, ist er jetzt englisch.

## 26.12.07

### Added

- **Ordner unter „Dateien“.** Ordner lassen sich anlegen, verschachteln (bis fünf Ebenen, z. B. *VPN › OTP-Codes*), umbenennen und löschen, sobald sie leer sind. Oben zeigt ein Pfad, wo man gerade ist; ein Klick springt zurück. Dateien und Ordner lassen sich anhaken und gesammelt in einen anderen Ordner verschieben. Die Suche schaut in alle Ordner und nennt bei jedem Treffer, wo er liegt.
- **Kunden archivieren.** Unter *Admin › Kunden* lässt sich ein Kunde archivieren: Er verschwindet aus der Kundenauswahl, der Suche, dem Dashboard und der Agent-Auswertung, bleibt aber unter dem Reiter *Archiv* lesbar – bearbeiten lässt er sich dort nicht, auch nicht als Admin. Ein Klick auf „Wieder aktivieren“ holt ihn zurück. Kunden-Logins und Agents eines archivierten Kunden werden abgewiesen.
- **Kunden endgültig löschen.** Ein gelöschter Kunde liegt unter dem Reiter *Gelöscht* und lässt sich wiederherstellen. Admins können ihn dort endgültig löschen – nach Eintippen seines Namens. Dabei gehen alle Daten, Dateien, Kunden-Logins und das Protokoll des Kunden mit.
- **Kunden exportieren und importieren.** Unter *Admin › Kunden* lädt der Pfeil-Knopf einen Kunden als ZIP herunter – mit Geräten, Zugangsdaten, Dateien und Checklisten, verschlüsselt mit einem Passwort, das man dabei festlegt (mindestens 12 Zeichen). *Importieren* spielt so eine Datei als neuen Kunden ein, auf derselben oder einer anderen DokuVault-Installation. Kunden-Logins, Agents und das Protokoll reisen nicht mit. Nur für Admins; jeder Export steht im Protokoll. Große Exporte gehen auch über die Konsole (`php artisan customer:export` / `customer:import`).
- **Mehrere Dateien auf einmal hochladen.** Einfach mehrere Dateien auswählen – sie landen im gerade offenen Ordner, jede unter ihrem Dateinamen. Dateien lassen sich auch hineinziehen: aufs Hochladen-Feld oder in die Liste (landen im offenen Ordner) oder direkt auf einen Ordner (landen darin). Beim Loslassen geht der Upload sofort los, am Ende meldet sich die Seite mit „5 von 5 Dateien hochgeladen“. Ein Zähler zeigt den Fortschritt, eine abgelehnte Datei hält die übrigen nicht auf.

- **Dokumentation ansehen und drucken.** Auf dem Dashboard öffnet „Ansehen und drucken“ eine Rückfrage: Mit *Ohne Kennwörter* bleiben alle Kennwörter, Schlüssel und PINs weg – etwa für eine Dokumentation, die an den Kunden oder einen Dienstleister geht. Darunter lassen sich die Kapitel wählen (Stammdaten, Netzwerk, Server & Storage …); vorbelegt ist alles. „Ansehen“ öffnet die Dokumentation als Webseite in einem neuen Tab – mit den Kapiteln links (ein Klick springt hin, das gelesene ist markiert) und einer Leiste oben: *Drucken*, *PDF herunterladen* (wird im Hintergrund erstellt und lädt sich von selbst, sobald es fertig ist) und *HTML herunterladen* (eine einzelne Datei mit Bildern und Schrift, die auch ohne Verbindung genauso aussieht). Ohne Kennwörter steht das auf dem Deckblatt und im Dateinamen. Ansehen und Herunterladen stehen im Protokoll.
- **Das letzte PDF lässt sich ansehen oder herunterladen.** Unter dem Knopf steht weiter das zuletzt erstellte PDF: „PDF ansehen“ öffnet es im Browser, „Herunterladen“ speichert es.
- **Mehr Kennwörter im Kunden-PDF.** Es fehlten Fernwartungs-ID und -Kennwort von Computern, Servern und VMs, USC-PIN und Cloud-Backup-Kennwort der Securepoint-Firewall und die Passphrase der SSH-Schlüssel. Ohne Kennwörter bleiben sie weg; der private SSH-Schlüssel steht weiter bewusst nicht im PDF.
- **Serverschränke im PDF wie am Bildschirm.** Die Blenden haben die Proportionen eines echten 19″-Geräts statt doppelt so flach, daneben steht die Belegung mit Name, Typ und Höheneinheiten. Ein 42-HE-Schrank passt weiter auf eine Seite.
- **Netzlaufwerke im Kunden-PDF.** Unter „Server & Storage“ stehen jetzt die Netzlaufwerke mit Laufwerksbuchstabe, Pfad, Server und den AD-Gruppen für Lesen und Schreiben.
- **Der Kundenexport lässt sich dem Kunden geben.** Im ZIP liegen jetzt auch die PDF-Dokumentation (im Dialog abwählbar) und alle Dateien unter ihren Namen und in ihren Ordnern, dazu eine *LIESMICH.txt*, die erklärt, wie man das ZIP öffnet (7-Zip unter Windows, Keka unter macOS – die Bordmittel können verschlüsselte ZIPs nicht öffnen). Importieren lässt sich die Datei weiter wie bisher, auch ein Export vom alten Stand.

### Changed

- **Der Export wird im Hintergrund erstellt.** Nach dem Klick erscheint er oben unter *Admin › Kunden* bei „Deine Exporte“ und lässt sich dort herunterladen, sobald er fertig ist – nur von dem, der ihn bestellt hat. Er wird nach derselben Frist vom Server gelöscht wie die PDFs. Auf der Konsole legt `customer:export` das PDF ebenfalls bei; `--without-pdf` lässt es weg.
- **Alle Rückfragen im Fenster der Anwendung.** Ob Datei, Ordner, IP-Adresse, IP-Bereich, Einbau im Rack, Checklisten-Auswahl, API-Token, Eintrag im Papierkorb, verknüpfter Login, „Erstaufnahme erledigt“ oder „Werte überschreiben“ beim SSH-Schlüssel: Gefragt wird jetzt überall im eigenen Dialog statt im grauen Kasten des Browsers – mit Dunkelmodus, und der Knopf, der etwas löscht, ist rot. Escape schließt nur die Rückfrage, ein offenes Formular dahinter bleibt stehen.
- **Der Knopf „Dateien auswählen“ ist blau** statt grau auf grauem Feld – im Dunkelmodus war er kaum zu sehen. Gilt überall, wo etwas hochgeladen wird (Dateien, Lizenzen, Gerätemodelle, Rack-Katalog).
- **Die USV steht unter „Server“, gleich nach NAS** – nicht mehr unter „Sonstiges“. So ordnen sie auch der Rollen-Editor und die Befehlspalette ein, und im PDF steht sie im Kapitel „Server & Storage“. Das Backup steht im PDF jetzt unter „Dienste“, wie im Menü; das Kapitel „Sonstiges“ gibt es im PDF nicht mehr.
- **Der Code wird jetzt auch ohne Ausführen geprüft (Larastan).** Bei jedem Push liest ein Prüfwerkzeug den ganzen Code und findet Aufrufe ins Leere, unbekannte Klassen oder falsche Werte – auch an Stellen, die kein Test durchläuft. Was es beim Einführen schon gab, ist eingefroren; rot wird es nur für Neues. Gleich mit erledigt: Alle Beziehungen in den Models tragen ihren Typ, und die Liste der Postfach-Anbieter zählt in der Datenbank, statt alle Einträge zu laden.
- **Neues Nachladen in Listen fällt jetzt auf.** Fragt eine Liste zu jeder Zeile einzeln die Datenbank (N+1), brechen die Tests ab; lokal und im Docker-Test steht eine Warnung im Log. In Produktion ändert sich nichts.

### Fixed

- **Die App zeigt den Standort wieder bei allen Geräten.** Bei 16 Arten – Computer, Drucker, Scanner, Switches, Accesspoints, Telefone, Kameras, Maschinen und weitere – fehlte im Code die Verbindung vom Gerät zu seinem Standort. Gespeichert war er, angezeigt wurde er in der iOS-App nicht; im PDF fehlte er bei den Maschinen.
- **Das Feld „Typ“ bei Servern ist weg.** Was man dort eintrug, wurde nie gespeichert – die Spalte dafür gab es nicht. Ein Test prüft jetzt für jedes Formular, dass jedes Feld eine Spalte hat.
- **Listen und PDF laden schneller.** WLAN, Postfächer, SIP-Anschlüsse, Patchfelder, AD-Domänen und mehrere Abschnitte des PDFs (Server, VMs, Computer, Scanner, Maschinen, Postfächer, Windows-Lizenzen) fragten zu jeder Zeile einzeln nach Netz, Anbieter, Betriebssystem oder Host. Jetzt geschieht das mit einer Abfrage für die ganze Liste.

### Security

- **Laravel 13.45 statt 13.42.** Schließt 14 bekannte Sicherheitslücken im Framework, darunter eine als „hoch“ eingestufte: Extreme Zahlenangaben in einem Formularfeld konnten den Server bei der Prüfung lange beschäftigen. Weitere betrafen die Prüfung, ob ein ausgewählter Eintrag existiert (auf MySQL/MariaDB mit Zahl oder Wahrheitswert umgehbar), und Dezimalzahlen. Dazu kleinere Aktualisierungen der mitgelieferten Bibliotheken.
- **Guzzle 8.6.4.** Schließt eine Lücke, über die Zugangsdaten eines Proxys bei der falschen Gegenstelle landen konnten. Dazu Livewire 4.4.11, Sanctum 4.5 und neuere Build-Werkzeuge (Vite 8.4).
- **ws 8.23.1** im Screenshot-Werkzeug der Doku: schließt eine Lücke, mit der sich der Speicher volllaufen lassen konnte. Die App selbst nutzt das Paket nicht.

## 26.12.05

### Changed

- **Admin › Dashboard ist ein Menü.** Darin stehen die Übersicht, *Support-Ende (EOL)* und *Backups aller Kunden* – die beiden Listen über alle Kunden liegen damit gleich neben der Startseite statt in eigenen Menüs „Betriebssysteme“ und „Backups“. Die Backups aller Kunden findet jetzt auch die Befehlspalette.

### Fixed

- **Support-Ende heißt „EOL“, nicht „abgelaufen“.** Ein Windows Server 2012 R2 läuft weiter, er bekommt nur keine Updates mehr – Admin-Dashboard und die Kachel „Support-Ende“ beim Kunden schreiben deshalb „EOL“. „Abgelaufen“ bleibt für das, was wirklich abläuft: Lizenzen, Zertifikate, Garantien.

## 26.12.04

### Fixed

- **„Was ist neu“ öffnet sich auch ohne Anmeldung.** Der Link im Demo-Banner führte Besucher, die nicht angemeldet waren, auf eine Fehlerseite.
- **Eine Bearbeiten-Adresse mit Kundenkürzel statt Nummer** (etwa von Hand eingetippt) zeigt „Nicht gefunden“ statt einer Fehlerseite – bei Kunden, Teams, Benutzern und Rollen.

### Changed

- **Letzte englische Reste und ein Tippfehler.** „User Gesamt“ heißt „Benutzer Gesamt“, „User URL“/„Admin URL“ heißen „Benutzer-URL“/„Admin-URL“, Vorleseprogramme hören „Schließen“ und „Seitenleiste öffnen“ statt englischer Wörter, und in den Einstellungen steht „in den Gerätelisten“.
- **Kennzahl-Kacheln brechen um.** Über den Admin-Listen rutschen die Kacheln auf schmalen Bildschirmen in die nächste Zeile, statt über den Rand zu laufen.

## 26.12.02

### Changed

- **Gerätemodelle: Spalte „Darstellung“ sagt, was wirklich zu sehen ist.** Hatte ein Modell Foto und Zeichnung, nannte die Liste die Zeichnung – im Serverschrank erscheint aber das Foto. Jetzt steht dort „Foto“; „Eigenes Bild“ heißt auch im Rack-Katalog „Foto“.
- **Gerätemodelle mit Produktfoto.** Der Beispielkatalog bringt Fotos für den UniFi USW-Pro-24-PoE und – neu im Katalog – den USW-Pro-Max-48-PoE (1 HE, volle Einbautiefe) sowie den Wortmann TERRA SERVER 7430 G5 (4 HE, volle Einbautiefe) mit; im Serverschrank erscheinen die Geräte damit als Foto statt als Zeichnung. Ein selbst hochgeladenes Bild wird nicht ersetzt.
- **Dateien und Checklisten kommen in den Papierkorb.** Bisher waren beide nach dem Löschen sofort weg – eine hochgeladene Datei samt Inhalt, eine Checkliste samt allen abgehakten Punkten und Freigaben. Jetzt landen sie wie alles andere im Papierkorb des Kunden und lassen sich von dort wiederherstellen, mit allen Punkten. Endgültig gelöscht – auch von der Platte – wird erst unter Admin › Papierkorb. Ein Download oder das AD-Skript einer gelöschten Checkliste funktioniert nicht mehr.
- **Änderungen an IP-Bereichen stehen im Protokoll.** Wer einen reservierten Bereich eines Netzes angelegt, geändert oder gelöscht hat, steht jetzt mit Bereich und Adressen im Aktivitätsprotokoll.
- **Der Papierkorb des Kunden nennt Einträge wie das Protokoll.** Telefone heißen dort nach ihrer Durchwahl, Checklisten nach der Person – dieselben Namen wie im Aktivitätsprotokoll und im Admin-Papierkorb.

### Fixed

- **„Zuletzt hinzugefügt“ in Rollen, Teams und Benutzern zeigt verlässlich den neuesten Eintrag.** Wurden zwei in derselben Sekunde angelegt, stand mal der eine, mal der andere in der Kachel.

### Internal

- **Neue Vorlage für ADRs.** `docs/adr/vorlage.md` fragt jetzt auch nach den betrachteten Optionen, den Entscheidern und trennt die Konsequenzen in Vor- und Nachteile. Die ADRs 0001–0008 sind auf die neue Form umgestellt, inhaltlich unverändert.
- **Fehlende Tests ergänzt.** Checkliste löschen, Download des AD-Skripts (mit Protokolleintrag), Entfernen des AD-Kennworts, Grenzen und Rechte der Agent-Einstellungen, die Suche unter Rollen, Teams und Kunden, der IP-Plan eines Netzes (Pool, Konflikte, BMC, Sonderfälle wie /31 und /32) und die Liste ablaufender Einträge für die Ablauf-Mail (Fristen, Rechte, Kundenbindung, Garantien, stille Agenten, Reihenfolge).
- **Standortfilter an einer Stelle.** Die Regel „gewählter Standort filtert nur, wenn er zum Kunden gehört, und nur bei Arten mit Standort“ stand fünfmal im Code – in den Listen, der VLAN-Liste, Server- und Netzplan. Jetzt steht sie einmal in `SiteFilter`; am Verhalten ändert sich nichts.
- **Toter Code entfernt.** Neun Blade-Komponenten, die nirgends mehr aufgerufen wurden (alte Kunden- und Rollen-Auswahl, Kundensuche, Mini-Kachel, zwei Symbole und andere), 23 übrig gebliebene SVG-Dateien aus einer alten PDF-Messung, eine Formular-Prüfung für Räume, die es nicht gibt, der abgeschaltete Broadcast-Provider samt Kanaldatei und das Start-Skript, das lodash und axios lud, ohne dass etwas sie nutzte. Aus den Abhängigkeiten fallen der InfluxDB-Client (mit sechs Unterpaketen), Laravel Breeze und Sail sowie lodash und axios. Weniger zu laden, weniger zu aktualisieren, weniger Sicherheitshinweise für Code, der nie läuft.
- **Ein Schema für Rollen-IDs in den Tests.** Tests legten Rollen auf vier Arten an: über die Factory (IDs ab 100), mit `max(id) + 100` von Hand, mit fester ID 500 oder ohne ID, sodass die Datenbank sie wählte – im ungünstigen Fall die 1, also den Administrator, der alles darf. Die festen IDs konnten je nach Reihenfolge der Tests mit den IDs der Factory zusammenstoßen. Jetzt gibt es nur noch zwei Wege: `systemRole()` für Admin und Techniker, die Factory ohne ID für alles andere. Ein Wächter-Test schlägt an, wenn ein Test wieder eine ID von Hand setzt.
- **Reste aus dem Test-Gerüst entfernt.** Drei Hilfsmethoden aus der Anfangszeit, die Rollen mit fest verdrahteten IDs (123, 1) anlegten, ein Erwartungs-Helfer `toBeOne`, den kein Test nutzte, und der Beispieltest „true is true“. Die zwei Testdateien, die die Hilfsmethoden noch brauchten, nutzen jetzt dieselben gemeinsamen Helfer wie alle anderen (`adminUser`, `userWithPermissions`).
- **Architekturentscheidungen als ADRs.** Unter `docs/adr/` steht jetzt je Entscheidung eine kurze Datei: was entschieden wurde, warum, und was daraus folgt. Die wichtigsten bisherigen Entscheidungen sind rückwirkend aufgeschrieben – kein Monitoring, Agent-Status, Alpine ohne `unsafe-eval`, Seitenwechsel über Livewire, Demo-Reset, „eine Regel, eine Stelle“, Tests auf SQLite.

## 26.12.01

### Fixed

- **Dunkelmodus: Tabellen blitzen beim Seitenwechsel nicht mehr weiß auf.** Wer im Dunkelmodus zwischen Listen wechselte – etwa AD-User und AD-Gruppen –, sah die Tabellenzeilen kurz hell, bevor sie dunkel wurden. Der Browser hatte die neue Seite für einen Augenblick im hellen Modus berechnet, und die Farbübergänge der Zeilen blendeten dann von Weiß nach Dunkel. Jetzt steht die neue Seite sofort in den richtigen Farben.
- **Demo: Agenten zeigen nur Aufgaben, die sie wirklich haben.** Der Linux-Agent „ct-unifi“ trug in der Demo die Abzeichen „unifi“ und „firewall“, „SRV-DC01“ zusätzlich „microsoft365“ – ohne Häkchen, mit dem man sie hätte abschalten können. UniFi, Firewall und Microsoft 365 kommen aus Scripten, die man von Hand ausführt, nicht von einem installierten Agenten. Die Demo-Daten sind korrigiert; ein Test passt künftig darauf auf.

## 26.11.30

### Added

- **IP-Adressen im Kunden-PDF.** Firewalls, Router, Switches, Accesspoints, Server, VMs, NAS, Computer, Drucker, Kameras, Telefone und alle anderen Geräte mit Adressen zeigen sie jetzt als erste Gruppe – mit Rolle (LAN, WAN …) und Netz („DMZ · VLAN 20“), wie auf der Gerätekarte. Bisher stand im PDF bei keinem Gerät eine IP; als Notfall- oder Übergabedokument fehlte damit das Wichtigste. DHCP-Adressen stehen als „DHCP“.

### Fixed

- **Einstellungen und Mail wieder mit sauberem Rahmen.** Auf Admin › Einstellungen › Fernwartung, Mail und Anmeldung (AD) war seit einem Umbau das HTML an einer Stelle kaputt: Der Titel stand in einem Kasten, die Formulare ohne, und der Speichern-Knopf hatte einen eigenen Rahmen. Jetzt steht jedes Formular wieder in seinem Kasten; Fehlermeldungen oben werden Vorleseprogrammen sofort angesagt.
- **Zoomen ist wieder möglich.** Auf Tablet und Handy ließ sich die Seite nicht vergrößern – schlecht für alle, die kleine Schrift nicht lesen können.
- **Admin-Startseite: „Läuft demnächst ab“ wie Kunden-Dashboard und Ablauf-Mail.** Die Liste rechnete bisher selbst – mit eigenen Regeln: Betriebssysteme liefen mit der kurzen Vertragsfrist statt der EOL-Frist, Computer zählten nicht als betroffene Systeme, Firewall-Subscriptions fehlten, Kunden, die per Team ausgeblendet sind, standen trotzdem drin, und auf Englisch blieben „Lizenz“ und „Systeme“ deutsch. Jetzt kommt sie aus derselben Quelle wie Dashboard und Mail. Der Hinweis „Nichts läuft ab“ nennt die eingestellte Frist statt fest 60 Tage.
- **EOL-Übersicht: Klick auf ein Gerät markiert es.** Unter Admin › Betriebssysteme › EOL führte ein Klick auf Server, VM oder Computer nur in die Liste des Kunden – welches Gerät gemeint war, musste man selbst suchen. Jetzt öffnet die Liste die Seite mit dem Gerät, scrollt hin und hebt die Karte kurz hervor, wie bei der globalen Suche.
- **„Zuletzt geändert“ in fester Reihenfolge.** Zwei Änderungen in derselben Sekunde standen mal so, mal so herum.

### Changed

- **Benutzerliste schneller.** Mit Teams prüfte Admin › Benutzer für jede Zeile einzeln, ob man diesen Benutzer bearbeiten darf – bei 20 Benutzern rund 56 Datenbankabfragen, mit jeder Zeile mehr. Jetzt werden die Team-Stufen einer Seite auf einmal geladen: gleich viele Abfragen, egal wie viele Zeilen.

### Security

- **Abhängigkeiten aktualisiert.** Symfony auf 7.4.24/25: behebt fünf gemeldete Lücken, darunter zwei beim Mailversand (TLS-Pflicht ließ sich umgehen, eingeschleuste Antworten nach STARTTLS).
- **Demo: Besucher können den Demo-Zugängen nichts mehr wegnehmen.** Die Rolle eines Demo-Zugangs (techniker, kunde-rw …) lässt sich in der Demo nicht mehr ändern, ein Demo-Zugang bleibt in seinem Team, und der Zugriff auf einen Kunden lässt sich nicht so ändern, dass ein Demo-Zugang ihn danach nicht mehr sieht. Bisher konnte ein Besucher bis zum stündlichen Zurücksetzen allen anderen die Demo leerräumen. Selbst angelegte Rollen, Teams und Kunden bleiben frei.
- **Fernwartung: {password} nur vom Hauptadministrator.** Ein eigenes Muster, das das Geräte-Kennwort mitgibt, darf nur noch der Hauptadministrator speichern. Auch ein Programm-Schema kann das Kennwort weitertragen (etwa vnc://fremder-server/?pw=…) – wer alle Geräte-Kennwörter irgendwohin schicken darf, entscheidet nicht ein Delegierter mit „Einstellungen“.
- **Zertifikatsprüfung: ältere Einträge von Kunden-Logins nachgezogen.** Zertifikate, die ein Kunden-Login vor dem 26.11. angelegt oder geändert hat, prüft der nächtliche Lauf jetzt ebenfalls nur noch an öffentlichen Adressen.
- **Seitenwechsel erkennt kodierte Download-Adressen.** Ein Link wie /kunde/fil%65/1 wurde nicht als Datei erkannt und wäre als Seite eingebaut worden. Die Adresse wird jetzt so gelesen, wie der Server sie liest.

### Internal

- Tests mit Demo-Modus schrieben in die echte Nutzungsstatistik (storage/app/demo-usage) – parallel alle in dieselbe Datei. Jetzt hat jeder Testprozess einen eigenen Ordner außerhalb des Projekts.

## 26.11.28

### Added

- **Seitenwechsel ohne Neuladen.** Links innerhalb der App laufen über Livewire: Statt die ganze Seite neu zu laden, tauscht DokuVault nur den Inhalt – kein Aufblitzen, Skripte und Schriften bleiben geladen, der Zurück-Knopf funktioniert wie gewohnt. Downloads, Dateien und Fernwartungs-Links öffnen weiterhin klassisch. Nach einem Update lädt die erste Seite einmal ganz neu, damit kein alter Code weiterläuft.
- **Benutzerverwaltung ohne Neuladen.** Admin › Benutzer ist jetzt Livewire: Die Liste sucht beim Tippen (Name, Anmeldename, E-Mail), filtert nach Mitarbeitern, Kundenzugängen, AD-Konten und gesperrten Konten und löscht nach Rückfrage direkt in der Zeile. Speichern, Einladung senden und Zweite Stufe zurücksetzen laufen ohne Seitenwechsel. Die Regeln (Rollen-Grenze, Teams, Demo-Schutz) stehen an einer Stelle und werden bei jedem Klick neu geprüft.
- **Rollenverwaltung ohne Neuladen.** Admin › Rollen ist ebenfalls Livewire: Die Liste sucht beim Tippen und zeigt die Zahl der Rechte je Rolle; das Formular speichert Name, Beschreibung und Rechte-Matrix ohne Seitenwechsel. Weiterhin gilt: Wer Rollen verwalten darf, vergibt nur Rechte, die er selbst hat.
- **Teamverwaltung ohne Neuladen.** Admin › Teams ebenso: Suche beim Tippen in der Liste, Mitglieder, Name und Löschen im Formular ohne Seitenwechsel. Ändern darf ein Team weiterhin nur, wer Mitglied ist.
- **Kundenverwaltung ohne Neuladen.** Admin › Kunden ebenso: Suche beim Tippen (Name, Kundennummer, Adresse), Name, Kundennummer und Zugriff je Team im Formular ohne Seitenwechsel. Damit ist die ganze Admin-Verwaltung – Benutzer, Rollen, Teams, Kunden – auf Livewire.
- **Serverplan und Netzplan als PNG oder PDF.** Zwei Knöpfe oben rechts auf beiden Plänen. Das PNG zeigt den ganzen Plan so, wie er auf dem Bildschirm steht – in voller Breite und immer im hellen Erscheinungsbild, auch wenn die Seite dunkel ist (die Seite selbst bleibt dabei dunkel). Das PDF legt jeden Standort auf eine eigene A4-Seite, quer oder hoch je nach Form, mit Kunde, Standort und Datum im Kopf – höchstens in Druckgröße (Schrift etwa 6 pt), breite Standorte kleiner, damit sie auf die Seite passen; Standorte ohne Einträge bleiben weg. Der Filter der Seite gilt mit („Ausgeschaltete ausblenden“, gewählter Standort in der Seitenleiste).

- **Ladeanimation passend zur Seite.** Dauert ein Seitenwechsel länger als einen Augenblick (langsame Leitung), zeigt der Inhaltsbereich sofort einen schimmernden Umriss der kommenden Seite: Kacheln fürs Dashboard, Karten für die Listen, einen Baum für Server- und Netzplan, Schränke für die Racks, Zeilen für Tabellen, Felder für Einstellungen, ein Diagramm für die Statistik. Menü und Kopfzeile bleiben stehen. Unter 150 ms erscheint nichts, Downloads lösen keinen aus, und in Browsern, die es können, wird die neue Seite weich eingeblendet. Mit „Bewegung reduzieren“ im System bleibt alles ruhig.

### Fixed

- **Firewall-Karte: Netzwerkkarten nicht mehr doppelt.** Was der Firewall-Agent meldet, stand zweimal: als IP-Adresse unter „Zugang“ und noch einmal als Schnittstelle unter „System“. Unter „System“ stehen jetzt nur noch Schnittstellen, die bei den IP-Adressen fehlen – etwa eine ohne Adresse.
- **Seitenwechsel auf schneller Leitung wieder ruhig.** Das weiche Überblenden zwischen den Seiten ist weg – auf schneller Verbindung blendete die alte Seite noch kurz in die fertige neue, und Kopfzeile und Menü zuckten mit. Die Ladeanimation erscheint erst, wenn eine Seite länger als 400 ms braucht, statt schon nach 150 ms aufzublitzen.
- **Englisch vollständig.** 178 Texte erschienen in der englischen Oberfläche noch auf Deutsch, vor allem bei den Checklisten, im Kunden-PDF und in neuen Feldern der Objektformulare. Ein Test meldet künftig jeden Text ohne englische Fassung.
- **Linkes Menü springt beim Seitenwechsel nicht mehr.** Die Standort-Auswahl oben im Menü war beim Laden einen Moment 8 Pixel niedriger und wuchs dann – das ganze Menü rutschte bei jedem Klick ein Stück. Auswahlfelder zeigen ihre Beschriftung jetzt sofort. Außerdem bleibt die Scroll-Position des Menüs beim Seitenwechsel erhalten (vorher sprang es nach oben, wenn man weiter unten etwas angeklickt hatte), und der Platz für die Scrollleiste ist immer reserviert, damit die Einträge nicht seitlich wackeln.

### Internal

- Aufgeräumt: Die Demo-Techniker werden an einer Stelle angelegt statt in zwei Seedern, die AD-Gruppenseite bekommt die änderbaren Zuordnungen als Liste statt eines Hilfsfelds am Modell, die beiden Übersetzungstests teilen sich ihre Suche, und der Plan-Export schreibt Datum und Dateinamen in Sprache und Zeitzone des Nutzers.

## 26.11.26

### Changed

- **Demo mit Teams.** Wer sich als „techniker“ anmeldet, sieht jede Zugriffsstufe einmal: Mustermann mit Vollzugriff, ein Kunde nur lesend, einer ohne Kennwörter, einer gar nicht – die übrigen ohne Team wie bisher. „admin“ sieht und ändert über das Team „Geschäftsführung“ weiterhin alles.
- **Demo abgesichert.** In der öffentlichen Demo teilen sich alle denselben Admin-Zugang. Deshalb sind dort Mail, Anmeldung (AD), Fernwartungs-Muster, Backup, Allgemein und Sicherheit nur noch zum Ansehen; der Backup-Download ist gesperrt, die Zertifikatsprüfung erreicht nur öffentliche Adressen, und Mails landen im Log statt verschickt zu werden. Teams, Benutzer, Rollen und alle Kundendaten bleiben zum Ausprobieren offen.

### Security

- **AD-Gruppen vergeben nur noch Rollen im eigenen Rahmen.** Wer nur „Einstellungen“ verwalten durfte, konnte unter Anmeldung eine AD-Gruppe der Admin-Rolle zuordnen und sich darüber zum vollen Admin machen. Jetzt gilt dieselbe Grenze wie in der Benutzerverwaltung: Zuordnen, Verschieben und Entfernen nur für Rollen, die man selbst vergeben darf. Zuordnungen darüber sind sichtbar, aber gesperrt.
- **Der Config-Cache bleibt aus dem unverschlüsselten Backup.** `php artisan config:cache` (läuft bei jedem Update) schreibt den APP_KEY und alle Geheimnisse der `.env` nach `bootstrap/cache/config.php` – die Datei landete bisher im Backup, auch ohne Archivpasswort. Sie folgt jetzt derselben Regel wie die `.env`: nur im verschlüsselten Archiv.
- **Mail-Einstellungen nur noch für die Admin-Rolle.** Über den hier eingetragenen Server laufen die Reset-, Einladungs- und Zwei-Faktor-Mails aller Konten; mit „Einstellungen“ allein ließ sich so ein Admin-Konto übernehmen. Wie beim Backup reicht das Recht „Einstellungen“ nicht mehr.
- **Fernwartungs-Muster: keine Web-Adresse mit {password}.** Ein `https://…{password}`-Muster schickte das Geräte-Kennwort beim Klick auf „Verbinden“ an den Server im Muster. Solche Muster werden abgelehnt, ein schon gespeichertes ergibt keinen Knopf mehr. Ohne `{password}` bleibt eine Web-Konsole möglich.
- **AD-Abgang beendet jeden Zugang.** Sperrt der AD-Abgleich ein Konto, verfallen jetzt auch Integrations-Token, nicht nur App-Token; ein Token eines so beendeten Kontos wird abgewiesen.
- **AD-Kennwort nicht mehr im Log.** War der AD-Server beim Anmelden nicht erreichbar, stand das eingetippte Kennwort im Stacktrace des Fehlerlogs (und damit im Backup). Die Parameter sind als sensibel markiert, das Docker-Image lässt Argumente in Stacktraces ganz weg.
- **Teams: kein Übernehmen eines Teammitglieds von außen.** Wer Benutzer verwalten darf (auch die Admin-Rolle), konnte das Konto eines Teammitglieds bearbeiten, ihm ein Kennwort setzen und so die Kunden des Teams sehen. Jetzt nur, wenn man selbst bei allen Kunden des Mitglieds mindestens dieselbe Stufe hat.
- **Nächtliche Zertifikatsprüfung wie der Knopf.** Ein Prüfziel, das ein Kundenkonto eingetragen hat, prüft auch der nächtliche Lauf nur noch gegen öffentliche Adressen. Vorher reichte ein Name, der erst nachts intern auflöst.
- **Neuer Server, Kennwort neu eingeben.** Wer bei Mail oder AD-Anmeldung Server, Port oder Verschlüsselung ändert, muss das hinterlegte Kennwort neu eintippen – sonst ginge das alte an den neuen Server.
- **Bisherige Kennwörter im Bearbeiten-Fenster** zählen jetzt wie jedes Ansehen: gebremst, protokolliert, nicht bei der Team-Stufe „Lesen ohne Kennwörter“.
- **Einrichtung bleibt eingerichtet.** Ist der erste Admin angelegt, öffnet ein `SETUP_TOKEN` in der `.env` `/setup` nicht wieder, auch wenn später kein Admin mehr da ist. Neu starten lässt sich die Einrichtung nur noch über `php artisan setup:code`.
- **Ablauf-Mail nicht mehr an Konten, die der AD-Abgleich beendet hat.**
- **Protokoll: Rack-Einträge gehören zum Kunden des Racks.** Sie standen bisher ohne Kunden im Protokoll und waren damit auch für Benutzer außerhalb des Teams sichtbar. Bestehende Einträge werden nachgetragen.
- Ein Agent mit vielen Adressen lädt die Netze des Standorts nur noch einmal je Meldung statt einmal je Adresse.
- **Agent-Token gehören zu ihrem Rechner.** Ergebnisse und Netzwerk-Scan nimmt DokuVault nur noch vom Token des Rechners an, nicht von irgendeinem Token des Kunden. Ein Rechner, der mit einem gültigen Token meldet, lässt sich nicht von einem zweiten übernehmen – bei einer Neuinstallation den alten Token erneuern oder vorher sperren.
- **VM-Zusammenführung nur innerhalb eines Standorts.** Ein Token eines anderen Standorts kann keinen Server mehr in eine VM überführen (und damit in den Papierkorb legen).

## 26.11.25

### Changed

- **Demo-Kunde Mustermann ist jetzt eine durchgängige Firma.** Metallverarbeitung mit Zentrale und Fertigung in Hamburg und Vertriebsbüro in München, rund 25 Mitarbeiter. Feste Daten statt Zufallswerte, die sich widersprachen (doppelte IP-Adressen, ein Domain Controller mit „SQL, Backup“, die Zentrale Hamburg in Zülpich, SSIDs wie Nachnamen).
  - **Personen:** Die AD-Benutzer sind die Mitarbeiter; Durchwahlen, Rechner, Postfächer und Lizenzen gehören denselben Personen, alle mit @mustermann.de.
  - **Netz:** ein IP-Plan ohne Doppelungen – 10.10.x.0/24 in Hamburg, 10.20.x.0/24 in München (x = VLAN). Die Firewall ist das Gateway, die beiden Domain Controller sind DNS. Jedes Gerät steht in seinem VLAN.
  - **Server:** ein alter Hyper-V-Host mit vier Windows-VMs, der gerade von einem Proxmox-Cluster mit Ceph abgelöst wird, dazu ein Backup-Server.
  - **Je Gerätegruppe ein Hersteller** (Dell, Ubiquiti UniFi, Yealink mit 3CX, Kyocera, APC, Synology), Modelle passend, keine doppelten Namen.
  - **Agent und von Hand nebeneinander:** Proxmox, Hyper-V, Windows-Agent, UniFi, Firewall, Microsoft 365 und Netzwerk-Scan liefern Daten; anderes ist von Hand gepflegt, z. B. der alte ERP-Server, ein neuer, noch nicht eingebundener Access Point, ein Azubi im AD.
  - **Alle Module befüllt**, jetzt auch SIP-Anschlüsse, Checklisten (ein laufendes Onboarding, ein abgeschlossenes Offboarding), Dateien, Papierkorb und Kennwort-Verlauf.
  - **Was Aufmerksamkeit braucht:** ein fehlgeschlagenes Backup, ein Zertifikat und eine Lizenz kurz vor Ablauf, ein Server mit bald endender Garantie, ein Windows 10 nach Support-Ende, ein Agent, der nicht mehr meldet, neu gefundene Geräte im Netzwerk-Scan.
- Das Aktivitätsprotokoll der Demo ist wieder gefüllt: Die drei Techniker, die dort arbeiten, fehlten bisher – der Teil wurde still übersprungen.

### Fixed

- Container (LXC) aus dem Proxmox-Demo-Datensatz erschienen als VM.

## 26.11.23

### Added

- **Teams: Kunden nur für bestimmte Benutzer.** Unter Admin › Benutzer › Teams legt man Teams an (z. B. „Chef“, „Team Nord“) und wählt die Mitglieder. Beim Kunden (Admin › Kunden › Bearbeiten, Bereich „Zugriff“) hakt man an, welche Teams ihn sehen.
  - Kunde ohne Team: alle Benutzer sehen ihn – wie bisher.
  - Kunde mit Team: nur die Mitglieder. Für alle anderen gibt es ihn nicht – nicht in der Kundensuche, der globalen Suche, den Listen, dem Dashboard, dem Protokoll, der Benutzerverwaltung, der Statistik und den Fristen-Mails; ein direkter Link antwortet „nicht gefunden“. Das gilt auch für Admins.
  - Ein Team ändern dürfen nur seine Mitglieder; wer ein Team anlegt, ist darin. Beim Speichern eines Kunden kann man sich nicht selbst aussperren. Ein Team mit zugewiesenen Kunden lässt sich nicht löschen.
  - Ein neuer Kunde startet mit den Teams dessen, der ihn anlegt.
  - Änderungen an Mitgliedern und Zugriff stehen im Protokoll („Team-Mitglieder geändert“, „Zugriff geändert“).
  - Im Team stehen die Mitglieder als Karten mit Kürzel, Name, Anmeldename und Rolle; ein Klick auf die Karte wählt sie, ausgewählte sind blau. Die Kunden des Teams stehen darunter, jeder mit seiner Stufe.
  - Die Kunden eines Teams stehen nach Stufe gruppiert („Vollzugriff · 12“, „Lesen · 3“), jeder Name führt zum Bereich „Zugriff“ des Kunden; oben steht die Gesamtzahl.
  - Beim Kunden stehen die zugewiesenen Teams oben; ab sieben Teams gibt es eine Suche (Team oder Mitglied), „Nur zugewiesene“ und die Zahl der zugewiesenen.
  - Ab neun Benutzern gibt es über den Karten eine Suche (Name, Anmeldename, Rolle), den Schalter „Nur ausgewählte“ und die Zahl der ausgewählten. Kunden-Logins stehen dort ohnehin nicht – sie sehen nur ihren eigenen Kunden.
  - Neues Recht „Teams verwalten“ – bestehende Rollen mit „Benutzer verwalten“ bekommen es dazu.
  - Kundenzugänge und Agents sind davon nicht betroffen.
  - Notausgang, falls kein Mitglied mehr übrig ist: `php artisan team:add-member <Team> <Benutzer>` auf dem Server.
- **Stufe je Team und Kunde.** Beim Kunden steht jedes Team in einer eigenen Zeile mit seinen Mitgliedern, daneben eine Schalterleiste: „Nicht zugewiesen“, „Vollzugriff“, „Lesen“, „Lesen ohne Kennwörter“. Darunter steht kurz, was jede Stufe bedeutet.
  - **Vollzugriff:** was die Rolle erlaubt.
  - **Lesen:** ansehen und Kennwörter aufdecken, ein PDF erstellen – aber nichts anlegen, ändern oder löschen. Stift, „Neu“ und Löschen verschwinden; auch über Formulare, Livewire oder die App wird nichts gespeichert.
  - **Lesen ohne Kennwörter:** wie Lesen, aber kein Kennwort, Schlüssel oder PIN im Klartext – statt Auge und Kopieren ein Schloss, kein „Kennwort kopieren“, kein Fernwartungs-Knopf (der Link gibt das Kennwort mit), kein PDF (es enthält Kennwörter).
  - Die Rolle bleibt die Obergrenze, die Stufe nimmt nur weg. Mit zwei Teams beim selben Kunden gilt die höhere Stufe. Auch Admins sind daran gebunden.
  - Neben dem Seitentitel steht „Nur lesen“ bzw. „Nur lesen, ohne Kennwörter“, damit der fehlende Stift nicht wie ein Fehler aussieht.
  - Zugriff ändern darf nur, wer Vollzugriff hat, und man muss ihn über ein eigenes Team behalten.
  - Den Bereich „Zugriff“ ändert nur, wer zusätzlich „Teams verwalten“ darf. Mit „Kunden verwalten“ allein legt man Kunden an und ändert Name und Nummer; die Teams stehen dort nur zum Lesen. Sonst hätte ein Techniker einen offenen Kunden seinem Team geben können – und niemand sonst, auch der Chef nicht, hätte ihn mehr gesehen.

### Fixed

- **Stufe „Lesen“ dicht über alle Wege.** Eine Sicherheitsprüfung fand vier Wege, auf denen bei einem nur lesbaren Kunden doch geschrieben werden konnte – alle behoben, jeder mit Test:
  - App: IP-Adressen, Zugangsdaten-Verknüpfungen und Scan-Ziele an einem Gerät ließen sich entfernen oder hinzufügen.
  - App: Ein Datei-Upload an einer Lizenz ersetzte die gespeicherte Datei, bevor die Sperre griff.
  - Papierkorb: „Endgültig löschen“ entfernte IP-Adressen, Verknüpfungen und Datei, bevor die Sperre griff. „Alle löschen“ überspringt solche Einträge jetzt.
  - API: Ein neuer Kunde verlor die mitgeschickten Teams und war damit für alle sichtbar.
  - Benutzerverwaltung: Wer bei einem Kunden nur liest, konnte für diesen Kunden einen Kunden-Login anlegen oder einen bestehenden ändern – und sich damit über diesen Login Vollzugriff verschaffen. Kunden-Logins dieses Kunden legt man jetzt nur noch mit Vollzugriff an, ändert, lädt ein oder löscht sie; in der Liste fehlen dann Stift und Löschen.
  - Ein Eintrag lässt sich nicht aus einem nur lesbaren Kunden heraus zu einem anderen Kunden verschieben.
  - Dazu zwei Wächter-Tests: Jede schreibende Adresse ohne Kunden darin – auch im Admin-Bereich – muss geprüft und begründet sein, und jede Livewire-Komponente mit Kundenbezug muss ihren Kunden melden. Sonst schlagen sie an.
- **Keine Geheimnisse mehr in der JSON-Ausgabe.** Kennwörter, Schlüssel, PINs und SNMP-Communities sind bei allen Modellen aus der JSON-Form ausgeblendet. Bisher war das nur beim Server so – gab die API etwa eine Firewall, ein WLAN oder ein Postfach zurück, stand das Geheimnis im Klartext darin. Ein Test findet jede verschlüsselte Spalte selbst, auch künftige.
- Wer nur „Einstellungen“ verwalten darf, sah auf dem Admin-Dashboard den Link „Einstellungen“ zur Sicherung, die nur Admins öffnen dürfen – und landete auf „Verboten“.

## 26.11.22d

### Changed

- **Aufgeklappte Server und VMs nach Thema sortiert.** Statt dass die Blöcke je nach Höhe in die nächste Spalte rutschen, stehen sie in festen Spalten – bei jeder Karte an derselben Stelle:
  - **Zugang:** IP-Adressen, Zugangsdaten, Fernwartung, BMC
  - **Gerät:** Hardware, Beschaffung (nur Server)
  - **System:** was der Agent meldet; bei VMs auch die von Hand gepflegten Ressourcen
  - Ohne Agent hat ein Server zwei Spalten. Eine Spalte ohne Inhalt fällt ganz weg.
  - Die Beschriftungen sind in allen Blöcken gleich breit, die Werte stehen bündig untereinander. Lange Werte brechen zwischen Wörtern um, nicht mehr mitten im Wort („zugewi|esen“).
  - Auf schmalen Bildschirmen stehen die Spalten untereinander.
- **Firewalls nach demselben Schema.**
  - **Zugang:** IP-Adressen, Zugangsdaten, Verwaltung (Oberfläche, Port), Securepoint
  - **Gerät:** Hardware (vorher „Allgemein“), Subscription, Beschaffung, Notizen
  - **System:** was der Agent meldet (Schnittstellen, VPNs, Portweiterleitungen, Gateways)
  - Die Kopfzeile ist wie beim Server: IP, Firmware und Ort in festen Spalten, die Beschriftung über dem Wert, ein Strich, wo nichts gepflegt ist. In der zweiten Zeile steht das Gerät (Hersteller, Modell, Bauform). Neben dem Stift gibt es „Kennwort kopieren“.
- **Kernwerte bleiben in der Mitte, auch im breiten Fenster.** Der Namensblock wächst höchstens auf 36 rem; vorher rutschten IP, Ort und Dienste auf großen Bildschirmen ganz nach rechts an den Stift, weit weg vom Namen. Gilt für alle Karten mit dieser Kopfzeile.
- **„Kennwort kopieren“ mit mehreren Kennwörtern** sieht aus wie seine Nachbarn: ein umrandeter Knopf, in der Ecke die Anzahl. Das Menü dahinter zeigt je Eintrag Bezeichnung und Benutzername (so unterscheidet man zweimal „Administrator“). Nach dem Klick steht „Kopiert“ in der Zeile und ein Haken am Knopf, dann schließt sich das Menü von selbst. Es schließt auch per Esc oder per Klick daneben.

### Intern

- Neu eingeführte Bezeichner auf Englisch: `x-card-column`, `x-card-footer`, `x-service-chips`, `'foldable'` in `config/forms.php`, die Alpine-Komponenten `card`, `cardList`, `passwordMenu`. Ob „Alle aufklappen“ zuletzt an war, merkt sich der Browser unter neuem Namen – einmal neu wählen.

## 26.11.22c

### Changed

- **Kopfzeile der Karten wie im Entwurf 1A.**
  - IP, Ort und Dienste stehen in festen Spalten, in jeder Zeile an derselben Stelle – die Beschriftung oben, der Wert darunter, wie ein Spaltenkopf. Ein fehlender Wert zeigt „—“, statt dass die Nachbarn nachrücken. Alle Zeilen sind gleich hoch.
  - Ein langes Betriebssystem wird gekürzt (ganz im Tooltip), statt die Zeile umzubrechen.
  - Der Name steht etwas kleiner und fett.
  - Der Ort ist kurz („Rack HH-01 · HE 22“, die Rückseite mit „hinten“); bei Servern ohne Rack steht der Standort.
- **Fernwartung und Kennwort rechts.** Der Fernwartungs-Knopf sitzt jetzt rechts neben dem Stift, daneben neu **„Kennwort kopieren“**:
  - Bei einem verknüpften Kennwort kopiert ein Klick, bei mehreren öffnet sich eine kleine Auswahl.
  - Wie das Feld in der Karte: mit Rechteprüfung, Bremse und Eintrag im Protokoll; der Wert steht nie in der Seite.
  - Für Server und VMs.
- **Betriebssystem ganz lesbar.** Beim Server steht das Betriebssystem neben dem Namen, das EOL-Abzeichen direkt daneben – es gehört zum System. Der Servertyp (Modell · Bauform) steht in der zweiten Zeile. Die Spalten rechts sind dafür etwas schmaler geworden, so passt auch „Windows Server 2012 R2 Datacenter“ mit Abzeichen ungekürzt hin, selbst mit aufgeklappter Seitenleiste; vorher stand dort „Windows Server 201…“. Bei der VM stehen Betriebssystem und Abzeichen in der zweiten Zeile, weil oben schon Art und Status stehen.
- **Schriftgrößen wie im Entwurf:** Name 18 px fett, Betriebssystem und Servertyp 13 px, Werte 13 px, Beschriftungen und Dienste-Chips 11 px. Eine zugeklappte Zeile ist damit 64 px hoch.
- **Einheitliche Knöpfe, lesbarere Beschriftungen, kompaktere Zeilen.** Die Fernwartung ist ein umrandeter Knopf wie „Kennwort kopieren“ und der Stift. „IP“, „Ort“ und „Host“ sind dunkler gesetzt und erreichen jetzt den Mindestkontrast für kleine Schrift (vorher etwa 2,5:1 hell, 3:1 dunkel). Eine zugeklappte Zeile ist etwa 68 statt 75 px hoch.
- **Aufgedeckte Kennwörter sind ganz lesbar.** Ein Klick aufs Auge zeigt das Kennwort jetzt als Text, der bei Bedarf umbricht, statt in einem Feld fester Breite – in den Zugangsdaten war das Feld nur etwa zehn Zeichen breit, längere Kennwörter waren abgeschnitten („Hyp3r!Demo2(“). Gilt für alle Kennwörter in den Karten (Zugangsdaten, BMC, Fernwartung und die übrigen Gerätefelder). Ein Klick in das aufgedeckte Kennwort markiert es ganz. Auge und Kopieren-Knopf bleiben dabei an ihrer Stelle, statt an den rechten Rand zu springen.
- **Ein Fernwartungs-Symbol für alle Werkzeuge.** Ob RustDesk, TeamViewer, AnyDesk oder eine eigene Lösung eingestellt ist: Der Fernwartungs-Knopf an Servern, VMs und Clients und der Link in Kopf- und Seitenleiste zeigen immer dasselbe Symbol („Bildschirm teilen“: Monitor mit Pfeil nach außen). Welches Werkzeug dahintersteckt, sagt der Tooltip („Fernwartung starten (RustDesk)“). Der Menüpunkt „Rustdesk Suche“ heißt jetzt „Fernwartung“, auch in der Befehlspalette. Die Logos bleiben nur in der Werkzeug-Auswahl der Einstellungen. Passend dazu sind auch „Kennwort kopieren“ (Schlüssel) und „Bearbeiten“ (Stift) neu gezeichnet, aus einer Familie – der Stift gilt für alle Bearbeiten-Knöpfe der App.
- **Aufgeklappte Karten** haben einen blauen Rahmen und sind bündig unter dem Namen eingerückt. Unten steht eine Fußzeile:
  - wann der Agent zuletzt gemeldet hat (genaue Zeit im Tooltip; im Agent-Block steht es nicht mehr doppelt) und wann von wem zuletzt geändert wurde
  - Links „Verlauf“ (Protokoll), „Im Serverplan zeigen“ und „In Rack … zeigen“ – jeweils nur, wo man sie sehen darf

## 26.11.22b

### Changed

- **Listen-Karten sind zuklappbar.** In allen Kartenlisten (Server, VMs, Clients, Drucker, VLANs …) zeigt jeder Eintrag zunächst nur seine Kopfzeile: Name, Kernwerte wie IP und Ort, Fernwartung und Bearbeiten. Ein Klick auf den Pfeil oder die freie Fläche des Kopfs klappt die Karte auf. Neun Server passen jetzt auf einen Bildschirm statt auf sechs. „Alle aufklappen“ oben in der Liste öffnet alle; die Wahl merkt sich der Browser je Liste. Ein Sprung aus der Suche klappt den Treffer auf. Serverschränke, Patchfelder und die EOL-Übersicht bleiben, wie sie sind.
- **Je Liste einstellbar: zuklappbar oder immer offen.** Listen mit wenigen Einträgen bleiben immer aufgeklappt – ohne Pfeil und ohne „Alle aufklappen“. Immer offen sind jetzt: Cluster, Internet-Anschlüsse, Firewalls, Router, AD-Domänen, TK-Anlagen, SIP-Anschlüsse, NAS, USV, E-Mail-Archivierung, Rekorder, Domains und Zertifikate. Welche Liste wie arbeitet, steht je Objektart in `config/forms.php` (`'foldable' => false`).
- **Server und VMs: mehr im Kopf.** Unter dem Namen eines Servers steht jetzt Modell und Bauform. Die Dienste stehen bei Server und VM als farbige Chips in der Kopfzeile statt als eigener Block – so unterscheidet die zugeklappte Zeile einen Server vom nächsten.

### Changed

- **Backup-Verlauf nach Tagen statt nach Läufen.** Unter *Administration › Backups* und auf der Backup-Karte des Kunden steht je Tag ein Kästchen, rechts ist heute; laufen an einem Tag mehrere Läufe, zählt der schlechteste. Ein Tag ohne Lauf ist grau. Vorher zeigten die Kästchen die letzten Läufe, und ein Job, der still aufgehört hatte zu laufen, blieb grün. Ein Tag vor dem ältesten gespeicherten Lauf bleibt leer (gestrichelt): Darüber ist nichts bekannt. Ein Tooltip nennt Datum, Ergebnis und die Zahl der Läufe.
- **„Zeitraum“ statt „Letzte Läufe“:** 7, 14 oder 30 Tage, Standard 14. Ein früher gespeicherter Wert („10 Läufe“) wird zu 14 Tagen. „Höchstens speichern“ hängt nicht mehr daran; ein Job, der stündlich läuft, braucht für 30 Tage mehr als 100 gespeicherte Läufe.
- Oben auf der Seite stehen jetzt die Zahlen „fehlgeschlagen“, „mit Warnung“ und „erfolgreich“ nach dem letzten Lauf, dazu eine Legende. Die Spalte „Tage erfolgreich“ zählt, an wie vielen Tagen mit Lauf alles durchging.

## 26.11.21

### Changed

- **Node.js 26 statt 22** für den Bau von CSS und JavaScript – im Docker-Image, in der CI und auf dem Server. Node 26 ist seit Oktober 2026 die aktuelle LTS-Version, Node 22 bekommt nur noch Sicherheitsupdates bis April 2027. Zur Laufzeit braucht DokuVault kein Node; wer selbst betreibt, stellt die NodeSource-Quelle auf `node_26.x` um. Das mitgelieferte npm 11 führt Installationsskripte nur noch nach Freigabe aus. Der Chrome-Download von Puppeteer, das nur das Screenshot-Werkzeug der Doku braucht, entfällt damit beim Deploy.

## 26.11.19b

### Added

- **Serverplan: Speicher an Host und Cluster.** Was der Proxmox-Agent an Storages meldet, steht jetzt mit Name, Art und Größe auf dem Plan. Lokaler Speicher (local, LVM, ZFS) steht am Host. Gemeinsamer Speicher (Ceph, NFS, Proxmox Backup Server) steht einmal am Cluster statt an jedem Knoten. Gezeigt wird die Größe, nicht die Belegung; ein Storage, den der Host gerade nicht erreicht, fehlt.
- **Serverplan: „Ausgeschaltete ausblenden“.** Ein Schalter oben rechts blendet ausgeschaltete Gäste wie Vorlagen und Reserve-VMs aus. Der Host sagt dann, wie viele ausgeblendet sind; seine RAM-Anzeige zählt weiterhin alle mit. Der Zustand steht in der Adresse und bleibt beim Neuladen erhalten.
- **Serverplan: Hinweis „kein Backup“.** Ein Proxmox-Gast, den kein gemeldeter vzdump-Job seines Clusters oder Hosts mitnimmt, trägt ein gelbes „kein Backup“. Die Gästekarte zählt solche Gäste oben. Gibt es für Cluster oder Host keinen gemeldeten Job oder nur einen Pool-Job, steht kein Hinweis da – lieber keiner als ein falscher.
- **CPU, Kerne und Arbeitsspeicher von Hand** für Server und VMs, die kein Agent meldet, etwa einen Host ohne Agent oder einen vServer beim Anbieter. Server haben dafür die Felder CPU, Kerne und Arbeitsspeicher (GB), VMs Kerne, Arbeitsspeicher (GB) und Festplatte (GB). Der Serverplan nutzt sie, wo kein Agent etwas meldet; was ein Agent meldet, hat Vorrang. Die Karten zeigen die Werte unter „Hardware“ bzw. „Ressourcen“.
- **Serverplan im PDF-Export.** Das Kapitel „Server & Storage“ beginnt mit dem Serverplan: je Standort Cluster, Hosts mit Hardware, Diensten und Speicher und darunter alle Gäste als Tabelle mit Art, Betriebssystem, Ressourcen, Adresse und Hinweis („aus“, „kein Backup“). Wie überall im PDF gilt, was der Besteller sehen darf: ohne VM-Recht nur die Anzahl der Gäste, ohne Server-Recht kein Plan.

## 26.11.19

### Changed

- **Die zweite Stufe für AD-Benutzer ist keine Pflicht mehr, sondern einstellbar.** Unter *Administration › Anmeldung (AD)* legt „Neue AD-Benutzer müssen die zweite Stufe einrichten“ fest, was beim ersten Anmelden gilt (an wie bisher). Danach stellst du es je Benutzer unter *Benutzer › Bearbeiten* ein – etwa Pflicht für Admins aus dem AD, nicht für andere. Die AD-Anmeldung überschreibt diese Wahl nicht mehr. Eine Änderung des Schalters steht im Aktivitätsprotokoll.

## 26.11.18b

### Added

- **Stündlicher AD-Abgleich.** Jede Stunde prüft DokuVault alle AD-Konten gegen das Verzeichnis. Wer noch freigegeben ist, behält Zugang; Rolle, Name und E-Mail folgen dem AD. Wer im AD gesperrt oder gelöscht ist oder in keiner zugeordneten Gruppe mehr steckt, verliert sofort laufende Sitzungen, „Angemeldet bleiben“ und App-Zugänge – nicht erst bei der nächsten Anmeldung. Das Konto selbst bleibt mit seinem Verlauf bestehen und kommt wieder herein, sobald das AD es freigibt. Jeder beendete Zugang steht einmal im Aktivitätsprotokoll. Ist das AD nicht erreichbar, ändert der Abgleich nichts. Läuft nur bei eingeschalteter AD-Anmeldung, von Hand mit `php artisan directory:sync`.
- **Hyper-V und VMware melden die BIOS-Kennung ihrer VMs** – wie seit 26.11.16e Proxmox. Läuft der Windows-Agent in einer solchen VM, landen seine Angaben auf der VM statt auf einem zusätzlichen Server-Eintrag. VMware braucht dafür vSphere 7.0 U1 oder neuer.

## 26.11.18

### Added

- **AD-Anmeldung auch ohne Verschlüsselung (LDAP auf Port 389).** Unter *Administration › Anmeldung (AD)* gibt es als dritte Wahl „Ohne Verschlüsselung (389) – nicht empfohlen“, für ein abgeschottetes Netz oder einen Domänencontroller ohne Zertifikat. Solange sie gespeichert ist, steht oben auf der Seite eine rote Warnung: Das Kennwort des Technikers und das des Dienstkontos gehen dann lesbar durchs Netz, und viele Domänencontroller lehnen das wegen LDAP-Signierung ohnehin ab. Wer die Verschlüsselung ab- oder wieder anschaltet, steht im Aktivitätsprotokoll.

## 26.11.17b

### Changed

- **AD-Gruppen auswählen statt eintippen.** Ist die Verbindung unter *Administration › Anmeldung (AD)* eingetragen, lädt „Gruppe → Rolle“ alle Gruppen aus dem AD in eine Auswahl mit Suchfeld – auch schon, bevor die Anmeldung eingeschaltet ist. Gespeichert wird der eindeutige DN der Gruppe, angezeigt ihr Name. Auch große Domänen erscheinen vollständig (das AD gibt Gruppen seitenweise heraus). Für Sonderfälle bleibt „Von Hand eingeben“; ist das AD gerade nicht erreichbar, steht wieder das Textfeld da und die Seite sagt, warum.

## 26.11.17

### Added

- **Anmeldung über ein lokales Active Directory, neben lokalen Benutzern.** Unter *Administration › Anmeldung (AD)* trägst du Domänencontroller (LDAPS oder STARTTLS), Basis-DN und ein Dienstkonto nur zum Lesen ein und ordnest AD-Gruppen Rollen zu. Techniker melden sich dann mit ihrem AD-Konto an – als „name“, „DOMÄNE\name“ oder „name@domain“ –, eingeladene Kunden und der lokale Admin weiter mit ihrem DokuVault-Kennwort. Gibt es einen lokalen Benutzer mit genau dem eingegebenen Namen, gilt immer er; ein AD-Benutzer gleichen Namens nimmt eine der anderen Schreibweisen und bleibt ein eigenes Konto.
  - Beim ersten Login entsteht der Benutzer von selbst. Die Rolle kommt bei jeder Anmeldung neu aus der ersten zugeordneten Gruppe, in der jemand ist – höhere Rollen stehen oben, verschachtelte Gruppen zählen mit. Ohne passende Gruppe gibt es keinen Zugang; wer im AD gesperrt ist, kommt nicht herein.
  - Das AD prüft nur das Kennwort: AD-Benutzer richten zusätzlich die zweite Stufe von DokuVault ein. Kennwörter werden nie in DokuVault gespeichert; das des Dienstkontos liegt verschlüsselt.
  - Die Seite testet die Verbindung und eine Anmeldung, ohne jemanden anzumelden oder anzulegen: Sie zeigt die Gruppen eines Kontos und die Rolle, die es bekäme.
  - Ist das AD nicht erreichbar, sagt die Anmeldung das; der lokale Admin kommt immer herein. Auch die App meldet AD-Benutzer an.
  - In der Benutzerverwaltung sind Name, Benutzername, Kennwort und Rolle eines AD-Kontos nur zu sehen, nicht zu ändern; sperren lässt es sich weiterhin. Einladungen gibt es für AD-Konten nicht.
  - Braucht die PHP-Erweiterung `ldap` (Debian/Ubuntu: `apt install php-ldap`). Ohne sie bleibt alles wie bisher, und die Seite sagt, was fehlt. Im Docker-Image ist sie dabei.

### Security

- **Lokale Kennwörter gelten nur für lokale Konten.** Anmeldung, „Kennwort vergessen“ und das Setzen eines neuen Kennworts übergehen AD-Konten. So kann sich niemand über ein lokal gesetztes Kennwort am AD vorbei anmelden – auch nicht, wenn die AD-Anmeldung abgeschaltet ist.

## 26.11.16g

### Added

- **VM oder Container: als eigenes Feld.** Im VM-Formular und im Erfassungs-Assistenten gibt es jetzt „Art“ mit „VM“ oder „Container (LXC)“. Bisher wusste das nur der Bericht des Proxmox-Agenten; ein von Hand angelegter Gast stand im Serverplan deshalb nur als „Gast“. Der Serverplan teilt jetzt jeden Gast in VMs oder Container ein, die VM-Karte zeigt das Abzeichen danach. Der Proxmox-Agent setzt die Art bei jedem Lauf selbst; bestehende Gäste, die er als Container gemeldet hat, sind schon richtig eingeordnet, alle anderen gelten als VM.

### Changed

- **„In VM umwandeln“ steht jetzt unter „Bearbeiten“** statt als eigener Knopf auf jeder Server-Karte – man braucht es selten. Im Bearbeiten-Dialog eines Servers unten links neben „Löschen“.

## 26.11.16f

### Added

- **Server in VM umwandeln.** Ein neuer Knopf in der Kopfzeile jeder Server-Karte führt zu „In VM umwandeln“ – für einen Server, der in Wahrheit eine virtuelle Maschine ist. Zwei Wege: als **neue VM** anlegen (Name, Standort und Betriebssystem werden übernommen, Host oder Cluster gleich mit wählbar) oder mit einer **vorhandenen VM zusammenführen**, etwa der, die der Proxmox-Agent unter ihrem Namen dort dokumentiert. Es wandern IP-Adressen, verknüpfte Zugangsdaten, AD-Rollen, Netzlaufwerke, Fernwartung und Dienste mit; was die VM schon hat, bleibt. Der Server kommt in den Papierkorb und lässt sich dort wiederherstellen. Ein Server im Serverschrank oder mit eigenen Gästen lässt sich nicht umwandeln – die Seite sagt, warum. Nötig sind die Rechte „Server löschen“ und „VM anlegen“ bzw. „VM bearbeiten“.

### Fixed

- **Eine umgewandelte Maschine kommt nicht als Server zurück.** Die VM merkt sich die Kennung des Agenten in der Maschine (bei Windows die MachineGuid); beim nächsten Lauf landet der Windows-Agent auf der VM, statt den Server neu anzulegen. Das gilt auch für die automatische Überführung über die BIOS-Kennung.

## 26.11.16e

### Fixed

- **Windows in einer VM steht nicht mehr zusätzlich als Server da.** Der Windows-Agent meldete die Maschine, auf der er läuft, immer als Server – auch wenn sie eine VM ist, die der Proxmox-Agent schon unter ihrem Proxmox-Namen dokumentiert. Jetzt meldet der Proxmox-Agent je VM die BIOS-Kennung (`smbios1`), der Windows-Agent liest dieselbe in der VM aus, und DokuVault legt seine Angaben auf die VM: Betriebssystem, Adresse, Dienste aus den Rollen und den Windows-Hostnamen. Name, Kerne und RAM bleiben die aus Proxmox. Einen Server, den frühere Läufe für dieselbe Maschine angelegt haben, überführt der nächste Lauf in die VM – samt Adressen, verknüpften Zugangsdaten, AD-Rollen, Netzlaufwerken, Fernwartung und Diensten – und legt ihn in den Papierkorb. Steckt er in einem Serverschrank oder hat eigene Gäste, bleibt er stehen.
- **Der AD-Agent findet Domänencontroller in einer VM auch über ihren Windows-Hostnamen**, wenn die VM in Proxmox anders heißt. Die VM-Karte zeigt diesen Hostnamen, wenn er abweicht.
- Eine leere Dienste-Liste eines Servers löste eine PHP-Warnung aus.

## 26.11.16d

### Added

- **Serverplan: EOL-Abzeichen und Dienste.** Am Betriebssystem von Hosts und Gästen steht dasselbe Abzeichen wie in den Listen – rot „EOL“, wenn der Support vorbei ist, gelb „EOL bald“ im letzten halben Jahr. Darunter die gepflegten Dienste (von Hand, aus Proxmox-Tags oder Windows-Rollen) als kleine Kästchen in den Farben des Dienste-Katalogs. Der Plan beantwortet damit auch: Was läuft wo, und was ist veraltet?

## 26.11.16c

### Changed

- **Serverplan: VMs und Container auf eigenen Ästen.** Unter jedem Host verzweigt sich der Baum in eine Karte „VMs“ und eine Karte „Container“, jeweils mit ihrer Anzahl im Kopf. Läuft auf einem Host nur eine Art, bleibt es bei einer Karte.

## 26.11.16b

### Changed

- **Serverplan: ausgeschaltete Gäste lassen einen Host nicht mehr überbucht aussehen.** Der Balken am Host zeigt den Arbeitsspeicher der laufenden Gäste kräftig, den der ausgeschalteten blass dahinter, darunter etwa „48 GB laufend · 209,5 GB vergeben“. Gelb wird er nur noch, wenn schon die laufenden Gäste mehr bekommen haben, als eingebaut ist – vorher reichten dafür ein paar abgeschaltete Vorlagen. Die genauen Zahlen stehen im Tooltip.

## 26.11.16

### Added

- **Serverplan.** Neuer Menüpunkt unter *Server*: je Standort ein Baum wie beim Netzplan – oben der Cluster mit der Summe seiner Kerne und seines Arbeitsspeichers, darunter die Hosts mit Hersteller und Modell, Betriebssystem, CPU, Kernen, RAM und Adresse, darunter ihre Gäste, getrennt nach VMs und Containern, mit Kernen, RAM, Disk, Betriebssystem und Adresse. Ein Balken am Host zeigt, wie viel seines Arbeitsspeichers an Gäste vergeben ist (gelb, wenn mehr vergeben als eingebaut ist). Ausgeschaltete Gäste stehen blass mit „aus“. Ab acht Gästen je Gruppe klappt der Rest weg. Server ohne Gäste, Gäste ohne Host und Gäste eines Clusters ohne bekannten Host bleiben sichtbar statt zu verschwinden. Werte kommen aus der Doku und von den Agenten; Auslastung zeigt der Plan bewusst nicht. Ohne das Recht, VMs zu sehen, stehen nur die Anzahlen da.

## 26.11.15

### Fixed

- **Der UniFi-Agent trug eine UniFi-USV als Switch ein.** Der Controller führt die USV unter seinen Switches, nur der Modellcode verrät sie. Sie landet jetzt als USV in der Doku. Eine schon von Hand angelegte USV mit derselben Seriennummer oder Adresse wird übernommen statt verdoppelt – Name, Schrankplatz und Notizen bleiben. Den Switch, den frühere Läufe daraus gemacht haben, legt der nächste Lauf in den Papierkorb (dort wiederherstellbar) und gibt seine Adresse an die USV weiter; hängen Patchports oder ein Schrankplatz daran, bleibt er stehen. Die Korrektur sitzt im Server, die UniFi-Scripte beim Kunden müssen nicht getauscht werden.

### Internal

- **README auf Stand:** Netzwerk-Scan in der Übersicht und beim Windows-Agenten, das Menü „Auto-Doku“ mit seinen drei Seiten, und „grün heißt: liefert Daten“ statt eines fehlgeschlagenen Veeam-Jobs als Agentenfehler. Die Screenshots der Agent-Seiten sind noch die alten.

## 26.11.14d

### Added

- **Der Netzwerk-Scan findet jetzt auch Switches, Accesspoints, NAS und Kameras.** Bisher nur Drucker und USVs. Neue Geräte landen wie gewohnt unter „Neu gefunden“ und werden übernommen, verknüpft oder verworfen; übernommen hält der Scan Hersteller, Modell, Seriennummer, Firmware und Adresse aktuell. Anders als Drucker und USVs haben diese Geräte keine eigene SNMP-MIB, die sagt, was sie sind – der Scan richtet sich nach der Systembeschreibung, dem Modell in der Entity-MIB und bei Synology nach dessen eigener MIB. Er nimmt nur eindeutige Fälle: Was nichts Eindeutiges über sich sagt, bleibt draußen, statt als falsche Geräteart vorgeschlagen zu werden.
- **Firmware für Switches, Accesspoints, NAS und Kameras.** Neues Feld im Formular, wie bei Druckern, USVs und Firewalls.

### Changed

- **Die Rolle heißt jetzt „Netzwerk-Scan (SNMP)“** statt „Netzwerk-Scan (Drucker, USV)“.
- **Nicht doppelt:** Einen Switch oder Accesspoint, den schon der UniFi-Agent dokumentiert (gleiche MAC, Seriennummer oder Adresse), schlägt der Scan nicht noch einmal vor. Firewalls, Router und Videorekorder lässt er aus – Firewalls haben ihren eigenen Agenten.
- **Neuer Windows-Agent nötig.** Erst die neue Fassung des Dienstes erkennt die zusätzlichen Geräte; sie aktualisiert sich wie gewohnt von selbst.

## 26.11.14c

### Changed

- **„Neu gefunden“ zeigt alles, was der Scan über ein Gerät weiß.** Jedes Gerät steht zugeklappt in einer Zeile – Typ, Name, Hersteller und Modell, Adresse. Ein Klick öffnet Name im Gerät, Seriennummer oder MAC-Adresse, Firmware, Netz mit Standort, den Agenten, der es gefunden hat, und wann es zuerst und zuletzt gesehen wurde – dazu, zu welchem schon dokumentierten Gerät es vermutlich passt und warum (gleiche Seriennummer oder Adresse). Auch verworfene Geräte lassen sich so aufklappen.

## 26.11.14b

### Changed

- **Laravel 13.** DokuVault läuft jetzt auf Laravel 13 (vorher 12) – Laravel 12 bekommt keine Fehlerbehebungen mehr. Mit dabei: laravel-backup 10, Guzzle 8, Pest 4 und PHPUnit 12, im Frontend Vite 8 (der Build braucht ein Viertel der Zeit). Für den Betrieb ändert sich nichts: keine neue Migration, keine neue Einstellung in der `.env`, Sitzungen bleiben gültig.
- **Der Cache baut keine Objekte mehr zurück.** Was aus dem Cache gelesen wird, darf nur noch aus Arrays und Werten bestehen – DokuVault legt ohnehin nichts anderes ab. Sollte der `APP_KEY` je in fremde Hände geraten, lässt sich darüber kein Code einschleusen. Das ist der neue Standard von Laravel 13.
- **Die DNS-Abfrage der Domain-Prüfung** nutzt `mikepultz/netdns2` statt des aufgegebenen `pear/net_dns2` – derselbe Autor, derselbe Code unter neuem Namen.

### Fixed

- **Die Versionsnummer behält den Buchstaben.** Ein zweiter Stand am selben Tag (wie dieser, 26.11.14b) erschien in der Oberfläche, in der App und als Docker-Tag als 26.11.14 – das Docker-Image des ersten Stands wurde dabei überschrieben.
- **Nach einer Kennwortänderung an anderer Stelle** landete eine noch offene Sitzung unter Laravel 13 auf einer leeren Seite statt bei der Anmeldung. Sie leitet jetzt wieder zur Anmeldung.

### Internal

- **Doppelte SVG-Bibliothek entfernt.** `phenx/php-svg-lib` war für die Serverschrank-Zeichnung im PDF nötig, weil DomPDF damals kein SVG konnte. Inzwischen bringt DomPDF dasselbe Paket unter seinem neuen Namen `dompdf/php-svg-lib` selbst mit; beide zusammen lieferten jede Klasse doppelt. Geprüft mit einem echten PDF: Die Zeichnung erscheint weiter.
- **Dependabot überwacht jetzt auch den Windows-Dienst** (Go-Module, monatlich). Dazu `golang.org/x/sys` 0.50.
- `npm audit` meldet vier Funde niedriger Stufe in `deepmerge`, das über flowbite → flowbite-datepicker nur beim Bauen mitläuft und nicht im ausgelieferten JavaScript steckt. Eine korrigierte Fassung gibt es noch nicht.

## 26.11.14

### Added

- **Der Windows-Agent findet Drucker und USVs im Netz.** Unter Auto-Doku → Agenten lässt sich für einen Rechner der Netzwerk-Scan einschalten – nur von Hand, nie durch die Erkennung. Er fragt einmal am Tag (oder sofort mit „Jetzt scannen“) die ausgewählten Netze per SNMP ab, auch Netze hinter einem Router, und erkennt Drucker an der Printer-MIB, USVs an der UPS- oder APC-MIB. Zur Auswahl stehen die dokumentierten IPv4-Netze bis /22; SNMP-Communities lassen sich mitgeben und werden verschlüsselt gespeichert, ohne Eintrag fragt der Agent mit `public`.
- **„Neu gefunden“ unter Auto-Doku.** Was der Scan findet, wird nicht angelegt, sondern vorgeschlagen: übernehmen (Name und Standort vorbelegt, der Standort kommt aus dem Netz), mit einem von Hand dokumentierten Gerät verknüpfen – gleiche Seriennummer oder Adresse wird zuerst angeboten – oder verwerfen. Verworfene Geräte stehen unter „Ignorierte Geräte“ und kommen erst wieder, wenn man sie zurückholt. Das Kunden-Dashboard zeigt in der Agenten-Kachel, wie viele neue Geräte warten.
- **Drucker und USVs haben ein Feld „Firmware“.** Übernommene oder verknüpfte Geräte hält der Scan aktuell – Hersteller, Modell, Seriennummer, Firmware und Adresse. Name, Standort, Notizen und Zugangsdaten fasst er nicht an. Tonerstand, Seitenzähler oder Akkuzustand liest er bewusst nicht: DokuVault dokumentiert, es überwacht nicht.

### Changed

- **Auto-Doku ist ein eigener Menüpunkt mit drei Seiten.** Token, installierte Agenten und die Funde des Netzwerk-Scans standen untereinander auf einer Seite – fünf Abschnitte für drei verschiedene Aufgaben. Jetzt gibt es in der Seitenleiste „Auto-Doku“ mit „Agenten“, „Neu gefunden“ (mit der Zahl der wartenden Geräte) und „Token & Installation“. Unter „Sonstiges“ ist der Eintrag weg. Die alte Adresse …/agent leitet auf „Agenten“ weiter.

- **Die Agenten-Liste ist aufgeräumt.** Jede Zeile trug bisher alles auf einmal: fünf Angaben, alle Aufgaben zum Anhaken, die Scan-Einstellungen und vier bis fünf Knöpfe, zwei davon rot – bei sechs Agenten 25 Knöpfe. Jetzt steht pro Agent eine Zeile: Status-Punkt, Rechner, seine Aufgaben als Chips (grün, solange der Agent Daten liefert – auch ein gemeldetes fehlgeschlagenes Backup ist für den Agenten ein Erfolg; rot nur, wenn er selbst keine Daten bekam) und wann er zuletzt gemeldet hat, als „vor 7 Minuten“ mit dem genauen Datum im Tooltip. Ein Klick auf die Zeile klappt die Einstellungen auf; „Jetzt melden“, „Jetzt scannen“, „Sperren“ und „Entfernen“ liegen im ⋯-Menü. Agenten mit Problemen stehen oben. Die Version erscheint nur noch als „Update ausstehend“, wenn ein Agent nicht die aktuelle hat, und „erkannt“ nur noch dort, wo Erkennung und Einstellung nicht zusammenpassen. Vom Netzwerk-Scan stehen die gewählten Netze in einer Zeile, die Auswahl aller erst nach „Netze und Communities ändern“.

### Internal

- **Der Windows-Dienst scannt selbst.** Bisher führte er nur die PowerShell-Scripte aus; der Netzwerk-Scan ist in Go gebaut (`gosnmp`, 64 Adressen parallel, eine Sekunde Timeout), weil PowerShell für 1024 Adressen Minuten bräuchte. Ältere Agenten kennen die neue Rolle nicht und übergehen sie. Das Ergebnis geht an den neuen Endpunkt `POST /api/agent/network-scan`.

## 26.11.11

### Security

- **Abhängigkeiten aktualisiert, neun Sicherheitshinweise geschlossen.** Betroffen waren Livewire (jetzt 4.4.8) und mehrere Symfony-Pakete (jetzt 7.4.23); dazu Laravel 12.72 und 60 weitere Pakete auf dem aktuellen Stand ihrer Version. `composer audit` meldet nichts mehr.
- **Ein Sicherheitsnetz unter der Mandantentrennung.** Ein Kundenzugang liest und ändert nur noch Datensätze seines eigenen Kunden – auch dort, wo eine Abfrage den Kunden-Filter vergessen sollte. Bisher hing das allein an rund 150 von Hand geschriebenen Filtern; ein vergessener hieß fremde Kennwörter, jetzt heißt er eine leere Liste. Techniker und Admins sind nicht betroffen. Ruft ein Kundenzugang gezielt einen fremden Datensatz auf, kommt jetzt „nicht gefunden" (404) statt „kein Zugriff" (403).

### Changed

- **PHP 8.3 ist jetzt die Mindestversion.** PHP 8.2 bekommt ab Ende 2026 keine Sicherheitsupdates mehr. Wer DokuVault ohne Docker auf PHP 8.2 betreibt, hebt vor dem Update PHP an – `composer install` bricht sonst ab. Das Docker-Image lief schon auf 8.3. Getestet wird jetzt gegen 8.3, 8.4 und 8.5, jeweils mit SQLite und MariaDB.

### Fixed

- **Kunden-Dashboard am Telefon: Name und PDF-Knopf stoßen nicht mehr zusammen.** „PDF laden" brach in zwei Zeilen um und „neu erstellen" lief aus dem Bild. Der PDF-Block rutscht jetzt unter den Kundennamen, wenn die Zeile zu schmal ist.
- **Kacheln mit eigenem Symbol.** „Switches" trug das Personen-Symbol der Rollen, NAS und Backups teilten sich eines. Switches und Backups haben jetzt ein eigenes.
- **Kein Konsolenfehler mehr auf Seiten ohne Seitenleiste.** Kundensuche, globale Suche, Profil und Changelog hatten einen Menüknopf für eine Seitenleiste, die es dort nicht gibt – am Telefon tat er nichts, und Flowbite meldete bei jedem Aufruf „Drawer with id logo-sidebar not found".

### Internal

- **Die Agent-Schnittstelle ist nach Agententyp aufgeteilt.** Was die Agenten melden, nahm bisher eine einzige Klasse mit 1869 Zeilen entgegen. Jetzt gibt es einen Controller je Art – Hypervisor, Server, Client, Active Directory, Netzwerk, Microsoft 365, Backup und den installierten Agenten selbst – und drei gemeinsame Bausteine. Adressen und Verhalten sind unverändert, die Agenten merken davon nichts.
- **Ein Controller, eine Seite und eine Policy für alle Gerätetypen.** Server, Drucker, Domains und die übrigen 35 Typen hatten je einen eigenen Controller, eine eigene Listenseite und eine eigene Policy – 123 Dateien, die sich nur im Namen unterschieden. Jetzt gibt es je eine. Adressen, Rechte und Verhalten sind unverändert.
- **Ein versehentlich eingechecktes Programm ist aus dem Repository.** `agent/windows-service/agent` war ein 9,6 MB großes macOS-Binary aus einem lokalen `go build`; es steht jetzt in der `.gitignore`. Die ausgelieferte `.exe` ist nicht betroffen.
- **Die Test-Zahl in der README stimmt wieder:** 1923 statt 1394.

## 26.11.02

### Changed

- **Die Schnittstelle der iOS-App antwortet mit englischen Feldnamen.** Rund 200 Schlüssel in den Antworten unter `/api/mobile` heißen jetzt englisch: `typ` → `type`, `kunde` → `customer`, `untertitel` → `subtitle`, `zugangsdaten` → `credentials`, `einbauort` → `mounting`, `gruppen` → `groups`, `eintraege` → `entries`, `anzahl` → `count`, `darf_anlegen` → `may_create` und so weiter. Die App ist gleichzeitig nachgezogen – eine ältere App-Version versteht die Antworten nicht mehr und braucht ein Update. Programmcode und Adressen waren schon englisch; die Schnittstelle war das letzte deutsche Stück nach außen.

## 26.11.01

### Changed

- **Das Kunden-PDF hat ein neues Gesicht.** Die zwölf Gruppen, nach denen das Blatt ohnehin geordnet war – Stammdaten, Netzwerk, Server & Storage, Clients, Active Directory, Telefonie, E-Mail, Kamera / Funk, Logins, Lizenzen, Dienste, Sonstiges – standen bisher nur als Kommentar in der Vorlage. Jetzt sind sie sichtbare Kapitel, das Inhaltsverzeichnis ist zweispaltig und zweistufig und passt auf eine Seite, und die Kopfzeile nennt Kapitel und Abschnitt. Die Karten haben ihre Kästen verloren: Rahmen, getönter Kopf und innere Tabelle waren drei Lagen Rahmenwerk für zwei Ebenen Information, über sechzig Seiten las sich das als Stapel gleicher Behälter. Ein blauer Strich am Titel reicht. Was man abtippt – IP, Netzmaske, MAC, Seriennummer, Lizenzschlüssel, Kennwort – steht in einer Festbreitenschrift, in der man die 0 nicht mit dem O verwechselt. Auf dem Deckblatt steht jetzt der Kundenname groß und nicht das Wort „Dokumentation": auf dem Stapel sucht man den Kunden.

- **Das Kunden-PDF ist überarbeitet.** Es hat jetzt ein Inhaltsverzeichnis mit Seitenzahlen, auf jeder Seite oben den laufenden Abschnitt und unten Kundenname und „Seite 7 von 54" – vorher stand ab Seite 2 nirgends mehr, wessen Dokumentation man in der Hand hält. Die Abschnitte laufen durch, statt jeder auf einer eigenen Seite zu beginnen: bei 45 Abschnitten waren zwei Drittel jeder Seite leer, aus 84 Seiten werden 54. Felder ohne Wert fallen weg – „Notiz", „Passwort" und „Port" standen bisher auf jeder Gerätekarte leer da und machten die Hälfte der Zeilen aus. Deckblatt und Inhaltsverzeichnis zählen nicht mit: Seite 1 ist die, auf der „Standorte" beginnt. Das Deckblatt trägt einen Hinweis, dass das Dokument Zugangsdaten enthält.

### Internal

- **Das Reset-Protokoll der Demo wird überschrieben statt angehängt.** Der stündliche Cronjob schrieb mit `>>` in `storage/logs/demo-reset.log`; bei 24 Läufen am Tag und ohne Rotation war die Datei auf 21 MB angewachsen. Jetzt steht dort mit `>` nur noch der letzte Reset. Nur die Demo betroffen, die Produktion hat diesen Cronjob nicht.

### Fixed

- **Im PDF stand Text übereinander.** Bei „Internet / WAN" lief der Wert *DeutschlandLAN Glasfaser 1000* quer über die Beschriftung *WAN-IP*, bei den Firewalls die Oberflächen-Adresse über *Läuft bis*. Die Gruppen einer Karte standen nebeneinander als Floats; ein langer Wert sprengte seinen Kasten, weil er keine Bruchstelle fand. Sie stehen jetzt in einer Tabelle, höchstens zwei nebeneinander, der Rest bricht um – bei vier Gruppen blieben jeder nur 23 % des Blattes, und so schmal passt „Vertragsnummer" nicht mehr neben seinen Wert. Geprüft ist das über alle 62 Seiten: kein Wort überdeckt mehr ein anderes.
- **Ein Ablaufdatum stand als Zeitstempel im PDF.** Bei Firewalls hieß es „Läuft bis 2028-03-05 00:00:00" statt „05.03.2028".
- **Ein Test schlug nur in 30-Tage-Monaten fehl.** Der Testhelfer für Agent-Token gab ihnen `addMonth()` Laufzeit. Im November sind das genau 30 Tage – damit lag der Token im 30-Tage-Ablauffenster des Dashboards und erzeugte eine Warnung mehr als der Test erwartete. Die Laufzeit steht jetzt auf festen 60 Tagen.

## 26.10.31

### Internal

- **Programmcode und Adressen auf Englisch, erster Teil.** Die Oberfläche bleibt deutsch, der Code darunter nicht mehr: alle URLs und Routennamen, 97 Klassen (Support-Klassen, Traits, Jobs, Middleware, Notifications, Livewire-Komponenten samt ihren View-Dateien und Ereignisnamen), 194 Methoden und die Kommentare in `app/Support` und `app/Models` – rund 1100 Zeilen. Zwei Schutz-Tests halten es fest: `RouteLanguageTest` lässt keine deutsche Adresse mehr durch, `TraitHookNameTest` fängt einen falsch benannten Eloquent-Hook ab (`initializeHatBeschaffung` lief nach dem Umbenennen stumm ins Leere). Für Anwender ändert sich nichts, außer dass drei alte Adressen jetzt weiterleiten statt zu existieren.

### Changed

- **Alle Adressen sind jetzt englisch.** Die Oberfläche bleibt deutsch, die Adressen in der Adresszeile nicht mehr: `/admin/auslastung` heißt `/admin/api-load`, `/admin/fristen` heißt `/admin/retention`, `/admin/statistik/...` heißt `/admin/stats/...`, `einladung/{token}` heißt `invitation/{token}`, die Agent-Downloads heißen `agent/service.exe` statt `agent/dienst.exe`. Ein verschickter Einladungslink gilt eine Woche – die alte Adresse leitet darum dauerhaft auf die neue weiter, ebenso die schon vorher umgestellten `/admin/papierkorb` und `/admin/protokoll-historie`. Für Lesezeichen auf die Admin-Seiten gilt das nicht: Die ruft man über das Menü auf. Die Adresse, unter der installierte Agenten ihr Update holen, ist unverändert.

### Added

- **Montageort: wo ein Gerät hängt.** DECT-Sender, Accesspoints, Kameras, Switches und IoT-Geräte haben ein neues Feld „Montageort" für eine Notiz wie „Halle 1, über der Tür". Der Standort sagt bisher nur, in welchem Gebäude ein Gerät steht – wer einen DECT-Sender unter der Decke sucht, hat davon nichts. Das Feld steht im Formular direkt unter dem Standort, als erste Zeile unter „Allgemein" in der Liste und im Kunden-PDF, und die Suche der Liste findet darüber: „Halle 1" zeigt alles, was dort hängt. Freitext, kein Raum-Katalog.

### Security

- **HSTS: Wer DokuVault einmal über https erreicht hat, kommt nicht mehr über http hin.** Läuft die Installation unter einer https-Adresse, schickt jede Antwort `Strict-Transport-Security` mit einem Jahr Gültigkeit, für die Adresse und ihre Subdomains. Der Browser wechselt danach von allein auf https, auch wenn ein Link oder eine eingetippte Adresse auf http zeigt – ein Angreifer im Netzweg kann die erste Anfrage nicht mehr abfangen. Der Header kommt nur mit, wenn die Anfrage über https läuft oder `APP_URL` mit `https://` beginnt; eine reine http-Installation merkt davon nichts.

  Setzt der TLS-Endpunkt davor den Header schon selbst, schaltet `HSTS_MAX_AGE=0` in der `.env` den eigenen ab – bei zwei Headern in einer Antwort gilt im Browser der erste (RFC 6797), und das wäre der von DokuVault, auch wenn der Proxy die strengere Politik fährt. Mit einer anderen Zahl lässt sich die Dauer setzen.

- **Der Container antwortet nur noch unter seinem eigenen Namen.** nginx hörte auf jeden Host-Namen. Jetzt setzt der Start den Namen aus `APP_URL` ein, samt Subdomains, und jede Anfrage mit einem fremden Host wird ohne Antwort geschlossen (444) – vor der Anwendung, die so eine Anfrage bisher als Erste abfing. Steht in `APP_URL` kein Name (oder `localhost`), bleibt es beim Annehmen jedes Hosts, sonst wäre der Container über seine IP nicht erreichbar. Beim Start steht in der Ausgabe, welcher Fall gilt. Betrifft nur den Docker-Betrieb.

- **Der vorkonfigurierte Agent-Download gilt nur noch einmal.** Nach dem Erzeugen eines Tokens lag sein Klartext eine halbe Stunde in der Sitzung, damit der Download der fertigen `.exe` bzw. des Linux-Installers im zweiten Schritt noch daran kommt. Da ein Token inzwischen zu genau einem Agenten gehört, ist der Download nach dem ersten Mal verbraucht: Der Klartext verschwindet mit ihm aus der Sitzung. Ein zweiter Versuch sagt, dass man dafür einen neuen Token erzeugt.

- **Agent-Tokens aus der Zeit vor der Ablauf-Pflicht haben jetzt eine Frist.** Sie liefen unbegrenzt. Eine Migration setzt ihnen ein Jahr – nicht sofort Schluss, damit kein laufender Agent ausfällt – und das Datum steht ab jetzt wie bei jedem anderen Token in der Liste. Wer länger braucht, verlängert mit „Erneuern".

### Fixed

- **Die Demo wirft keinen Fehler mehr, wenn man genau beim Zurücksetzen auf der Seite ist.** Zur vollen Stunde baut die Demo ihre Datenbank neu auf. Eine Anfrage, die in diese Sekunden fiel, traf auf ein halb fertiges Schema: Am 29.10. endete so eine gescheiterte Anmeldung in einem Fehler 500, weil ihr Protokolleintrag in eine Tabelle schreiben wollte, die es in dieser Form gerade nicht gab. Während des Neuaufbaus steht jetzt dieselbe Wartungsseite wie beim Deploy, mit dem Hinweis, es in 15 Sekunden erneut zu versuchen – und sie verschwindet auch dann wieder, wenn der Neuaufbau unterwegs abbricht. Betrifft nur die Demo.

## 26.10.29

### Internal

- **Demo: Geplante Aufgaben nicht mehr zur vollen Stunde.** Die Demo baut ihre Datenbank jede volle Stunde neu auf. Das Aufräumen der PDF-Ausgaben (stündlich) und die Domain-Prüfung (morgens) starteten in derselben Minute, fanden ihre Tabellen nicht und schrieben zweimal pro Stunde einen Fehler ins Log. Auf der Demo laufen sie jetzt zur Minute 20, sonst bleibt alles wie bisher.

### Security

- **Content-Security-Policy ohne `unsafe-eval`.** Die Oberfläche durfte bisher JavaScript zur Laufzeit aus Text erzeugen, weil Alpine seine Ausdrücke so auswertete. Eingeschleuster Code hätte das ebenfalls nutzen können. Alpine läuft jetzt im CSP-Build von Livewire und wertet mit einem eigenen Parser aus, und die Richtlinie verbietet `eval` ganz. Die Logik, die bisher direkt in den Seiten stand (Auswahlfelder, Befehlspalette, Rack-Editor, Kopierknöpfe und andere), liegt jetzt in `resources/js/alpine/`. Für Anwender ändert sich nichts.

- **Die zweite Stufe einrichten braucht einen Code aus der Mail.** Bisher genügte das Kennwort: Wer es kannte, konnte als Erster seine eigene App einrichten und den echten Inhaber aussperren, gerade dann, wenn ein Administrator die zweite Stufe gerade verlangt hatte. Hat der Zugang eine E-Mail-Adresse, kommt beim Einrichten ein sechsstelliger Code dorthin. Er gilt 15 Minuten und gehört zusammen mit dem Code aus der App ins Formular. Nach der Einrichtung geht eine Mail „Zweite Stufe eingerichtet“ an dieselbe Adresse. Zugänge ohne E-Mail richten wie bisher ein. Lässt sich die Mail nicht senden, beginnt die Einrichtung nicht, und die Seite sagt, warum.

- **Muss jemand die zweite Stufe noch einrichten, erreicht er über Livewire nur das Profil.** Bis dahin lässt DokuVault nur die Livewire-Komponenten der Profilseite durch. Ein Kennwortfeld von einer Seite, die vor der Pflicht geladen wurde, zeigt seinen Wert damit nicht mehr an. Die Prüfung erkannte die Livewire-Route seit Livewire 4 nicht mehr (sie heißt dort `default-livewire.update`). Dadurch wurden auch die Benachrichtigungs-Schalter im Profil umgeleitet und funktionierten bis zur Einrichtung nicht.

- **Das Backup von DokuVault gehört nur noch der Admin-Rolle.** Bisher genügte das Recht „Einstellungen der Installation“. Wer es hatte, konnte das Backup-Ziel auf einen eigenen Server legen, das Archiv-Kennwort setzen und die Sicherung herunterladen, also die Daten aller Kunden mitnehmen. Seite, Download und „Jetzt sichern“ stehen jetzt nur der Admin-Rolle offen. Die übrigen Einstellungen bleiben beim bisherigen Recht.

### Fixed

- **`POST` und `PUT /api/servers` funktionieren wieder.** Beide Endpunkte antworteten immer mit 422, egal was man schickte: Die Prüfung, ob der Standort zum Kunden gehört, suchte den Kunden in der Adresse, und `/api/servers` hat keinen. Jetzt gilt beim Anlegen der Kunde des Tokens. Ein Token ohne Kunde gibt ihn als `customer_id` mit. Beim Ändern bleibt der Kunde des Servers, auch wenn die Anfrage einen anderen nennt. Standort und Cluster müssen zu diesem Kunden gehören, das Betriebssystem muss im Katalog stehen.

## 26.10.28

### Changed

- **VM oder Container ist auf einen Blick zu sehen.** Das Kennzeichen neben dem Namen trägt jetzt ein Symbol und eine eigene Farbe: ein Bildschirm in Blau für „VM“, ein Würfel in Violett für „LXC“. Vorher waren beide grau und unterschieden sich nur im Wort, sodass man in einer gemischten Liste jedes einzeln lesen musste. Das Wort bleibt daneben stehen.

### Fixed

- **VLAN-Modal: DNS 1 / DNS 2 und DHCP-Start / DHCP-Ende passen wieder ins Fenster.** Die beiden Felder einer Zeile waren breiter als das Modal, sodass das rechte Feld außerhalb stand und man im Modal nach rechts scrollen musste.

- **Die Seitenleiste zeigt auch auf Unterseiten, wo man ist.** In der Seitenleiste stehen nur die Übersichtsseiten. Auf einer Seite darunter, etwa den Einstellungen der Checklisten oder einem Detail-Eintrag, klappte die Gruppe zu und kein Eintrag war markiert. Jetzt bleibt die Gruppe offen und die zugehörige Übersicht markiert, solange man sich unterhalb davon bewegt.

### Security

- **Der Schlüssel im AD-Skript einer Checkliste gilt nur noch für einen Bericht.** Bisher blieb er nach dem ersten Bericht noch 48 Stunden gültig, und jeder weitere Bericht konnte den verknüpften AD-Benutzer erneut überschreiben, also Kennwort, E-Mail und Gruppen. Jetzt ist der Schlüssel nach dem Bericht verbraucht. Soll das Skript noch einmal laufen, lädt man es in DokuVault neu herunter.
- **Agenten legen keine Betriebssysteme mehr an.** Der Katalog der Betriebssysteme ist für alle Kunden gemeinsam. Bisher landete jeder Name, den ein Agent meldete, dort als neuer Eintrag, auch erfundene oder ein Sammel-Eintrag „Unbekannt“, und das ohne Support-Ende. Agenten wählen jetzt nur noch aus vorhandenen Einträgen. Kennt der Katalog den gemeldeten Namen nicht, bleibt das Feld leer, oder es bleibt das von Hand gewählte Betriebssystem stehen. Neue Einträge legt nur der Admin-Bereich an.
- **Ein Agent ändert nur noch Geräte an seinem eigenen Standort.** Ein Agent-Token war an den Kunden gebunden, nicht an den Standort. Er fand Geräte aller Standorte über ihre Hardware-Kennung, überschrieb sie und verschob sie an seinen eigenen Standort. Jetzt sieht und ändert ein Agent nur Server, VMs, Computer, Firewalls, Netze, WLANs, Cluster und UniFi-Geräte seines Standorts. Ein Gerät, das an einem anderen Standort dokumentiert ist, bleibt unangetastet, und der Agent legt am eigenen Standort einen eigenen Eintrag an. AD, Microsoft 365 und Backups gehören zum ganzen Kunden und bleiben kundenweit.
- **Windows-Agent: Der Datenordner gehört immer den Administratoren.** Den Ordner `C:\ProgramData\DokuVault` darf jeder lokale Benutzer vorab anlegen. Bei der Installation blieb er dann dessen Eigentum, und er hätte sich später Zugriff verschaffen können, um den Token zu lesen oder das Programm auszutauschen, das als SYSTEM läuft. Jetzt setzt die Installation den Eigentümer auf die Administratoren und bricht ab, wenn der Ordner ein Verweis ist. Hilfsprogramme wie `icacls`, `cmd` und `powershell` startet der Dienst mit vollem Pfad aus `System32`, nicht über den Suchpfad.
- **`-ZertifikatIgnorieren` gilt nur noch für das Gerät, nicht für DokuVault.** Unter Windows PowerShell 5.1 schaltete der Schalter in den Skripten für OPNsense, UniFi und VMware die Zertifikatsprüfung für den ganzen Prozess ab, also auch für den Upload an DokuVault samt Token. Vor dem Upload gilt jetzt wieder die normale Prüfung.
- **Linux-, Proxmox- und Skript-Agenten zeigen ihren Token nicht mehr in der Prozessliste.** Der Token stand als Teil der curl-Kommandozeile da, und die kann jeder lokale Benutzer mit `ps` lesen. Jetzt geht er über eine Konfiguration an curl, die nicht in der Prozessliste erscheint. Das gilt auch für das Microsoft-Graph-Token im M365-Skript.
- **Papierkorb: Wiederherstellen nur mit dem Recht, diese Art zu löschen.** Bisher genügte das Recht, gelöschte Einträge zu sehen, um jede Art Objekt wiederherzustellen, und die Liste zeigte die Namen aller gelöschten Objekte, auch von Arten, die der Benutzer sonst nicht sehen darf. Jetzt zeigt der Papierkorb nur Arten, die man sehen darf, und das Wiederherstellen braucht das Recht zum Löschen dieser Art.
- **Dokumentations-Assistent: „Schon erfasst“ nur mit dem Recht zum Sehen.** Für einen Schritt genügt das Recht zum Anlegen. Eine Rolle, die nur anlegen darf, sah in der Liste trotzdem die Namen aller vorhandenen Einträge dieser Art. Jetzt erscheint die Liste nur mit dem Recht, diese Art zu sehen.
- **Kleinere Härtungen.** Die Domain-Prüfung schickt nur noch gültige Domainnamen an RDAP, Umlaut-Domains in ihrer ASCII-Form, sodass Zeichen wie `/`, `?` oder `#` die angefragte Adresse nicht mehr verändern. Die Dateiendung eines Uploads wird bereinigt gespeichert, wie der Name. Den Kurznamen eines Kunden, der zugleich Ablageordner und Adresse ist, kann kein Formular mehr setzen.

- **Zweite Stufe: Ein Code gilt nur einmal.** Bisher ließ sich ein mitgelesener Einmalcode innerhalb seines Zeitfensters (rund eine Minute) erneut verwenden. Jetzt wird ein Code nur angenommen, wenn er neuer ist als der zuletzt angenommene, in Browser und App. Die Bremse zählt außerdem über alle Adressen eines Nutzers: Wer von vielen IP-Adressen aus rät, stößt trotzdem an die Grenze (das Vierfache der Versuche je Adresse).
- **Admin-Rechte gelten nie für Kundennutzer.** Die `admin_*`-Rechte wirken über alle Kunden. Eine Rolle mit angehaktem Admin-Recht gab einem Nutzer, der auf einen Kunden festgelegt ist, trotzdem Zugriff auf fremde Kunden. Jetzt greifen diese Rechte bei Nutzern mit Kunde nie. Die Fernwartungs-Suche bleibt für Kundennutzer möglich.
- **Backups ohne PDF-Exporte.** Kennwort-PDFs, die noch in ihrer Frist lagen, landeten im Backup-Archiv. `storage/app/pdf-exports` ist jetzt ausgeschlossen.

- **Fernwartungs-Suche und Rack-Palette zeigen nur, was man sehen darf.** Das Recht zur Fernwartungs-Suche allein zeigte die Namen aller Server und VMs mit Fernwartung, auch ohne das Recht, Server oder VMs zu sehen. Ebenso listete die Auswahl im Rack-Editor Geräte jeder Art. Jetzt erscheinen nur Arten, die die Rolle sehen darf. Rollen, die die Fernwartungs-Suche nutzen, brauchen also auch „Server sehen“ bzw. „VMs sehen“.
- **Zugangsdaten lösen nur für sichtbare Arten.** Wer keine SSH-Schlüssel sehen darf, kann ihre Verknüpfung an einem Gerät auch nicht mehr lösen, im Browser wie in der App.
- **Kleinere Härtungen.** Die Statistik-Seiten prüfen das Recht bei jeder Aktualisierung, nicht nur beim Öffnen. Die Aufbewahrung der PDF-Ausgaben ist auch beim Lesen auf ein Jahr begrenzt. Interne Links mit Tabulator oder Zeilenumbruch werden verworfen. Namen in der Einladungs-Mail bleiben auf einer Zeile. Beim Löschen eines Benutzers verschwinden seine API-Tokens. Der Dateiname des AD-Skripts enthält nur noch einfache Zeichen. Zwei PDF-Exporte in derselben Sekunde überschreiben sich nicht mehr. Logos und Rack-Bilder gehen nur mit festen Bildtypen hinaus. Der Anmeldevorgang der App trägt einen eigenen Zweck in der Verschlüsselung.
- **Hand-Skripte senden nur an https.** Alle Skripte, die Ergebnisse an DokuVault hochladen, brechen bei einer http-Adresse ab (außer `localhost`), bevor der Token unterwegs ist.

- **Die Seite „Kennwort bestätigen“ ist entfernt.** Sie wurde nirgends benutzt und prüfte das Kennwort über die E-Mail-Adresse statt über den angemeldeten Benutzer. Bei Benutzern ohne E-Mail hätte sie den Hash eines anderen Benutzers prüfen können.

- **Nur noch Anfragen an die eigene Adresse.** Mit `APP_ENV=production` weist DokuVault jede Anfrage mit einem fremden Host ab (400) und nimmt nur die Adresse aus `APP_URL` und ihre Subdomains an. Das ist die zweite Absicherung hinter den fest auf `APP_URL` gesetzten Links. Wer DokuVault unter einer anderen Adresse aufruft, etwa über die IP, muss sie als `APP_URL` eintragen.

### Internal

- **Docker: nginx mit `default_server`.** Der Server-Block ist ausdrücklich der Standard für alle Anfragen.
- **Doku warnt vor `TRUSTED_PROXIES=*`** in der Installationsanleitung.
- **npm-Abhängigkeiten aktualisiert.** `npm audit fix` hebt `zod` (über Puppeteer), `follow-redirects` und `picomatch` auf Versionen ohne bekannte Lücke mit hoher Schwere. Übrig sind vier Meldungen mit niedriger Schwere zu `deepmerge` in einem Build-Werkzeug; ihr Fix verlangte ein Downgrade von Flowbite und bleibt deshalb aus.

## 26.10.27

### Added

- **Ein Token je Agent, und Agenten lassen sich sperren.** Ein Agent-Token gehört jetzt genau einem Agenten: Der erste Rechner, der sich damit meldet, behält ihn, ein zweiter wird mit einem klaren Hinweis abgewiesen. In der Token-Liste und an jedem installierten Agenten gibt es „Sperren“ und „Entsperren“. Ein gesperrter Agent kann ab seiner nächsten Anfrage nichts mehr senden und läuft nach dem Entsperren ohne Neuinstallation weiter. Beides steht im Protokoll. Die Liste zeigt, zu welchem Agenten ein Token gehört. Wird ein Agent aus der Liste entfernt, ist sein Token wieder frei.
  - Bestehende Agenten, die sich einen Token teilen: Der erste, der sich nach dem Update meldet, behält ihn; die übrigen brauchen einen eigenen Token und eine Neuinstallation.

### Security

- **Der Link in der „Kennwort vergessen“-Mail zeigt immer auf die eigene Adresse.** Er wurde aus dem Host-Header der Anfrage gebaut. Wer die Anfrage mit seiner eigenen Domain als Host schickte, ließ dem Opfer eine echte Mail zukommen, deren Link den Reset-Token zum Angreifer trug. Jetzt beginnen alle Links, ob in Mails, Weiterleitungen oder Einladungen, immer mit `APP_URL`, samt Schema.
- **Kennwörter landen bei einem Eingabefehler nicht mehr in der Session.** Schlug die Prüfung eines Formulars fehl, wurde das eingetippte Kennwort im Klartext in der Session aufgehoben und beim erneuten Anzeigen wieder ins Feld geschrieben, also in den Quelltext der Seite. Das galt für Benutzer anlegen, Kennwort zurücksetzen, Einladung und Ersteinrichtung. Kennwort-Felder und alle Geheimnis-Felder werden jetzt nie mehr aufgehoben und nie wieder eingesetzt.
- **Agenten sprechen nur noch https.** Windows-Dienst und Linux/Proxmox-Agent laufen mit Administrator- bzw. root-Rechten und holen Updates und Skripte von DokuVault. Über eine http-Adresse hätte sie jeder auf dem Netzweg austauschen können. Agenten verweigern deshalb eine http-Adresse (außer `localhost`), und die Agenten-Seite warnt, wenn DokuVault ohne https erreichbar ist. Installationen mit https merken davon nichts.
- **Bestätigen der zweiten Stufe gebremst.** Beim Einrichten der zweiten Stufe ließ sich der sechsstellige Code beliebig oft probieren. Jetzt gilt dieselbe Bremse wie an den anderen Stellen, an denen ein Code eingegeben wird (5 Versuche in 15 Minuten). Die Adressen dieser Schritte sind jetzt englisch (`/two-factor/confirm`, `/cancel`, `/recovery-codes`).

### Internal

- **Der Demo-Deploy startet nur noch nach einem Push auf `main` im eigenen Repository.** Die Bedingung prüfte nur den Namen des Branches. Ein Pull Request aus einem Fork, dessen Branch `main` hieß, konnte so einen Deploy mit den Secrets dieses Repositorys auslösen. Fremder Code kam dabei nicht auf den Server, aber die Demo ließ sich beliebig oft neu aufsetzen.

## 26.10.26

### Security

- **Teil-Admins konnten sich zum Volladmin machen.** Wer nur „Benutzer verwalten“ hatte, konnte sich selbst die Rolle 1 geben oder einem Volladmin ein neues Kennwort setzen und dessen Konto übernehmen. Wer nur „Rollen und Rechte verwalten“ hatte, konnte an der eigenen Rolle alle Rechte anhaken. Jetzt gilt eine Obergrenze: Teil-Admins vergeben nur Rechte, die sie selbst haben. Rolle 1 und Rollen mit mehr Rechten können sie weder vergeben noch bearbeiten. Benutzer mit solchen Rollen können sie weder bearbeiten noch löschen, auch die zweite Stufe lässt sich bei ihnen nicht zurücksetzen, und eine Einladung können sie nicht mehr schicken. In der Rollen-Auswahl erscheinen nur noch die Rollen, die sie vergeben dürfen. Für die Rolle 1 ändert sich nichts.

- **Lizenz-Dateien konnten auf fremde Kundendateien zeigen.** Das Lizenzformular (Software, Windows, Zugriffslizenz) nahm den Ablagepfad der Datei aus dem Formular an. Ein Kundennutzer konnte seine Lizenz so auf Dateien eines anderen Kunden richten, etwa auf einen PDF-Export mit allen Zugangsdaten. Er konnte sie herunterladen und beim Ersetzen der Datei löschen. Den Pfad setzt jetzt nur noch der Server beim Hochladen. Zusätzlich liefern Download, Ersetzen und endgültiges Löschen aus dem Papierkorb nur noch Dateien im Ordner des eigenen Kunden aus bzw. löschen nur dort, sodass auch Altdaten mit einem fremden Pfad nichts mehr ausrichten.

- **Kein Standard-Administrator mehr bei der Installation.** Der Produktions-Seeder legte `admin` / `password` an. Wer eine frische Installation vor dem Betreiber erreichte, war Administrator. Jetzt legt der Seeder kein Konto mehr an, sondern gibt einen einmaligen Einrichtungscode aus (Konsole bzw. Container-Log). Bis es einen Administrator gibt, führt jede Seite auf `/setup`. Dort legt man mit dem Code den ersten Administrator mit eigenem Kennwort an, es gelten die Kennwortregeln. Danach ist die Seite endgültig weg. Den Code kann man über `SETUP_TOKEN` vorab festlegen. Ist er verloren, erzeugt `php artisan setup:code` einen neuen. Bestehende Installationen und die Demo (`admin` / `password`) bleiben unverändert.

- **Ein Name konnte im AD-Skript der Checklisten Code ausführen.** Der Name des Mitarbeiters steht im Kopf des Skripts in einem PowerShell-Kommentar. Bisher wurde `#>` nur einmal herausgefiltert, aus `##>>` wurde dadurch wieder `#>`. Der Kommentar war damit beendet, und der Rest des Namens lief als Code, mit Administratorrechten auf dem Domänencontroller. Melden konnte einen solchen Namen schon ein Kundenkonto über das Onboarding-Formular, beim Offboarding kam er aus dem AD-Import. Im Kommentar bleiben jetzt nur Buchstaben, Ziffern, Leerzeichen und `. _ - '`, also alles, was ein Name braucht. Zusätzlich bricht der Download ab, wenn ein eingesetzter Wert die Kommentarstruktur des Skripts verändern würde. In den Daten des Skripts (JSON) bleibt der Name unverändert.

- **App-Anmeldungen enden, wenn sich der Schutz des Kontos ändert.** Ein Token der iOS-App blieb bis zu 30 Tage gültig, auch nach einer Kennwortänderung, einem Zurücksetzen per Mail oder dem Zurücksetzen der zweiten Stufe durch den Administrator. Das sind genau die Schritte, mit denen man ein verlorenes Telefon aussperrt. Jetzt werden die App-Anmeldungen des Benutzers dabei beendet, ebenso, wenn die zweite Stufe für jemanden verlangt wird, der sie noch nicht eingerichtet hat. Zusätzlich weist die API jedes Token mit 403 ab, solange die verlangte zweite Stufe fehlt. API-Tokens, die ein Administrator für Integrationen anlegt, bleiben davon unberührt.
- **Die E-Mail-Adresse im Profil lässt sich nur noch mit dem aktuellen Kennwort ändern.** An diese Adresse geht der Link zum Zurücksetzen des Kennworts. Wer kurz an einer fremden Sitzung saß, konnte sie umstellen und sich danach ein neues Kennwort setzen. Die alte Adresse bekommt außerdem eine Nachricht über die Änderung.
- **Reservierte IP-Bereiche anderer Kunden waren über eine manipulierte Anfrage erreichbar.** Die Komponente prüfte den Kunden nur beim Öffnen. Kunde und Netz ließen sich danach im Browser umstellen, und ein Kundennutzer konnte so Bereiche eines anderen Kunden lesen, anlegen und löschen. Kunde und Netz sind jetzt gesperrt und werden bei jeder Aktion erneut geprüft. Dieselbe Sperre gilt jetzt auch für Checklisten, Checklisten-Einstellungen, Onboarding-Formular, Rack-Editor und Dokumentations-Assistent. Ein Schutz-Test fängt künftige Komponenten mit demselben Muster ab.
- **Die alte REST-API prüft jetzt Rechte und Kunden.** Sie fragte keine Rolle ab. Ein reiner Lese-Nutzer konnte Server, Standorte und Accesspoints anlegen, ändern und löschen, ein interner Nutzer auch Kunden anlegen. Außerdem ließen sich Standorte und Accesspoints anderer Kunden über die eigene Kunden-Adresse lesen, ändern und löschen. Jetzt gilt an jeder Route dasselbe Recht wie im Browser (Sehen, Anlegen, Bearbeiten, Löschen, für neue Kunden „Kunden verwalten“). Datensätze werden nur innerhalb des Kunden aus der Adresse gefunden. Außerdem nimmt die Schnittstelle nur noch Tokens aus dem Admin-Bereich an, nicht mehr die Anmeldung der iOS-App. Ein Schutz-Test prüft, dass jede Route ohne passendes Recht abgewiesen wird.
- **Bisherige Kennwörter im Protokoll nur noch mit Bremse, Eintrag und Rechteprüfung.** Das Aufdecken eines alten Kennworts im Aktivitätsprotokoll lief an allen Schutzmaßnahmen vorbei: keine Bremse, kein Eintrag „Kennwort angesehen“, keine Prüfung des Kunden. Ein auf einen Kunden beschränkter Protokoll-Leser sah so die alten Kennwörter aller Kunden. Jetzt gilt derselbe Weg wie für jedes andere Kennwort, dazu das Recht, die Objektart zu sehen. Anmeldekennwörter von Benutzern werden nicht mehr aufgehoben: Dort lag nur der bcrypt-Hash, der zum Wiederherstellen nichts taugt, sich aber knacken ließ. Vorhandene Einträge dieser Art entfernt eine Migration. Dass das Kennwort geändert wurde, steht weiterhin im Protokoll.
- **Session-Cookie wieder nur über HTTPS.** `.env.example` enthielt `SESSION_SECURE_COOKIE=` mit leerem Wert. Laravel las das als „aus“, die Automatik (an bei `APP_ENV=production` oder einer https-Adresse) griff nicht mehr. Jede Installation, deren `.env` aus der Vorlage stammt, schickte das Sitzungs-Cookie damit auch über http. Ein leerer Wert gilt jetzt als „nicht gesetzt“, die Zeile in der Vorlage ist auskommentiert.
- **PDF-Export nur mit dem, was der Besteller sehen darf.** Das Kunden-PDF enthielt die Kennwörter aller Objektarten, auch wenn der Besteller etwa Logins im Browser gar nicht sehen durfte. Jetzt fehlt jeder Abschnitt, dessen Objektart der Besteller nicht sehen darf, auch Patchfeld-Belegung und Rack-Ansichten.
- **„Zertifikat jetzt prüfen“ erreicht für Kundenkonten keine internen Adressen mehr.** Ein Kundennutzer konnte den Server so dazu bringen, beliebige interne Host:Port-Kombinationen anzufragen und zu sehen, ob dort etwas antwortet. Für Kundenkonten wird der Host jetzt einmal aufgelöst, interne, Loopback-, Link-Local- und CGNAT-Adressen werden abgewiesen, und verbunden wird genau mit der geprüften Adresse. Ein internes Prüfziel lässt sich als Kundenkonto auch nicht mehr speichern. Techniker, Admins und die nächtliche Prüfung erreichen interne Zertifikate weiterhin.
- **Der Schlüssel im AD-Skript gilt nur noch für den Benutzer seiner Checkliste.** Ein Bericht konnte einen beliebigen anderen AD-Benutzer des Kunden nennen und dessen dokumentiertes Kennwort, E-Mail und Gruppen überschreiben. Jetzt muss der Benutzername zur Checkliste passen, sonst wird der Bericht abgewiesen.
- **Einladungs-Links und „Kennwort vergessen“ getrennt.** Beide teilten sich eine Token-Tabelle, ein Link zum Zurücksetzen (gültig eine Stunde) funktionierte deshalb über die Einladungsseite eine Woche lang. Einladungen haben jetzt eine eigene Tabelle, offene Einladungen werden übernommen. Die Einladungsseite nimmt nur noch Konten mit offener Einladung an.
- **PDF-Exporte verschwinden auch, wenn der Besteller gelöscht wird.** Wurde der Benutzer gelöscht, verschwand der Auftrag, die Datei mit allen Kennwörtern des Kunden blieb aber für immer liegen und wanderte in jedes Backup. Jetzt geht die Datei mit ihrem Auftrag, auch beim Löschen eines Benutzers oder endgültigen Löschen eines Kunden. Die stündliche Aufräumung entfernt außerdem verwaiste Dateien nach Ablauf der Frist, auch solche, die schon herumliegen.
- **Keine fremden Links mehr in den Ablauf-Mails.** Eine Leerzeile in einem Namen oder Agent-Hostnamen beendete den HTML-Teil der Mail, und der Rest wurde als Markdown gelesen, also auch als Link oder Bild. Namen stehen jetzt immer auf einer Zeile und bleiben Text.

### Internal

- **Schutz-Tests gegen beide Lücken.** Jede Admin-Route, die auf einen einzelnen Benutzer oder eine Rolle zielt, muss einen Teil-Admin von der Rolle 1 fernhalten. Eine neue Aktion ohne diese Prüfung fällt im Test auf. Jeder Formulartyp mit Datei-Upload darf den Ablagepfad weder annehmen noch einen fremden Pfad ausliefern. Jeder Download aus dem Speicher muss den Pfad mit `StoragePath` prüfen, Ausnahmen stehen mit Begründung im Test. Der Datei-Download prüft den Pfad jetzt ebenfalls. Die unbenutzte Route zum Löschen von Rollen ist entfernt, sie hätte nur einen Fehler 500 geliefert.
- **Testsuite wieder vollständig grün.** 33 Tests riefen Hilfsfunktionen auf, die in einer anderen Testdatei standen, und liefen nur, wenn diese zufällig vorher geladen war. Diese Hilfsfunktionen stehen jetzt in `tests/Pest.php`, die drei fast gleichen Admin-Helfer sind zu `adminUser()` zusammengelegt. Der Demo-Nutzungstest schreibt in einen eigenen Speicherpfad je Prozess und fällt beim parallelen Lauf nicht mehr zufällig aus.
- **`pdf:aufraeumen` heißt jetzt `pdf:purge`.** Der Zeitplan ist angepasst, an der Server-Einrichtung ändert sich nichts (der Cron ruft `schedule:run`).

## 26.10.22

### Added

- **iOS-App: Dienste in Farbe.** Die Dienste an Server und VM kommen jetzt mit ihrer Kachelfarbe aus dem Dienste-Katalog und der passenden Schriftfarbe, sodass die App sie so zeigt wie der Browser. Dienste ohne Farbe bleiben grau.

- **iOS-App-Schnittstelle: IPAM.** Die App bekommt die VLANs eines Kunden mit ihrer Auslastung (belegt, DHCP, reserviert, frei), auf Wunsch je Standort, und je VLAN den vollständigen IP-Plan wie im Browser: belegte Adressen mit dem Gerät dahinter (zum Weiterspringen, wo der Nutzer die Liste sehen darf), Gateway, DHCP-Bereich samt der Geräte, die daraus versorgt werden, freie Läufe und reservierte Bereiche in ihrer Farbe. VLANs lassen sich aus der App anlegen, ändern und löschen, reservierte Bereiche anlegen und entfernen. Es gelten dieselben Regeln wie im Browser – ein Bereich muss im Netz liegen und darf sich mit keinem anderen überschneiden; Maske oder CIDR genügt, das andere wird ergänzt.

## 26.10.20

### Added

- **iOS-App-Schnittstelle: alles, was am Gerät hängt, und Patchfelder.** Aus der App lassen sich jetzt Zugänge an Geräte hängen (vorhandene oder gleich neu angelegte) und wieder lösen, IP-Adressen eintragen (mit Vorschlag der nächsten freien Adresse, auch per DHCP) und entfernen, Scan-Ziele am Scanner anlegen oder verknüpfen sowie Patchfelder anlegen, ändern, löschen und ihre Ports beschriften. Es gelten dieselben Regeln wie im Browser: Eine Adresse gibt es je Kunde nur einmal, ein Patchfeld wird nicht kleiner, solange oben noch Ports dokumentiert sind, und nur Zugänge, Switches und Ziele des eigenen Kunden sind wählbar. Die Listen in der App wissen außerdem, ob der Nutzer dort etwas anlegen darf.

- **iOS-App-Schnittstelle: anlegen, bearbeiten, löschen.** Jede Objektart, die im Browser über das Formular-Modal gepflegt wird (Server, VMs, Computer, Lizenzen, Logins, AD-Benutzer und über 35 weitere), lässt sich jetzt auch aus der App anlegen, ändern und löschen. Die App holt sich das Formular samt Feldarten, Pflichtfeldern und Auswahllisten vom Server und baut es selbst auf – ein neues Feld erscheint so ohne App-Update. Geprüft und gespeichert wird genau wie im Browser, mit denselben Rechten. Kennwörter gehen dabei nie mit hinaus, und eine Änderung schreibt nur die Felder, die die App schickt. Dateien (Lizenzdokumente) lassen sich mit hochladen.

- **iOS-App: mehr von der Gerätekarte.** Die Detailansicht liefert jetzt auch die Gruppen eines AD-Benutzers und die Mitglieder einer AD-Gruppe, die Geräte hinter Host-Feldern (Domänencontroller, Zertifizierungsstelle, Entra-Connect-Server, Server/NAS eines Netzlaufwerks – mit Typ und Id zum Weiterspringen), die Dienste von Server und VM, den Fingerprint von SSH-Schlüsseln (am Schlüssel und unter den Zugängen eines Geräts), den Einbauort im Serverschrank und das Support-Ende des Betriebssystems mit Zustand („abgelaufen“, „bald“, „ok“). Alles kommt auch als fertiger Text, sodass eine ältere App es ohne Änderung anzeigt.

## 26.10.19

### Added

- **iOS-App-Schnittstelle: Serverschränke ansehen und bearbeiten.** Unter `/api/mobile/customers/{kunde}/racks` lassen sich Racks mit ihren Einbauten (Vorder- und Rückseite, Höheneinheiten, verknüpftes Gerät) abrufen, anlegen, ändern und löschen. Geräte und Katalogelemente lassen sich einbauen (ohne Position auf die unterste freie HE), verschieben, in der Höhe ändern und entfernen; die Palette nennt die noch freien Geräte des Kunden und den Katalog. Es gelten dieselben Rechte und Kollisionsregeln wie im Rack-Editor im Browser. Fotos von Katalog und Gerätemodellen liefert die Schnittstelle noch nicht.

- **Checklisten in der Suche (Cmd+K).** On- und Offboardings werden über Vor- und Nachname, Benutzername und E-Mail gefunden, der Treffer öffnet die Checkliste direkt. Sehen kann sie, wer Checklisten bearbeiten, neue Mitarbeiter melden oder Berechtigungen freigeben darf; Kundennutzer nur die eigenen. In der iOS-App erscheinen sie noch nicht.
- **Checklisten in der Seitensuche (Cmd/Strg+K).** „Checklisten“ und – für die IT – „Checklisten · Einstellungen“ stehen jetzt in der Palette, sodass „check“ die Seite findet.

## 26.10.17

### Fixed

- **iOS-App: Listen von AD-Benutzern, AD-Gruppen und weiteren Typen.** Die Liste brach mit einem Serverfehler ab, weil zehn Typen ihren Kunden nicht kannten (AD-Benutzer, AD-Gruppen, AD-Domänen, Logins allgemein und Webseiten, SSH-Schlüssel, DynDNS, Kontakte, Securepoint UMA, Postfächer). In der Detailansicht fehlte bei ihnen der Kunde.
- **Globale Suche findet AD-Benutzer und AD-Gruppen.** Beide fehlten in der Suche, im Browser wie in der iOS-App. AD-Benutzer werden über Benutzername, Vor- und Nachname und E-Mail gefunden (Suche am Wortanfang, wie bei Computern und VMs), AD-Gruppen über ihren Namen.
- **Treffer aus der Suche leuchten auch in Tabellen auf.** Wer einen AD-Benutzer, ein Login, einen Kontakt oder einen anderen Eintrag einer Tabellenliste in der Suche anklickte, landete auf der Liste, aber die Zeile wurde weder angesprungen noch markiert. Bei Kartenlisten (Server, Computer …) ging es schon.
- **Zertifikatsprüfung meldet Verbindungsfehler verständlich.** Statt „php_network_getaddresses: getaddrinfo … failed: nodename nor servname provided“ steht jetzt z. B. „mail.mustermann.de ist im öffentlichen DNS nicht bekannt. Läuft der Dienst nur intern, unter „Prüfen an Host“ einen von außen erreichbaren Namen eintragen.“ Ebenso für abgelehnte Verbindungen, Zeitüberschreitung, nicht erreichbare Hosts und Ports ohne TLS. Bestehende Meldungen ändern sich beim nächsten Prüflauf oder mit „Jetzt prüfen“.

## 26.10.16

### Added

- **Checklisten für On- und Offboarding.** Unter Kunde → Checklisten meldet der Kunde (oder die IT) einen neuen Mitarbeiter per Formular: Name, Arbeitsbeginn, Netzlaufwerke (lesen/schreiben) und Programme. Benutzername und E-Mail sind optional; leer gilt der Vorschlag `vorname.nachname`, und die IT kann beides auf der Checkliste noch ändern. Daneben steht live, welche Punkte daraus entstehen, samt AD-Gruppe je Laufwerk. Sensible Laufwerke brauchen eine Freigabe, bevor die IT sie abhaken kann. Offboarding startet die IT für einen AD-Benutzer, Gruppen und Postfach kommen aus der Doku. Je Kunde lassen sich die Auswahl im Formular pflegen, Standard-Schritte abschalten und eigene ergänzen. Neue Rechte: „Checklisten bearbeiten“, „Neue Mitarbeiter melden“, „Berechtigungen freigeben“.
- **Netzlaufwerke als eigener Doku-Typ.** Unter Server → Netzlaufwerke steht eine Tabelle, nach Laufwerksbuchstabe sortiert: Buchstabe, Name, Pfad, Server/VM/NAS, die AD-Gruppen für Lesen und Schreiben und ob das Laufwerk sensibel ist. Wer Server oder NAS wählt, bekommt den Pfad mit `\\servername\` vorgefüllt; beim Wechsel des Geräts wird nur der Servername getauscht. Welche davon das Onboarding-Formular anbietet, wird in den Checklisten-Einstellungen eingeschaltet; die Checkliste nennt dann die passende Gruppe. Das Recht bekommt, wer NAS sehen bzw. bearbeiten darf.
- **PowerShell-Skript fürs AD.** Auf einer Checkliste lädt die IT ein Skript (`.cmd`, zum Doppelklicken auf dem DC) herunter, das den AD-Benutzer im Standard-Container anlegt, die E-Mail-Adresse auch unter proxyAddresses einträgt (bzw. beim Offboarding deaktiviert und das Kennwort zurücksetzt) und die Gruppen der gewählten Laufwerke und Programme setzt. Das Start-Kennwort legt man je Kunde in den Checklisten-Einstellungen fest: nach Regel (Länge, Anzahl Großbuchstaben, Ziffern und Sonderzeichen, erlaubte Sonderzeichen, ohne Verwechsler wie l/1 oder O/0) oder als festes einfaches Kennwort, das bei der ersten Anmeldung geändert werden muss. Ob die Änderung sonst Pflicht ist, gibt der Kunde vor und lässt sich je Checkliste umschalten. Danach meldet es zurück: Die erledigten Punkte werden abgehakt, der AD-Benutzer samt Gruppen und verschlüsseltem Kennwort dokumentiert. Jeder Download hat einen eigenen Schlüssel, der nur für diese Checkliste und 48 Stunden gilt; Punkte, die auf eine Freigabe warten, lässt das Skript aus.

### Fixed

- **AD-Skript startete nicht: „… is not digitally signed“.** Windows markiert heruntergeladene Dateien als „aus dem Internet“, und die Standard-Ausführungsrichtlinie lässt eine solche `.ps1` nicht laufen. Der Download ist jetzt eine `.cmd` zum Doppelklicken, die den PowerShell-Teil mitbringt und selbst ausführt; die Richtlinie greift dafür nicht.
- **AD-Skript per Rechtsklick „Mit PowerShell ausführen“ lief nicht.** Windows startet es dann ohne Adminrechte und schließt das Fenster sofort. Das Skript startet sich jetzt selbst mit Adminrechten neu, zeigt Schritt für Schritt, was es tut, endet mit einer Zusammenfassung und bleibt offen, bis man Enter drückt – auch bei einem Fehler.
- **Abgeschaltete Schalter erschienen beim Bearbeiten angehakt**, etwa „Automatisch prüfen“ bei Domains und Zertifikaten. Der gespeicherte Wert kam als „0“ ins Formular, und der Browser hielt das für angehakt.

## 26.10.15

### Added

- **Netzplan je Standort.** Unter Netzwerk → Netzplan steht für jeden Standort der Weg vom Internetanschluss über Firewall oder Router zu den VLANs und den Geräten darin. Der Plan entsteht ganz aus dem, was schon dokumentiert ist, ohne neue Eingaben: Ein VLAN hängt unter dem Gerät, das seine Gateway-Adresse trägt, ein Gerät im VLAN, in dem seine IP liegt (oder dem es per DHCP zugeordnet ist). Ein Internetanschluss hängt über der Firewall bzw. dem Router mit seiner WAN-IP, sonst über dem einzigen am Standort. Jede Karte springt auf das Gerät. Je Gerätetyp stehen höchstens fünf Namen in der VLAN-Karte, der Rest als „+ n weitere“ mit Link ins IPAM. Was sich nicht zuordnen lässt, bleibt sichtbar: VLANs, deren Gateway kein Gerät trägt, unter einem gestrichelten Kasten „Gateway nicht dokumentiert“, dazu Internetanschlüsse ohne Zuordnung, Geräte mit einer Adresse außerhalb jedes VLANs und Firewalls oder Router ohne VLAN. So zeigt der Plan auch die Lücken in der Doku. Er folgt dem Standortfilter der Seitenleiste und braucht dasselbe Recht wie VLAN und IPAM. Physische Verbindungen (Uplinks, Switch-Ports) kommen in einer späteren Stufe.
- **Stille Agenten in der Morgen-Mail.** Meldet sich ein Agent länger nicht als unter Einstellungen → Agenten eingestellt, steht er in der täglichen Mail: beim Kunden, mit Hostname, letztem Kontakt und „meldet nicht seit …“, dazu ein eigenes Kennzeichen oben und im Betreff („6 Agenten melden nicht“). Bisher fiel ein stiller Agent nur auf, wenn jemand das Dashboard oder die Agenten-Statistik öffnete. Jeder Agent kommt einmal, wenn er verstummt, und erst wieder, wenn er sich zwischendurch gemeldet hat. Unter Einstellungen → Benachrichtigungen lässt sich die neue Art „Agenten, die nicht mehr melden“ abwählen. Die Mail bekommt nur, wer Agenten verwalten darf, ein Kundenkonto nur die eigenen.

### Changed

- **Admins landen nach der Anmeldung im Admin-Dashboard** statt auf der Kundensuche. Für einen schon angemeldeten Admin, der `/login` aufrief, galt das bereits, direkt nach der Anmeldung (mit oder ohne zweite Stufe) aber nicht. Wer über einen Link auf eine bestimmte Seite kam, landet weiterhin dort. Techniker mit einzelnen Admin-Rechten starten wie bisher bei der Kundensuche.
- **Demo mit zusammenhängendem Netz.** In der Zentrale Hamburg ist die Securepoint „FW-HH“ jetzt Internet-Gateway mit der WAN-IP des Telekom-Anschlusses und Gateway von VoIP, WLAN-Gast, Drucker, Kameras und Backup. Clients und Server & Management bleiben am RTR-Core. Telefone und TK-Anlage stehen im VoIP-VLAN, Drucker im Drucker-VLAN, Kameras und Recorder im Kamera-VLAN, die PCs per DHCP im Clients-VLAN. Die Filiale München hat mit „RTR-MUC“ einen eigenen Router für den Vodafone-Anschluss und ihre drei VLANs. Die beiden zufälligen Router ohne Aufgabe fallen weg. Bei den übrigen Demokunden trägt die Firewall das Gateway ihres VLANs.

## 26.10.13

### Fixed

- **Nächtliches Backup scheiterte seit dem 9.10. mit „ZipArchive::close(): Permission denied“.** Ist ein Archivpasswort gesetzt, kommt die `.env` (APP_KEY) mit ins Archiv. Sie gehörte `root:root` mit den Rechten 640, und der Scheduler läuft als `www-data`, konnte sie also nicht lesen. `deploy.sh` gibt die `.env` jetzt der Gruppe des Webservers (`root:www-data`, 640).

### Changed

- **Kundenkonten bekommen Home-Symbol, globale Suche und Rustdesk-Suche.** Wer als Kunde angemeldet ist, sah in der Kopfleiste keine Symbole, auch nicht den Weg zurück aufs Dashboard. Jetzt stehen dort das Home-Symbol und die globale Suche, mit dem Recht „Fernwartungs-Suche benutzen“ auch die Rustdesk-Suche. Das gilt ebenso in der Seitenleiste am Handy und in der Befehlspalette. Beide Suchen finden nur Geräte des eigenen Kunden. Die Kundensuche bleibt Technikern vorbehalten. Die Standardrolle „general_full“ (Kunde Lesen/Schreiben) bekommt das Recht bei neuen Installationen und auf der Demo gleich mit.
- **Ablauf-Kacheln auf dem Dashboard nur, wenn etwas fällig ist.** Ablaufende Lizenzen, Zertifikate, Garantien und Support-Ende erscheinen nur noch, wenn mindestens ein Eintrag zutrifft. Leere Kacheln wie „Keine ablaufenden Lizenzen 🎉“ fallen weg und lassen Platz für das, was Aufmerksamkeit braucht.
- **Vite 6.4.4, PostCSS 8.5.29 und Puppeteer 25.13.0.**

## 26.10.12

### Added

- **Proxmox-Cluster legt der Agent selbst an.** Steht ein Knoten im Cluster, legt der erste Knoten den Cluster mit dem Namen aus `corosync.conf` an, jeder weitere findet ihn wieder. Knoten und Gäste werden ihm zugeordnet, solange sie noch keinem Cluster angehören. Ein von Hand angelegter Cluster gleichen Namens wird übernommen statt verdoppelt. Die Technik (Ceph, Replikation, gemeinsamer oder nur lokaler Speicher) ergibt sich beim Anlegen aus den Storages und bleibt danach, wie man sie wählt.
- **Was der Agent über Server und VMs meldet, steht jetzt auf der Karte.** Am Host Proxmox-Version, Kernel, CPU, Arbeitsspeicher und die Storages mit Belegung, am Gast VMID, Status, Kerne und Arbeitsspeicher. Ob ein Gast eine VM oder ein Container ist, steht als Kennzeichen „VM“ bzw. „LXC“ in der Titelleiste neben dem Namen, dahinter mit Punkt, ob er läuft oder gestoppt ist. Das Script hat das schon länger geschickt, gespeichert wurde es bisher nicht. Der Hinweis „Vom Agent gemeldet am …“ zeigt wie bei den Firewalls, was von selbst kam und was von Hand gepflegt ist. CPU und Arbeitsspeicher kommen so auch von den Windows-Server- und Hyper-V-Agents auf die Karte. Diese Werte ändern sich mit jedem Lauf und landen deshalb nicht im Änderungsprotokoll.

### Changed

- **Belegung auf der Server- und VM-Karte.** Die Server-Karte zeigt den eingebauten Arbeitsspeicher und darunter, wie viel davon die Gäste belegen: ein dünner Balken, kräftig für die laufenden, blass für die übrigen zugewiesenen („12 GB laufend · 24,5 GB zugewiesen“). Dazu die Zahl der Gäste (VM und LXC) und je Storage belegt/gesamt mit Balken, gelb ab 80 %, rot ab 90 %. Die VM-Karte zeigt die Auslastung eines laufenden Gastes zum Zeitpunkt der Meldung, gemessen an seinen eigenen Grenzen: CPU-Last in Prozent seiner Kerne und belegter Arbeitsspeicher („6 GB von 8 GB“), jeweils mit Balken, gelb ab 80 %, rot ab 90 %. Bei VMs bleibt der Arbeitsspeicher-Balken neutral: Ohne Balloon-Treiber im Gast meldet Proxmox den ganzen Speicher, den die VM dem Host abnimmt, und fast jede VM stünde auf rot. Bei Containern kommt der belegte Speicherplatz des Root-Dateisystems dazu. In eine VM sieht Proxmox nicht hinein, dort fehlt er. Ein Container ohne Kernlimit zeigt „alle Kerne“, ein gestoppter Gast nur, was eingestellt ist. Das Proxmox-Script holt die Last mit einem Aufruf je Typ (`pvesh get /nodes/<host>/qemu` bzw. `/lxc`). Die Demo zeigt das am Cluster PVE-01 bis PVE-03 mit zehn Gästen.
- **Installierte Agenten stehen am Ende der Agent-Seite**, unter „Aktive Token“. Oben steht jetzt, was es gibt und wie man einen Token erzeugt.
- **Livewire 4.4.7** sowie kleinere Updates von flysystem-ftp, laravel-debugbar und Sail.

- **Windows-Agent baut der Deploy mit.** Hat sich der Quellcode des Windows-Dienstes seit der eingecheckten exe geändert, baut `deploy.sh` sie neu, sofern auf dem Server Go installiert ist. Sonst bleibt die eingecheckte exe. Die Version stammt jetzt aus dem letzten Commit statt aus der Uhrzeit des Baus. Derselbe Stand ergibt also überall dieselbe Version, und installierte Dienste aktualisieren sich nur bei echten Änderungen.

### Fixed

- **CPU-Last der Gäste stand überall auf 0 %.** `pvesh` berechnet die Last aus dem Abstand zur vorigen Messung, hat beim einzelnen Aufruf keine und meldet für jeden Gast 0. Das Script nimmt jetzt den Mittelwert der letzten Stunde aus Proxmox' eigener Statistik (`rrddata`), passend zur stündlichen Meldung. Daher kommt auch der belegte Arbeitsspeicher: bei VMs mit Balloon-Treiber der im Gast belegte statt dem, was die VM dem Host abnimmt (am echten PC01 3,4 statt 7,4 von 8 GB). Kostet etwa eine halbe Sekunde je laufendem Gast.
- **Arbeitsspeicher fehlte bei Hosts mit deutscher Systemsprache.** `free` schreibt dann „Speicher:“ statt „Mem:“, und der Wert ging ohne Meldung verloren (am echten srv-pve01 aufgefallen). Proxmox- und Linux-Script laufen jetzt mit englischer Ausgabe. Den Arbeitsspeicher zählen sie aus den eingebauten Modulen, statt ihn aus `free -g` zu lesen, wo ein 32-GB-Host als 31 GB erschien.
- **Nicht erreichbare Storages** (deaktiviert, NAS aus) stehen als „nicht verfügbar“ auf der Server-Karte statt als „0 / 0 GB“.
- **Container mit weniger als 1 GB Arbeitsspeicher** meldete das Proxmox-Script mit 0 GB. Jetzt mit einer Nachkommastelle („0.5“).
- **Aktive Token rutschten aus der Karte.** Auf der Agent-Seite stand nur der erste Token in der Liste „Aktive Token“. Jeder weitere landete eine Ebene weiter außen, ab dem dritten außerhalb des Seitenrahmens. Ursache war ein `</div>` zu viel in jeder Zeile.
- **Backup-Mail mit falschem Absender.** Die Mail zum Backup nahm den Absender aus der `.env` (`hello@example.com`) statt aus Einstellungen → Mail, und der Mailserver lehnte sie ab. Jetzt geht sie mit demselben Absender raus wie jede andere Mail.

## 26.10.10

### Added

- **Domains und Zertifikate prüft DokuVault selbst.** Jede Nacht um 05:00 (vor der Ablauf-Mail) holt DokuVault zu jeder Domain Ablaufdatum und Registrar per RDAP sowie Nameserver, MX, SPF und DMARC aus dem DNS, und zu jedem Zertifikat das, was der Host tatsächlich ausliefert: Aussteller, Ausstellungs- und Ablaufdatum. Kein Agent beim Kunden nötig. Die Karte zeigt, wann zuletzt geprüft wurde, warnt bei fehlendem SPF oder DMARC und hat „Jetzt prüfen“. Überschrieben wird nur, was die Prüfung wirklich findet – ein Zeitüberschreiten leert nichts, und ein von Hand eingetragener Registrar bleibt. .de-Domains liefern über DENIC kein Ablaufdatum; dort bleibt das gepflegte. Wildcard-Zertifikate brauchen im Formular einen Host zum Prüfen. Einzelne Einträge lassen sich im Formular ausnehmen, die ganze Prüfung unter Einstellungen → Agenten abschalten (für Server ohne Internetzugang).
- **DKIM und Reverse DNS der Mailserver.** Die Domainprüfung sucht DKIM-Schlüssel unter den üblichen Selektoren (Microsoft 365, Google, Mailchimp, Hosting-Panels) und unter eigenen, die man im Formular einträgt – auflisten lässt DNS sie nicht. Je gefundenem Selektor steht auf der Karte, was eingerichtet ist („eingerichtet · RSA 4096 Bit“); ein RSA-Schlüssel unter 2048 Bit und ein zurückgezogener (leerer) Schlüssel werden gemeldet. Zu jedem Mailserver aus dem MX steht der PTR seiner Adressen auf der Karte, grün nur, wenn der Name auch wieder auf dieselbe Adresse zeigt, wie es empfangende Server prüfen. Fehlt DKIM oder passt ein PTR nicht, warnt die Karte.
- **Registrar laut Registry getrennt vom eingetragenen.** Die Registry nennt den akkreditierten Großhändler (z. B. Key-Systems), nicht den Anbieter, über den der Kunde die Domain hat (z. B. EWE). Das Feld „Registrar“ wird deshalb nie automatisch beschrieben; was die Registry sagt, steht als „Laut Registry“ daneben, wenn es abweicht.
- **Agent „Firewall OPNsense“.** Eigenes Script nur für OPNsense (`opnsense-doku.sh` / `.ps1`). Liest über die REST-API Version, Schnittstellen, VPNs (IPsec, OpenVPN, WireGuard), Portweiterleitungen und Gateways – rein lesend, als PowerShell- und Bash-Script auf der Agent-Seite. Jede interne Schnittstelle wird ein Netz unter Netzwerk → VLAN – mit VLAN-ID, Firewall als Gateway, DHCP-Bereich aus Dnsmasq oder Kea und den DNS-Servern, die DHCP dort verteilt (ohne eigene Angabe die Firewall); ein von Hand angelegtes Netz wird über Netzadresse und Maske gefunden und nur ergänzt, WAN übersprungen, nichts gelöscht. Die Adressen der Firewall kommen ins IPAM, VPNs, Portweiterleitungen und Gateways auf ihre Karte. Getestet gegen eine echte OPNsense 26.7; auf der Agent-Seite steht, welche Rechte der API-Benutzer braucht – reine Leserechte kennt die OPNsense nicht. Eine von Hand angelegte Firewall wird über die Seriennummer übernommen; Name, Zugangsdaten, Notizen und Einbauort bleiben. Der Endpunkt ist herstellerneutral – Securepoint bekommt ein eigenes Script, das dorthin meldet.
- **Agent „Firewall Securepoint“.** Die UTM hat keine REST-API: Das Script (`securepoint-doku.sh` / `.ps1`) meldet sich per SSH an und liest alles mit `spcli --json` – in einer einzigen Verbindung, also mit einer Kennwortabfrage. Gemeldet werden Version, Seriennummer, Gerätetyp, die Lizenzlaufzeit als „Subscription bis“ (für die Ablauf-Mail), Schnittstellen benannt nach ihrer Zone, VLANs mit DHCP-Bereich und DNS (Dnsmasq ab UTM 14, ISC dhcpd davor), VPNs (IPsec, SSL-VPN/OpenVPN, WireGuard) und Portweiterleitungen (Regeln mit DESTNAT, Ziel-Host und -Dienst zu Adresse und Port aufgelöst). Pre-Shared Keys liefert spcli mit aus – das Script schickt sie nicht weiter. Gleicher Endpunkt wie OPNsense; eine von Hand angelegte UTM wird über die Seriennummer übernommen. Getestet gegen eine echte UTM 14.1.
- **VPN-Tunnel werden keine VLANs.** Tunnel-Schnittstellen (tun, WireGuard, PPP) zählen bei beiden Firewall-Scripts nicht als Netz – die VPNs stehen eigens auf der Karte.
- **Firewall-Subscriptions in der Ablauf-Mail.** Als eigene Art unter Einstellungen → Benachrichtigungen.

## 26.10.09

### Added

- **Benachrichtigungen: ablaufende Einträge per Mail.** Eine Mail am Morgen, wenn Zertifikate, Domains, Software-Lizenzen oder Garantien in die Vorwarnzeit fallen oder abgelaufen sind – eine Liste je Empfänger, nach Kunden gruppiert, mit Link auf den Eintrag. Jeder Eintrag kommt höchstens zweimal: beim Eintritt in die Vorwarnzeit und beim Ablauf; ein verlängertes Zertifikat mit neuem Datum zählt neu. Einstellungen → Benachrichtigungen legt fest, was die Mail meldet, und wer sie bekommt – auch Benutzer, die nur einen Kunden sehen; sie bekommen nur dessen Einträge, und nur die Arten, die ihre Rolle sehen darf. Jeder Benutzer kann die Mail außerdem im Profil unter „Benachrichtigungen“ an- und abschalten. Die Vorwarnzeiten sind die unter Fristen. Ging der Versand schief, versucht es der nächste Lauf erneut.

### Changed

- **Alle Mails im selben Rahmen.** Einladung, Kennwort vergessen, Testmail und die neue Ablauf-Mail stehen auf einer weißen Karte mit dunkelblauem Kopfband, blauem Knopf und grauem Fuß. Der Rahmen liegt in der gemeinsamen Mail-Vorlage – jede künftige Mail sieht ohne eigenes Zutun genauso aus.

### Fixed

- **„Kennwort vergessen“ kam auf Englisch.** Betreff und Text der Mail stammen von Laravel und hatten keine deutsche Übersetzung; jetzt „Kennwort zurücksetzen“ mit deutschem Text. Die Textfassung aller Mails endete außerdem mit „All rights reserved“ und dem Namen aus der Konfiguration statt dem eingestellten.

## 26.10.08

### Changed

Aus einem Lasttest auf dem Demo-Server (gleiche Ausstattung wie Produktion: 2 Kerne, 1 GB RAM). Der Server selbst schafft rund 265 Agent-Anfragen pro Sekunde ohne Fehler, auch bei 128 gleichzeitigen Verbindungen – die Grenzen lagen im Code:

- **Agenten werden je Token gebremst, nicht je IP-Adresse.** Die Agent-API teilte sich das API-Limit von 60 Anfragen pro Minute und IP. Alle Rechner eines Standorts melden hinter derselben NAT-Adresse – bei etwa 260 Agenten war Schluss, der Rest bekam 429. Jetzt 1200 pro Minute und Token (reicht für rund 5000 Agenten) und zusätzlich 6000 pro Minute und IP als Deckel für jemanden, der Token durchprobiert. Die übrige API behält ihr Limit.
- **Installierte Agenten seitenweise und durchsuchbar.** Jede Zeile bringt Formular, Intervall-Auswahl und Löschdialog mit, rund 17 KB HTML – bei 2000 Agenten war die Seite 35 MB groß und brauchte 2,4 s. Jetzt so viele je Seite wie in den übrigen Listen, mit Suche nach Rechner oder Domäne ab der zweiten Seite und der Gesamtzahl im Titel. Speichern, „Jetzt melden“ und Entfernen kehren auf dieselbe Seite zurück.
- **Protokoll mit eigener Kundenspalte und Index auf dem Datum.** Bei 2000 Kunden und 96.000 Protokolleinträgen brauchte das Admin-Dashboard 1,3 s, Statistik → Nutzung 2,6 s und das Kunden-Dashboard 290 ms – alle drei lasen das Protokoll Zeile für Zeile oder fragten je Objektart, wem ein Eintrag gehört. Jetzt zählt die Datenbank, und jeder Eintrag trägt seinen Kunden (beim Schreiben gesetzt, für vorhandene Einträge von der Migration nachgetragen). Auch der Kundenfilter im Protokoll nutzt die Spalte.

### Fixed

Gefunden in einem kompletten Durchlauf im Browser: neuer Kunde, alle 18 Schritte des Assistenten und jede Objektart einmal von Hand angelegt, bearbeitet, gelöscht und wiederhergestellt.

- **Assistent: Ein zweiter Standort übernahm still den ganzen Durchlauf.** Wer im ersten Schritt zwei Standorte anlegte, bekam alle folgenden Geräte beim zuletzt angelegten – ohne dass der Schritt es zeigte. Jetzt listet er alle Standorte des Kunden, markiert den gewählten und lässt mit „Verwenden“ wechseln; in den späteren Schritten steht der Standort deutlich oben, mit „ändern“.
- **Auswahlfeld klappte beim Öffnen jedes Bearbeiten-Dialogs auf.** Der Fokus fiel auf das versteckte `<select>`, das die Liste beim Fokus öffnet, und sie verdeckte die Felder darunter. Dialoge, Netz-Schnellanlage und Assistent fokussieren jetzt den sichtbaren Knopf.
- **Escape in der Mehrfachauswahl schloss den ganzen Dialog.** Nach einem Klick in die Liste (etwa Mitglieder einer AD-Gruppe) lag der Fokus nicht mehr in der Auswahl; Escape erreichte den Dialog und das Eingetippte war weg.
- **Falsche Feldnamen:** „Model“ → „Modell“, „Manufacturer“ → „Hersteller“, „Seriennmmer“ → „Seriennummer“ (Telefon, DECT), „Key“ → „Lizenzschlüssel“ (Lizenzen, auch Liste und PDF).
- **„Das Feld URL muss eine gültige URL sein“** nannte bei jedem URL-Feld „URL“ statt des Feldnamens (z. B. „Admin URL“).
- **Assistent:** „18 Bereiches erfasst“ heißt „18 Bereiche erfasst“; Ansprechpartner stehen mit Vor- und Nachnamen da statt nur mit dem Nachnamen.
- **„Hinzufügen“ kurz nach dem Tippen legte beim zweiten Klick doppelt an.** Die Formularfelder meldeten sich 0,4 s nach der letzten Taste beim Server. Kam der Klick vorher, ging diese Meldung erst nach dem Speichern raus und schrieb den alten Text ins geleerte Feld zurück – ein zweiter Klick legte denselben Eintrag noch einmal an. Livewire bricht den Zeitgeber nicht ab. Jetzt melden sich die Felder beim Verlassen (Assistent, Bearbeiten-Dialoge, Netz-Schnellanlage, Zugangsdaten, IP-Adressen und -Bereiche, Scan-Ziele, Patchfeld); Auswahlfelder sofort. Subnetzmaske und CIDR sowie der Modellbild-Hinweis ergänzen sich beim Verlassen des Felds statt während des Tippens.
- **Ablaufdatum von Agent- und API-Tokens einen Tag zu spät.** Das gewählte Datum wurde als 23:59:59 UTC gespeichert; in Europe/Berlin ist das 01:59 am Folgetag, die Liste zeigte deshalb das Datum danach, und der Token lief zwei Stunden länger. Jetzt gilt Mitternacht in der eingestellten Zeitzone (`Zeit::tagesende`). Schon angelegte Tokens behalten ihre Frist.

## 26.10.07

### Added

- **Einstellungen → Agenten.** Vorgaben für die Agenten aller Kunden, vorher fest im Code: Standardintervall (für alle Agenten ohne eigenes, auch schon installierte), ab wie vielen Stunden ohne Meldung ein Agent als „meldet nicht“ gilt (bisher fest 3), Gültigkeit neuer und erneuerter Tokens (bisher 365 Tage) und eine Höchstlaufzeit – ein späteres Ablaufdatum lässt sich nicht mehr wählen.
- **Aufbewahrung der Statistik einstellbar** (Einstellungen → Fristen): API-Auslastung (bisher fest 90 Tage) und die Verläufe von System und Datenwachstum (bisher fest 2 Jahre).
- **Bremse für Kennwortabrufe einstellbar** (Einstellungen → Sicherheit): wie viele Kennwörter ein Benutzer je Minute ansehen oder kopieren darf, bisher fest 30 in der Konfiguration.
- **Befehlspalette:** Agenten-Vorgaben, Backup und die fünf Statistik-Seiten sind jetzt auch über die Suche erreichbar.

### Changed

- **Agent-Seite: Einleitung beschreibt die installierten Agenten** statt nur „Script herunterladen“; die Bildunterschrift im README („ein Token, acht Scripts“) ebenso.
- **README und Screenshots überarbeitet.** Neue Abschnitte zu den installierten Agenten (Windows-Dienst, Proxmox, Linux – Rollen, Intervall, „Jetzt melden“, Ergebnisse, Selbst-Update, Signatur), Backup-Überwachung, Statistik, eigener Sicherung und den neuen Sicherheitsmerkmalen; sieben neue Bilder (installierte Agenten, Backups, API-Auslastung, Agenten, Datenwachstum, Backup-Einstellungen, AD-Gruppen), alle übrigen neu aufgenommen.
- **Demo zeigt die neuen Funktionen.** Installierte Agenten (einer still, ein fehlgeschlagener Veeam-Job, eine alte Version), zwei Wochen Backup-Läufe samt Proxmox-vzdump-Job, eine Woche API-Statistik, 90 Tage Verlauf für Statistik, AD-Gruppen mit echten Namen und Mitgliedern statt Faker-Text, Zeitzone Europe/Berlin (`DemoAgentSeeder`, `DemoStatistikSeeder`).
- **Installierte Agenten: Rollen und Knöpfe in zwei Zeilen.** Bei sechs Windows-Rollen brach „Speichern“ allein um und „Jetzt melden“/„Entfernen“ landeten darunter; jetzt stehen die Rollen oben und Intervall, „Speichern“, „Jetzt melden“ und „Entfernen“ immer in einer Reihe.

### Fixed

- **Listen zeigten ein verdecktes Kennwort, wo keins gespeichert ist.** AD-Benutzer ohne Kennwort – von Hand angelegt oder vom Agenten gemeldet – hatten in der Übersicht dasselbe Feld mit Auge wie einer mit Kennwort; „Anzeigen“ brachte nichts. Jetzt steht dort „—“. Gilt für alle Listen mit Kennwortspalte (AD-Benutzer, WLAN, Webseiten-Logins, Zugangsdaten, DynDNS).
- **Englische Oberfläche der neuen Funktionen.** Rund 370 Texte – Statistik, Agenten, Backup-Seite, Sicherungszustand, Einstellungen, Agent-Beschreibungen, Intervalle – standen auch auf Englisch deutsch da; das Admin-Dashboard hatte „abgelaufen“, „in 7 T.“ und die Kachelnamen fest auf Deutsch. „Token“ hieß auf Englisch „tokens“.
- **Screenshot-Werkzeug löste „Jetzt melden“ aus.** Es suchte das Widerrufen-Formular des Test-Tokens über `form[action*="/agent/"]` und traf seit den installierten Agenten deren „Jetzt melden“ – der Lauf wurde angefordert, der Token blieb liegen. Jetzt über die Token-ID; außerdem räumt es alle eigenen Protokolleinträge weg, nicht nur die Anmeldungen.

- **Backup-Uhrzeit gilt in der eingestellten Zeitzone.** „01:30“ lief bisher um 01:30 UTC, also um 03:30 deutscher Zeit. Jetzt zählt die Zeitzone aus Einstellungen → Allgemein; das Formular zeigt sie neben der Uhrzeit. Gespeichert und geloggt wird weiter in UTC.

- **Zustand der eigenen Sicherung auf einen Blick.** Eine Zeile im Admin-Dashboard, unter Statistik → System und auf der Backup-Seite: grün, wenn die Sicherung läuft, lokal und extern ankommt und ein Archivpasswort hat; gelb, wenn sie ausgeschaltet ist, kein Archivpasswort hat (dann fehlt der `APP_KEY`) oder nur auf diesem Server liegt; rot, wenn der letzte Lauf oder die Kopie zum externen Ziel fehlschlug oder die letzte Sicherung älter als 26 Stunden ist – mit der Fehlermeldung. Jeder Lauf wird dafür je Ziel festgehalten; braucht keinen Mailserver.
- **Windows-Agent signierbar.** `scripts/build-windows-agent.sh` signiert die exe mit Authenticode, wenn ein Code-Signing-Zertifikat hinterlegt ist (`SIGN_PFX`, `SIGN_PASSWORD_FILE` in `scripts/signing.env`, nicht in git), samt Zeitstempel. Adresse und Token, die DokuVault beim Download anhängt, landen bei einer signierten exe in der Signaturtabelle (`ExeTag`) – einfach angehängt wäre die Signatur ungültig. Die Agent-Seite zeigt, ob die exe signiert ist; unsigniert mit dem Hinweis, wie man SmartScreen bestätigt.

- **Nächtliche Sicherung brach beim Verschlüsseln ab.** Ein leeres `BACKUP_ARCHIVE_PASSWORD=` in der `.env` hielt das Paket für ein Passwort; es versuchte jede Nacht, mit leerem Passwort zu verschlüsseln, scheiterte („ZipArchive::close(): Invalid argument“) und legte die ZIP unverschlüsselt ab. Leer heißt jetzt: kein Passwort.

### Security

- **Passwörter auf Karten erst auf Klick und protokolliert.** Mailbox, Software-Lizenz, Backup, PPPoE-Einwahl und Fernwartung (Server, VM) lieferten das Passwort als Klartext im HTML aus – sichtbar im Quelltext, ohne Klick und ohne Eintrag. Jetzt wie die übrigen Geheimnisse: Abruf über den Server, mit Recht, Bremse und Eintrag „Kennwort angesehen“.
- **Fernwartungs-Knopf ohne Passwort im Link.** Der RustDesk-Link trägt das Passwort („?password=…“) und stand in jeder Geräteliste und in der Fernwartungs-Suche im HTML. Der Knopf zeigt jetzt auf DokuVault, das prüft Recht und Kunde, protokolliert „Fernwartung verbunden“ und leitet dann weiter.
- **PDF-Download wird protokolliert** („PDF mit Zugangsdaten“) – die Datei enthält alle Passwörter des Kunden. Beide neuen Ereignisse lassen sich im Protokoll filtern.

## 26.10.06

### Added

- **Admin → Einstellungen → Backup: die Sicherung von DokuVault selbst.** Bisher nur über `config/backup.php` und `.env` einstellbar, jetzt in der Oberfläche (Recht „Einstellungen“):
  - **Zeitplan:** an/aus und Uhrzeit (Standard 01:30); das Aufräumen läuft eine halbe Stunde vorher.
  - **Externes Ziel:** SFTP (Passwort oder privater SSH-Schlüssel) oder FTP/FTPS, wahlweise zusätzlich lokal behalten. „Verbindung testen“ schreibt, liest und löscht eine kleine Datei; der Zielordner wird beim Speichern angelegt, falls er fehlt. Passwörter und Schlüssel werden verschlüsselt gespeichert und nie an den Browser geschickt.
  - **Aufbewahrung:** alle für X Tage, danach eine je Tag, Woche und Monat, Obergrenze in MB.
  - **Archivpasswort** (verschlüsselte ZIP) und **Benachrichtigungsadresse** – ohne Adresse gehen keine Mails mehr an „admin@example.com“.
  - **Mit Archivpasswort kommt die `.env` mit in die Sicherung.** Sie enthält den `APP_KEY`, mit dem alle gespeicherten Passwörter (Server, WLAN, Firewall, …) verschlüsselt sind – ohne ihn wäre nach einer Wiederherstellung keins mehr lesbar. Ohne Archivpasswort bleibt sie draußen, und die Seite warnt, den Schlüssel getrennt aufzubewahren.
  - **Das Archivpasswort verschlüsselt jetzt wirklich.** Das Paket meldet seine Verschlüsselung nur an, wenn das Passwort schon beim Start in `.env` steht – aus den Einstellungen kam es zu spät, und die ZIP blieb unverschlüsselt. Geprüft: alle Einträge AES-256.
  - **Sicherung ohne `.git`.** Der Code kommt beim Wiederherstellen aus dem Repository; die Versionsgeschichte machte 87 von 104 MB jeder nächtlichen Sicherung aus.
  - **Anleitung „Wiederherstellen“** auf der Seite: entpacken, `.env` und Dateien zurücklegen, Dump einspielen, `deploy.sh`, Probe mit einem gespeicherten Passwort.
  - **Vorhandene Sicherungen** lokal und (auf Knopfdruck) extern, mit „Jetzt sichern“ und „Herunterladen“ je Sicherung (gestreamt, auch vom externen Ziel; nur Dateien, die als Sicherung gelistet sind).
- **Statistik: System, Datenwachstum, Agenten, Nutzung.** Vier neue Seiten unter Admin → Statistik (Recht „Statistik sehen“):
  - **System:** Größe von Datenbank, Dateien und eigenen Backups, Plattenplatz, Arbeitsspeicher, Last, Warteschlange und fehlgeschlagene Aufträge – mit Warnfarbe, wenn es eng wird – samt Verlauf der letzten 90 Tage und den größten Tabellen.
  - **Datenwachstum:** Anzahl je Bereich (Server, VMs, AD-Benutzer, …) jetzt und die Veränderung im Zeitraum; Verlauf je Bereich und Aufteilung nach Kunde.
  - **Agenten:** alle installierten Agenten aller Kunden – wer meldet, wer still ist, wessen Lauf fehlschlug und wer noch eine alte Version hat; Probleme oben.
  - **Nutzung:** Anmeldungen (auch gescheiterte) und Änderungen pro Tag, je Benutzer und je Bereich, aus dem Protokoll.
  - Die Verläufe kommen aus einem nächtlichen Schnappschuss (`statistik:schnappschuss`, 02:30), aufbewahrt zwei Jahre.
- **Admin → Statistik → API-Auslastung.** Zeigt, wann wie viele Anfragen von Agenten und API-Token kommen und wie schnell DokuVault antwortet – um einzuschätzen, ob und wann der Server mehr Leistung braucht. Kennzahlen (Anfragen, Spitze je Stunde, Antwortzeit Ø/max., Fehler), Verlauf je Stunde oder Tag (24 Stunden, 7 oder 30 Tage), Tagesprofil nach Uhrzeit und eine Tabelle je Endpunkt.
  - Gezählt wird je Stunde und Endpunkt, nach dem Senden der Antwort – die Anfragen werden dadurch nicht langsamer. Nach 90 Tagen werden die Zahlen gelöscht.
  - Eigener Menüpunkt „Statistik“, weitere Auswertungen folgen dort als Unterpunkte. Eigenes Recht „Statistik sehen“ (`admin_statistik`) in der Rollenverwaltung; Rollen, die die Einstellungen der Installation ändern dürfen, bekommen es beim Update.
- **Lokale Umgebung und Demo nutzen den Standard-Dienstekatalog.** Statt der eigenen Liste mit „Fileserver“, „docker“, „apache2“ und „mariadb“ legen Entwicklung und Demo dieselben 21 Dienste an wie eine neue Produktion; die Beispielgeräte tragen die passenden Namen (FS, Docker, Web, SQL, PVE).
- **Dienst-Beschreibungen sind die Langform des Kürzels.** „DNS“ heißt „Domain Name System“, „PKI“ „Public Key Infrastructure“, „PVE“ „Proxmox Virtual Environment“ – statt einer Erklärung, was der Dienst tut.
- **Dienste in den Farben ihres Produkts.** Docker in Docker-Blau, PVE/PBS/PMG in Proxmox-Orange, ESXi in VMware-Grau, SQL in SQL-Server-Rot, Backup in Veeam-Grün, Web in nginx-Grün; die Windows-Rollen in den Farben des Microsoft-Logos und der Microsoft-Palette, damit sie nicht alle gleich blau sind.
- **Standard-Dienstekatalog für neue Installationen.** Eine frische Produktion hatte keinen einzigen Dienst – die Agenten tragen aber nur Dienste ein, die es im Katalog gibt, und ordneten deshalb nichts zu. Jetzt legt die Einrichtung 21 Dienste mit Farbe und Beschreibung an: AD, DNS, DHCP, FS, DFS, RDS, SQL, Print, Backup, Monitoring, Docker, Web, IIS, PKI, WSUS, VPN, Hyper-V, ESXi, PVE, PBS, PMG (`ServiceSeeder`). Vorhandene Dienste behalten Name, Farbe und Text, auch in anderer Schreibweise; nur eine fehlende Beschreibung wird ergänzt.
- **Agenten finden Dienste unabhängig von der Schreibweise.** Windows-Rollen und Linux-Dienste werden ohne Rücksicht auf Groß-/Kleinschreibung zugeordnet (`docker` → „Docker“), ein Fileserver trifft „FS“ oder „Fileserver“, nginx/Apache unter Linux „Web“, ein IIS „IIS“ oder „Web“.

### Changed

- **Rollenverwaltung wie das Menü.** Die Bereiche heißen wie im Menü („Windows-Lizenz“ statt „LicenseWindows“, „E-Mail-Archivierung“ statt „SecurepointUMA“) und stehen in derselben Reihenfolge und unter denselben Abschnitten wie die Seitenleiste beim Kunden (Kunde, Netzwerk, Server, Clients, AD, Telefon, …) statt alphabetisch.
- **Eigenes Recht „Agenten verwalten“.** Die Agent-Seite (Token, Downloads, installierte Agenten) und die Dashboard-Kachel „Agenten“ hingen am Recht „Verstecke Objekte sehen“ – etwas ganz anderes. Jetzt `agent_manage`; Rollen mit „Verstecke Objekte sehen“ bekommen es beim Update, niemand verliert den Zugang.
- **Windows-Agent fragt mit Zufallsabstand an.** Vor jeder Anfrage – auch der ersten nach dem Start – wartet der Dienst zusätzlich 0–60 Sekunden. Nach einem gemeinsamen Neustart (Patch-Tag) fragten sonst alle Server im Gleichtakt an. Die Linux- und Proxmox-Agenten haben das über systemd schon (`RandomizedDelaySec=60`). Kommt mit dem nächsten Selbst-Update.
- **Installierte Agenten: Auswahl und Knöpfe gleich hoch.** Das Intervall stand in Formulargröße neben kleinen Knöpfen; jetzt haben Intervall, „Speichern“, „Jetzt melden“ und „Entfernen“ dieselbe Höhe und Schriftgröße.
- **Agent-Seite: „Neuen Token erzeugen“ aufgeräumt.** Bezeichnung, Standort, Ablaufdatum und Knopf stehen in vier gleich breiten Spalten, alle Felder gleich hoch und im selben Stil wie die Filterleisten der Listen (vorher drei verschiedene Eingabefelder in drei Höhen). Darüber zwei Sätze, wofür der Token da ist; das Kalendersymbol ist im Dunkelmodus jetzt sichtbar.

### Fixed

- **Docker-Image baut wieder.** Die FTP-Bibliothek für das Backup-Ziel braucht die PHP-Erweiterung `ftp`; das Image installiert sie jetzt (mit OpenSSL für FTPS).
- **Sicherheitsupdate `league/commonmark` 2.10.1 → 2.10.3.** Behebt die von `composer audit` gemeldeten Lücken; das Audit ist jetzt sauber.

- **Sortierung in den Listen war leer und niedriger als die übrigen Felder.** Ohne gewählte Sortierung gab es keine passende Option – das Feld zeigte nichts und fiel flacher aus (z. B. bei den Windows-Lizenzen). Jetzt steht dort die erste Sortierung („Neueste zuerst“); „Filter zurücksetzen“ erscheint dafür nicht mehr.

## 26.10.05

### Added

- **Proxmox-Tags werden zu Diensten.** Der Proxmox-Agent meldet die Tags jeder VM und jedes Containers mit. Tags, die genauso heißen wie ein Dienst im Katalog (Admin → Auswahlmenüs → Dienste; Groß-/Kleinschreibung egal), kommen zu den Diensten des Gastes dazu – in der Schreibweise des Katalogs. Andere Tags (`linux`, `test`) werden ignoriert. Nur hinzufügen, nie entfernen: von Hand eingetragene Dienste bleiben.

## 26.10.04

### Changed

- **Backup-Läufe: Datum und Ergebnis sofort beim Überfahren.** Statt des Browser-Tooltips, der erst nach einer Sekunde kam und auf Touch-Geräten gar nicht, erscheint ein dunkler Hinweis wie an den Symbolen im Menü – sofort, auch per Antippen und per Tastatur. Auf der Kunden-Karte und in der Admin-Übersicht.

### Fixed

- **Backup-Karte: „Letzte Läufe“ immer rechts.** Die Karte verteilte ihre Blöcke in fließenden Spalten – bei langer Quelle rutschten die letzten Läufe in die Mitte, bei kurzer standen sie rechts. Jetzt feste Plätze: Konfiguration links, Zeitplan in der Mitte, Läufe rechts.

- **Auf DHCP gestellte VM bekam beim nächsten Agent-Lauf wieder eine feste Adresse.** Proxmox und Hyper-V melden die Adresse eines Gastes, ohne zu wissen, ob sie per DHCP kam; der Abgleich legte sie bei jedem Lauf erneut als feste Adresse neben den DHCP-Eintrag. Ist ein Gerät in diesem Netz auf DHCP gestellt, bleibt es jetzt dabei.

- **IP-Plan: DHCP-Bereich wurde von einer VM zerteilt.** Lag die Adresse eines Geräts mitten im DHCP-Bereich – etwa eine VM, deren Adresse der Proxmox-Agent meldet, ohne zu wissen, dass sie per DHCP kam –, schnitt sie den Bereich in zwei Zeilen, als wären es zwei Bereiche. Jetzt bleibt der Bereich eine Zeile; das Gerät steht daran mit seiner Adresse („test (10.10.250.166)“) und dem gelben Hinweis „fest im DHCP-Bereich“ – ein möglicher Adresskonflikt bleibt sichtbar. Kam die Adresse per DHCP, an der Adresse „per DHCP“ setzen, dann entfällt der Hinweis. Nur das Gateway behält eine eigene Zeile.

## 26.10.03

### Fixed

- **UniFi- und Microsoft-365-Script brachen unter Linux ab: „Die Argumentliste ist zu lang“.** Die Daten des Controllers bzw. von Graph liefen als Argument durch `jq`; Linux erlaubt 128 KB je Argument, `stat/device` einer UDM Pro mit vier Switches und vier APs hat schon 227 KB (macOS kennt die Grenze nicht, dort fiel es nie auf). Jetzt über temporäre Dateien, ebenso die Meldung an DokuVault. UniFi unter Linux an der UDM Pro geprüft, Microsoft 365 mit 1.200 Testbenutzern.

- **UniFi-Script: http:// statt https:// führte zu „Anmeldung abgelehnt (HTTP 301)“.** UniFi OS spricht nur https und leitet http weiter (UDM 301, UniFi OS Server 307); das Script hielt die Weiterleitung für eine Ablehnung und schickte zum Konto. Jetzt übernimmt es die neue Adresse (nur bei gleichem Host) und meldet sich dort an; die PowerShell-Fassung stellt http direkt auf https um. Den Hinweis auf einen lokalen Administrator gibt es nur noch bei 401/403. An einer UDM Pro mit lokalem Konto geprüft: Anmeldung über http, 4 Switches, 4 Access Points, 3 WLANs ausgelesen.

- **UniFi-Script an der Dream Machine: verständliche Fehler statt „401“.** Lehnte UniFi OS (UDM, UDM-Pro, Cloud Key Gen2+) die Anmeldung ab – falsches Kennwort, Cloud-Konto, Zwei-Faktor –, fiel das Script still auf die Anmeldung des klassischen Controllers zurück, die es auf UniFi OS nicht gibt; übrig blieb ein nacktes „401“, als ginge die UDM gar nicht. Jetzt nur noch zurück, wenn es die UniFi-OS-Anmeldung nicht gibt, sonst mit der Meldung der UDM und dem Hinweis auf einen lokalen Administrator. Auch falscher Port (`:8443` an einer UDM) und selbstsigniertes Zertifikat werden benannt. Bash und PowerShell; die Bash-Fassung an einer echten UDM Pro geprüft.

- **Globale Suche sprang bei VMs nicht auf Seite 2 oder 3.** Ein Agent legt Dutzende VMs in derselben Sekunde an; bei gleichem Anlegezeitpunkt war die Reihenfolge der Liste nicht festgelegt, und die Datenbank sortierte die Seitenberechnung anders als die angezeigte Seite (auf der Produktion lagen 32 von 53 VMs auf einer anderen Seite als berechnet). Alle Listen sortieren jetzt zusätzlich nach ID.

- **Lange Werte liefen über die Karte hinaus.** Eine lange Liste ohne Leerzeichen (z. B. die ausgeschlossenen VMs eines Proxmox-Backup-Jobs) ließ sich nicht umbrechen und lief in die Nachbarspalte. Die Kartenwerte brechen jetzt an beliebiger Stelle um; das Proxmox-Script trennt die VM-IDs außerdem mit „, “.

- **Agent-API lieferte auf dem Server 500.** Ursache waren Cache-Ordner unter `storage/`, die root gehörten – angelegt von Cronjobs bzw. dem Deploy, die als root laufen. Die Drosselung der API legt ihre Zähler dort ab; für jede IP, deren Zähler in so einem Ordner landete, endete jede Agent-Anfrage in einem Fehler. `deploy.sh` gibt `storage/` und `bootstrap/cache/` jetzt nach jedem Deploy an `www-data` zurück; DEPLOYMENT beschreibt die Cronjobs als `www-data`.

- **Proxmox-Script brach auf Einzelknoten ab** (gefunden beim Test auf einem echten Host): ohne Cluster fehlt `/etc/pve/corosync.conf`, das Auslesen des Clusternamens scheiterte und beendete unter `set -e` die ganze Meldung – Host und VMs wären nicht mehr angekommen. Jetzt gilt dann der Hostname.
- **Proxmox-Backup-Status gehört jetzt zum Job.** Bisher bekam jeder Job das Ergebnis des letzten vzdump-Laufs des Knotens – ein manuelles Backup einer anderen VM mit Fehler markierte den Job als fehlgeschlagen. Jetzt zählen nur Läufe der VMs des Jobs (bzw. Läufe über mehrere Gäste). Jobs ohne Kommentar heißen „vzdump nach pbs01 (sun 10:00)“ statt nach ihrer internen ID.

- **AD-Abgleich legte von Hand dokumentierte Benutzer doppelt an.** Der Agent erkannte Benutzer und Gruppen nur an der AD-ObjectGUID – ein von Hand angelegter Benutzer hat keine, also entstand ein zweiter. Jetzt übernimmt der Abgleich einen Eintrag ohne GUID mit gleichem Benutzernamen (Gruppen: gleicher Name, Groß-/Kleinschreibung egal) und ergänzt ihn; das von Hand gepflegte Passwort bleibt. Leere Felder aus dem AD überschreiben keine Eingaben mehr.

### Added

- **Admin-Bereich „Backups“: die letzten Läufe aller Kunden.** Neue Seite unter Admin → Backups: jedes von einem Agenten gemeldete Backup mit seinen letzten Läufen als farbige Kästchen (grün/gelb/rot, ältester links), Erfolgsquote und letztem Erfolg. Backups mit Fehler oder Warnung stehen oben; Filter nach Kunde und „nur mit Fehler oder Warnung“.
  - Wie viele Läufe (5, 10, 20, 30, 50) wird direkt auf der Seite eingestellt und für die Installation gespeichert. Dieselbe Zahl gilt für den Kunden: Die Backup-Karte zeigt unter „Letzte Läufe“ dieselbe Kästchenreihe.
  - Die Läufe kommen von den Agenten: Veeam, Windows Server-Sicherung und Proxmox melden jetzt jeweils ihre letzten 20 Läufe mit, der Verlauf ist also sofort gefüllt.
  - „Höchstens speichern“ (Standard 100 Läufe je Backup, mindestens so viele wie angezeigt): Ältere Läufe werden gelöscht – beim Senken des Werts sofort, sonst bei der nächsten Meldung. So wächst die Datenbank nicht unbegrenzt.
  - Neues Recht „Backups aller Kunden sehen“ (`admin_backup`); bestehende Installationen geben es jeder Rolle, die das Protokoll sehen darf.

- **Protokoll nach Kunde filtern.** Im Aktivitätsprotokoll gibt es einen Filter „Kunde“ und eine Spalte „Kunde“. Maßgeblich ist der Kunde des geänderten Objekts (Server, Domain, IP-Adresse …), nicht der des Benutzers – auch gelöschte Objekte bleiben ihrem Kunden zugeordnet.

- **Agent für Linux-Server (Debian/Ubuntu).** Neuer Reiter „Linux“ auf der Agent-Seite: `dokuvault-agent-linux.sh` herunterladen, als root ausführen – meldet Hersteller, Modell, Seriennummer, Betriebssystem, IP-Adresse und laufende Dienste (apache2, nginx, docker, mariadb, PostgreSQL, Samba, …).
  - Echte Hardware wird als Server angelegt. Eine VM ergänzt den Eintrag gleichen Namens, den der Proxmox- oder Hyper-V-Agent schon angelegt hat (Betriebssystem, IP) – kein doppelter Server mehr. Ohne Treffer entsteht eine VM.
  - Dienste nur in ein leeres Feld, wie beim Windows-Agenten. Auch als Script zum Ausführen von Hand.
  - Proxmox- und Linux-Agent teilen sich jetzt einen Installer (`resources/agents/install/linux-agent.sh`, Art per `KIND`); installierte Proxmox-Agenten stellen sich beim nächsten Selbst-Update darauf um.

- **Backups automatisch dokumentiert: Veeam, Windows Server-Sicherung, Proxmox.** Die Agenten tragen Backup-Jobs unter „Backups“ ein – Quelle, Ziel, Zeitplan, Aufbewahrung, letzter Erfolg und neu: Ergebnis und Zeitpunkt des letzten Laufs.
  - Veeam B&R: neue Aufgabe „Veeam Backup“ im Windows-Agenten (erkannt am Veeam-Dienst), Script `veeam.ps1` – alle Jobs mit gesicherten Objekten, Ziel-Repository, Zeitplan, Aufbewahrung.
  - Windows Server-Sicherung: neue Aufgabe „Windows-Sicherung“ (erkannt am installierten Feature), Script `windows-backup.ps1` – Volumes/Systemstatus, Ziel, Zeiten, Ergebnis.
  - Proxmox: der Proxmox-Agent meldet die vzdump-Jobs aus `/etc/pve/jobs.cfg` mit (auch mit Proxmox Backup Server als Ziel); Ergebnis aus dem letzten vzdump-Lauf des Knotens.
  - Backup-Karte mit Status-Abzeichen (Erfolgreich / Mit Warnungen / Fehlgeschlagen); fehlgeschlagene Backups und solche mit Warnungen erscheinen in der Dashboard-Kachel „Agenten“.
  - Ein von Hand angelegtes Backup mit gleichem Namen wird übernommen; Passwort und Notizen bleiben. Beide Scripte gibt es auch zum Ausführen von Hand.

- **Agenten aus DokuVault steuern: Intervall und „Jetzt melden“.** Unter „Installierte Agenten“ hat jeder Agent eine Intervall-Auswahl (15 Min. bis täglich) und einen Knopf „Jetzt melden“.
  - Wann ein Agent läuft, entscheidet jetzt DokuVault: Die Agenten fragen alle 5 Minuten an (`checkin` antwortet mit `run`) und laufen, wenn ihr Intervall um ist oder „Jetzt melden“ gedrückt wurde – spätestens 5 Minuten danach.
  - Ist DokuVault nicht erreichbar, läuft der Agent im lokalen Intervall weiter. Das bei der Installation angegebene Intervall (`-interval`, `INTERVAL=`) wird beim ersten Kontakt übernommen.
  - Neben „Zuletzt erreichbar“ steht jetzt „Letzter Lauf“.
  - Windows- und Proxmox-Agent bekommen das mit dem nächsten Selbst-Update; der Proxmox-Timer läuft danach alle 5 Minuten.

- **Agenten melden ihr Ergebnis; Dashboard warnt.** Nach jedem Lauf schickt der Agent je Aufgabe, ob sie geklappt hat, samt Ende der Ausgabe (`POST /api/agent/report`).
  - Agent-Seite: grüner oder roter Punkt neben jeder Aufgabe; fehlgeschlagene Aufgaben stehen darunter mit Zeitpunkt und aufklappbarer Meldung (z. B. „Get-ADUser: Zugriff verweigert“).
  - Dashboard: neue Kachel „Agenten“ für alle, die Agenten verwalten – Rechner, die seit drei Stunden nicht melden, fehlgeschlagene Läufe und Agent-Token, die in 30 Tagen ablaufen oder abgelaufen sind. Nur bei Kunden mit Agenten oder Token.
  - Windows- und Proxmox-Agent bekommen das mit dem nächsten Selbst-Update.

- **AD: Wer ist in welcher Gruppe.** Die Benutzerliste zeigt je Benutzer die Zahl seiner Gruppen, die Gruppenliste die Zahl der Mitglieder – ein Klick klappt die vollständige Liste auf. Bearbeiten geht von beiden Seiten: im Benutzer das Feld „Gruppen“, in der Gruppe „Mitglieder“.
  - Der AD-Agent meldet die direkten Mitglieder jeder Gruppe mit (nur Benutzer; verschachtelte Gruppen und Computer nicht). Wer im AD aus einer Gruppe entfernt wird, verschwindet auch hier; eine Zuordnung zu einem nur von Hand dokumentierten Benutzer bleibt stehen.
  - Ein älteres Script ohne Mitglieder lässt die Zuordnungen in Ruhe.

- **Agent-Seite: installierte Agenten sehen und festlegen, was sie melden.** Neuer Abschnitt „Installierte Agenten“: jeder Rechner mit Agent, mit Domäne, letzter Meldung, Version und Token – und Häkchen für seine Aufgaben (Windows: Server, Active Directory, Hyper-V, Arbeitsplatz; Proxmox: Proxmox-Host). „erkannt“ zeigt, welche Rolle der Rechner wirklich hat; „meldet nicht“, wenn er seit drei Stunden still ist.
  - Vor jedem Lauf meldet sich der Agent an (`POST /api/agent/checkin`, erkannt an MachineGuid bzw. `/etc/machine-id`) und führt nur aus, was hier angehakt ist. Nichts angehakt: er läuft, meldet aber nichts.
  - Zwei Domänencontroller einer Domäne: Beide melden sich als Server, Active Directory bekommt nur der erste – die Domäne ist von jedem DC aus dieselbe. Ein DC einer anderen Domäne bekommt AD wieder. Umhängen per Häkchen.
  - Was später neu erkannt wird (Hyper-V nachinstalliert), wird angehakt; was hier abgehakt wurde, bleibt aus.
  - Installierte Agenten bekommen das mit dem nächsten Selbst-Update; bis dahin melden sie wie bisher alles Erkannte.

- **Windows- und Proxmox-Agent aktualisieren sich selbst.** Vor jedem Lauf fragt der Agent DokuVault nach seiner Version (`/api/agent/update/{windows|proxmox}`); gibt es eine neuere, spielt er sie ein – das Script, das sammelt, kam schon bisher bei jedem Lauf frisch.
  - Windows: Die neue exe wird erst nach geprüfter SHA-256-Prüfsumme eingesetzt, die laufende umbenannt (das erlaubt Windows) und der Dienst startet mit der neuen Version neu. Unter „Apps“ steht danach die neue Version.
  - Proxmox: Das Startscript holt den aktuellen Installer und spielt ihn mit `--update` ein; Intervall und Token bleiben. Die Version ergibt sich aus dem Inhalt des Installers – jede Änderung ist automatisch ein Update.
  - Agenten, die vor dieser Version eingerichtet wurden, kennen das Update noch nicht: einmal mit der neuen Datei einrichten, danach geht es von selbst.

- **Agent-Seite: So deinstallierst du die Agenten.** Bei jedem Agenten steht jetzt, wie er wieder entfernt wird – in der immer sichtbaren Übersicht zum Aufklappen und nach dem Erzeugen eines Tokens in der Agent-Karte. Windows: Einstellungen → Apps → „DokuVault Agent“ → Deinstallieren (oder `dokuvault-agent.exe uninstall`). Proxmox: `dokuvault-agent-uninstall` als root – den Befehl legt der Installer jetzt auf dem Host ab, die heruntergeladene Datei mit dem Token muss dafür nicht aufbewahrt werden.

- **Agent für Proxmox.** Neben dem Windows-Agenten gibt es auf der Agent-Seite jetzt einen Reiter „Proxmox“: `dokuvault-agent-proxmox.sh` mit eingesetzter Adresse und Token herunterladen, auf dem Host als root `bash dokuvault-agent-proxmox.sh` – fertig. Eingerichtet wird ein systemd-Timer, der sofort und dann stündlich Host, VMs und Container meldet (`INTERVAL=15` für ein anderes Intervall).
  - Wie beim Windows-Agenten holt jeder Lauf das aktuelle Proxmox-Script von DokuVault (`/api/agent/script/proxmox?shell=bash`); Verbesserungen kommen ohne Neuinstallation an.
  - Token in `/etc/dokuvault/agent.conf`, nur für root lesbar. Protokoll per `journalctl -u dokuvault-agent.service`, Entfernen mit `--uninstall`.

- **Windows-Dienst: Agenten melden automatisch.** Neu auf der Agent-Seite (nach dem Erzeugen eines Tokens): `dokuvault-agent.exe` zum Herunterladen, in die Adresse und Token schon eingebettet sind. Auf den Server kopieren, doppelklicken, Administratorrechte bestätigen – danach läuft der Dienst „DokuVault Agent“ unter LocalSystem, startet mit Windows und meldet stündlich. Kein `Unblock-File` mehr nötig.
  - Der Dienst erkennt die Rollen des Rechners selbst und meldet passend: Server → Windows-Server, Domänencontroller → zusätzlich AD, Hyper-V-Host → zusätzlich Hyper-V, Arbeitsplatz → Windows-Client. Geprüft vor jedem Lauf – kommt eine Rolle später dazu, meldet er sie ohne Neuinstallation.
  - Der vorkonfigurierte Download ist 30 Minuten nach dem Erzeugen des Tokens möglich und nur für diesen Kunden; die Datei ist so vertraulich wie der Token.
  - Für Verteilung per Script bleibt die Kommandozeile: `install -url … -token … [-agents …] [-interval 15]`.
  - Der Dienst sammelt nicht selbst: Vor jedem Lauf holt er das aktuelle Script von DokuVault (`GET /api/agent/script/{agent}`) und führt es aus. Script-Verbesserungen kommen so ohne Neuinstallation an.
  - Nur Agenten, die ohne fremde Zugangsdaten auskommen (Windows-Server, AD, Hyper-V, Windows-Client); UniFi, VMware und Microsoft 365 bleiben Scripte zum Aufrufen.
  - Konfiguration samt Token liegt in `C:\ProgramData\DokuVault`, nur für SYSTEM und Administratoren lesbar. Protokoll in der Ereignisanzeige und in `agent.log`. Weitere Befehle: `run-once`, `status`, `set-token` (nach Ablauf des Tokens), `uninstall`.
  - Die Ausführungsrichtlinie wird nicht verändert; unter einer Gruppenrichtlinie „AllSigned“ laufen die Scripte nicht.
  - Das Programm ist noch nicht signiert: Beim Doppelklick warnt SmartScreen, der Aufruf in der Kommandozeile funktioniert.

### Changed

- **Windows-Agent unter „Apps“ deinstallierbar.** Der Agent trägt sich bei der Installation unter Einstellungen → Apps bzw. „Programme und Features“ ein – mit Logo, Hersteller und Version. „Deinstallieren“ fordert Administratorrechte an, entfernt Dienst, Konfiguration samt Token und den Ordner `C:\ProgramData\DokuVault`. Bereits installierte Agenten erscheinen dort nach dem nächsten Einrichten mit der neuen Datei.

- **Windows-Agent mit DokuVault-Logo.** `dokuvault-agent.exe` zeigt im Explorer und in der Taskleiste das DokuVault-Symbol statt des Standard-Programmsymbols; unter Eigenschaften → Details stehen Produktname „DokuVault Agent“, Beschreibung und Version.

- **Agent-Seite: erst wählen, dann sehen.** Nach dem Erzeugen eines Tokens wählt man oben zwischen „Agent“ (einmal installieren, meldet automatisch) und „Script“ (einmal von Hand ausführen); gezeigt wird nur das Gewählte. Der Scripttext ist eingeklappt („Script anzeigen“) – Kopieren und Download funktionieren ohne Aufklappen. Die Installation per Kommandozeile steht beim Agenten ebenfalls eingeklappt. Die Übersicht trennt „Agenten“ und „Scripte“.
  - Agenten kommen wie die Scripte aus der Konfiguration (`custom.dienste`); ein weiterer Agent ist ein Eintrag dort und erscheint als eigener Reiter.

### Fixed

- **Agenten speichern keine BIOS-Platzhalter mehr als Hardware.** Desktop- und Whitebox-Mainboards lassen in den Systemfeldern Texte wie „System manufacturer“, „System Product Name“ oder „To Be Filled By O.E.M.“ stehen; die landeten bisher als Hersteller, Modell und Seriennummer am Server. Jetzt verwirft DokuVault solche Werte bei allen Agenten, und schon gespeicherte Platzhalter werden beim nächsten Lauf gelöscht. Ein von Hand eingetragener Wert bleibt stehen. Das Proxmox-Script nimmt in diesem Fall die Angaben des Mainboards (Hersteller, Modell, Seriennummer), die bei solchen Boards meist stimmen.

- **Windows-Agent: „Access is denied“ auf config.json.** Die Rechte wurden mit `/T` auch auf die schon geschriebenen Dateien gesetzt; eine Datei nimmt die Ordner-Einträge nicht an und stand danach ganz ohne Zugriffsrechte da – auch für Administratoren. Jetzt wird nur der Ordner gesperrt, bevor Dateien hineinkommen, und die Dateien erben. Dateien aus einem fehlgeschlagenen Lauf werden beim nächsten Doppelklick repariert. Außerdem wird ein laufender Dienst vor dem Kopieren der neuen exe gestoppt, sonst schlug eine Neuinstallation fehl.

## 26.10.02

### Added

- **Der AD-Agent füllt die AD-Domäne aus.** Bisher meldete das Script nur Benutzer und Gruppen. Jetzt legt es auch die Domäne an bzw. aktualisiert sie: NetBIOS-Name, Funktionsebene, UPN-Suffixe, FSMO-Rollen, DNS-Weiterleitungen, DHCP-Server und Entra Connect. Domänencontroller, Zertifizierungsstelle und Entra-Connect-Server werden über den Hostnamen mit den dokumentierten Servern und VMs verknüpft; Maschinen, die DokuVault noch nicht kennt, nennt das Script am Ende.
  - Was eine Abfrage nicht liefert (fehlendes Modul, fehlende Rechte), bleibt unverändert – ein von Hand eingetragener Wert wird nicht gelöscht. Notizen und DSRM-Kennwort fasst der Agent nie an.
  - Entra Connect wird am Konto `MSOL_…` erkannt und dann auf „Ja“ gesetzt; fehlt es, bleibt der Wert, wie er ist (Cloud Sync kommt ohne dieses Konto aus).
  - Ein Script aus einem früheren Download meldet weiterhin nur den Namen; die Domäne wird dann mit diesem Namen angelegt. Für die übrigen Angaben das Script neu herunterladen.

### Fixed

- **PowerShell-Agenten: Hinweis zum Freigeben nach dem Download.** Ein aus dem Browser heruntergeladenes `.ps1` trägt die Markierung „aus dem Internet“, und mit der üblichen Richtlinie (RemoteSigned) verweigert Windows unsignierte Skripte mit dieser Markierung („is not digitally signed“). Die Agent-Seite nennt jetzt bei jeder PowerShell-Fassung vor dem Aufruf `Unblock-File .\…-doku.ps1`. Das entfernt nur die Markierung an dieser einen Datei; die Ausführungsrichtlinie bleibt unverändert.

## 26.10.01

### Changed

- **Dashboard: Support-Ende, Zuletzt geändert, schlankere Zählerleiste, Links mit Markierung.**
  - Neue Kachel „Support-Ende“: Geräte, deren Hersteller-Support (EOL) abgelaufen ist oder innerhalb der EOL-Frist aus den Einstellungen endet, und Server, VMs und Computer, deren Betriebssystem keinen Support mehr hat oder bald verliert.
  - Neue Kachel „Zuletzt geändert“ über die volle Breite: die letzten acht Änderungen an der Dokumentation dieses Kunden mit Objekt, Art, Aktion, Person und Zeitpunkt – nur für Typen, deren Liste man sehen darf.
  - Die Zählerleiste oben zeigt nur noch die zwölf wichtigsten Typen in zwei Zeilen (Internet, Firewalls, Switches, Accesspoints, Server, VMs, NAS, Backups, Computer, Drucker, Telefone, AD-User). Alles andere bleibt über die Seitenleiste erreichbar.
  - Ein Klick auf einen Eintrag in Lizenzen, Zertifikaten, Garantien, Support-Ende oder Zuletzt geändert öffnet die Liste und hebt den Eintrag hervor – wie aus der globalen Suche. Bei gelöschten Einträgen öffnet nur die Liste.

- **Die Kacheln im Kunden-Dashboard sind gleich groß.** Ablaufende Lizenzen, Zertifikate und Garantien sowie Standorte und Ansprechpartner stehen jetzt in einem gemeinsamen Raster (eine, zwei oder drei Spalten je nach Bildschirmbreite), jede Kachel gleich breit und gleich hoch. Bisher standen sie in zwei verschiedenen Anordnungen mit unterschiedlichen Breiten, und jede Kachel war so hoch wie ihr Inhalt. Passt eine Liste nicht in die Kachel, scrollt sie darin.

- **Im Rack-Editor bestimmt das Rack die Höhe, nicht die Geräteliste.** Die Liste links („Server“, „Switch“, …, „Katalog“) ist jetzt so hoch wie das Rack und scrollt für sich. Bisher wuchs die Seite mit der Liste: Bei vielen dokumentierten Geräten endete das Rack weit über dem Listenende, und wer ein Gerät von unten hineinziehen wollte, scrollte das Rack aus dem Bild. Auf dem Handy, wo Liste und Rack untereinander stehen, bleibt es wie bisher.

### Added

- **TK-Anlagen lassen sich ins Rack einbauen.** Sie stehen im Rack-Editor unter „TK-Anlage“ zum Einbauen bereit und erscheinen in Rack-Ansicht und PDF mit der Frontansicht eines Routers. Die Karte der TK-Anlage zeigt den Einbauort in der Kopfzeile. Eine Anlage ohne Namen heißt im Rack nach Hersteller und Modell statt leer zu bleiben. Ein Frontblenden-Bild lässt sich wie bei den übrigen Rack-Geräten im Formular hinterlegen.

- **TK-Anlagen haben einen Namen.** Bisher hieß eine Anlage nur nach ihrem Hersteller – zwei Auerswald beim selben Kunden oder in der Auswahl am SIP-Anschluss waren nicht zu unterscheiden. Die Karte zeigt jetzt den Namen und Hersteller/Modell klein daneben; ohne Namen bleibt es beim Hersteller. Der Name ist durchsuchbar, steht im PDF-Titel und im Assistenten.

- **SIP-Anschlüsse unter „Telefon“.** Neuer Menüpunkt für den Anbieter, bei dem die Rufnummern liegen: Anbieter, Anschlussart (SIP-Trunk oder Einzelnummern), Produkt, Vertrags- und Kundennummer, Hotline, Sprachkanäle, SIP-Registrar sowie die TK-Anlage und der Internetanschluss, über die er läuft. Ein Trunk führt Stammnummer und Durchwahlbereich, Einzelnummern eine Liste mit einer Nummer je Zeile – das Formular zeigt jeweils nur das Passende. SIP-Zugangsdaten werden wie bei Geräten unter „Zugangsdaten“ verknüpft, bei Einzelnummern also auch mehrere. Die Übersicht zeigt Karten mit den Rufnummern in der Kopfzeile, das PDF einen eigenen Abschnitt.
  - Die Rechte `sipaccount_*` bekommt per Migration jede Rolle, die schon die entsprechenden TK-Anlagen-Rechte hat.

- **AD-Domänen dokumentieren mehr als Name und DSRM-Kennwort.** Neu im Formular: Funktionsebene, UPN-Suffixe, Domänencontroller, FSMO-Rollen, DNS-Weiterleitungen, DHCP-Server, Entra Connect (ja/nein samt Server), Zertifizierungsstelle und Notizen. Das Domänen-Admin-Konto wird wie bei Geräten unter „Zugangsdaten“ verknüpft. Die Übersicht zeigt jede Domäne als Karte mit allen Angaben – gruppiert wie im Formular, mit Funktionsebene und Domänencontrollern in der Kopfzeile –, das PDF ebenso.
  - Domänencontroller, Entra-Connect-Server und Zertifizierungsstelle werden aus den Servern und VMs des Kunden ausgewählt, Domänencontroller auch mehrere. Eine umbenannte Maschine heißt damit auch hier sofort richtig; Maschinen anderer Kunden werden abgewiesen.
  - Funktionsebene und Entra Connect stehen bei einer neuen Domäne auf „Unbekannt“ statt auf dem ersten Listeneintrag.

### Fixed

- **Deploy läuft wieder.** Der Code-Stil-Check (Pint) schlug an zwei Testdateien fehl (Import-Reihenfolge, ungenutzter Import), dadurch galt der Test-Workflow als fehlgeschlagen und das Deploy wurde übersprungen.

## 26.09.30

### Changed

- **Ein gewähltes VLAN füllt die nächste freie IP-Adresse vor.** Unter „Weitere IP-Adressen“ steht nach der Auswahl eines VLANs sofort eine Adresse im Feld, die sich vergeben lässt: nicht Netz-, Broadcast- oder Gateway-Adresse, nicht im DHCP-Bereich, nicht in einem reservierten Bereich und beim Kunden noch nicht vergeben. Eine schon getippte Adresse, die ins gewählte Netz passt, bleibt stehen; eine, die nicht passt, wird ersetzt. Das gilt auch für ein VLAN, das gerade über „+ Neu“ angelegt wurde.

- **Im IPAM führt ein Klick auf ein Gerät zu seiner Karte.** Die Gerätenamen im IP-Plan sind jetzt Links – bei fest vergebenen Adressen, am DHCP-Bereich und in der Zeile „Per DHCP versorgt“. Der Klick öffnet die Liste des Geräts, scrollt zur Karte und hebt sie kurz hervor, genau wie aus der globalen Suche (`?highlight=`). Wer die Liste nicht sehen darf, bekommt keinen Link, sondern wie bisher nur den Namen.

- **Geräte haben kein eigenes Benutzername/Passwort-Feld mehr.** Firewall, Router, Switch, Accesspoint, NAS, Drucker, Kamera, Telefon, TK-Anlage, DECT, Rekorder, IoT-Gerät, sonstiger Client und SecurepointUMA trugen je ein eigenes Paar – zusätzlich zum Bereich „Zugangsdaten", mit dem sich dasselbe am Gerät verknüpfen lässt. Zwei Orte für dasselbe Kennwort heißen, beim Wechsel einen davon zu vergessen. Jetzt gilt für alle Geräte, was für Server und Computer schon galt: Zugangsdaten werden unter „Zugangsdaten" angelegt und im Bearbeiten-Formular des Geräts verknüpft; die Gerätekarte zeigt sie wie gewohnt an.
  - Die Felder sind aus Formularen, Gerätekarten, PDF-Export und den Assistenten-Schritten (Firewall, Router, Switches, Accesspoints, NAS, Drucker, TK-Anlagen) entfernt. Im PDF stehen die Zugangsdaten weiter im Abschnitt „Logins – Allgemein".
  - Eine Migration entfernt die Spalten `username` und `password` aus den 14 Gerätetabellen. **Vorhandene Werte werden nicht übernommen** – es gab noch keine produktive Installation.
  - Bei der SecurepointUMA bleibt der Verschlüsselungscode am Gerät; seine Gruppe heißt jetzt „Verschlüsselung" statt „Login".

### Added

- **Scanner als eigene Objektart unter „Clients“.** Neben den Druckern lassen sich jetzt Scanner dokumentieren: Name, Hersteller, Modell, Seriennummer, dazu wie bei jedem Gerät IP-Adressen, verknüpfte Zugangsdaten und Beschaffung (Kaufdatum, Garantie, Support-Ende, Lieferant).
  - **Scan-Ziele als eigene Liste.** Ein Scanner hat selten nur ein Ziel, oft Dutzende – je Abteilung ein Ordner, je Mitarbeiter eine E-Mail-Kurzwahl –, und dasselbe Ziel ist meist auf mehreren Scannern eingerichtet. Deshalb sind Scan-Ziele eigene Einträge unter „Clients → Scan-Ziele“ (Bezeichnung, Art, Ziel, Beschreibung), genau wie die Zugangsdaten: einmal gepflegt, auf beliebig vielen Scannern verknüpft. Ändert sich ein Pfad, ändert man ihn an einer Stelle.
  - **Anmeldung am Ziel.** FTP-Konten und Freigaben brauchen meist Benutzername und Kennwort. Das Ziel verknüpft dafür einen Eintrag aus „Zugangsdaten“, statt die Daten noch einmal zu speichern. Die Karte des Ziels zeigt Benutzername und Kennwort – das Kennwort erst auf Klick, mit demselben Recht, Protokoll und derselben Bremse wie bei den Zugangsdaten.
  - **Am Scanner** verknüpft ein Block im Bearbeiten-Formular vorhandene Ziele oder legt ein neues an und verknüpft es gleich (speichert sofort, wie „Weitere IP-Adressen“). „Lösen“ nimmt nur die Verknüpfung weg – das Ziel bleibt in der Liste und an anderen Scannern. Die Art bleibt nach dem Anlegen stehen: Wer zwanzig Ordner einträgt, wählt sie nur einmal.
  - Die Karte des Ziels nennt die Scanner, auf denen es eingerichtet ist, mit Sprung zur Scanner-Karte. Der PDF-Export hat einen eigenen Abschnitt „Scan-Ziele“.
  - Scanner stehen unter „Clients“ in der Seitenleiste. **Scan-Ziele haben keinen eigenen Menüpunkt** – sie sind kein Gerät. Man erreicht sie über einen Link oben auf der Scanner-Seite (neben „Neu“), von dort führt einer zurück; dazu Befehlspalette und globale Suche. Beide stehen außerdem im Papierkorb und im PDF-Export, Scanner zusätzlich im IPAM. Der Link kommt aus einem neuen, allgemeinen Schlüssel `verweise` in `config/forms.php`.
  - **Rechte:** Eine Migration legt `scanner_*` und `scantarget_*` (je viewAny/create/update/delete) an und gibt jeder Rolle diese Rechte, die das entsprechende Drucker-Recht hat. Wer Drucker pflegen darf, darf also auch Scanner und Scan-Ziele pflegen, ohne dass jemand die Rollen nachziehen muss.
  - Einfache Textfelder im Objekt-Formular können jetzt ebenfalls einen Platzhalter tragen (`platzhalter` in `config/forms.php`) – bisher ging das nur bei mehrzeiligen Feldern.
  - Neue Tabellen `scanners`, `scan_targets` und `scan_target_scanner`.
- **Dokumentations-Assistent als erledigt markieren.** Im Assistenten unter jedem Schritt (mit Rückfrage) und auf dem Dashboard direkt neben „Starten“/„Fortsetzen“ gibt es jetzt „Als erledigt markieren“. Der Durchlauf gilt dann als abgeschlossen, und das Kunden-Dashboard bietet „Erstaufnahme starten“ nicht mehr an – auch wenn der Kunde noch kaum Inventar hat. Das gilt ebenso, wenn ein Durchlauf regulär bis zum Ende durchlaufen wurde. Über die Seitenleiste lässt sich der Assistent weiterhin jederzeit aufrufen.

### Fixed

- **Listen trugen oben die Einzahl.** Der Kopf der Objektlisten nahm das Papierkorb-Label („Maschine“, „Sonstiger Client“) statt des Listentitels aus der Seitenleiste („Maschinen“, „Sonstige Clients“) – obwohl es `list_titles` genau dafür gibt. Er nimmt jetzt den Listentitel.
- **Der Zugangsdaten-Block im Bearbeiten-Formular brach unregelmäßig um.** Alle Felder standen in einer Zeile, dahinter der Textlink „oder neu anlegen“ – im Modal rutschten Felder und Knöpfe durcheinander. Er sieht jetzt aus wie „Weitere IP-Adressen“ und „Scan-Ziele“: gestrichelt abgesetzter Eingabebereich, oben der Umschalter „Vorhandenes verknüpfen / Neues anlegen“, darunter ein zweispaltiges Raster, der Knopf unten rechts. Die Trennlinien zwischen den Blöcken sind entfallen – jeder trägt eine Überschrift, das trennt genug. „Weitere IP-Adressen“ folgt demselben Raster; dort steht das VLAN jetzt vor der IP-Adresse, weil es sie vorausfüllt.
- **Das Vorbefüllen beim VLAN-Wechsel tat nichts mehr.** Es sollte die ersten drei Oktette ins Adressfeld schreiben, griff dafür aber über `$refs` auf das Feld zu – seit das Auswahlfeld eine eigene Komponente mit eigenem `x-data` ist, zeigte das ins Leere. Der Vorschlag kommt jetzt vom Server (siehe oben). Den DHCP-Bereich rechnet dafür `Network::dhcpBereich()` aus, auch für den IP-Plan, der bisher eine eigene Fassung davon hatte.

- **Platzhalter sahen aus wie eingetragene Werte.** Beispiele wie „10.10.30.1“ oder „z. B. Gateway“ standen fast so dunkel im Feld wie echter Text. Sie sind jetzt deutlich heller (Grau-400, im Dunkelmodus Grau-500) – überall, weil die Regel zentral in `app.css` steht und die Vorgaben von Forms-Plugin und Flowbite übersteuert.
- **Mauszeiger über Buttons.** Seit Tailwind v4 zeigten Buttons ohne eigene Angabe den normalen Pfeil statt der Hand. Jetzt zeigen alle aktiven Buttons wieder die Hand.

## 26.09.24

### Added

- **Mehr Tastaturbedienung.** Die Bearbeiten-/Anlegen-Modals setzen den Cursor beim Öffnen ins erste Feld, und `Cmd`/`Strg`+`Enter` speichert – in den Modals wie auch in den Bearbeiten-Formularen, ohne zur Maus zu greifen. `/` springt jetzt in die Suche der aktuellen Seite (fehlt eine, öffnet es ersatzweise die Befehlspalette); `?` öffnet eine kleine Übersicht aller Tastenkürzel. Die Tastenkürzel greifen nur, wenn man nicht gerade in einem Feld tippt.

### Fixed

- **Passwortmanager tauchte in den Suchfeldern auf.** In der Befehlspalette (`Cmd`/`Strg`+`K`), der globalen Suche und der Kundensuche blendeten Passwortmanager (1Password, LastPass, Bitwarden) ihr Menü ein, weil sie das Suchfeld für ein Login-Feld hielten. Die Felder sind jetzt als Suchfelder (`type="search"`) ausgewiesen und tragen die Ignorier-Attribute der gängigen Manager, sodass nichts mehr aufpoppt.

## 26.09.23

### Added

- **Der Dokumentations-Assistent erfasst jetzt auch Zugangsdaten.** Bisher fragte er Geräte ab, aber keine Kennwörter – die eigentliche Kernaufgabe der Anwendung. Ein neuer Schritt „Zugangsdaten" legt Logins (Bezeichnung, Benutzername, Passwort, Beschreibung) an; die Verknüpfung mit einem Gerät geschieht wie gewohnt später in dessen Liste. (Die Config bekam dafür einen `defaults`-Mechanismus, weil `LoginGeneral` sein `kind` nicht selbst setzt und der Eintrag sonst vom Global-Scope versteckt würde.)
- **Ganze Gruppe überspringen.** Neben „Überspringen" gibt es jetzt „Gruppe überspringen" – z. B. „keine Telefonie" lässt alle offenen Schritte der Gruppe auf einmal aus und springt zum nächsten Bereich.
- **Abschluss-Übersicht.** Die Fertig-Seite listet jetzt auf, was der Durchlauf angelegt hat – je Bereich mit den Namen und einem Absprung in die Liste (neuer Tab) –, statt nur Zahlen zu nennen. (Die IDs lagen längst in `documentation_runs.created_records`, wurden aber nicht gezeigt.)
- **Globale Suche und Kundensuche per Tastatur bedienbar.** Pfeil hoch/runter bewegt die Auswahl über alle Treffer (in der globalen Suche bereichsübergreifend), Enter öffnet den markierten – ohne die Hand von der Tastatur zu nehmen. Der erste Treffer ist gleich markiert; beim Weitertippen springt die Auswahl zurück an den Anfang. Esc schließt die Suche (zurück zur vorigen Seite); ein kleiner Hinweis „↑↓ wählen · ↵ öffnen · Esc schließen" steht unter dem Feld.
- **Globale Suche springt zum Treffer.** Ein Klick auf ein Suchergebnis öffnet nicht mehr nur die Liste, sondern scrollt direkt zum gefundenen Gerät und hebt es kurz hervor. Der blaue Rahmen liegt dabei genau an der Karte (folgt ihren runden Ecken), nicht am unsichtbaren Wrapper darum herum. Liegt der Treffer auf einer späteren Blätter-Seite, springt die Liste dorthin; ein in der Seitenleiste gewählter Standort wird für diesen einen Sprung ausgesetzt, damit der Treffer nicht ausgeblendet bleibt. (Der Treffer wird über den Query-Parameter `?highlight=` übergeben.)
- **Schon erfasste Einträge im Assistenten direkt bearbeiten.** Ein Klick auf einen „Schon erfasst"-Eintrag öffnet ihn jetzt im Bearbeiten-Modal direkt im Assistenten, statt in einem neuen Tab die Liste zu öffnen – mit allen Feldern, derselben Validierung und Verschlüsselung wie überall sonst. Für die meisten Schritte ist es die config-getriebene `ObjektFormular`-Komponente aus den Listen (Event `objekt-bearbeiten`), für „Netzwerk" sein eigenes VLAN-Modal `NetworkQuickCreate` (Event `vlan-bearbeiten`) – so gehen jetzt **alle 18 Schritte**. Nach dem Speichern lädt der Assistent die Liste neu (`objekt-gespeichert`/`vlan-angelegt`); ein Schalter blendet den eigenen „Neu"-Knopf der Modale aus, weil der Assistent selbst anlegt. Ohne Änderungsrecht bleibt es beim Listen-Link. Sechs neue Tests.

### Changed

- **Assistent bedient sich flüssiger.** Enter in einem Textfeld fügt hinzu (kein Mausklick nötig); beim Schrittwechsel springt der Fokus aufs erste Feld und die Seite nach oben. Drei neue Tests decken Zugangsdaten-Schritt, Gruppe-überspringen und Abschluss-Übersicht ab.
- **Angelegte Schritte zählen als „erfasst", nicht als „übersprungen".** Wer in einem Schritt etwas anlegt und dann „Überspringen" (oder „Gruppe überspringen") klickt, dessen Schritt gilt jetzt als erfasst – nur ein wirklich leer gelassener Schritt zählt als übersprungen. Die Abschluss-Zählung stimmt damit mit dem überein, was man tatsächlich getan hat. „Erfasst" und „übersprungen" schließen sich zudem gegenseitig aus (ein Schritt kann nach Zurückspringen nicht mehr in beiden Listen landen und doppelt gezählt werden).
- **Fortschrittsanzeige des Assistenten entwirrt.** Unter der Bereichskette (1–6) stand bisher ein Strich je Schritt der aktuellen Gruppe; über die volle Breite gezogen wirkte das neben der Kette und dem Zähler „2/18" wie eine zweite, halb gefüllte Leiste mit widersprüchlicher Aussage. Jetzt zeigt genau ein Gesamtbalken den Stand über alle Schritte – dieselbe Aussage wie der Zähler daneben, der ausgeschrieben „Schritt 2 von 18" lautet. Zwischen Bereichen wechselt man weiterhin über die anklickbaren Knoten der Kette.

### Fixed

- **Assistent-Felder wurden nach „Hinzufügen" nicht immer geleert.** Nach dem Anlegen blieb der gerade getippte Name gelegentlich stehen – ein zweiter Klick hätte denselben Eintrag noch einmal angelegt. Ursache war eine Reihenfolge: Livewire feuert das Leeren-Event, morpht das DOM aber unmittelbar danach und stellt die als „dirty" geschützten (eben getippten) Eingaben wieder her. Das Leeren läuft jetzt in `$nextTick`, also nach dem Morph. (Beim kompletten Durchtesten des Assistenten aufgefallen.)
- **Assistent stürzte bei der Namenseingabe ab (500).** Wer im Ansprechpartner-Schritt Vorname → Tab → Nachname eintippte, landete zuverlässig im Livewire-Fehler und einem geleerten Formular. Ursache: Livewire ruft den Hook `updatedForm()` nicht nur beim Ändern eines einzelnen Feldes auf (Schlüssel z. B. `nachname`), sondern bei einem gebündelten Update des ganzen `form`-Arrays mit dem kompletten Array und `null` als Schlüssel – die nicht-nullbare Signatur `string $schluessel` warf dort eine `TypeError`. Der Schlüssel ist jetzt nullbar; ein Ganz-Array-Update, das die Masken/CIDR-Synchronisation nicht braucht, steigt sofort aus. Ein Regressionstest setzt das ganze `form`-Array und reproduziert exakt den vorherigen Absturz.
- **„This page has expired" (419) im Assistenten fängt sich jetzt selbst.** Eine länger offene Seite schickt ihren ersten Livewire-Aufruf – etwa das `wire:model.live` während der Namenseingabe – mit veraltetem CSRF-Token ab; Livewire zeigte darauf einen blockierenden `confirm()`-Dialog, der den Assistenten in eine Sackgasse laufen ließ. Ein Request-Hook in `app.js` lädt die Seite bei einem 419 stattdessen einmal neu und holt so ein frisches Token samt gültiger Session. Der Fortschritt liegt serverseitig im `DocumentationRun`, verloren geht höchstens ein gerade halb getipptes Feld. Ein Schleifenschutz (zweimal 419 binnen 10 s → wieder Livewires Dialog) verhindert, dass eine gar nicht bestehende Session in Endlos-Reloads fängt. Gegen die laufende App mit erzwungenem 419 geprüft: Reload statt Dialog.

## 26.09.22

### Added

- **Befehlspalette: mit `Cmd`/`Strg`+`K` (oder `/`) zu jeder Seite springen.** Ein Suchfeld öffnet sich über der Seite; ein paar Buchstaben genügen ("ser" → Server), Pfeiltasten wählen, Enter wechselt. Die Ziele werden serverseitig nach Rechten gefiltert – es taucht nur auf, wozu der Nutzer Zugriff hat – und stehen als fertige Liste im Alpine-Component, also ohne Server-Roundtrip beim Tippen. Umfasst die Bereiche des aktuellen Kunden, die globalen Seiten (Kundensuche, globale Suche) und – für Berechtigte – die Admin-Seiten. `Route::has` schützt vor einem Tippfehler im Routennamen; die Labels sind aus übersetzbaren Teilen zusammengesetzt, damit die Palette auf Englisch mitübersetzt. Gegen die laufende App geprüft (öffnen, filtern, Enter wechselt die Seite).

- **Die Seitenleiste lässt sich jetzt auch am Desktop einklappen.** Ein Knopf in der Kopfzeile schiebt sie weg, der Inhalt nutzt dann die volle Breite; die Wahl bleibt gemerkt (localStorage) und übersteht den Seitenwechsel. Ausgeklappt ist der Standard, damit vor dem Start von Alpine kein Flackern entsteht; eingeklappt überschreibt es per `important`-Modifier. Am Handy bleibt der bisherige Drawer-Knopf. Gegen die laufende App geprüft (ein-/ausklappen, Persistenz über Neuladen).

### Fixed

- **Ein Admin konnte die Kundensuche nicht öffnen.** `CustomerController::search()` warf jeden Admin (Rolle `IS_ADMIN`) hart auf `/admin` – und genau diese Umleitung war zugleich der Weg, über den Admins nach dem Login im Admin-Dashboard landeten. Die Weiche steht jetzt sauber in `RedirectIfAuthenticated`: Der Login schickt Admins weiterhin direkt ins Admin-Dashboard, ein direkter Aufruf der Kundensuche zeigt sie aber. So kann ein Admin Kunden suchen und in deren Dokumentation springen. Gegen die laufende App geprüft; ein Test sichert den Direktaufruf, die bestehenden Login-Weichen-Tests bleiben grün.

- **Der Standortfilter wirkte nicht mehr auf die Gerätelisten.** Seit die Listen über `App\Livewire\ObjektListe` laufen, wurde der in der Seitenleiste gewählte Standort dort nie angewandt (nur die alten Controller mit `getFilteredQuery` taten das) – die Liste zeigte alle Geräte des Kunden, egal welcher Standort gewählt war. `ObjektListe` filtert jetzt mit derselben Regel: nur bei einem gültigen Standort dieses Kunden und nur, wenn das Model eine `site_id`-Spalte führt. Gegen die laufende App geprüft (München → leer, Hamburg → Server da); zwei Tests dafür, inkl. Wächter, dass ein fremder Standort die Liste nicht leerfiltert.

- **Der Standort-Umschalter in der Seitenleiste warf einen Alpine-Fehler.** Beim CSP-Umbau war dem `x-input.select` ein eigenes `x-data` mitgegeben worden – das stahl der Komponente ihren `x-ref` auf das native `<select>`, sodass deren `lesen()` ins Leere griff (`Cannot read properties of undefined (reading 'options')`). Das `x-data` ist wieder entfernt; `x-on:change` läuft in der vorhandenen Instanz der Komponente. In der Testsuite unsichtbar, weil sie kein Alpine ausführt – in der Konsole der laufenden App gefunden.

### Security

- **Die CSP erlaubte beliebiges Inline-JavaScript.** `script-src` trug `'unsafe-inline'` — eingeschleustes `<script>` oder ein `onclick=`-Handler wäre durchgelaufen. Jetzt trägt jede Antwort eine Nonce (`SicherheitsHeader` erzeugt sie je Anfrage, gibt sie an Vite und die Blades), und `script-src` steht auf `'self' 'unsafe-eval' 'nonce-…'` ohne `'unsafe-inline'`: Nur noch unsere eigenen, mit der Nonce versehenen Skripte laufen, kein eingeschleustes.
  - `'unsafe-eval'` bleibt bewusst: Alpine wertet seine Ausdrücke zur Laufzeit über `new Function()` aus. Eine strengere Regel bräuchte Alpines CSP-Build und ein Umschreiben aller `x-data`/`@click`-Ausdrücke — großer Umbau, eigener Schritt. Der Gewinn hier ist, dass eingeschleustes Inline-JS geblockt ist; Alpines `@click` läuft weiter, weil das echte Listener sind, keine HTML-Handler.
  - Die fünf eigenen Inline-`<script>` (Theme-Umschalter in den Layouts und der assetfreien Fehlerseite) tragen jetzt die Nonce. Sechs rohe `on*=`-Handler (Rollen-Rechte, Benutzermenü, Standort-Umschalter, Fehlerseite) sind auf Alpine-Listener bzw. `addEventListener` umgestellt — sie hätten unter der Nonce-CSP nicht mehr gefeuert.
  - Gegen die laufende Oberfläche geprüft: Login, Admin-Dashboard, Rollen-Rechte-Formular laden ohne CSP-Verstoß in der Konsole; der umgestellte Zeilen-Umschalter im Rechte-Raster funktioniert. Zwei neue Tests sichern die Nonce in `script-src` und dass Header und Inline-Skript dieselbe tragen.

- **Persönliche API-Token liefen nie ab.** `AdminApiToken` legte sie ohne Frist an (`sanctum.expiration` ist `null`) - ein solcher Token spricht mit den Rechten seines Benutzers und liegt im Skript, das ihn nutzt. Neue Token brauchen jetzt eine Frist (Pflichtfeld, vorbelegt aus `custom.api_token.gueltigkeit_tage_standard`), die als dritter Parameter an `createToken` geht; Sanctum weist einen abgelaufenen Token danach von selbst ab. Bestehende Token ohne Frist laufen als Altbestand weiter und sind in der Liste so gekennzeichnet, die jetzt auch das Ablaufdatum zeigt. Vier neue Tests, darunter die Abweisung eines abgelaufenen Tokens an der API.

- **Auch BMC-, DSRM- und die übrigen Gerätegeheimnisse standen im Klartext im DOM.** Der Kennwort-Fix vom Vortag deckte nur die Zugangsdaten-Kacheln ab; dieselbe Lücke bestand über die geteilten Bausteine `x-table.datarow` (alle Login-/Kennwortlisten: `logingeneral`, `loginwebsite`, `wifi`, `aduser`, `dyndns`, dazu die DSRM-Passwörter der AD-Domänen) und `x-minitablecard` (BMC-Passwort am Server, USC-PIN und Cloud-Backup-Passwort an der Firewall, Verschlüsselungscode an der SecurepointUMA). In den Listen lagen damit reihenweise alle Werte auf einmal im ausgelieferten HTML, nur per JavaScript verdeckt.
  - Ein neuer, allgemeiner Baustein `App\Livewire\GeheimFeld` holt diese Werte erst auf Klick über den Server - dieselbe Ansicht, dasselbe Recht (`viewAny` des jeweiligen Modells), derselbe Protokolleintrag (`kennwort_angesehen`, ohne den Wert) und dieselbe Bremse wie das Zugangsdaten-Kennwort. Modell, Id und Feld sind `#[Locked]`, das Feld wird gegen `secret_columns` geprüft.
  - `datarow` bekam dafür einen `geheim`-Schlüssel (`[Modell, Feldname]`), `minitablecard` eine optionale `modell`-Prop mit einer Karte der eindeutigen Geheim-Labels. Aufrufer ohne Modell (z. B. der PDF-Export) bleiben unberührt.
  - Auch das SecurepointUMA-Gerätepasswort (Label „Passwort") läuft on-demand. Das Label ist mehrdeutig - es steht anderswo für die Fernwartung -, greift hier aber nur, weil die Fernwartungs-Karten bewusst kein Modell an die Komponente reichen.
  - **Fernwartung bewusst ausgenommen:** Deren Kennwort steckt ohnehin im „Verbinden"-Link auf derselben Seite - es dort zu maskieren wäre Theater, solange der Link es trägt. Das gehört zu einem eigenen Schritt.
  - Sieben neue Tests decken Recht, Feld-Whitelist, Protokoll, Bremse und den Listen-Render (Firewall und SecurepointUMA) ab.
  - Beim Aufdecken sprang die Spalte, weil offen ein zweiter Knopf (Kopieren) dazukam und das Feld inhaltsbezogen breit war. Jetzt stehen in beiden Zuständen dasselbe Feld in fester Breite und dieselben zwei Knöpfe. Kopieren geht dabei **ohne Aufdecken**: Zugeklappt holt der Server den Wert einmalig in die Zwischenablage (protokolliert und gebremst wie das Anzeigen), er landet nie sichtbar im DOM. Drei weitere Tests dafür.

## 26.09.21

### Security

- **Die Sicherung hob die Verschlüsselung der Zugangsdaten wieder auf.** `config/backup.php` sicherte das ganze Projektverzeichnis, also auch die `.env` mit dem `APP_KEY` — und der ist der Schlüssel, mit dem die Kennwörter in der Datenbank verschlüsselt sind. Datenbank-Abzug und Schlüssel lagen damit im selben Archiv: Wer die Sicherung hatte, hatte den Tresor offen. Die `.env` (und `auth.json`) sind jetzt aus dem Backup ausgeschlossen; der `APP_KEY` gehört getrennt gesichert.
  - Der Datenbank-Abzug selbst enthält weiterhin alle Kundendaten. Deshalb weist der Kommentar an `BACKUP_ARCHIVE_PASSWORD` in `.env.example` jetzt darauf hin, dass ein Archivkennwort trotz des Ausschlusses gesetzt gehört — es ist die zweite Verteidigungslinie, nicht die einzige.

- **Kennwörter standen im Klartext im ausgelieferten HTML jeder Geräteliste.** Das „Auge" an einem Kennwortfeld war reines JavaScript — der Wert lag längst im DOM. Wer eine Liste öffnete, hatte damit alle darin gezeigten Kennwörter, ohne einen Klick, ohne dass es irgendwo stand; ein Nur-Lese-Kunde ebenso. Auf einer einzigen Serverliste waren das dreißig Kennwörter auf einmal. Jetzt trägt das Feld nur noch die Verknüpfung: Ein neuer Livewire-Baustein (`App\Livewire\KennwortFeld`) holt den Wert erst auf Klick über den Server.
  - Der Abruf prüft dasselbe Recht wie die Liste (`logingeneral_viewAny` bzw. `sshkey_viewAny`), schreibt einen Protokolleintrag (`kennwort_angesehen`, den Wert enthält er nie) und läuft gegen eine Bremse von `custom.kennwort.ansehen_je_minute` (30) je Benutzer — hundert Kennwörter in einer Minute ist ein Skript, keine Arbeit.
  - Die Verknüpfungs-Id ist `#[Locked]`: Der Browser kann sie nicht gegen eine fremde austauschen, es kommt nur heraus, was ohnehin auf der Seite stand. Das Bearbeiten-Formular holte seinen Kennwortverlauf schon vorher auf Klick — nur die Listen taten es nicht.
  - Ein bestehender Test verlangte ausdrücklich den Klartext in der Liste; er verlangt jetzt dessen Abwesenheit. Sechs neue Tests decken Anzeige, Recht, Protokoll und Bremse ab.

- **Den Antworten fehlten die Schutz-Header, und das Sitzungs-Cookie war nicht als „nur über HTTPS" markiert.** Eine neue Middleware (`App\Http\Middleware\SicherheitsHeader`) setzt auf jede Antwort `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` und eine Content-Security-Policy. Die vier ersten sind ohne Risiko; die CSP ist bewusst keine strenge Skript-Positivliste, weil Alpine `unsafe-eval` und Livewire wie Alpine Inline-Handler brauchen — ihr Wert liegt im Verbot fremder Herkünfte (`default-src 'self'`, `frame-ancestors 'none'`, `form-action 'self'`, `base-uri 'self'`, `object-src 'none'`). Eingeschleustes HTML kann damit keine Daten an einen fremden Server schicken und niemand die Seite einrahmen.
  - Gegen die laufende Oberfläche geprüft: Login-Seite lädt unter aktiver CSP ohne einen einzigen Konsolenfehler, Alpine und die Livewire-Runtime laufen. Im lokalen Betrieb nimmt die CSP zusätzlich den Vite-Entwicklungsserver auf, sonst bräche der Live-Reload.
  - Das `Secure`-Flag am Sitzungs-Cookie greift jetzt schon, sobald `APP_URL` auf `https://` steht — nicht erst bei `APP_ENV=production`. Eine Installation unter einer https-Adresse ist öffentlich erreichbar, auch wenn sie sich „staging" nennt; vorher wanderte das Cookie dort ungesichert. Drei neue Tests sichern die Header und die CSP ab.

- **Agent-Token liefen nie ab.** Ein Token, der auf jedem dokumentierten Rechner im Klartext liegt, war ein Dauerzugang — nur ein Löschen von Hand beendete ihn. Neue Token brauchen jetzt eine Frist (`expires_at`), die Anmeldung weist einen abgelaufenen Token ab. Bestehende Token bleiben als Altbestand gültig, sonst wären mit der Migration alle laufenden Agenten schlagartig ausgefallen; in der Liste sind sie als „unbegrenzt (Altbestand)" gekennzeichnet.
  - Ein **Erneuern**-Knopf wechselt den Klartext an Ort und Stelle: neuer Wert, neue Frist, der alte ab sofort ungültig — Kunde, Standort und Name bleiben. Der Weg für einen verbrannten oder ablaufenden Token, ohne die Zuordnung neu einzurichten. Die Token-Liste zeigt jetzt auch Ablaufdatum und ob ein Token abgelaufen ist.
  - Vorgabefrist über `custom.agenten_token.gueltigkeit_tage_standard` (365 Tage). Acht neue Tests decken Abweisung, Altbestand, Pflicht-Validierung, Erneuern und die Anzeige ab; datenbanknah zusätzlich per tinker gegen MySQL geprüft (Cast und `istAbgelaufen`).

## 26.09.20

### Changed

- **33 Schriftdateien lagen unbenutzt im Quelltext.** Die Originale von DIN Pro und Cocon Pro, dazu ein ganzer DomPDF-Schriftcache in `public/fonts` — Reste aus der Zeit, als dort das Cache-Verzeichnis lag. Seit der PDF-Export auf Space Grotesk steht, verweist nichts mehr darauf: weder Code noch Konfiguration, weder `.env` noch Docker, und `font_dir` zeigt längst auf `storage/fonts`. Die einzigen Treffer einer Suche nach „CoconPro" und „DINPro" standen in den Cache-Dateien selbst. Rund 1 MB weniger im Repository; übrig bleiben die zehn `woff2` der Oberfläche und die drei `ttf` fürs PDF.
  - Belegt statt behauptet: PDF mit vollständig geleertem Schriftcache erzeugt. Er baut sich nur noch mit Space Grotesk auf, kein Eintrag für CoconPro oder DINPro — und das Blatt sieht aus wie vorher, in derselben Zeit.
  - Dabei ist das gebaute CSS um 2,5 KB geschrumpft. Tailwind liest `storage/framework/views` mit, und dort lagen noch übersetzte Fassungen längst gelöschter Vorlagen — vor allem das Modal aus dem Breeze-Bestand. 23 Selektoren weniger, keiner hinzugekommen; jeder einzelne nachgeprüft, ob ihn noch etwas braucht.

- **Der Queue-Worker starb nach jedem einzelnen PDF.** `queue:work` hat `--memory=128` als Vorgabe, ein Export-Auftrag liegt darüber — der Beispielkunde kommt auf 164 MB. Der Worker prüft seinen Verbrauch **nach** jedem Auftrag und beendet sich mit Code 12 (`EXIT_MEMORY_LIMIT`), wenn er darüber liegt. Das erste PDF wurde also fertig, jedes weitere blieb liegen und wartete auf den nächsten Minutenlauf: Bei drei wartenden Exporten dauerte es drei Minuten statt zehn Sekunden. Der Zeitplan in `routes/console.php` gibt jetzt `--memory=512` mit.
  - Nachgemessen, zwei Aufträge in der Schlange: ohne die Angabe wird einer verarbeitet und einer bleibt liegen, mit ihr beide im selben Lauf.
  - Die 512 sind kein Bedarf, sondern Luft. Der Auftrag setzt sein eigenes `memory_limit` ohnehin auf 1G, damit auch ein Kunde mit vielen Serverschränken durchläuft; die Zahl im Worker entscheidet nur, ab wann er sich für verbraucht hält.
  - `DEPLOYMENT.md` zieht nach. Dort stand als Alternative zur Cron-Zeile ein systemd-Dienst mit blankem `php artisan queue:work` — der wäre nach jedem PDF gestorben.

- **Die Anwendung lief seit Juli in der Systemschrift des jeweiligen Rechners — Space Grotesk war nie zu sehen.** Die fünf eingecheckten `woff2` sind ausschließlich der Ausschnitt `latin-ext`: 333 Zeichen wie `Ā`, `Ș` und `₽`, aber kein `A`, kein `a`, keine Ziffer und kein Umlaut. Der Ausschnitt `latin` fehlte schlicht. Zu bemerken war das nicht, weil eine Systemschrift eben auch nach Schrift aussieht — nur eben auf jedem Rechner nach einer anderen. Jetzt liegen beide Ausschnitte je Schnitt daneben, getrennt nach `unicode-range`: Steht auf einer Seite kein osteuropäischer Name, bleibt die zweite Datei ungeladen.
  - **Und selbst mit den richtigen Dateien wäre jedes Fett gefälscht gewesen.** Jede Datei trug ihren eigenen Familiennamen (`SpaceGrotesk-Bold` und so fort) und keine einen `font-weight`. Damit stand in jeder Familie genau ein Schnitt, und der galt als der normale: `font-semibold` fand keinen 600er, nahm den einzigen vorhandenen und ließ den Browser das Fett ausrechnen. So liefen 131 Stellen — `font-semibold` 88-mal, `font-medium` 43-mal. Die gezeichneten Schnitte lagen die ganze Zeit daneben und waren nur über `font-CoconPro` und `font-DINPro-bold` erreichbar. Jetzt heißen alle fünf `Space Grotesk` und unterscheiden sich im Gewicht.
  - Die Klassennamen aus der DIN-Pro-Zeit bleiben — sie stehen an rund neunzig Stellen. Sie benennen jetzt einen Schnitt statt einer eigenen Familie. `--font-sans` trägt die Schrift zusätzlich ans `<html>`, damit auch greift, was keine eigene Schriftklasse hat.

- **Der PDF-Export sah aus wie ein anderes Produkt.** Er trug noch DIN Pro und Cocon Pro, während die Oberfläche längst auf Space Grotesk stand — und er ist das Stück, das beim Kunden landet. Jetzt dieselbe Schrift, in drei festen Schnitten als TTF: DomPDF lädt aus einem `@font-face` ausschließlich Quellen im Format `truetype` und übergeht alles andere stillschweigend. Die `woff2` der Oberfläche wären dort ohnehin falsch, weil sie nach Zeichenbereich geteilt sind und DomPDF kein `unicode-range` kennt.
  - Der 700er ist mit angemeldet, obwohl das Blatt ihn heute nirgends anfordert. Ohne ihn fiele ein späteres `<strong>` auf DomPDFs Standardschrift zurück, und zwar nur an dieser einen Stelle.
  - Die Ecken waren mit 6 px runder als jede Karte der Anwendung (`rounded-xl` sind 4 px) und der Kartenkopf lag auf `#f3f6fb` — einem Blau, das in keinem Token steht. Beides zieht nach. Die Farben bleiben feste Werte, weil DomPDF keine CSS-Variablen auflöst; sie stehen jetzt einmal mit ihren Tokennamen daneben, damit eine Änderung am Token nicht unbemerkt am Blatt vorbeiläuft.

- **Zwei Fehlermeldungs-Stile standen nebeneinander, und die Anmeldeseite trug den älteren.** `x-input.error` war `text-red-600` ohne Dunkelfassung, ohne Zeichen und ohne `aria-live` — rot auf dunklem Grund liest sich schlecht, und ein Vorleseprogramm bekam von der Meldung nichts mit. Betroffen waren ausgerechnet Anmeldung, Einladung, Kennwort-Zurücksetzen und das ganze Profil. Die 24 Aufrufstellen laufen jetzt über `x-input.fehler`, die Komponente ist entfernt.
  - Dafür kennt `x-input.fehler` jetzt zwei Wege zur Meldung: `feld="name"` aus dem Standardbeutel wie bisher, und `:messages` für die Formulare mit eigenem Fehlerbeutel. Profil und zweite Stufe teilen sich eine Seite und brauchen deshalb je einen eigenen; `@error` liest nur den Standardbeutel und fände dort nichts.
  - `art="banner"` ist die Fassung über einem Formular statt unter einem Feld — dieselbe Kiste wie `x-input.fehlerliste`. Auf der Anmeldeseite hängt „Diese Anmeldeinformationen stimmen nicht überein" an keinem einzelnen Feld und darf nicht als kleine Zeile im Nichts stehen.
  - Mehrere Meldungen je Feld gehen nicht mehr verloren: `x-input.error` zählte sie als Liste auf, `@error` allein hätte nur die erste gezeigt.

- **Die Fläche, auf der ein Abschnitt steht, stand 52-mal von Hand im Quelltext.** Immer dieselben sieben Klassen — und die Maße liefen bereits auseinander: `p-3`, `p-4`, `p-5`, `p-8` und `p-10` nebeneinander, ohne dass ein Unterschied dahinterstand. Jetzt `x-panel` mit vier Abstufungen, und jede hat einen Grund: `keins` für eine Tabelle, die ihren Abstand in den Zellen mitbringt; `eng` für die Leiste über einer Liste; `normal` für den Regelfall; `weit` für die Seite, die leer ist und das sagt.
  - `x-card` und `x-table.main` bauen darauf auf. Eigen ist an der Gerätekarte nur noch, was darin geschieht — der Kopf mit Trennlinie und der Satz in Spalten.
  - Nicht angefasst: die beiden Kennzahl-Kacheln auf der Admin-Startseite. Die sind eine eigene Sache und gehören zu `x-adminkachel`, nicht hierher.

- **Der quadratische Knopf, der nur ein Zeichen trägt, stand neunmal in acht Dateien.** Stift, Mülleimer, Pfeil nach unten — jedes Mal dieselben zwanzig Klassen, und auch die liefen schon auseinander: mal `h-9 w-9`, mal `w-9 h-9`, mal mit `transition-colors` und mal ohne. Jetzt `x-input.symbolknopf`; `href` macht ein `<a>` daraus statt eines `<button>`, weil der Stift in den Admin-Listen auf eine eigene Seite führt und der in den Gerätelisten ein Livewire-Modal öffnet.
  - **Einen sichtbaren Fokusring hatte genau einer der neun.** Wer mit der Tastatur durch eine Tabelle geht, sah an den anderen acht nicht, wo er gerade steht. Jetzt tragen alle denselben.
  - Der Titel steht als `title` **und** als `aria-label` am Knopf. Darin steht nur eine Zeichnung, und die hat für ein Vorleseprogramm keinen Namen — ohne das Label kündigte es „Schaltfläche" an und sonst nichts.

- **Neues Logo.** Eine aufgeklappte Mappe mit Schloss, dahinter die Papiere — als Bild und nicht als Zeichnung im Quelltext, weil das Motiv ein Bild ist und eine Nachzeichnung davon eben nicht dieses Logo wäre.
  - **Zwei Fassungen derselben Datei.** Das Navy des Logos (`#0d1e35`) ist fast genau die Farbe der dunklen Kopfleiste — dort wäre nur das Blau übrig geblieben. `logo-hell.png` ist dieselbe Zeichnung mit aufgehelltem Navy, aus dem Original erzeugt und nicht neu gezeichnet; die Seite schaltet per `dark:` um.
  - Das Favicon liegt als `favicon.png` mit weißer Kachel: Ohne sie verschwindet das dunkle Navy auf einer dunklen Browserleiste. Das frühere `logo.svg` ist entfallen.
  - Der blaue Badge hinter dem alten Motiv ist weg — das neue Logo bringt sein eigenes Blau mit, in einem blauen Quadrat stießen beide aufeinander.
  - Preis der Bildfassung: rund 60 KB für die drei Dateien gegenüber 1,2 KB für das frühere SVG, und bei sehr kleinen Größen weniger scharf als ein Vektor. Der Test, der das eingebaute Motiv festhält, prüft jetzt **beide** Fassungen — fehlt die helle, sähe man im Hellen nichts davon.

- **Beim Bearbeiten einer Rolle tat „Alle auswählen" im Admin-Kasten nichts.** Der Haken setzte sich, die neun Rechte darunter blieben leer. Er sucht sein Ziel über `closest()` — also von sich aus nach oben —, und `data-admin-block` saß am Raster *unter* der Kopfzeile, in der er steht. Damit war es ein Geschwister und kein Vorfahre: `closest()` lieferte `null`, der Aufruf warf, und zu sehen war davon nichts. Das Attribut sitzt jetzt am ganzen Kasten.
  - Der Haken über der Rechte-Matrix war davon nicht betroffen — der fand sein `data-perm-root` immer.
  - Ein Test hält beide Beziehungen fest, und zwar die, auf die es ankommt: Jeder Haken muss **innerhalb** des Elements liegen, nach dem er sucht. Gegen den vorherigen Stand fällt er durch.

- **Das Benutzermenü oben rechts ist kleiner und aufgeräumt.** Das Zeichen war mit 40 px so hoch wie der ganze Knopf daneben, während dessen Symbol nur 20 px misst — es wirkte doppelt so schwer wie seine Nachbarn, obwohl es dieselbe Rolle hat. Jetzt ein 32-px-Kreis mit einem 20-px-Zeichen darin: dieselbe Strichstärke wie Sprache und Erscheinungsbild, nur rund.
  - Die Klappliste trägt die Flächen der übrigen Blätter — Rahmen, Karte, kräftiger Schatten. Vorher war sie im Dunkeln `gray-700` und damit **heller** als alles, worüber sie lag. Die Einträge haben ein Zeichen vor dem Wort, und „Abmelden" steht abgesetzt und in Rot: Es ist nicht dasselbe wie irgendwohin wechseln.
  - Sie lief außerdem bis an den Fensterrand, während der Knopf 20 px davor sitzt — Flowbite zentrierte sie unter dem Knopf und klemmte sie dann an den Rand. Mit `bottom-end` endet sie bündig mit ihm.
  - **Im Kopf steht jetzt Name und Benutzername, nicht Name und E-Mail.** Die Adresse ist optional und bei vielen Zugängen leer; dort stand dann eine leere Zeile. Der Benutzername ist immer da — und er ist das, womit man sich anmeldet.
  - **Der Block stand dreimal im Quelltext** (`navigation`, `navigation-simple`, `admin/navigation`) und war bereits auseinander: Eine Fassung hatte längst `rounded-lg`, Rahmen und `shadow-lg`, die anderen noch `rounded` und `shadow-sm`. Jetzt eine Komponente mit einem Schalter für den Adminbereich, wo der erste Eintrag zurück zur Kundenauswahl führt statt hinein in die Administration.
  - Der Sprachumschalter daneben hat dieselbe Fläche bekommen — sonst lägen zwei verschieden aussehende Menüs nebeneinander.

- **Profil, Rustdesk-Suche und Changelog ziehen nach.** Damit tragen alle eigenständigen Seiten — die ohne Seitenleiste — dieselbe Sprache: Millimeterpapier, Schriftkopf, Versalien auf Monospace, scharfe Ecken. Die Seiten mit Seitenleiste bleiben, wie sie sind; sie haben ihre eigene, stimmige Sprache aus Tabellen und Karten.
  - **Das Profil ist ein Blatt statt vier loser Karten.** Es ist eine Seite über einen Zugang, nicht vier Seiten. Dabei fiel auf, dass der `<x-slot name="header">` dort stillschweigend verfiel: `layouts/empty` rendert nur den Hauptslot, einen `header` gibt es nicht. Außerdem standen „Profile Information", „Email" und „Password" als **englische** Quellstrings im Blade — `lang/de.json` kennt keinen davon, sie erschienen also wörtlich englisch in der deutschen Oberfläche.
  - **Die Rückfrage vor dem Kontolöschen war die letzte Stelle mit dem Modal aus dem Breeze-Bestand** — dessen Karte trug kein `dark:bg` und blieb im Dunkelmodus weiß. Sie läuft jetzt über `x-loeschdialog` wie alle anderen; dafür hat der einen Slot für zusätzliche Felder bekommen, denn hier gehört das eigene Kennwort mit hinein. `components/modal.blade.php` und `components/input-error.blade.php` sind damit unbenutzt und entfernt — die letzten beiden Breeze-Reste.
  - **Die Rustdesk-Suche war am weitesten zurück:** Tabellenkopf im Dunkelmodus invertiert (heller Balken auf dunkler Seite), Suchfeld `dark:bg-gray-200`, also hellgrau im Dunkeln.
  - **Sie sucht jetzt auch nach Gerätenamen.** Vorher traf die Suche nur den Kundennamen — wer „SRV-DC01" eintippte, bekam nichts und hielt das Gerät für nicht eingerichtet. Wer etwas fernwarten will, kennt meist den Gerätenamen und nicht den des Kunden.
  - **„Verbinden" ist ein Knopf und sieht auch so aus.** Er war ein blasser Textlink — ausgerechnet das eine, was man auf dieser Seite tut. Die Variante `label` von `x-remote.button` hat genau einen Nutzer, deshalb trägt sie jetzt dieselben Klassen wie jeder andere Knopf der Anwendung.
  - **Der Changelog stand ohne Karte da** — ausgerechnet die Seite, an der die Versionsnummer im Schriftkopf hängt. Dazu setzte `.markdown` in `app.css` die CSS-Farbwörter `darkgray` und `gray` fest: in hell wie dunkel dasselbe Grau, die gliedernden Überschriften schwächer als der Text darunter. Jetzt Projektfarben mit Dunkelfassung, die Datumsmarken in Versalien auf Monospace wie die Schriftköpfe.

- **Die globale Suche ebenso.** Dasselbe Blatt wie die Kundensuche daneben, die Treffer nach Objektart gruppiert: Die Art ist die Abschnittsüberschrift, wie eine Baugruppe auf einer Zeichnung. Rechts an der Zeile steht der Kunde — dieselbe IP gibt es in jedem Netz einmal, und ohne ihn weiß man nicht, wessen Gerät man gerade anklickt.
  - **Je Objektart wurde bei zwanzig Treffern stillschweigend abgeschnitten.** Wer den einundzwanzigsten Server suchte, hielt ihn für nicht vorhanden. Die Abfrage holt jetzt einen mehr als sie zeigt — dasselbe Vorgehen wie in der Kundensuche —, und die Gruppe sagt „weitere vorhanden". Zwei Tests halten das fest: einer bei einundzwanzig Treffern, einer bei genau zwanzig, damit der Hinweis nicht auch dann erscheint.
  - Unter zwei Zeichen wird nicht gesucht. Das steht jetzt da: Vorher sah ein einzelner Buchstabe ohne Liste aus wie „nichts gefunden".
  - Im Schriftkopf steht rechts die Trefferzahl, wie bei der Kundensuche die Stückzahl.

- **Die Kundensuche trägt jetzt dieselbe Sprache wie die Anmeldeseite.** Millimeterpapier als Untergrund, Schriftkopf mit Versalien auf Monospace, scharfe Ecken, die Treffer als technische Liste. Sie stand bis eben auf der alten Hülle — Verlaufs-Badge, `rounded-2xl`, eigener Farbverlauf. Das ist die erste Seite nach der Anmeldung; sprang sie dort ins alte Aussehen zurück, war der Umbau der Tür davor vergeblich.
  - **Bewusst ohne Netzplan dahinter.** Auf der Anmeldung sagt er etwas — das steckt hinter der Tür. Hier wäre er dieselbe Zeichnung ein zweites Mal, und über der Karte steht ohnehin schon die Navigationsleiste.
  - Im Schriftkopf steht rechts, wie viele Kunden es überhaupt gibt — wie die Stückzahl auf einer Zeichnung. Mit derselben Einschränkung wie die Suche: Ein auf einen Kunden festgelegter Nutzer zählt nur seinen eigenen, sonst verriete schon die Zahl, wie viele andere es gibt.
  - **Vor der ersten Eingabe steht dort nicht mehr „Keine Suchergebnisse".** Es wurde ja noch nichts gesucht. Jetzt sagt die Karte, was zu tun ist; „kein Kunde mit diesem Namen" kommt erst, wenn wirklich nichts passt.
  - Der Ort steht klein und gedeckt unter dem Namen statt mit Gedankenstrich dahinter: Er unterscheidet zwei gleich heißende Kunden, ist aber nicht das, wonach jemand sucht.
  - Alle drei Suchen — Kunden, global, Rustdesk — stehen auf derselben Breite. Die Kundensuche war schmaler; beim Wechseln sprang die Karte, obwohl es dasselbe Blatt sein soll.

### Added

- **Benutzer lassen sich sperren.** Ein Haken im Bearbeiten-Formular, direkt unter „Zweite Stufe der Anmeldung verlangen". Gesperrt heißt an drei Stellen gesperrt: keine Anmeldung mehr, die laufende Sitzung endet beim nächsten Aufruf, und API-Token werden abgewiesen. Ohne den mittleren Punkt wäre es eine halbe Maßnahme — wer gerade angemeldet ist, bliebe sonst bis zum Abmelden drin, unter Umständen tagelang, und genau der Fall, in dem gesperrt wird, ist der, in dem das nicht reichen darf.
  - **Gesperrt und nicht gelöscht:** An einem Benutzer hängen Protokolleinträge, und ein gelöschter Benutzer macht aus „Rita hat den Serverschrank geändert" ein „jemand". Wer das Haus verlässt, wird gesperrt — was er getan hat, bleibt lesbar.
  - Ein Zeitstempel (`deactivated_at`) statt eines Schalters: „seit wann" ist die Frage, die später jemand stellt. Das Formular zeigt ihn an, ein erneutes Speichern setzt ihn nicht zurück.
  - **Den eigenen Zugang kann niemand sperren.** Sonst fährt man sich selbst aus: Die Sitzung endet beim nächsten Aufruf, und anmelden geht dann auch nicht mehr. Derselbe Grund, aus dem der Löschen-Knopf an der eigenen Zeile fehlt.
  - Die Benutzerliste bekommt eine Spalte „Zugang" (Haken oder Kreuz), und die Zeile eines gesperrten Zugangs tritt zurück — lesbar, aber nicht das, wonach man sucht.
  - Die Meldung an der Anmeldemaske nennt den Grund beim Namen. Wer das richtige Kennwort hat, weiß ohnehin, dass es den Zugang gibt; „Zugangsdaten falsch" schickte ihn nur los, ein Kennwort zu suchen, das er gar nicht verloren hat. Bei falschem Kennwort bleibt es bei der gewohnten Meldung — die Sperre verrät sich dort nicht.

### Fixed

- **Ein abgewiesener Anmeldeversuch stand als erfolgreiche Anmeldung im Protokoll.** Die Sperrprüfung saß zuerst hinter `Auth::attempt()` — und das meldet bei richtigem Kennwort bereits an und feuert das Login-Ereignis. Daran hängt `AnmeldungProtokollieren`: `last_login_at` wurde gesetzt und „Angemeldet" ins Protokoll geschrieben. Das nachgeschobene `logout()` nahm die Sitzung zurück, den Eintrag aber nicht. Jeder Versuch eines Gesperrten hinterließ so eine Anmeldung, die nie stattgefunden hat — ausgerechnet in dem Protokoll, dessen Erhalt der einzige Grund ist, einen Zugang zu sperren statt zu löschen. Geprüft wird jetzt **vor** der Anmeldung, über `Auth::validate()`; der zweite Hash-Durchlauf fällt nur bei gesperrten Zugängen an.
- **Die zweite Stufe ließ einen zwischenzeitlich Gesperrten herein.** Die Anwendung hat zwei Eingänge in eine angemeldete Sitzung, die Prüfung stand nur im ersten. Wer zwischen Kennwort und Einmalcode gesperrt wurde, kam durch: gültiger „angemeldet bleiben"-Cookie, ein verbrauchter Wiederherstellungscode, ein Eintrag „Angemeldet". Dass die Middleware ihn beim nächsten Aufruf wieder hinauswarf, war kein Ersatz. Die Prüfung steht jetzt in beiden Eingängen, und zwar **vor** der Codeprüfung — sonst ist der Zettel-Code schon verbraucht, wenn die Sperre auffällt.
- Die Middleware lief vor `SetLocale`, ihre Meldung stand deshalb immer auf Deutsch — auch für den, der die Oberfläche auf Englisch hat. Sie steht jetzt dahinter.
- Der Selbstschutz verwarf beim Abweisen alle übrigen Änderungen desselben Formulars. `withInput()` hält sie fest.

### Internal

- **Das Screenshot-Werkzeug räumt seine eigenen Anmeldungen jetzt selbst weg.** Es meldet sich je Sprache einmal an, und das stand danach im Aktivitätsprotokoll — auf `protokoll.png` und in „Letzte Aktivitäten" auf dem Admin-Dashboard. Beide Bilder zeigten dann das Werkzeug statt der Anwendung. Hinterher aufzuräumen half nicht: Die Anmeldung steht am Anfang des Laufs, die beiden Bilder entstehen am Ende — löschen und neu aufnehmen hieße wieder anmelden. Jetzt passiert es direkt nach dem Anmelden, eng gefasst auf das Ereignis `anmeldung` ab dem Start des Laufs.
  - Dabei fiel eine zweite Altlast auf: Das Werkzeug nahm einen `confirm()`-Dialog entgegen, den es seit dem Umbau der Löschen-Rückfrage nicht mehr gibt. Die Zeile war wirkungslos geworden.
- **Alle Screenshots neu aufgenommen**, in beiden Sprachen — sie zeigten noch das alte Logo, und die umgebauten Seiten (beide Suchen, Profil, Benutzerliste mit Zugang-Spalte) ihren früheren Stand.
  - **`agenten.png` lief dabei nie mit** — das Bild stand im README, aber nicht in der Liste des Werkzeugs. Es war seit dem 10. September stehengeblieben und zeigte noch das alte Logo und das alte, große Benutzersymbol. Jetzt in der Liste.
  - **Der Suchbegriff des Such-Screenshots war `srv`** — der trifft nur Server, und das Bild zeigte eine einzige Gruppe, während die Bildunterschrift „über alle Gerätetypen und Kunden hinweg" verspricht. Jetzt ein IP-Anfang, der Server, NAS, Computer und Switches trifft.
  - `NUR=search,agenten` zieht einzelne Bilder nach, statt alle achtunddreißig neu zu schreiben: Relative Zeitangaben („vor 1 Stunde") wandern sonst mit, und jeder Lauf ändert jede Datei.

- Die Sperre wurde nach dem Bau von mehreren Agenten parallel gegengeprüft — vier Blickwinkel, jeder Fund von drei Skeptikern zu widerlegen versucht. Zehn Funde haben das überstanden, acht nicht. Die vier oben stammen daher; die Testlücken ebenso: Der Weg über die zweite Stufe, die Datenrouten der API (geprüft war nur `/api/user`) und der Livewire-Weg über die eigene Update-Route hatten keinen Test. Alle vier neuen Wachen fallen gegen den vorherigen Stand durch — nachgestellt und geprüft.

## 26.09.19

### Changed

- **Jetzt sehen alle Gast-Seiten aus wie die Anmeldung.** Beim Umbau am 15. September zogen Anmeldung, zweite Stufe und Einladung auf den Netzplan — „Kennwort vergessen", „neues Kennwort" und die Kennwortabfrage blieben zurück. Wer auf einer davon landete, stand in einer anders aussehenden Software: eigene Logo-Badge mit fest verdrahteten Farben (`#4ea1ff`, `#051323`), eigener Verlauf und `rounded-2xl` — der einzige Radius-Ausreißer der Anwendung, deren Maßstab von 1 bis 6 px geht. Alle drei stehen jetzt auf `x-anmeldeblatt`, mit demselben Schriftkopf, denselben Feldbeschriftungen in Versalien und demselben Netzplan dahinter.
  - „Kennwort vergessen" und „neues Kennwort" waren dabei untereinander wieder wörtliche Kopien — dieselben dreißig Zeilen Hülle, zweimal. Genau die Sorte Kopie, die der Umbau hatte abschaffen sollen.
  - **Der Knopf unter den Gast-Formularen steckt jetzt in `x-input.button size="blatt"`.** Er stand dreimal wörtlich kopiert in den Blättern; mit den zwei neuen Seiten wären es fünf geworden. Die Anzeigeart (`flex`/`inline-flex`) ist dafür aus dem Sockel in die Größentabelle gewandert: Stünden beide zusammen im selben Klassenattribut, entschiede die Reihenfolge im gebauten CSS, welche gewinnt — dieselbe Falle, wegen der es `x-input.feldname` gibt.
  - **Die Kennwortabfrage stand noch auf dem Laravel-Breeze-Stand.** Sie brachte einen zweiten Satz Eingabe-Komponenten neben dem projekteigenen mit und drei fest verdrahtete englische Sätze — die standen auch in der deutschen Oberfläche auf Englisch, weil es für sie nie eine Übersetzung gab. Jetzt deutsch, mit Einträgen in `lang/en.json`.
  - Sechs Komponenten sind damit unbenutzt und entfernt: `auth-card`, `application-logo`, `primary-button`, `text-input`, `input-label`, `auth-session-status`. `input-error` bleibt — die Profil-Formulare benutzen es noch.

### Removed

- **Das E-Mail-Bestätigungsverfahren ist ganz raus.** Es war nie in Betrieb: `MustVerifyEmail` ist im Benutzermodell auskommentiert, die `verified`-Middleware kommt in keiner Route vor, und die Spalte `email_verified_at` legt keine Migration an. Übrig waren eine Seite, drei Routen, drei Controller, ein Cast auf die Spalte, die es nicht gibt, und eine unbenutzte Factory-State.
  - Dabei kam heraus, dass im Profil-Formular ein Formular ohne Knopf stand: Sein Absende-Knopf lag in einem `@if`, das nie zutraf, das Formular selbst aber davor — und zeigte auf `route('verification.send')`. Wäre die Route gefallen und das Formular stehengeblieben, hätte die Profilseite ab dann einen 500er geworfen.

### Changed

- **Die Rückfrage vor dem Löschen ist ein Blatt der Anwendung, kein `confirm()` des Browsers.** Der native Kasten zeichnet das Betriebssystem, nicht die Anwendung: Er sieht auf jedem Rechner anders aus, trägt oben den Namen der Domain, kennt weder Dunkelmodus noch die Schrift der Anwendung — und beide Knöpfe sehen gleich aus, obwohl einer davon etwas löscht. Jetzt eine Karte im Aussehen der Anwendung, mit rotem Löschen-Knopf und grauem Abbrechen daneben.
  - Der **Abbrechen**-Knopf bekommt den Fokus, nicht der rote: Wer den Dialog mit der Tastatur wegdrückt, soll dabei nichts löschen. Escape und ein Klick auf die Abdeckung tun dasselbe.
  - `x-teleport` an den `body`: Die Tabellen stehen in `overflow-x-auto`, ein fixiertes Element darin würde am Rand des Scrollrahmens abgeschnitten — sichtbar als halber Dialog.
  - Alle drei Stellen laufen über `x-loeschdialog`: die Tabellenzeile, die Löschen-Karte unter den Formularen und das Widerrufen eines Agent-Tokens. Der Satz beim Token lief dabei nie durch `__()` und stand fest auf Deutsch.

### Fixed

- **Ein Agent-Token ließ sich überhaupt nicht widerrufen.** Aufgefallen beim Ersetzen der Rückfrage — vorher hat offenbar nie jemand den Knopf bis zum Ende gedrückt: Die Agent-Routen laufen in `scopeBindings()`, Laravel sucht aus dem Parameter `{agentToken}` eine Relation `agentTokens` am Kunden, und die gab es nicht. Jeder Klick endete in einem 500er, der Token blieb stehen. Dieselbe Falle wie beim Ansprechpartner, zu der im Modell schon ein Kommentar steht — nur dass hier gar keine Beziehung da war. Zwei Tests gehen jetzt über die Route, weil genau die Auflösung der Kind-Bindung kaputt war und die nur unterwegs passiert.

### Changed

- **Die zweite Stufe steht in der Benutzerliste als Zeichen, nicht als Wort.** „eingerichtet" und „verlangt, offen" waren die längsten Texte der Tabelle und machten die Spalte breiter als ihr Inhalt wert ist; in einer Liste mit acht Spalten erfasst man ein Zeichen ohnehin schneller. Grüner Haken, bernsteinfarbene Uhr, grauer Strich — dieselbe Sprache wie beim EOL-Abzeichen, wo Bernstein ebenfalls „steht noch an" heißt.
  - **Drei Zeichen, nicht zwei.** Bei „verlangt, offen" ist der Zugang nicht geschützt, aber jemand hat entschieden, dass er es sein soll — das ist etwas anderes als „niemand verlangt es". Die vorhandene `x-statusicon` kennt nur an, aus und unbekannt, deshalb eine eigene `x-zweitestufe` und ein eigener Tabellenschlüssel.
  - Das Wort steht im `title` und im `aria-label`: Die Bedeutung darf nicht allein an Form und Farbe hängen. Ein Test hält fest, dass die drei Zustände unterscheidbar bleiben — er prüft die Attribute, nicht die bloßen Wörter, sonst würde er auch von Text anderswo auf der Seite grün.
- **Eine eingelöste Einladung bekommt einen grünen Haken.** Bisher endete sie im Nichts: Beim Einlösen wird `invited_at` geleert, damit sie nicht als offen stehen bleibt — danach sah ein Zugang, der eingeladen wurde und längst drin ist, genauso aus wie einer, der nie eine Einladung bekam. Beide zeigten „—". Der Zeitpunkt steht jetzt in einer eigenen Spalte `invitation_accepted_at`, gesetzt in dem Moment, in dem der Eingeladene sein Kennwort vergibt.
  - Dass der Link dabei **ungültig** wird, war schon so — der Broker löscht seine Zeile beim Einlösen. Geprüft war es nicht; jetzt hält ein Test fest, dass ein zweiter Versuch mit demselben Link abgewiesen wird und das zuerst gesetzte Kennwort stehen bleibt. Ein weitergeleiteter Link setzt damit niemandem ein zweites Kennwort.
  - Für Einladungen, die vorher eingelöst wurden, bleibt die Spalte leer — die zeigen weiter „—". Nachtragen ließe sich der Zeitpunkt nur raten, er ist nirgends mehr aufgehoben.
  - Der graue Strich heißt damit nicht mehr „nichts", sondern „nie eingeladen" — der Zugang kam auf anderem Weg.

- **Die Einladung ebenso — Zeichen und Datum nebeneinander.** Bernsteinfarbener Umschlag heißt „unterwegs, wartet", rotes Warndreieck „die Frist ist um, der Link trägt nicht mehr". Das Datum bleibt stehen: Bei einer offenen Einladung ist es die eigentliche Auskunft — „seit gestern" heißt warten, „seit drei Wochen" heißt nachfassen. Das Zeichen ersetzt nur das Wort davor, nicht die Zeile.

### Fixed

- **Auf der Benutzerliste lief der Name aus seiner Kachel heraus.** „Zuletzt hinzugefügt" zeigt dort keinen Zähler, sondern einen Namen — „Anke Brinkmann (Kunde)" brauchte bei `text-2xl` zwei Zeilen, der Kasten darunter war aber fest 40 px hoch. Die zweite Zeile stand dadurch auf der Kartenkante. Dasselbe auf der Rollenliste.
  - **Die Kacheln stecken jetzt in `x-adminkachel` und haben überall dieselbe feste Größe.** Vorher stand derselbe Block zwölfmal kopiert in neun Dateien — Karte, Beschriftung, Wert, jedes Mal von Hand. Zwölf Kopien bedeuten zwölf Stellen, die auseinanderlaufen, und genau das war passiert.
  - Für Namen gibt es `art="name"`: eine Stufe kleiner und mit engem Zeilenabstand, sodass zwei Zeilen in dieselbe Höhe passen wie eine große Zahl. Was auch dafür zu lang ist, wird nach zwei Zeilen gekürzt statt die Kachel zu dehnen — der ganze Name steht im `title`. Ein Name aus 73 Zeichen lässt die Kachel damit unverändert bei 122 px.
  - `ton="warnung"` und `ton="fehler"` färben die Beschriftung; die EOL-Übersicht braucht das, „ohne Support" ist etwas anderes als „Kunden Gesamt".

- **`changelog.md` wurde bei jedem gerenderten View von der Platte gelesen.** Die Versionsnummer im Schriftkopf kommt aus der obersten Überschrift dieser Datei, geholt hat sie ein `View::composer('*')` — und Blade-Komponenten sind Views: Eine Seite mit vierzig Komponenten las die Datei vierzigmal, samt Regex darüber. Sichtbar war davon nichts, messbar schon. Jetzt liest `App\Support\Changelog` sie einmal je Anfrage; das zweite, gleichlautende Parsing im `ChangelogController` ist mitgegangen.
  - Absichtlich kein Cache-Eintrag: Ein gecachter Wert überlebte das Bearbeiten des Changelogs, und die angezeigte Version wäre danach still falsch — bis jemand den Cache leert.
- **Zwei Blätter mit frisch getauschter Hülle hatte niemand auf „rendert überhaupt" geprüft.** Die Einladung hatte gar keinen Test, von der zweiten Stufe war nur der Fall abgedeckt, in dem sie zur Anmeldung zurückschickt. Beide sind jetzt drin — dazu eine Wache, die jede Gast-Seite ohne `x-anmeldeblatt` rot werden lässt. Dass die Hüllen auseinanderlaufen, ist ab jetzt ein Testfehler und keine Entdeckung in drei Monaten.
- Im Netzplan stand dieselbe Farbklasse an zwei Gruppen. Sie steht jetzt einmal an einer äußeren Gruppe, die inneren sagen nur noch, womit gemalt wird.

## 26.09.15

### Fixed

- **Auf schmalen Fenstern lief die Animation gar nicht.** Das laufende Paket steckte nur in der lesbaren Fassung des Netzplans, und die ist unter 1024 px ausgeblendet — unter Windows fällt man da schnell hinein, weil 1366 px Bildschirmbreite bei 150 % Skalierung nur 911 CSS-Pixel ergeben. Die Hintergrundfassung hat jetzt ihr eigenes Paket, das ab 1024 px verschwindet: Es läuft immer genau eines, an jeder Breite geprüft von 390 bis 1920 px.
- **Der Plan war stellenweise klein und unscharf.** Zwei Ursachen, beide behoben: Die Hintergrundfassung wurde per CSS-`scale()` vergrößert — Chrome skaliert dabei häufig das fertig gerasterte Bild statt neu zu zeichnen, und genau das sah man. Sie füllt ihre Fläche jetzt über `preserveAspectRatio="slice"`, also gezeichnet statt hochskaliert. Und die Haarlinien landeten beim Verkleinern unter einem Bildschirmpixel (0,8 px bei 1280): Linien sind von 1,25 auf 1,7 Einheiten kräftiger, Schriften von 13/11 auf 16,5/14, die Beschriftungen eine Kontraststufe deutlicher. Gemessen liegt die Linienstärke jetzt bei 1,1 px (1280), 1,3 px (1440) und 2,0 px (1920).
- **Der Netzplan hat eine Ebene mehr bekommen.** Gateway → Core-Switch → Verteilerschiene → drei Etagen-Switches (SW-EG-01, SW-1OG-01, SW-2OG-01, je mit Portreihen) → Zugangsschiene → vier VLANs, jetzt mit **VLAN 50 · VOICE** neben Server, Clients und WLAN → Patchfeld. Sechs Pakete laufen darüber, auf sechs verschiedenen Wegen.
  - Weil die Zeichnung dadurch breiter wurde, war sie in ihrer Spalte flacher geworden (725 × 491 statt 681 × 610 px bei 1440 px Fenster). Rand und Spalt sind bei großen Fenstern kleiner, damit sie den Platz zurückbekommt: 801 × 542 bei 1440, 1171 × 792 bei 1920.
- **Fünf Pakete auf fünf Wegen statt eines auf immer derselben Strecke.** Vom Gateway in den Core, über die Sammelschiene in die drei VLANs, vom WLAN-VLAN hinunter aufs Patchfeld. Dauer und Verzögerung sind je Strecke krumm und ohne gemeinsamen Teiler — bei runden Werten träfen sich die Pakete regelmäßig wieder am Start, und genau das fällt auf.
  - **Die Animation rechnet jetzt mit `pathLength="100"`.** Vorher standen die Zahlen 26/1000/1026 im CSS, getunt auf die Länge genau einer Leitung; jede weitere hätte eigene gebraucht, und die hätten nur so lange gestimmt, bis jemand eine Linie verschiebt. Mit der normierten Länge genügt eine Regel für alle Strecken.
- **Die Animation läuft jetzt immer.** Sie hatte eine Ausnahme für abbestellte Animationen — unter Windows steht der Schalter „Animationseffekte" oft aus, auch ungewollt über „Für optimale Leistung anpassen". Genau daran lag es, dass sie auf einem Windows-Rechner stillstand, obwohl Aufbau und CSS in Ordnung waren. Die Ausnahme ist entfernt; in `app.css` steht daneben, was das bedeutet und wann sie zurückgehörte.
- **Ohne Animation blieb ein angefangener Strich stehen.** Wer Animationen abbestellt hat — unter Windows steht der Schalter „Animationseffekte" oft aus —, sah einen kurzen blauen Stummel am Anfang der Stammleitung, was nach Fehler aussah. Ohne Strichmuster wird daraus eine durchgehend hervorgehobene Leitung.

### Changed

- **Die zweite Stufe und die Einladung sehen aus wie die Anmeldung.** Beide trugen bis eben eine Kopie der *alten* Anmeldeseite — wer sich mit zweiter Stufe anmeldete, sprang im zweiten Schritt in ein anderes Aussehen, und die Einladung ist überhaupt das Erste, was ein neuer Benutzer von DokuVault sieht. Der Schriftkopf sagt jeweils, was das Blatt ist: „Anmeldung", „Zweite Stufe", „Einladung".
  - **Die Hülle steckt jetzt in `x-anmeldeblatt`.** Vorher stand derselbe Block — dreißig Zeilen Logo-Badge, Verlauf, Kartenrahmen — in vier Dateien kopiert. Vier Kopien bedeuten vier Stellen, die auseinanderlaufen, und genau das war passiert. Der Abbrechen-Knopf der zweiten Stufe sitzt im `fuss`-Slot, weil er ein eigenes Formular ist und HTML keine verschachtelten Formulare erlaubt.
  - **Feldbeschriftungen kommen aus `x-input.feldname`.** Eine eigene Komponente statt eines zusätzlichen `class=` an `x-input.label`: Deren Klassen stünden sonst mit den neuen im selben Attribut, und welche gewinnt, entschiede die Reihenfolge im gebauten CSS statt der im Blade.

- **Die Anmeldeseite liegt jetzt auf einem gezeichneten Netzplan.** Vorher war es eine kleine Karte in sehr viel leerer Fläche, die nichts über das Werkzeug sagte. Hinter der Maske steht nun das, was hinter der Tür dokumentiert wird: Core-Router, Switch mit 24 Ports, drei VLANs mit Netz und Vergabeart, ein Patchfeld — gezeichnet in Haarlinien auf Millimeterpapier, mit Maßstabsleiste am unteren Rand. Ein einzelnes Paket läuft langsam die Stammleitung entlang; sonst bewegt sich nichts.
  - **Die Maske selbst ist ein nüchternes Blatt darauf**, mit einem Schriftkopf wie auf einer technischen Zeichnung („Zugang" · Versionsnummer). Die Feldbeschriftungen stehen in Versalien auf Monospace — dieselbe Schreibweise wie in den Portlisten und im IP-Plan.
  - **Die Ecken sind wieder so scharf wie überall sonst.** Die Seite trug `rounded-2xl` und war damit die einzige Stelle der Anwendung mit weichen Ecken; der Radius-Maßstab in `app.css` geht von 1 bis 6 px. Sie sah dadurch nach einer anderen Software aus als alles dahinter.
  - **Plan und Maske stehen nebeneinander, nicht übereinander.** Zuerst lag der Plan als Hintergrundebene hinter der Karte und musste ihr ausweichen — das ging nur oberhalb von 1280 px auf, darunter verschwand er ganz oder wurde angeschnitten. Als eigene Rasterspalte kann er nicht mehr kollidieren und wächst mit dem Bildschirm: seine Höhe hängt an der Fensterhöhe (78 vh) statt an einem festen Wert, der ihn schon bei 1440 px deckelte. Gezeichnete Breite 418 px bei 1024, 681 px bei 1440, 876 px bei 1920, 1168 px bei 2560 — überall ohne Überlappung, ohne Querlauf und ohne dass die Seite scrollt. Unter 1024 px reicht der Platz für zwei Spalten nicht: Dort rutscht der Plan hinter die Karte — leicht vergrößert, auf 30 % Deckkraft und ohne seine Beschriftungen, weil ein halb verdecktes „RTR-CORE" nach Fehler aussieht. Übrig bleiben Linien und Kästen; dass die Karte einen Teil davon verdeckt, ist dort gewollt.
  - **Die Karte trägt nur noch, was gebraucht wird.** Die Überschrift sagte „Anmelden" — dasselbe Wort wie der Knopf drei Zentimeter darunter — und der Satz darunter erklärte das Rechtemodell an der Stelle, an der jemand einfach hineinwill. Beides ist weg. Der Schriftkopf sagt jetzt, was das Blatt ist („Anmeldung"), der Knopf sagt, was passiert. Überschrift der Seite ist die Wortmarke.
  - **Hinter der Karte liegt der Plan noch einmal**, blass und stark vergrößert, ohne Beschriftungen. Unter 1024 px ist das die einzige Fassung und füllt die ganze Fläche; darüber schrumpft sie auf einen Streifen links, damit die Maske nicht auf leerem Papier liegt, ohne der lesbaren Fassung in der zweiten Spalte ins Gehege zu kommen. Dieselbe Zeichnung, zweimal eingebunden — ein `$hintergrund`-Schalter entscheidet über Lage, Deckkraft und ob Beschriftungen mitkommen.
  - Die Beschriftung des Auges am Kennwortfeld lief bisher nicht durch `__()` und war fest auf Deutsch verdrahtet.

## 26.09.12

### Changed

- **Jetzt sehen alle Auswahlfelder gleich aus.** Gestern bekam nur das Betriebssystem die durchsuchbare Fassung, und ein Formular mit einem neuen und drei alten Feldern sah aus wie aus zwei Bauteilen zusammengesetzt. Das neue Aussehen sitzt deshalb nicht mehr in einer Sonderkomponente, sondern in `x-input.select` selbst — alle Auswahlfelder der Anwendung erben es, vom Objekt-Formular über die Filterleisten und Tabellenzeilen bis zum Adminbereich, zum Profil und zum Standort-Filter in der Seitenleiste.
  - **Das Suchfeld erscheint ab dreizehn Einträgen**, nicht mehr über einen Schalter in `config/forms.php`. Bei drei Rollen wäre eine Suche ein Umweg; ab dreizehn passt die Liste nicht mehr ohne Scrollen ins Bild. Gezählt wird auf dem Server, damit kurze Listen kein Suchfeld mitschleppen, das nie zu sehen ist — und damit prüfbar bleibt, welches Feld eines bekommt. Der Schlüssel `'suchbar'` ist damit überflüssig und entfällt.
  - **Ohne JavaScript bleibt alles benutzbar.** Das native `<select>` steht weiter im Markup und trägt Name, Wert, Bindung und Fehlerzustand; es wird nur versteckt. Auch `onchange="this.form.submit()"` in der Seitenleiste funktioniert unverändert — die Auswahl löst ein echtes `change`-Ereignis aus.
  - Die Klassen der Aufrufstellen werden aufgeteilt: Abstand und Breite an den Rahmen, Schrift und Innenabstand an den sichtbaren Auslöser. Ohne diese Trennung hätten die kompakten Zeilen der Patchfeld-Tabelle (`text-sm py-1`) ihre Maße verloren.
  - **Die geöffnete Liste steht einen Ton neben der Fläche darunter.** Karten und Modale nutzen `bg-white` bzw. `dark:bg-gray-800` — genau das hatte die Liste auch, sie trennte also nur der Schatten. Im Hellen ist sie jetzt etwas gedeckter, im Dunklen etwas heller; aufgehellt liest sich dort als „darüber". Die Markierung der Zeile ging einen weiteren Schritt mit, sonst wäre sie im Dunklen auf der neuen Fläche verschwunden.
  - Die Liste hängt am Viewport und wächst bei Bedarf über die Feldbreite hinaus. In der schmalen Switch-Spalte eines Patchfelds brach „sw-2og-archiv-serverschrank-lwl" sonst auf drei Zeilen um — ein natives Select-Popup wird dort ebenfalls breiter als sein Feld.

## 26.09.11

### Added

- **Das Betriebssystem-Feld lässt sich jetzt durchsuchen.** Der Katalog führt über fünfzig Einträge, und das Type-Ahead eines gewöhnlichen Auswahlfelds greift nur vom Wortanfang: „Windows Server 2022 Standard" fand man nur über „Windows", nicht über „2022" — obwohl genau danach gesucht wird. Über der Liste steht nun ein Suchfeld, das an beliebiger Stelle im Namen sucht; bedienbar mit Pfeiltasten und Enter. Escape schließt erst die Liste und lässt das Formular samt Eingaben stehen.
  - Eingeschaltet wird das pro Feld über `'suchbar' => true` in `config/forms.php` — gesetzt bei Server, VM und Computer. Die kurzen Listen (Cluster, Netz, Mailbox-Anbieter) bleiben schlichte Auswahlfelder, dort wäre eine Suche ein Umweg.
  - Das native Auswahlfeld bleibt darunter bestehen und trägt weiterhin Wert, Prüfung und Fehlermeldung. Ohne JavaScript bleibt es benutzbar.
  - Die Liste hängt am Viewport statt am Feld: Das Modal hat einen eigenen Scrollrahmen, der ein absolut positioniertes Fenster an der Unterkante abschneidet — dieselbe Falle wie beim Hover-Fenster der Dienste-Kacheln. Ist unten kein Platz, klappt sie nach oben.

### Fixed

- **Beim Bearbeiten eines Serverschranks ragte die mittlere Karte heraus.** Der Bestückungs-Editor steht auf `max-w-5xl` – Palette, Schema und Frontansicht passen nebeneinander nicht auf die schmalere Lesebreite. Das Formular darüber und die Löschen-Karte darunter standen aber auf `max-w-3xl`, und drei gestapelte Karten, von denen die mittlere links und rechts übersteht, sehen aus wie ein Fehler. Alle drei stehen jetzt auf derselben Breite; die Felder laufen entsprechend durch.
  - **Dasselbe beim Patchfeld.** Die Portliste hat aus demselben Grund `max-w-5xl` – die Seite hatte den gleichen Versatz.
  - Der Schalter dafür (`:breit`) gab es an `x-create.main` und `x-deletecard` längst, benutzt hatte ihn nur niemand.

## 26.09.10

### Changed

- **Die deutsche README hing fünf Tage hinterher.** Sie kannte drei Agenten, während es acht sind — wer sie las, hielt UniFi, VMware, Hyper-V, Windows-Server und Microsoft 365 für nicht vorhanden. Der Abschnitt zur Auto-Dokumentation ist neu geschrieben und in beiden Sprachen gleich gegliedert: was auf dem Gerät selbst läuft, was über das Netz abgefragt wird, und was ein Agent ausdrücklich *nicht* tut. Dazu ein Bild der Agenten-Übersicht.
- **Der Screenshot der Auto-Dokumentation zeigte noch drei Reiter.** Neu aufgenommen, in beiden Sprachen — mit allen acht Agenten und der Übersicht darüber, die es beim letzten Bild noch nicht gab.
- **Zwanzig Server-Felder ohne Gliederung sahen wie eine Fläche aus.** Das generische Objekt-Formular rendert die Felder aller ~38 Typen flach in einem Grid; beim Server verschwamm dadurch der Fernwartungs-Zugang mit dem Kaufdatum. Ein optionaler `gruppe`-Schlüssel je Feld setzt jetzt eine Abschnittsüberschrift mit Trennlinie (Grunddaten, System, Fernzugriff, Beschaffung, Dienste) — gesetzt ist er nur beim Server, alle anderen Typen rendern unverändert weiter.
- **Tailwind 4, Flowbite 4 und Vite 6 übernommen.** Die Tailwind-Konfiguration liegt nicht mehr in `tailwind.config.js`, sondern als `@theme`/`@plugin`-Direktiven in `resources/css/app.css`; Flowbite 4 verlangt Tailwind 4 als Peer-Dependency und ging deshalb im selben Zug mit. Vite 6 lädt `laravel-vite-plugin` nur noch als ESM, weshalb `package.json` jetzt `"type": "module"` führt.

### Fixed

- **Auf PHP 8.5 stand vor jedem Testlauf ein Deprecation-Hinweis aus der eigenen Konfiguration.** `PDO::MYSQL_ATTR_SSL_CA` ist dort in die Klasse `Pdo\Mysql` gewandert, die alte Konstante gilt als veraltet — und weil `config/database.php` bei jedem Bootstrap gelesen wird, markierte Pest jeden einzelnen Test als „deprecated". Die neue Konstante wird jetzt genommen, sobald es sie gibt; für PHP 8.2 bis 8.4 bleibt die alte. Beide haben denselben Wert, es ändert sich nichts am Verhalten.
- **Die englische Oberfläche fiel auf der Agent-Seite ins Deutsche.** „Token „…" erstellt" und der Satz darunter standen fest verdrahtet im Blade, nur die ersten drei Wörter liefen durch `__()`. Aufgefallen ist es beim Aufnehmen des englischen Screenshots. Auch die Beschriftung über dem Token-Wert stimmte nicht: `Token` ist auf Englisch mit „tokens" hinterlegt — richtig für die Zählung („5 Token"), falsch über einem einzelnen Wert. Der Stichpunkt zum Betriebssystem, der letzte Woche dazukam, hatte ebenfalls keine Übersetzung.
- **Die Dienste-Kacheln warfen bei jedem Öffnen des Formulars einen JavaScript-Fehler.** Die Hover-Beschreibung sitzt in einer Blade-Komponente, und deren Attributwerte werden nicht kompiliert — sie landen wörtlich in `$attributes`. Das `@js(...)` im `x-show` der Komponente blieb dadurch als Text stehen, Alpine bekam kein gültiges JavaScript und meldete einen Syntaxfehler. Sichtbare Folge war eine Lücke in der Kachelreihe: Der Knopf verschwand beim Auswählen, sein Hover-Rahmen blieb stehen. Der Ausdruck wird jetzt in PHP gebaut und gebunden übergeben.

## 26.09.07

### Changed

- **Der Proxmox-Agent legt keine Betriebssysteme mehr an.** Er meldete den `ostype` aus der Proxmox-Konfiguration, und der sagt „l26" für jedes Linux der letzten fünfzehn Jahre. Daraus wurde ein Katalogeintrag „Linux" – ohne Support-Ende, ohne Aussage, und einmal angelegt bleibt er stehen. Gemeldet wird jetzt, was im Gast selbst steht: `ID` und `VERSION_ID` aus `/etc/os-release` (bei VMs über den QEMU-Gastagenten, bei Containern über `pct exec`). Daraus wird ein Katalogname gebildet und **nur zugeordnet, wenn es ihn schon gibt** – „Debian 12" ist nicht „Debian 13", daran hängt das Support-Ende. Findet sich nichts, bleibt das Feld leer; ein leeres Feld sagt „hier muss noch jemand hinschauen", ein Sammeleintrag sagt nichts.
  - Dasselbe gilt für den Host: Ohne auswertbare `pveversion` gibt es keinen Eintrag „Proxmox VE" mehr, sondern gar keinen. Der Katalog führt 7, 8 und 9 – eine geratene Version wäre schlimmer als keine.
  - **Von Hand Eingetragenes überlebt.** Findet der Agent nichts, lässt er das Feld in Ruhe, statt es zu leeren. Wer „Alpine Linux 3.20" selbst nachgetragen hat, behält es über jeden weiteren Lauf.
  - **Der Sammeleintrag „Linux" ist weg.** Er stammte aus genau dieser Logik und zeigte auf nichts. Entfernt wird er nur, wenn keine VM, kein Server, kein Computer und keine Lizenz darauf verweist – wer ihn von Hand vergeben hat, behält ihn.
  - `servers.operating_system_id` und `vms.operating_system_id` sind jetzt wirklich optional. Gedacht waren sie es immer, aber die ursprüngliche Migration schrieb `->constrained()->nullable()` – das `nullable()` landete am Fremdschlüssel statt an der Spalte. `computers` hat es von Anfang an richtig gemacht.

## 26.09.05

### Added

- **Der Kennwortverlauf nannte bei WLANs nicht, wozu das Kennwort gehörte.** Er schreibt den Namen mit, statt ihn nachzuladen — ein Eintrag soll lesbar bleiben, wenn das Gerät längst weg ist. Genommen wurde dafür `name`/`username`; ein WLAN heißt aber `ssid`, ein Anschluss `extension`, eine Adresse `address`. Für die stand dort schlicht nichts. Jetzt liefert `protokollName()` den Namen — dieselbe Stelle, die ihn auch im Protokoll bestimmt.
- **Im Protokoll steht jetzt, welcher Agent geschrieben hat.** Vorher stand dort „System": Ein Agent hat keinen angemeldeten Benutzer, und wer nachsah, wer die WLANs angelegt hat, fand niemanden. Verursacher ist jetzt der Agent-Token — mit dem Namen, den man ihm gegeben hat, und dem Kunden darunter: „Agent · UniFi Werkstatt".
  - Auch Kennwortänderungen: Der Eintrag dafür wird von Hand geschrieben und nahm `auth()->user()`, was für einen Agenten null ist.
  - Der Benutzerfilter vergleicht jetzt Art **und** Id. Ein Agent-Token mit der Id 5 ist nicht der Benutzer mit der Id 5 — ohne die Art hätte der Filter beide gezeigt. Agenten stehen in der Auswahl als eigene Gruppe.
  - „System" bleibt für alles ohne Verursacher: Seeder, Konsolenbefehle, geplante Aufgaben. Dort gibt es wirklich niemanden, und etwas zu erfinden wäre schlimmer.
- **Die Agent-Seite zeigt jetzt vorab, welche Agenten es gibt.** Vorher standen Name und Standort als Erstes da — und welche Scripts überhaupt zur Auswahl stehen, sah man erst nach dem Anlegen des Tokens. Eine Entscheidung zu spät. Über dem Formular steht nun je Agent, was er dokumentiert, in welchen Fassungen es ihn gibt (PowerShell, Bash) und ob er Zugangsdaten für ein fremdes System braucht.
- **Fünf neue Agenten.** Bisher füllten drei Agenten 5 der 39 Objektarten; alles andere wurde abgetippt. Dazu kommen jetzt:
  - **Hyper-V** — meldet den Host als Server und jede virtuelle Maschine als eigenen Eintrag, mit Name, Status, Kernen, Arbeitsspeicher und IP. Das Gastbetriebssystem kommt über die Integrationsdienste; fehlen sie, bleibt das Feld leer, statt geraten zu werden.
  - **Windows-Server** — legt den Rechner als **Server** an, nicht als Client. Wer den Windows-Client-Agenten auf einem Server laufen ließ, fand ihn danach unter „Clients", wo ihn niemand sucht. Zusätzlich liest er die installierten Serverrollen und trägt sie als Dienste ein, **solange das Feld leer ist** — wer die Dienste einmal von Hand gepflegt hat, weiß mehr als `Get-WindowsFeature`. Gemeldet wird der sprachunabhängige Rollenname (`AD-Domain-Services`), nicht der übersetzte Anzeigename, und übernommen wird nur, was der Dienstekatalog schon führt: der Agent legt keine Katalogeinträge an.
  - **UniFi** — ein Skript, drei Objektarten: Switches, Accesspoints und WLANs. Erkannt werden die Geräte an der MAC-Adresse, WLANs an ihrer Controller-Id; ein umbenanntes Gerät bleibt derselbe Eintrag. Das Skript spricht sowohl UniFi OS (UDM, Cloud Key Gen2+) als auch den klassischen Controller an, ohne dass man die Bauart kennen muss.
  - **VMware** — über die vSphere-REST-Schnittstelle, ohne PowerCLI. Je ESXi-Host ein Server mit seinen VMs; die Zuordnung „welche VM läuft auf welchem Host" bleibt dabei erhalten. Voraussetzung ist vCenter — ein einzeln stehender ESXi-Host bringt diese Endpunkte nicht mit.
  - **Microsoft 365 / Entra ID** — Postfächer, verifizierte Domains und gebuchte Lizenzen über Microsoft Graph. Die Lizenz trägt die Stückzahl im Namen („… (12 von 15 belegt)"), weil die Tabelle keine Spalte dafür hat und das beim Kunden die erste Frage ist.
- **Ein per DHCP versorgtes Gerät steht im IPAM am Pool, nicht auf einer festen Adresse.** Eine geliehene Adresse sah in der Übersicht aus wie eine feste — und nach dem nächsten Stromausfall stand dort etwas Falsches. Der UniFi-Agent meldet jetzt mit, wie das Gerät zu seiner Adresse kommt (`config_network.type`); der Plan führt solche Geräte am DHCP-Bereich auf: „10.0.0.100 – 10.0.0.200 · DHCP-Bereich · AP-Büro, AP-Lager".
  - **Fest Vergebenes bleibt sichtbar.** Eine statisch konfigurierte Adresse mitten im DHCP-Bereich ist ein echter Konflikt und behält ihre Zeile — zusammengefasst wird nur, wo ausschließlich DHCP-Geräte sitzen. Sitzen beide auf derselben Adresse, bleibt die Zeile ebenfalls stehen.
  - **Außerhalb des Bereichs** behält ein DHCP-Gerät seine Zeile: Entweder stimmt der gepflegte Bereich nicht, oder das Gerät hängt an einem anderen DHCP-Server. Beides will man sehen.
  - Ein Gerät im Pool **zählt nicht zusätzlich als belegte Adresse** — der Pool steht schon als Ganzes in der Rechnung. Sonst stünde in der Kopfzeile mehr belegt, als die Tabelle darunter zeigt.
  - **Eine DHCP-Zuordnung hat gar keine Adresse mehr.** Nicht nur unsichtbar — nicht gespeichert. Was zählt, ist das Netz: „dieser Accesspoint hängt per DHCP im VLAN 40". Daran hängt auch die Zuordnung im Plan; die vom Agenten gemeldete Adresse dient nur noch dazu, das Netz zu finden.
  - **Von Hand geht es über einen Schalter „Kommt per DHCP"** unter „Weitere IP-Adressen". Dann verschwindet das Adressfeld, und das VLAN wird Pflicht — ohne es hieße die Zuordnung „hängt irgendwo per DHCP". Vorher gab es dafür nur eine versteckte Vereinbarung: Wer genau „DHCP" in die Bezeichnung schrieb, löste es aus. Das stand nirgends, klein geschrieben tat es nichts, und die Bezeichnung war damit belegt.
  - **DHCP ist jetzt eine eigene Spalte**, keine Bezeichnung. Beides steht nebeneinander: „Uplink Dachboden" und DHCP gleichzeitig geht.
  - Am Gerät steht in Liste, Karte und Tabelle „DHCP" statt einer Adresse — ohne Kopierknopf, denn es gibt nichts zu kopieren.
  - Hat ein Netz **keinen gepflegten DHCP-Bereich**, stehen die Geräte unter der Tabelle. Sie wegzulassen hieße, dass ein dokumentiertes Gerät im Plan fehlt.
  - Ältere Firmware, die dazu nichts meldet, ändert gar nichts; eine selbst geschriebene Bezeichnung bleibt unangetastet.
- **UniFi und Microsoft 365 gibt es zusätzlich als Shell-Script.** Beide Agenten sprechen ohnehin nur eine Schnittstelle im Netz an — sie müssen nicht auf Windows laufen. `unifi-doku.sh` und `microsoft365-doku.sh` brauchen nur `curl` und `jq` und laufen damit auf dem Mac und auf Linux. Auf der Token-Seite stehen beide Fassungen nebeneinander; welche man nimmt, ändert nichts daran, was gemeldet wird.
  - Die Shell-Fassungen **fragen das Kennwort ab**, statt es als Argument zu nehmen — sonst stünde es in der Prozessliste und in der Shell-Historie. Wer es doch mitgeben will, kann `UNIFI_PASSWORD` bzw. `M365_CLIENT_SECRET` setzen.
- **Die WLAN-Passphrase wird mitdokumentiert.** Sie fehlte zunächst, weil ich sie mit dem AD-Agenten gleichgesetzt hatte — falsch: AD-Kennwörter *kann* niemand auslesen, sie sind gehasht. Die Passphrase steht dagegen im Klartext in der Controller-Konfiguration, DokuVault hat für sie eine verschlüsselte Spalte, und in einer Dokumentation ist genau sie das, was man nachschlägt.
  - Der Controller ist die Quelle: Wird sie dort geändert, zieht der nächste Lauf nach. Ein WLAN ohne Passphrase (offen, WPA-Enterprise) bekommt keine, statt eine leere.
  - Geschrieben wird nur bei tatsächlicher Änderung. `Crypt::encryptString` liefert jedes Mal einen anderen Chiffretext — ohne den Vergleich der Klartexte stünde nach jedem Lauf „Kennwort geändert" im Protokoll.
  - `--ohne-kennwoerter` bzw. `-OhneKennwoerter` schaltet es ab; eine selbst gepflegte Passphrase bleibt dann stehen.
- **Zugangsdaten fremder Systeme werden nicht gespeichert.** vCenter, UniFi-Controller und die Graph-App-Registrierung braucht das jeweilige Skript, nicht DokuVault: Sie werden beim Aufruf mitgegeben. Ein Konto mit reinen Leserechten genügt überall. WLAN-Kennwörter liest der UniFi-Agent gar nicht erst aus — wie der AD-Agent nie ein Kennwort anfasst.

### Changed

- **Ein Agent kann mehrere Fassungen haben.** In `config/custom.php` steht je Agent eine Liste `varianten` — PowerShell, Bash. Der Endpunkt gehört dem Agenten, nicht der Fassung: beide melden dasselbe an dieselbe Stelle, sie sind zwei Wege zur selben Aufgabe. Wo es nur eine Fassung gibt, zeigt die Seite keinen Umschalter.
- **Die Agent-Skripte stehen nicht mehr im Controller.** Sie liegen als Dateien unter `resources/agents/`, die Beschreibung je Agent in `config/custom.php`. Vorher trug der `AgentTokenController` 320 Zeilen Heredoc für drei Skripte und die Agent-Seite drei fest verdrahtete Blöcke à 45 Zeilen — fünf weitere Agenten wären rund 580 Zeilen Kopie in zwei Dateien gewesen. Jetzt ist die Seite eine Schleife, und ein neuer Agent ist ein Listeneintrag plus eine Datei.
- **Ein nicht gemeldetes Feld wird nicht mehr überschrieben.** vCenter gibt Hersteller, Modell und Seriennummer eines Hosts nicht heraus. Wäre dort stur `null` eingetragen worden, hätte jeder Lauf gelöscht, was jemand von Hand nachgetragen hat.
- **VLAN und Kennwort eines WLANs dürfen fehlen.** Beide Spalten waren `NOT NULL`. Ein am Controller gefundenes WLAN hätte sich damit nur anlegen lassen, indem der Agent etwas erfindet. Am Formular ändert sich nichts: Wer ein WLAN von Hand einträgt, wird weiter nach beidem gefragt.

### Fixed

- **Der UniFi-Agent hätte auf einem Controller mit mehreren Sites die falsche dokumentieren können.** Er nahm stillschweigend `default`. Auf einem MSP-Controller steckt aber oft je Kunde eine Site — und ein Agent-Token gehört zu genau einem Kunden. Im schlechtesten Fall wären fremde Geräte in dessen Dokumentation gelandet. Jetzt gilt: eine Site → sie wird genommen; mehrere → das Script zeigt sie an und bricht ab, bis eine gewählt ist. `--site` bzw. `-Site` nimmt den internen Namen oder den Anzeigenamen, `--sites` bzw. `-Sites` listet nur auf.
- **Der UniFi-Agent kam bei UniFi OS nicht an die Daten.** Anmeldung erfolgreich, dann 403 auf jede Abfrage: Bei UniFi OS (UDM, UDM-Pro, Cloud Key Gen2+) reicht der Sitzungskeks nicht — die Anfragen unter `/proxy/network` brauchen zusätzlich den CSRF-Token aus der Anmeldeantwort. Beide Fassungen holen ihn jetzt aus der Kopfzeile und, wo ältere Firmware ihn dort nicht mitschickt, aus der Nutzlast des TOKEN-Kekses. Der klassische Controller war nie betroffen.
- **Ein Fehler sagt jetzt, was los ist.** `curl -f` verschluckte die Antwort und ließ nur `error: 403` bzw. `error: 401` übrig — beides ohne Hinweis, wo man suchen soll. Die Shell-Fassungen zeigen jetzt den Statuscode, die Antwort des Gegenübers und bei 401/403/404 den wahrscheinlichen Grund: abgelaufener DokuVault-Token, ein Ubiquiti-Cloud-Konto statt eines lokalen Administrators, oder eine Site, die es nicht gibt.
- **Ein Agent ohne Download kann nicht mehr entstehen.** Ein Invariantentest prüft in beide Richtungen: zu jedem Endpunkt unter `middleware('agent')` gibt es einen Listeneintrag und eine Skriptdatei mit beiden Platzhaltern — und zu jedem Listeneintrag einen Endpunkt.

## 26.09.04

### Added

- **IPAM: Adressbereiche reservieren.** Ein Bereich belegt nichts — er hält fest, wofür ein Stück des Netzes gedacht ist: „10.10.250.10 bis .20 sind für die Proxmox-Server". Im Plan steht dort „reserviert · Proxmox-Server" statt „frei", auch wenn davon erst zwei Adressen vergeben sind.
  - **Markiert wird nur vorn**, mit einem schmalen Randstreifen — keine flächige Einfärbung, und die Adresse selbst bleibt so grau wie eine freie. Farbig ist nur, was etwas aussagt: die Marke „reserviert“ und die Beschreibung. Der Streifen läuft durch belegte Adressen hindurch, sodass man sieht, wie weit der Block reicht. **Belegte Adressen im Bereich bleiben belegt** und tragen zusätzlich dessen Marke; ohne das sähe eine Reservierung löchrig aus, sobald jemand eine Adresse daraus vergibt.
  - Gepflegt wird der Bereich **dort, wo man ihn sieht** — unter dem jeweiligen VLAN im IPAM, nicht in einer eigenen Liste im Menü. Dasselbe Muster wie die IP-Adressen am Gerät.
  - **Jeder Bereich eines VLANs bekommt eine eigene Farbe** — sechs im Wechsel, vergeben nach Anfangsadresse. Zwei Reservierungen, die aneinanderstoßen, wären in einer Farbe eine einzige Fläche; man sähe nicht, wo die eine aufhört. Die Liste unter der Tabelle und der Balken über dem VLAN benutzen dieselbe Zuteilung — der Balken zeigt ein Stück je Reservierung, mit dem Namen beim Überfahren.
  - **Der DHCP-Bereich schlägt die Reservierung.** Was der DHCP-Server selbst vergibt, ist kein reservierter Block mehr — und wer beides übereinanderlegt, soll das im Plan sehen.
  - Abgewiesen werden: Adressen außerhalb des Netzes, eine Endadresse vor der Anfangsadresse und Überschneidungen mit einem bestehenden Bereich. Zwei Reservierungen für dieselbe Adresse wären ein Widerspruch in der Doku.
  - Kein eigenes Recht: Wer ein VLAN bearbeiten darf (`network_update`), darf auch Bereiche pflegen. Kein Papierkorb — ein Bereich ist eine Notiz, keine Inventarposition.

## 26.09.03

### Changed

- **Fehlermeldungen in Formularen sehen anders aus.** Anlass war das VLAN-Formular: Wer ein Pflichtfeld vergaß, bekam kleinen roten Text unter dem Feld — sonst nichts.
  - **Das fehlerhafte Feld markiert sich jetzt selbst** (rote Umrandung, `aria-invalid`). Das ist der Unterschied zwischen „irgendwo stimmt etwas nicht" und „hier". Vorher musste man den Text lesen, um es zu finden.
  - **Über dem Formular steht ein Satz**, dass etwas fehlt. Ein Dialog, der sich nicht schließt, wirkt sonst wie ein hängender Knopf.
  - **Der Wortlaut sagt, was zu tun ist:** „Bitte Bezeichnung angeben." statt „Das Feld Bezeichnung ist erforderlich." — der Satz stand direkt unter der Beschriftung, die er wiederholt hat. Das gilt für alle Pflichtfeld-Meldungen der Anwendung.
  - **Eine Komponente statt vier Schreibweisen.** Derselbe Text stand im Projekt in vier Varianten — `text-sm` und `text-xs`, mit und ohne Abstand — und **18 von 37 hatten keine Farbe für den Dunkelmodus**: `text-red-600` auf dunklem Grund. Alle 35 Feldmeldungen benutzen jetzt `x-input.fehler`; ein Test hält offen, dass keine neue ohne Dunkelmodus-Farbe dazukommt.
  - Vor dem Text steht ein Zeichen. Nicht als Zierde: Wer Rot und Grau schlecht unterscheidet, sieht sonst nur Text.
- **Alle Livewire-Formulare prüfen während der Eingabe** — aber erst, nachdem einmal abgeschickt wurde. Wer ein rotes Feld ausfüllt, sieht das Rot verschwinden, sobald der Wert stimmt; ein weiterhin falscher Wert bleibt rot. Vor dem ersten Absenden wird nicht geprüft: Nach dem ersten getippten Zeichen „Bitte Netz angeben" zu melden wäre Meckern, kein Hinweis.
  - Betroffen sind sieben Formulare, darunter das generische, das rund 40 Objekttypen bedient. Die Einstellungsseiten brauchten nichts: Sie speichern beim Ändern und prüfen dadurch längst live.
  - Der Preis: Die Felder hängen jetzt live am Server, mit 400 ms Pause. Das war vorher bewusst nicht so („eine Runde je Tastenpause für jedes Feld wäre Verschwendung") — ohne die Bindung bliebe ein rot markiertes Feld aber bis zum nächsten Absenden rot. Die Pause hält es bei einer Anfrage je Tipppause, nicht je Anschlag.
  - Die Regeln stehen je Formular in **einer** Methode, die Speichern und laufende Prüfung teilen. Zwei Listen liefen früher oder später auseinander.
  - Zwei Invarianten gegen stille Ausfälle: Wer den Baustein einbindet und `updated()` selbst schreibt, muss die Prüfung aufrufen — die eigene Methode gewinnt sonst, ohne dass es knallt. Und wer ihn einbindet, muss ihn auch einschalten.

### Fixed

- **Die Kundenliste im Adminbereich hatte ihren Link auf den Kunden verloren.** In der Spalte „URL" steht `/mustermann` — ein Pfad innerhalb der Anwendung, kein `http`. Der XSS-Schutz von gestern ließ nur absolute Adressen durch und hat damit die eigene Anwendung ausgesperrt.
  - Der erste Versuch war falsch: Jeder Wert mit führendem Schrägstrich galt als Pfad — und in der VLAN-Liste steht `/24`. Aus der Netzmaske wurde ein Link auf eine Seite `/24`. Aus dem Wert allein ist das nicht zu unterscheiden.
  - Jetzt entscheidet der **Schlüssel**, nicht der Wert: Die Kundenliste übergibt den Weg unter `pfad`, die Netzmaske steht unter `CIDR` und kommt gar nicht erst in die Nähe. Geraten wird nichts mehr.
- **Die Verwaltungsoberfläche einer Firewall war nicht anklickbar.** In der Karte heißt das Feld „Oberfläche", und verlinkt wurde nach der **Beschriftung** — die Bedingung zählte vier Namen auf („URL", „Admin URL", „User URL", „Externe URL"), und „Oberfläche" stand nicht darunter. Dort steht eine `https`-Adresse, die man nur markieren und kopieren konnte.
  - Das war schon vorher so und ist beim gestrigen XSS-Umbau nicht aufgefallen. Die dortige Commit-Nachricht behauptet, dieses Feld sei als `href` ausgegeben worden — das stimmte nicht.
  - Geprüft wird jetzt der **Wert** statt der Beschriftung. Damit funktioniert jedes URL-Feld, auch künftige: Wer eins anlegt, müsste sonst eine Liste pflegen, von der er nichts weiß.
  - Unverändert bleibt, was der Schutz leistet: Verlinkt wird nur `http` und `https`, eine nackte IP bleibt Text, und ein Kennwort bleibt maskiert, auch wenn es wie eine Adresse aussieht. Drei Tests halten das fest.

### Added

- **Einstellungen → Allgemein: erlaubte Dateiendungen.** Ankreuzfelder statt Freitext — die Auswahl stammt aus `config/custom.php`. Man kann die Positivliste **kürzen, nicht erweitern**: Eine Liste, in die jemand `php` eintragen kann, ist keine. Geschnitten wird beim Lesen, nicht nur beim Speichern, damit auch ein Eintrag direkt in der Tabelle nichts hinzufügt. Ein Test hält genau das fest.
  - SVG steht weiterhin nicht zur Wahl und bleibt im Code: Eine SVG-Datei darf Skripte enthalten. Das ist eine Sicherheitsentscheidung, keine Vorliebe.
- **Einstellungen → Allgemein: Sprache, Anmeldehinweis und Seitengrößen.** Die Sprache der Installation (bisher nur über `config/app.php` zu ändern), ein Satz unter dem Anmeldeformular — etwa wer bei Fragen zum Zugang hilft — und wie viele Zeilen eine Seite zeigt (25 in den Kundenlisten, 20 im Adminbereich, an 13 Stellen fest verdrahtet).
  - Der Hinweis wird **escaped** ausgegeben. Die Anmeldeseite ist die eine Seite, die jeder erreicht, auch ohne Zugang; ein Feld, das dort HTML einschleusen könnte, wäre der schlechteste denkbare Ort dafür. Ein Test hält das fest.
  - Das Protokoll bleibt bei 50 Zeilen und ist bewusst nicht dabei: Dort sucht man nach einem Vorgang und überfliegt, statt zu lesen.
- **Einstellungen → Sicherheit: Anmeldung und Sitzung.** Fehlversuche je Konto (5), Sperrdauer (15 Minuten), Fehlversuche je Herkunft (30) — und für die Sitzung: Dauer (120 Minuten), „Angemeldet bleiben" (30 Tage), „Beim Schließen des Browsers abmelden".
  - **Auch hier standen die Zahlen zweimal im Code:** in `LoginRequest` und im `TwoFactorChallengeController`, die zweite Stelle mit dem Kommentar „wie bei der Anmeldung selbst". Ein Kommentar hält zwei Zahlen nicht zusammen. Beide lesen jetzt dieselbe Quelle; ein Test hält fest, dass keine der beiden Klassen mehr eigene Konstanten hat.
  - Bei „Beim Schließen des Browsers abmelden" steht dabei, dass es **nur die Sitzung** betrifft: Wer beim Anmelden „Angemeldet bleiben" angehakt hat, kommt trotzdem wieder herein. Der halbe Satz wäre gefährlicher als keiner.
- **Einstellungen → Fristen: Vorwarnzeiten und die Aufbewahrung der PDF-Ausgaben.** Vier Zahlen — Lizenzen/Zertifikate/Domains (60 Tage), Garantien (60), Support-Ende der Betriebssysteme (180) und wie lange eine PDF-Ausgabe liegen bleibt (24 Stunden).
  - **Die Zahlen standen an sieben Stellen einzeln im Code.** Zweimal dieselbe, mit dem Kommentar, es sei dieselbe: die 180 Tage in `OperatingSystem::laeuftAus()` und im `EolController`. Wer eine davon geändert hätte, hätte die andere stehen lassen — die Liste hätte dann ein System gezeigt, das kein Abzeichen trägt. Ein Test hält offen, dass beide derselben Quelle folgen.
  - Garantien haben eine eigene Frist bekommen, obwohl sie heute gleich eingestellt ist. Es ist die andere Arbeit: Eine Lizenz verlängert man, ein Gerät ohne Garantie muss ersetzt werden — und Ersatz braucht Budget und einen Termin.
  - Auf der Seite steht bei jeder Frist, **wo** sie wirkt. Eine Zahl ohne diesen Satz stellt man ein und weiß nicht, was sich ändert.
  - Null Tage wird abgewiesen: Das wäre keine Frist, sondern eine abgeschaltete Warnung — und die schaltet man nicht versehentlich über ein leergeräumtes Feld ab.

### Changed

- **PDF-Ausgaben werden jetzt stündlich aufgeräumt statt einmal nachts um 03:30.** Die Frist stand immer in Stunden, durchgesetzt wurde sie einmal am Tag: Eine Ausgabe von 04:00 Uhr lag mit „24 Stunden" bis zum übernächsten Lauf — fast zwei Tage. Die Dateien enthalten alle Zugangsdaten eines Kunden im Klartext, deshalb ist das die sicherheitsrelevante der vier Fristen. Dass eine Datei bis zu eine Stunde länger liegt als eingestellt, steht jetzt unter dem Feld.

### Fixed

- **Der Hinweis unter den Logos listete kurzzeitig Dokumentformate.** Die neue Eigenschaft für die Dateiendungen hieß wie die Ansichtsvariable mit den Bildformaten und überdeckte sie — unter „Logo" stand plötzlich PDF, DOCX, ZIP. Im Browser gesehen, kein Test hat es gemerkt; jetzt gibt es einen.
- **Die letzte Stufe der Sprachwahl lief nie.** `SetLocale` fragt Nutzer → Sitzung → Browser → Vorgabe. Die Browserstufe benutzte `getPreferredLanguage()`, und das liefert bei einer unbekannten Browsersprache **die erste angebotene** statt `null` — die Stufe darunter kam also nie zum Zug. Das fiel nicht auf, solange „erste angebotene" und „Vorgabe" beide Deutsch waren; die neue Einstellung wäre wirkungslos geblieben. Jetzt zählt die Browsersprache nur, wenn der Browser tatsächlich eine der angebotenen verlangt.
- **`StilKlassenTest` prüfte nur Farbklassen mit Deckkraft.** Damit blieb eine ganze Sorte ungedeckt: `space-y-5` stand in einer neuen Seite, fehlte im gebauten CSS, und die Karte hatte zwischen zwei Feldern weniger Abstand als innerhalb eines — die Gruppen lasen sich verkehrt herum. Anders als bei Farben fällt das nicht auf, wenn man nicht hinsieht: Es fehlt kein Kontrast, es fehlt ein Abstand. Der Test deckt jetzt auch Größen und Abstände ab (232 Klassen, alle vorhanden).
- **„Angemeldet bleiben" wäre auf 400 Tage zurückgefallen, wenn die Einstellungen nicht lesbar sind.** Beim Umbau lag der Aufruf, der die Frist auf 30 Tage begrenzt, zuerst im `try` — und ein Fehler beim Lesen hieß damit nicht „es bleibt bei 30", sondern „es gilt wieder Laravels Vorgabe". Ein bestehender Test hat das aufgedeckt; ein neuer hält den Aufruf jetzt außerhalb.
- **Zahlenprüfungen meldeten sich auf Englisch.** `lang/de/validation.php` kannte `min`/`max` nur für Texte, nicht für Zahlen — eine zu kleine Frist wurde mit „The … must be at least 1." abgewiesen. Im Browser gesehen, nicht im Code vermutet. Betrifft jede Zahlen-, Datei- und Auswahlprüfung der Anwendung, nicht nur die Fristen.

## 26.09.02

### Added

- **Einstellungen → Sicherheit: Länge und Komplexität der Kennwörter.** Mindestlänge (8–64) und vier Häkchen — Groß- und Kleinbuchstaben, Ziffer, Sonderzeichen, Abgleich gegen bekannte Datenlecks.
  - **Bis dahin stand hier nichts.** `Password::defaults()` wird an vier Stellen benutzt, war aber nirgends konfiguriert: Es galt stillschweigend Laravels Vorgabe von acht Zeichen, ohne Zeichenklassen und ohne Leck-Abgleich. Gesetzt wird die Regel jetzt an **einer** Stelle und wirkt dadurch an allen vier — eigenes Profil, Anlegen durch einen Administrator, Kennwort vergessen, Einladung einlösen. Eine Regel, die nur an einer Stelle greift, ist keine.
  - **Was verlangt wird, steht unter dem Kennwortfeld** — in allen fünf Ansichten, aus der Einstellung erzeugt. Wer ein Sonderzeichen verlangt, ohne es hinzuschreiben, lässt raten.
  - **Die Meldungen sind jetzt deutsch.** Sie kamen aus dem Gerüst und standen auf Englisch — samt „Das Feld password" statt „Kennwort". Betrifft alle Kennwortmeldungen der Anwendung, nicht nur die neuen.
  - Bestehende Kennwörter bleiben gültig; die Regel greift, sobald jemand ein neues setzt. Das steht auf der Seite, sonst traut sich niemand, sie anzuziehen.
  - Der Abgleich gegen Datenlecks fragt eine fremde Liste. Ist sie nicht erreichbar, lässt die Prüfung durch — sie fällt still aus, statt zu blockieren. Auch das steht dabei.
  - **Nicht betroffen:** die dokumentierten Kennwörter der Kunden. Dort wird festgehalten, was ist, nicht was sein soll — ein Kunde mit schwachem Kennwort muss dokumentierbar bleiben.

### Security

- **Postfach- und Druckerkennwort lagen im Klartext in der Datenbank.** Sie waren die einzigen beiden Kennwörter ohne Verschlüsselung — gefunden beim Abgleich aller Spalten, deren Name auf ein Geheimnis hindeutet, mit denen, die tatsächlich verschlüsselt sind. Eine Migration verschlüsselt die vorhandenen Werte mit; die Spalten sind dabei groß genug geworden.
  - **Eine Invariante hält es offen:** Wer eine Spalte anlegt, deren Name nach einem Geheimnis klingt, muss sie verschlüsseln — oder im Test eintragen, warum nicht. Beides ist eine Entscheidung; keine ist es nicht.
  - **Die Lizenzschlüssel bleiben bewusst im Klartext.** Sie waren verschlüsselt, und die Änderung wurde zurückgenommen: Nach ihnen wird gesucht — bei Windows-Lizenzen ist der Schlüssel das einzige Suchfeld —, und über eine verschlüsselte Spalte lässt sich nicht suchen. Der Grund steht jetzt im Test, statt dass die Frage offen bleibt.
- **Hinweis für Betreiber: Die Sicherung enthält den Schlüssel zur Verschlüsselung.** `spatie/laravel-backup` sichert das ganze Projektverzeichnis, also auch die `.env` mit dem `APP_KEY`. Ohne Archivkennwort liegt in einer Sicherung der Tresor neben seinem Schlüssel. `BACKUP_ARCHIVE_PASSWORD` ist jetzt in der `.env.example` erklärt — es war vorher nirgends erwähnt.

- **Kein Kennwort steht mehr in einer Antwort der Schnittstelle.** `Server` und `Accesspoint` gingen als JSON hinaus, samt `bmcPassword`, `remotePassword` und dem WLAN-Kennwort — bisher als verschlüsselter Wert. Nutzlos für den Aufrufer, und ein Leck in dem Moment, in dem jemand aus dem Attribut einen Cast macht. Sie sind jetzt aus der Serialisierung ausgenommen.

### Fixed

- **Die Server-Schnittstelle war nicht erreichbar.** `/{customer}` passt auf jedes einzelne Segment und stand vor ihr: `GET /api/servers` suchte einen Kunden namens „servers" und endete in einem 404. Aufgefallen erst beim Durchspielen mit echten Tokens.
- **`GET /api/customers` ohne Suchbegriff endete in einem Serverfehler.** Die Suche erwartete einen String und bekam `null`.

- **Eine URL an einer Firewall konnte fremden Code ausführen.** `management_url`, `url_user` und `url_external` werden nur auf ihre Länge geprüft — dort steht oft eine nackte IP, eine strenge Regel wäre falsch. Sie landeten aber als `href` in der Karte: Stand dort `javascript:…`, führte **jeder Klick** den Code aus — in der Sitzung dessen, der klickt, nicht dessen, der ihn eingetragen hat.
  - Der Schutz sitzt jetzt dort, wo der Link entsteht: Verlinkt wird nur, was `http` oder `https` ist. Alles andere steht weiterhin da, nur nicht als Link. Das deckt auch ab, was längst in der Datenbank steht.
  - Positivliste, keine Sperrliste — andersherum müsste man jedes Schema kennen, das ein Browser ausführt.
- **Sechs Alpine-Ausdrücke setzten Werte in Anführungszeichen zusammen.** Im HTML-Attribut entschlüsselt der Browser den Wert, bevor Alpine ihn auswertet: Aus `&#039;` wird wieder ein Anführungszeichen, und der Ausdruck lässt sich verlassen. Im Browser nachgestellt — ein von der Validierung abgewiesener Wert kam über `old()` zurück und führte Code aus. Alle sechs nutzen jetzt `@js(…)`.
  - **Eine Invariante hält es offen:** Ein Test durchsucht alle Blade-Dateien nach dieser Schreibweise. Wer morgen eine hinzufügt, merkt es sofort.
- SVG ist als Dateianhang nicht mehr erlaubt — ein SVG darf Skripte enthalten, und an einer Lizenz hat eines ohnehin nichts zu suchen. (Bei Bildern stand es nie zur Wahl.)

- **Ein Kundennutzer konnte Dateien in das Verzeichnis eines anderen Kunden schreiben.** Beim Hochladen an Lizenzen und Zertifikaten ging die eingegebene Bezeichnung ungeprüft in den Ablagepfad. Mit `../../../../fremder-kunde/files/vertrag` landete die Datei dort — und überschrieb, was dort lag. Nachgestellt und belegt, bevor der Schutz entstand; ein Test hält den Angriff jetzt offen.
  - Bezeichnung **und** Endung laufen jetzt durch `App\Support\Dateiname`. Die Endung kam ebenso ungeprüft durch: Sie stammt aus dem Dateinamen, den der Browser mitschickt, und den bestimmt der Absender.
  - Der Zeitstempel im Namen war nie ein Schutz davor — er verhindert nur, dass zwei gleichnamige Dateien sich überschreiben.
- **Diese Uploads wurden überhaupt nicht geprüft.** Weder wie groß die Datei ist noch was sie ist: Eine 60 MB große Datei ging durch, eine `.php` auch. Jetzt gilt eine Positivliste erlaubter Endungen (`config/custom.php`) und eine Größe.
- Der Download einer Kundendatei sendet `X-Content-Type-Options: nosniff` — wie die übrigen Ausgabestellen.

### Added

- **Einstellungen → Allgemein ist in drei Karten geteilt:** „Name und Logo", „Zeitzone", „Hochladen". Zeitzone und Uploadgrenze standen unter der Überschrift „Name und Logo" — dort suchte sie niemand.
- **Die Obergrenze für Uploads steht unter Einstellungen → Allgemein.** Vorher nur in `config/custom.php` auf dem Server.
  - Darunter steht, **was der Server überhaupt hergibt**: `upload_max_filesize` und `post_max_size` im Klartext. Ein höherer Wert wird abgewiesen — er wäre ein Versprechen, das nicht hält: Der Upload bräche mitten im Hochladen ab, ohne verständliche Meldung.
  - Auch eine bereits gespeicherte Zahl wird gedeckelt, etwa nach einem Umzug auf einen Server mit engeren Grenzen.
  - Der Hinweis nennt auch, dass ein Webserver davor eine eigene, niedrigere Grenze haben kann — die sieht PHP nicht. (Im mitgelieferten Docker-Bild sind beide auf 24 MB gesetzt.)

### Fixed

- **Für Uploads galten zwei verschiedene Grenzen, und niemand kannte die kleinere.** Livewire lässt ohne Angabe höchstens 12 MB durch, die Anwendung erlaubte 20: Über ein gewöhnliches Formular ging eine 15-MB-Datei, über ein Modal nicht. Jetzt gilt überall dieselbe Zahl, und sie steht an einer Stelle.

## 26.09.01h

### Fixed

- **`composer install` scheiterte auf einem frischen Auscheck-Verzeichnis.** Die neue Begrenzung für „Angemeldet bleiben" spricht den Anmelde-Guard an; der zieht die Sitzung, die Sitzung ist verschlüsselt — und ohne `APP_KEY` wirft der Verschlüssler. Genau das ist der Zustand, in dem `composer install` sein `package:discover` ausführt: vor der `.env`. Der ganze CI-Lauf brach daran ab, bevor auch nur ein Test lief. Die Zeile läuft jetzt nur mit vorhandenem Schlüssel — ohne einen gibt es ohnehin keine Sitzung.

## 26.09.01g

### Added

- **Die Benutzerliste zeigt offene Einladungen.** „offen seit 30.08.2026" oder „abgelaufen 23.08.2026" — bis dahin sah man nicht, wer nie reagiert hat. Der Stand steht auch auf der Benutzerseite über dem Knopf, sonst weiß ein Administrator nicht, ob er gerade zum ersten oder zum zweiten Mal schickt.
  - Der Zeitpunkt steht am Benutzer, nicht in `password_resets`: Dort liegen Einladungen und Kennwort-Zurücksetzungen in derselben Tabelle ohne Merkmal, welche Zeile welche ist — und der Eintrag verschwindet beim Einlösen, die Frage „wer hat nie reagiert?" ließe sich damit gar nicht stellen.
  - Die Ablauffrist wird beim Broker gelesen, nicht noch einmal aufgeschrieben.
- **Ein verbrauchter Wiederherstellungscode sagt, wie viele noch da sind.** Beim letzten steht dabei, was zu tun ist. Wer nicht mitzählt, merkt beim nächsten verlorenen Telefon, dass keiner mehr übrig war — und kommt dann gar nicht mehr herein.
  - Der Hinweis blendet sich **nicht** von selbst aus. Die grüne Meldung nebenan verschwindet nach vier Sekunden — richtig für „gespeichert", falsch hierfür.

### Fixed

- **Eine Pluralform hätte deutschen Nutzern den englischen Satz gezeigt.** `trans_choice` fällt bei fehlender deutscher Übersetzung auf die Ersatzsprache zurück, `__()` tut das nicht. Beim Bauen aufgefallen, nicht im Betrieb.
- Der Test, der Übersetzungen gegen ihre Verwendung abgleicht, übersah Aufrufe, die der Formatierer umgebrochen hatte — und meldete sie als verwaist.

## 26.09.01f

### Added

- **Die Zeitzone lässt sich unter Einstellungen → Allgemein wählen.** Die Anwendung rechnete in UTC, in Deutschland standen damit alle Zeitpunkte zwei Stunden daneben.
  - **Gespeichert wird weiter in UTC** — das ist der Kern. Würde stattdessen `app.timezone` umgestellt, schriebe die Anwendung ab der Umstellung lokale Zeiten in dieselben Spalten, in denen bereits UTC steht: zwei Zeitzonen in einer Spalte, ohne Merkmal, welche Zeile welche ist. Umgerechnet wird deshalb erst beim Anzeigen.
  - **Datumsangaben ohne Uhrzeit** (Ablaufdatum, Beschaffung, EOL) laufen bewusst nicht durch die Umrechnung: Ein Datum um Stunden zu verschieben kann es auf den Vortag kippen lassen.
  - Unter der Auswahl steht die aktuelle Uhrzeit, damit man sieht, was die Umstellung bewirkt.

### Changed

- **„Angemeldet bleiben" hält 30 Tage statt fünf Jahre.** Ohne Angabe lässt Laravel das Cookie praktisch unbegrenzt gelten — in einem Werkzeug, das die Kennwörter ganzer Kundennetze hält, wäre ein gestohlenes Notebook damit ein Dauerzugang. Die Zahl steht in `config/custom.php`.

### Fixed

- Der Protokolleintrag „Zweite Stufe zurückgesetzt" hatte keinen Ereignisnamen — in der Spalte stand „—", und filtern ließ er sich auch nicht.
- Die Ereignisnamen des Protokolls waren im Englischen deutsch geblieben. Der Test, der übersetzte Zeichenketten gegen ihre Verwendung abgleicht, kannte diese Quelle nicht; jetzt schon.

## 26.09.01e

### Added

- **Anmeldungen stehen im Protokoll.** Bis dahin stand dort, wer welchen Server geändert hat — aber nicht, wer sich überhaupt angemeldet hat. In einem Werkzeug, das die Kennwörter ganzer Kundennetze hält, war das die erste Frage nach einem Vorfall und die einzige, die sich nicht beantworten ließ.
  - Drei neue Ereignisse: **Angemeldet**, **Anmeldung gescheitert**, **Anmeldung gesperrt** — mit Herkunft und Browser unter „anzeigen".
  - Auch ein **falscher zweiter Faktor** landet dort. Laravel löst dabei kein Ereignis aus, das Kennwort stimmte ja — und genau dieser Fall ist der interessante: Jemand kennt das Kennwort und kommt trotzdem nicht herein.
  - Das **versuchte Kennwort** steht nirgends. Es steckt im Ereignis mit drin; wer sich beim Benutzernamen vertippt, hätte sein richtiges Kennwort sonst im Klartext im Protokoll.
  - Die Einträge laufen mit derselben Aufbewahrungsfrist ab wie der Rest des Protokolls.
- **„Zuletzt angemeldet" in der Benutzerliste.** Verwaiste Zugänge waren bis dahin unsichtbar — der Werkstudent von vorletztem Jahr hat vielleicht noch ein Konto. Wer sich nie angemeldet hat, steht als „noch nie" da.

### Fixed

- **Zwei Seiten versprachen einen Papierkorb, den es nicht gibt.** Benutzer und Dienste werden **endgültig** gelöscht — die Warnung sagte „wandert in den Papierkorb und lässt sich von dort wiederherstellen". Wer sich darauf verlassen hat, hat einen Zugang im Glauben gelöscht, ihn zurückholen zu können.
- **Der Erstaufnahme-Assistent leerte seine Felder nicht.** Der Server tat es, der Browser nicht: Livewire schützt Eingabefelder beim Morphen, der getippte Name blieb stehen — und ein zweiter Klick auf „Hinzufügen" legte denselben Standort noch einmal an.

## 26.09.01d

### Added

- **Einstellungen → Mail.** Server, Port, Verschlüsselung, Benutzername, Kennwort und Absender lassen sich im Adminbereich pflegen — bis dahin ging das nur über die `.env` auf dem Server.
  - **Was hier steht, gilt statt der `.env`.** Bleibt der Server leer, bleibt alles wie vorher: Eine Installation, die ihren Versand über die Umgebung konfiguriert, läuft unverändert weiter. Unter dem Serverfeld steht, was zurzeit aus der Umgebung käme.
  - **Das Kennwort liegt verschlüsselt.** Die Einstellungen gehen über einen Cache, und ein Kennwort, mit dem sich im Namen der Firma Mail verschicken lässt, hat weder dort noch in einem Datenbank-Abzug etwas im Klartext zu suchen. Es geht auch nie wieder auf die Seite hinaus — nur die Auskunft, dass eines hinterlegt ist. Ein leeres Feld heißt „unverändert"; zum Entfernen gibt es einen eigenen Knopf.
  - **Testmail mit Fehlermeldung.** Schlägt der Versand fehl, steht die Antwort des Servers auf der Seite. „Verbindung fehlgeschlagen" hilft niemandem, „535 Authentication failed" schon. Ohne diese Probe erfährt ein Administrator erst dann von falschen Zugangsdaten, wenn ein Benutzer auf seine Einladung wartet.

## 26.09.01c

### Added

- **Benutzer per E-Mail einladen.** Haken „Per E-Mail einladen" im Formular für einen neuen Benutzer: Statt eines Kennworts, das der Administrator sich ausdenkt und per Zuruf weitergibt, bekommt der Benutzer einen Link und vergibt es sich selbst.
  - Das Kennwortfeld verschwindet, sobald der Haken sitzt. Beides nebeneinander stehen zu lassen wäre die Einladung zum Missverständnis: ein getipptes Kennwort, das nie gilt.
  - **Der Link gilt eine Woche**, nicht eine Stunde. Eine Stunde reicht für „ich habe mein Kennwort vergessen"; eine Einladung geht an jemanden, der vielleicht im Urlaub ist. Dafür gibt es einen eigenen Broker `einladung` — dieselbe Maschinerie wie beim Zurücksetzen, andere Frist.
  - **Erneut schicken** geht auf der Benutzerseite. Im Spam gelandet, Link abgelaufen, versehentlich gelöscht: Das ist der Alltag, nicht der Fehler.
  - Die Mail geht **synchron** hinaus: Ein Administrator soll sofort erfahren, ob sie ankam — und nicht erst der Benutzer, der drei Tage auf nichts wartet. Schlägt sie fehl, steht das auf der Seite statt in einer 500er-Meldung.
  - Der Link ist nur für den Eingeladenen: Als angemeldeter Benutzer landet man auf der eigenen Startseite. Sonst setzte der Administrator am eigenen Rechner eben doch das Kennwort des neuen Benutzers.

- **Die Mails sehen aus wie die Anwendung.** Kopfband in `cerulean-950`, Knopf in `cerulean-600`, heller blauer Untergrund — dieselben Töne wie in der Oberfläche statt des Schwarzgraus aus dem Gerüst. Gilt für alle Mails, nicht nur die Einladung.
  - **Das eigene Logo steht im Kopf**, sofern eines hinterlegt ist. Sonst der Name der Installation als Text: Das eingebaute Zeichen ist ein SVG, und SVG zeigen die meisten Mailprogramme gar nicht erst an — ein Name, der immer ankommt, ist besser als ein Bild, das es meistens nicht tut.
  - Der Kopf zeigt den **eingestellten** Namen, nicht den aus der Konfiguration — eine umbenannte Installation hieß in ihren Mails sonst weiterhin anders.
  - Die Höhe des Logos ist begrenzt, die Breite läuft: Fest auf 75 × 75 gesetzt sah ein breites Logo gequetscht aus.
  - Im Fuß steht jetzt, dass die Nachricht automatisch verschickt wurde, statt „All rights reserved" — diese Mails gehen an Kollegen und Kunden, nicht an Abonnenten.

### Changed

- **Der Text der Einladung.** Er war im Passiv geschrieben und erklärte, was der Knopf direkt darunter ohnehin sagt: „für Sie wurde ein Zugang angelegt. Vergeben Sie sich über den Knopf ein Kennwort." Jetzt: „Sie haben jetzt Zugang zu DokuVault. Es fehlt nur noch Ihr Kennwort."
  - Und **dieselbe Handlung heißt überall gleich**: „Kennwort festlegen" — in der Mail, auf dem Formular dahinter und in der Bestätigung. Vorher hieß sie dreimal anders (vergeben, setzen, gesetzt).
  - Der Hinweis zur Frist klang, als käme die neue Einladung von selbst. Sie kommt nicht von selbst: „Ist er abgelaufen, fragen Sie Ihren Administrator nach einer neuen Einladung."
  - Die Grußformel schließt jetzt mit dem Namen der Installation. „Viele Grüße" ohne Absender darunter sah aus wie abgeschnitten.

### Fixed

- **„Kennwort vergessen" war gar nicht gangbar.** Beide Formulare stammten unverändert aus dem Gerüst: englisch, im alten Layout, und sie fragten nach der **E-Mail** — die Anwendung meldet aber mit dem **Benutzernamen** an, und genau den erwartete auch der Controller. Wer den Weg ging, kam nie an. Beide Seiten sehen jetzt aus wie die Anmeldung und fragen nach dem Benutzernamen.
- **Ein Zugang ohne E-Mail-Adresse führte dabei in einen Serverfehler**, weil die Nachricht an niemanden gehen konnte. Jetzt steht da, woran es liegt.
- Die Anmeldeseite zeigt jetzt Rückmeldungen aus dem vorigen Schritt an. Wer über eine Einladung oder ein zurückgesetztes Kennwort dort ankam, stand vor einer leeren Maske und wusste nicht, ob es geklappt hat.

## 26.09.01b

### Added

- **Zweite Stufe der Anmeldung (TOTP).** Im Profil einzurichten: QR-Code scannen oder das Geheimnis abtippen — beides steht nebeneinander, der Kopierknopf ist derselbe wie überall in der Anwendung. Danach verlangt die Anmeldung zusätzlich zum Kennwort einen Einmalcode aus der Authentifizierungs-App.
  - **Bestätigen, bevor es scharf wird.** Zwischen „Geheimnis erzeugt" und „eingeschaltet" liegt ein stimmender Code. Wer seine App falsch eingerichtet hat, merkt es hier — und nicht bei der nächsten Anmeldung, ausgesperrt.
  - **Acht Wiederherstellungscodes**, einmal angezeigt, jeder genau einmal gültig. Ohne sie wäre ein verlorenes Telefon in einem Werkzeug voller Kundenkennwörter ein verlorener Zugang.
  - **Ein Administrator kann sie zurücksetzen** — der Fall dahinter ist banal und häufig: neues Telefon, Codes im Papierkorb. Es steht im Protokoll, wer es getan hat.
  - **Geheimnis und Codes liegen verschlüsselt** und sind vom Aktivitätsprotokoll ausgeschlossen. Wer das Geheimnis liest, kann jeden Code erzeugen — es ist so schützenswert wie ein Kennwort. Der Invariantentest, der verschlüsselte Spalten selbst findet, greift dafür automatisch.
  - **Der QR-Code entsteht hier**, nicht bei einem Dienst. Ein Geheimnis an einen fremden Server zu schicken, nur damit er ein Bild daraus malt, wäre das Gegenteil dessen, was diese Stufe leisten soll.
  - **Auch der Einmalcode ist gebremst**: fünf Fehlversuche, dann eine Viertelstunde Pause. Sechs Ziffern sind eine Million Möglichkeiten — ohne Zähler in Ruhe durchzuprobieren.
  - Zwischen Kennwort und Code ist niemand angemeldet: In der Sitzung steht nur, **wer** hereinmöchte.
  - Neu dabei: `pragmarx/google2fa` und `bacon/bacon-qr-code`.

- **Ein Administrator kann sie verlangen.** Haken im Benutzerformular: „Zweite Stufe der Anmeldung verlangen". Der Benutzer kommt nach der Anmeldung dann nur bis zu seinem eigenen Profil, bis er eine App verbunden hat — mit einem Hinweis, der sagt warum. Abschalten kann er sie danach nicht, sonst wäre die Pflicht ein Knopf, den man einmal drückt.
  - Die Sperre hängt in der Middleware-Gruppe `web`, nicht an einzelnen Routen: sonst bliebe über `/livewire/update` weiterhin jede Liste und jedes Formular erreichbar, und die Pflicht wäre eine Anzeige.
  - Eine Umleitung, kein 403: Der Benutzer hat nichts falsch gemacht, ihm fehlt ein Schritt — und der steht genau dort, wohin er geschickt wird.
  - Die Benutzerliste zeigt drei Zustände statt zwei: `—`, „verlangt, offen", „eingerichtet". Zwischen verlangt und eingerichtet sitzt genau der Benutzer, der noch nichts getan hat.
  - Auf der Demo wird niemand gezwungen: Dort teilen sich alle Besucher einen Zugang, der erste mit einer App sperrte alle übrigen aus.

## 26.09.01

### Security

- **Anmeldung: die Bremse gegen Durchprobieren greift jetzt auch beim Kennwort-Spraying.** Es gab bisher genau einen Zähler, und der stand auf `Nutzername|IP`. Wer *ein* gängiges Kennwort gegen *viele* Nutzernamen probiert, löste ihn nie aus — jeder Name bekommt einen eigenen, frischen Zähler. Daneben steht jetzt ein zweiter, der nur die Herkunft kennt: 30 Fehlversuche je IP über alle Konten hinweg. Bewusst hoch, weil ganze Büros hinter einer IP hängen; eine erfolgreiche Anmeldung leert ihn wieder, damit ein vertippter Vormittag niemanden dauerhaft aussperrt.
- **Die Sperre hält eine Viertelstunde statt einer Minute.** Der Laravel-Standard erlaubte nach 5 Fehlversuchen schon nach 60 Sekunden die nächsten fünf — 300 Versuche pro Stunde und Konto. Jetzt sind es 20.
- **Kennwort vergessen, Kennwort zurücksetzen und die Kennwortabfrage sind gedrosselt** (5 Versuche je Viertelstunde). Ungedrosselt ließen sich damit Reset-Mails auslösen, vorhandene Nutzernamen abfragen und Zurücksetz-Token raten.
- **Eine Sitzung überlebt die Kennwortänderung ihres Nutzers nicht mehr.** `AuthenticateSession` hängt jetzt in der Middleware-Gruppe `web` und bindet jede Sitzung an den Kennwort-Hash ihres Nutzers. Ändert der Nutzer oder ein Administrator das Kennwort, verfallen alle übrigen Sitzungen — bisher überlebte eine gestohlene Sitzung jede Kennwortänderung, und es gab **keinen Weg, sie loszuwerden**. Bewusst in der Gruppe und nicht an einzelnen Routen: so greift es auch für Livewire, das über `/livewire/update` läuft. Bestandssitzungen fliegen dabei nicht raus, sie bekommen den Hash beim nächsten Aufruf.
- **Die Selbstregistrierung ist entfernt.** `/register` stand offen, obwohl Nutzer in dieser Anwendung ein Administrator anlegt. Ein Konto entstand dabei ohnehin nie — die Route lief in einen Fehler, weil sie keine Rolle vergibt. Übrig blieb eine öffentliche Seite, die es nicht geben sollte.

- **Die Rollennummern 98 und 99 sind aus dem Benutzerformular verschwunden.** `UserRequest` verlangte einen Kunden, wenn die Rolle 98 oder 99 war — feste Nummern aus einer Zeit vor dem Rollen-Adminbereich. Rollen bekommen dort fortlaufende Nummern; solche Rollen gibt es in keiner Installation, die Regel war **nie wahr**. Es war dieselbe tote Annahme, an der auch das Gate `isCustomer` hing (siehe 26.08.31). An ihrer Stelle steht jetzt, was wirklich zählt: die Kundennummer muss zu einem Kunden gehören, den es gibt und der nicht im Papierkorb liegt — geprüft wurde das bisher gar nicht. Dasselbe für die Rolle.
- **Die Kundenauswahl sagt jetzt, was sie bedeutet.** Sie bot „Kein Kunde" an. Wer das aus Versehen stehen lässt, legt einen Benutzer an, der die Daten **aller** Kunden sieht — das steht jetzt dran.

### Changed

- **Vom Administrator vergebene Kennwörter müssen so lang sein wie selbst gesetzte.** Im Adminbereich reichten sechs Zeichen, im eigenen Profil galten acht. Jetzt gilt überall dieselbe Regel.
- Die Sperrmeldung der Anmeldung stand auf Englisch — sie ist jetzt deutsch und nennt Minuten statt Sekunden.

## 26.08.31

### Security

- **Drei Wege, auf denen ein Kunde Daten eines anderen Kunden sehen konnte.** Gefunden beim gezielten Angriff auf die Mandantentrennung — mit einem Nutzer, der **alle Rechte** hatte, damit ihn nur die Trennung aufhält und nicht ein fehlendes Recht.
  - **Die Geräteliste.** `ObjektListe`, mit einem fremden Kunden aufgerufen, lieferte dessen Geräte aus — samt **Benutzername, Kennwort und Seriennummer**.
  - **Die Dateiliste** gab die Dateien des fremden Kunden heraus, **die VLAN-Liste** seine Netze samt Adressen.
  - **Die Kundensuche** zeigte einem Kundennutzer die Namen fremder Kunden.
  - Warum die Route allein nicht reicht: Die `isCustomer`-Middleware hängt an den Routen, **Livewire ruft aber über `/livewire/update`** — dort läuft sie nicht. Wer den Kunden als Parameter entgegennimmt, nimmt ihn von außen entgegen und muss selbst prüfen. `RackEditor`, `PatchPanelPorts` und der Erstaufnahme-Assistent taten das längst; sechs weitere Komponenten nicht.
  - Die Prüfung steht jetzt als `GehoertZumKunden` an einer Stelle und wird von acht Komponenten benutzt. Die Blöcke für Zugangsdaten und IP-Adressen prüfen zusätzlich beim Einhängen statt erst bei der Aktion: Ein Block, der sich mit einem fremden Gerät überhaupt aufbauen lässt, hat schon zu viel gesagt.
  - **Eine Invariante hält es offen:** Ein Test geht alle Livewire-Komponenten durch und verlangt von jeder, die einen Kunden entgegennimmt, eine Prüfung. Wer morgen eine hinzufügt, merkt es sofort.
  - Und ein Test prüft, dass der Angreifer wirklich alle Rechte hat — ein erster Anlauf gab ihm versehentlich gar keine, und die Tests wären grün gewesen, ohne irgendetwas zu beweisen.

### Fixed

- **Ein Kundennutzer wurde nicht als solcher erkannt.** Das Gate `isCustomer` fragte nach den Rollen-Ids **98 und 99** — aus einer Zeit mit festen Rollen. Rollen entstehen längst im Adminbereich und bekommen dort fortlaufende Nummern; die Kundenrollen dieser Installation tragen 11 und 12. Das Gate war damit in jeder echten Installation **nie wahr**.
  - Folge: Die Kopfzeile bot jedem Kundennutzer **Kundensuche, globale Suche und Fernwartung** an — Wege, die für ihn auf eine Weiterleitung oder eine 403-Seite führen.
  - Es fragt jetzt nach der gesetzten `customer_id` — dieselbe Frage, die die `isCustomer`-Middleware und die API längst so stellen.
  - `isCustomerR` und `isCustomerRW` sind entfallen. Sie hingen an denselben Nummern, und ihre einzige Verwendung (der Neu-Knopf) steht ohnehin hinter der Rechtematrix. Ob jemand nur lesen darf, sagt die Rechtematrix.
  - Der vorhandene Test legte eigens eine Rolle mit der Id 99 an und hielt die Abhängigkeit im Kommentar fest — er bewies damit nur, dass es funktioniert, *wenn* die Rolle zufällig diese Nummer hat. Jetzt prüft er den wirklichen Fall: eine frisch angelegte Rolle.

- **Der Verweis auf die Fernwartung stand im Menü ohne das zugehörige Recht.** Die Route verlangt `remote_search`, der Menüpunkt fragte nicht danach — an drei Stellen (Kopfzeile, schlanke Kopfzeile, Seitenleiste). Wer das Recht nicht hat, landete auf einer 403-Seite.

- **„Daschboard"** hieß der Tooltip in der Kopfzeile — samt Eintrag in der Übersetzungsdatei.

- **Ein Gerät durfte ohne Kennwort nicht dokumentiert werden — je nach Gerät.** Ein Etikettendrucker im Netz hat oft gar keinen Login; speichern ließ er sich trotzdem nicht, während Switch, Kamera und Accesspoint es erlaubten. Dahinter standen **fünf verschiedene Schreibweisen** derselben Regel (`required|max:255`, `nullable|max:255`, `nullable`, `max:255` und die leere Zeichenkette).
  - Jetzt gilt ein Prinzip: **Ein Gerät darf ohne Login dokumentiert sein, ein reiner Zugangsdatensatz nicht.** Pflicht bleibt das Kennwort nur bei Webzugang und DynDNS — dort ist es der Gegenstand.
  - Fünfzehn Regeln angeglichen; zwei davon hatten gar keine Längenprüfung.
  - Ein Test hält die Regel als Invariante fest, statt sie an einer Stelle zu prüfen.

- **Telefon, DECT und Ansprechpartner hießen „#15".** Im Protokoll, im Papierkorb und in der globalen Suche. Aufgefallen bei der Suche nach einer MAC-Adresse: Sie fand das richtige Telefon und nannte es „#14".
  - `config('custom.name_fields')` kannte weder `extension` noch `role` — beide stehen jetzt darin, und zwar **vor** `username`: Ein Telefon führt beides, und „admin" wäre die schlechtere Auskunft.
  - Ansprechpartner und TK-Anlage haben ein eigenes `protokollName()` bekommen. Die Anlage hieß vorher tatsächlich „admin" — der Rückfall auf den Benutzernamen, und damit schlimmer als eine Nummer.

- **Die globale Suche benutzte die zentrale Namenslogik gar nicht.** Sie hatte eine eigene Kette `name ?? ssid ?? wan_ip ?? '#id'` und ging damit an `name_fields` und `protokollName()` vorbei. Jetzt fragt sie dieselbe Quelle wie Protokoll und Papierkorb.
  - Die Netzwerkdose wäre dabei beinahe abhandengekommen: Sie führt die Methode nicht, weil sie nicht protokolliert wird. Ein Test prüft jetzt für **jede** der 25 Trefferarten, dass sie sich benennen kann.

- **Die Vorschau zeigte beim Öffnen die falsche Blende.** `mount()` reichte sieben Werte an eine Methode mit drei Parametern durch — die eigene Zeichnung landete auf dem Platz der Portanzahl und ging verloren. Sichtbar wurde es erst nach einer Änderung im Formular, weil dann der andere Weg griff. Ein Test hält jetzt fest, dass ein USW-Pro-48-PoE schon beim Öffnen seine achtundvierzig Buchsen zeigt.

### Changed

- **Aufgeräumt, was beim Umbau liegen geblieben ist.**
  - **Die Erklärungen in `config/custom.php` standen über den falschen Schlüsseln.** Neun Kommentarblöcke waren von ihren Arrays abgerückt — über `secret_columns` stand die Erklärung zum SSH-Verfahren, über `activity_events` die zu den Admin-Rechten. Jeder sitzt jetzt wieder bei dem, was er beschreibt. Ein zehnter beschrieb eine Konfiguration, die es seit dem Rack-Katalog als Tabelle nicht mehr gibt; der ist weg.
  - **Die Bildverwaltung stand zweimal im Code.** `bildUrl()`, `bildPfad()`, `bildLoeschen()` und der Haken zum Aufräumen beim Löschen waren im Rack-Katalog und in den Gerätemodellen wortgleich — jetzt einmal als `HatBild`. Das Model nennt nur noch Ordner und Route.
  - **Dasselbe in den beiden Admin-Controllern**: Ablegen, Ersetzen, Entfernen und Ausliefern liegen als `PflegtBilder` an einer Stelle. Beim Anlegen entsteht das Bild jetzt zusammen mit dem Datensatz, statt in einem zweiten Schritt nachgereicht zu werden.

## 26.08.29

### Added

- **Gerätemodelle: ein Foto, das für alle Kunden gilt.** Wer bei einem Kunden eine „APC Smart-UPS 1500" fotografiert, sieht das Bild bei jedem weiteren Kunden wieder, bei dem dieselbe USV steht — und in Racks, die längst dokumentiert sind.
  - **Ohne neue Verknüpfung an neun Tabellen.** Hersteller und Modell stehen an jedem rack-fähigen Gerät längst als Felder; der Katalog wird darüber gefunden. Niemand muss etwas nachpflegen, und im Geräteformular ändert sich nichts.
  - Verglichen wird über normalisierte Schlüssel — kleingeschrieben, getrimmt, Mehrfachleerzeichen zusammengezogen. „APC " und „apc" sind dasselbe. Mehr Normalisierung wäre Raten: „Hewlett Packard" und „HP" zusammenzuführen ist eine Entscheidung, die ein Mensch trifft.
  - Der Gerätetyp gehört zum Schlüssel. Ohne ihn träfe ein Switch „RS-1000" auf einen Recorder gleichen Namens.
  - Die Reihenfolge beim Zeichnen: Foto des Katalogelements, sonst Foto des Gerätemodells, sonst die gezeichnete Blende — in der Rack-Ansicht, im Editor und im PDF.
  - **Die Höhe kommt mit.** Switch, NAS, Router, USV und Recorder führen keine eigene Höheneinheit; beim Einbau zählt jetzt die des Modells. Die eigene Angabe eines Geräts geht ihr weiterhin vor.
  - Das Bild geht ohne Mandantenprüfung heraus, anders als Gerätedaten und mit Absicht: Es zeigt eine Frontblende, die im Katalog des Herstellers genauso steht, und soll gerade kundenübergreifend gelten.
  - **Hochladen geht auch direkt im Geräteformular**, nicht nur im Adminbereich: Wer eine USV anlegt, gibt das Foto gleich mit. Es landet trotzdem im Modellkatalog, nicht am Gerät — der Hinweis darunter sagt das. Das Feld erscheint abgeleitet aus `rack_device_types` (wer im Rack sitzt, hat eine Frontblende) und nur mit dem Recht `admin_catalog`: Das Bild gilt für alle Kunden, wer nur die eigene Dokumentation pflegen darf, soll nichts hinterlegen, das anderswo erscheint. Ohne Hersteller wird es abgelehnt, statt im Nichts zu landen.
  - **Der Treffer meldet sich beim Tippen**, nicht erst beim Speichern: Sobald Hersteller und Modell stehen, erscheint ein bereits hinterlegtes Bild samt „Hinterlegt für APC Smart-UPS 1500". Das ist die Rückmeldung, die den Abgleich über die Schreibweise erst brauchbar macht — man sieht, dass er getroffen hat, und lädt nichts doppelt hoch. Laufend übertragen werden nur diese beiden Felder und nur bei Geräten mit Frontblende; jedes andere Feld bliebe sonst eine Serveranfrage je Tastenpause schuldig.
  - Alle Einträge werden einmal je Anfrage geladen; eine Rack-Ansicht mit zwanzig Einbauten bräuchte sonst zwanzig Abfragen. Abgelegt im Container, nicht in einer statischen Eigenschaft — die hätte den Rollback zwischen zwei Tests überlebt.

- **Vier Gerätemodelle als Beispiel, jedes mit einer eigenen Zeichnung.** Zwei UniFi-Switche, eine Rack-USV und ein 1-HE-Server — sie stehen im Demo-Datensatz und sitzen im Schrank „Rack HH-01".
  - Der Zweck ist zu zeigen, was der Katalog kann: Ein Gerät, dessen Hersteller und Modell zu einem Eintrag passen, bekommt dessen Blende — bei jedem Kunden, ohne dass jemand etwas verknüpft.
  - Die Zeichnungen liegen als Blade-Ansichten im Projekt (`resources/views/components/rack/modelle/`) und werden über einen Schlüssel aus `config('custom.rack_model_drawings')` gewählt. Der Wert kommt aus der Datenbank und wird deshalb gegen die Liste geprüft, bevor `@include` ihn sieht — sonst wäre der Name einer Blade-Datei von außen bestimmbar.
  - **Kein Herstellerkatalog.** Vier reichen als Beispiel; ein vollständiger wäre Pflegearbeit ohne Ende. Alles Übrige zeichnet die Blende des Gerätetyps.
  - Ein Eintrag beschreibt nur, **wie das Gerät aussieht**: Hersteller, Modell, Höhe, Einbautiefe und dann entweder eine Zeichnung oder ein Bild. Portzahlen und Ähnliches standen zwischenzeitlich dort und sind wieder weg — an einer USV gibt es nichts zu zählen, und ein Feld, das nur bei Switchen etwas bewirkt, gehört nicht in ein Formular für alle Gerätetypen.

- **Die erlaubten Bildformate stehen an einer Stelle.** `config('custom.bild_formate')` statt zweier wortgleicher Konstanten in `AdminAllgemein` und `RackCatalogItem` — ein später erlaubtes Format hätte man sonst an drei Stellen nachtragen müssen.

- **Der Rack-Katalog nimmt eigene Bilder auf.** Wer ein Gerät hat, das keine der elf Zeichnungen trifft, lädt ein Foto der Frontblende hoch; es tritt in der Vorschau, im Rack und im PDF an die Stelle der Zeichnung.
  - Die gewählte Darstellung bleibt daneben stehen. Wird das Bild wieder entfernt, zeichnet die Frontansicht sofort weiter — es geht nichts verloren.
  - Kein SVG, aus demselben Grund wie bei den Logos: Eine SVG-Datei darf Skript enthalten, und von derselben Herkunft ausgeliefert wäre das ausführbarer Code in einer Dokumentation, in der Kennwörter stehen.
  - Die Datei liegt privat und geht durch einen Controller heraus, wie jede Datei dieser App. Die Adresse steht hinter `auth`, aber außerhalb des Adminbereichs: Gepflegt wird das Bild dort, zu sehen ist es in jedem Rack — auch bei einem Kunden, der den Adminbereich nie betreten darf.
  - Ein gelöschter Katalogeintrag nimmt sein Bild mit. Bereits verbaute Elemente bleiben stehen; sie haben Bezeichnung, Höhe und Darstellung beim Einbau kopiert und erscheinen dann wieder als Zeichnung. Der Hinweis über dem Löschen-Knopf sagt das jetzt auch — er versprach vorher einen Papierkorb, den es für Katalogelemente nie gab.

- **Die Vorschau zeigt einen kleinen Schrank statt einer freistehenden Blende.** Erst darin ist zu sehen, wie viel Platz ein Element einnimmt: Eine Blende allein sieht bei einer und bei drei Höheneinheiten gleich aus.
  - Sie zeichnet bei jeder Änderung neu, statt alles vorzuhalten. Ein Patchfeld mit 2 HE hat zwei Portreihen, keine gestreckte — alle elf Darstellungen in allen acht Höhen vorab auszuliefern wären 737 KB Auszeichnung auf einer Formularseite gewesen.
  - Darunter steht die empfohlene Auflösung, mitlaufend zur eingestellten Höhe: **1200 × 110 Pixel je HE**. Eine 19-Zoll-Blende ist 482,6 mm breit und 44,45 mm je Höheneinheit hoch, also 10,86 : 1 — glatt aufgehen würde nur 1086 × 100. Zwei krumme Zahlen für 0,5 % Genauigkeit sind es nicht wert.
  - Die Liste zeigt dieselbe Blende als Vorschaubild in der ersten Spalte.

### Changed

- **Die gezeichnete Frontansicht hat jetzt das Seitenverhältnis einer echten Blende.** Ihre Breite richtete sich nach der Umgebung, die Zeilenhöhe stand fest bei 2 HE-Zeilen zu je 2 rem — gemessen kam eine 1-HE-Blende so auf 7,5 : 1 statt 10,9 : 1 und sah aus wie ein Klotz. Der Schrank bekommt seine Breite jetzt aus der Zeilenhöhe (das 10,857-fache, plus Skala, Schienen, Polster und Rahmen); auf der Rack-Seite stimmt das Verhältnis damit exakt. Zeile für Zeile liegt er weiter auf gleicher Höhe mit dem Schema daneben — die Zeilenhöhe blieb unangetastet.

- **Ein Katalogelement darf höchstens acht Höheneinheiten hoch sein**, vorher 42. Größer gibt es 19-Zoll-Einbauten praktisch nicht, und es ist dieselbe Grenze, die der Rack-Editor beim Ändern einer Höhe schon zog.

- **Das Abbild wird auf nativen Runnern gebaut, je Architektur einer.** Vorher lief arm64 emuliert auf einem amd64-Runner: Ein Lauf brauchte rund zwanzig Minuten, und `npm ci` blieb dabei zeitweise ganz stehen — der Grund, warum die Bauschritte inzwischen ohnehin auf der Architektur des Bauknechts laufen.
  - Beide Architekturen bauen **parallel** und legen ihr Ergebnis nur unter dem Digest ab, ohne Markierung. Erst ein dritter Job fasst sie zu einem Manifest zusammen und setzt `latest` und die Version. Würde jeder Lauf gleich markieren, überschriebe die zweite Architektur die erste.
  - Der Cache liegt getrennt je Architektur — ein gemeinsamer überschriebe sich gegenseitig, weil die Zwischenstufen verschiedene sind.
  - Zum Schluss wird nachgesehen, was tatsächlich in der Registry steht: Fehlt eine der beiden Architekturen im Manifest, bricht der Lauf ab. Vorher hätte niemand gemerkt, wenn nur die Hälfte oben angekommen wäre.
  - QEMU entfällt damit vollständig. Native ARM-Runner sind für öffentliche Repositories kostenfrei.

- **Das Docker-Abbild liefert jetzt über nginx und php-fpm aus.** Vorher lief darin `php artisan serve` — ein Entwicklungswerkzeug: einzelthreadig, ohne Opcache, und für jede CSS-Datei sprang PHP an.
  - **nginx liefert `/build/` selbst aus**, mit dauerhaftem Cache-Header. Die Dateinamen tragen einen Inhalts-Hash, ein Neuladen kann also nichts Veraltetes bringen.
  - **Opcache ist an**, mit abgeschalteter Zeitstempelprüfung: Im Container ändert sich der Quelltext nie.
  - **Upload-Grenzen passen zur Anwendung.** Sie nimmt Dateien bis 20 MB an; nginx und PHP erlauben 24 MB. Vorher hätte nginx bei 1 MB abgebrochen — mit einem Serverfehler statt einer Meldung.
  - Ein Container bleibt es trotzdem, gehalten von supervisord. Sauberer wären zwei, einer je Prozess; dann wäre das veröffentlichte Abbild allein aber nicht lauffähig, und genau das soll es sein.
  - Der Rauchtest beweist die Umstellung, statt sie anzunehmen: Er zieht den gehashten CSS-Namen aus der Seite, prüft Auslieferung und Cache-Header und fragt Opcache ab. Ohne diese Prüfungen wäre ein stillschweigend nicht greifender nginx-Block nicht aufgefallen.

## 26.08.28

### Changed

- **Die Migrationen sind von 117 auf 78 zusammengezogen.** Sie bleiben, was sie waren — lesbare Schritte mit `migrate:rollback` —, nur ohne die Spuren der Entstehungszeit. Drei Gruppen sind verschwunden:
  - **Abgeschlossene Lebensläufe:** Tabellen, die angelegt und später wieder entfernt wurden (`rooms`, `rack_cabinets`, `rack_devices`, `securepoint_utms`, `radiocenters`, `login_nas`, `login_recorders`) — samt der Migrationen, die sie anlegten, umzogen und löschten. Auf einer frischen Datenbank entstanden sie nur, um kurz darauf zu verschwinden.
  - **Nachträgliche Spalten** wanderten in die Anlege-Migration ihrer Tabelle, mitsamt ihren Kommentaren. Ausgenommen sind Spalten mit Fremdschlüssel auf eine *später* entstehende Tabelle: `vms.cluster_id` verweist auf `clusters`, das Jahre nach `vms` angelegt wird — nach vorn gezogen ließe sich die Bedingung nicht bilden.
  - **Nachrüstungen für Bestandsdaten:** sechs Rechte-Migrationen (dieselben Rechte legt der `PermissionRoleSeeder` aus `config/custom.php` an) und vier Backfills, die auf einer leeren Datenbank nichts tun.
  - Belegt statt behauptet: Das Schema vor dem Umbau wurde gesichert und danach neu erzeugt. **66 Tabellen, jede mit exakt denselben Spalten, Typen, Vorgaben und Schlüsseln.** Nur die physische Spaltenreihenfolge weicht ab, wo eine Spalte jetzt beim Anlegen statt später entsteht — für die Anwendung ohne Bedeutung.
  - Sechs Tests prüften eine einmalige Datenmigration, indem sie deren Datei luden. Ihr Gegenstand ist entfallen, sie mit ihm.

## 26.08.28

### Added

- **Das Docker-Abbild wird auf Docker Hub veröffentlicht.** Gebaut und geprüft wurde es schon vorher — es lag nur nirgends, wo man es herunterladen kann.
  - Veröffentlicht wird bei jedem Push auf `main` und bei jedem `v*`-Tag, **nachdem** der bestehende Rauchtest durchgelaufen ist: Container hochfahren, anmelden, Demo-Daten prüfen. Ein kaputtes Abbild kommt so nicht in die Registry.
  - Der Push-Auslöser hat seinen Pfadfilter verloren. Das Abbild trägt die Anwendung in sich, also macht **jede** Codeänderung ein veröffentlichtes `latest` veraltet — vorher wurde nur bei Änderungen am Dockerfile gebaut.
  - Zwei Markierungen: `latest` für den letzten Stand, `YY.MM.DD` für einen festen. Die Version kommt aus dem Changelog, derselben Quelle, aus der die Oberfläche sie liest.
  - Gebaut für `amd64` und `arm64`, damit es ohne Emulation auch auf Apple-Silicon und Raspberry läuft. Die beiden Bauschritte davor — Composer und Vite — laufen dabei ausdrücklich auf der Architektur des Bauknechts: Sie erzeugen PHP-Quelltext, CSS und JavaScript, alles ohne Architekturbezug. Emuliert blieb `npm ci` für arm64 praktisch stehen.
  - Ohne hinterlegte Zugangsdaten wird nur gebaut, nicht veröffentlicht — der Lauf bleibt grün und sagt, welche Geheimnisse fehlen. Sonst wäre der Workflow in jedem Klon rot, ohne dass etwas kaputt ist.
  - `docker/HUB.md` wird als Beschreibung auf die Docker-Hub-Seite gespiegelt: Compose-Beispiel, Umgebungsvariablen und der Hinweis, dass ein fester `APP_KEY` Pflicht ist, sobald echte Daten im Spiel sind. Der Bildname im Beispiel steht nicht im Quelltext, sondern wird beim Hochladen aus demselben Geheimnis eingesetzt, aus dem auch der Bildname gebildet wird — so zeigt das Beispiel immer auf genau das Repository, auf dem es steht.
  - Das Aktualisieren der Beschreibung ist ein **eigener Job ohne Bindung an den Bau**: Eine Textänderung an der Seite zieht sonst zwanzig Minuten Multi-Arch-Bau nach sich.

## 26.08.27d

### Removed

- **Altlasten aufgeräumt.** Nach dem Entfernen der alten Seiten blieb Totes zurück; eine systematische Suche fand es:
  - **37 Blade-Komponenten** ohne einen einzigen Verwender — vor allem `x-create.select.*`, `x-edit.select.*`, `x-create.hidden/radio` und acht ungenutzte SVGs. Die Prüfung berücksichtigt, dass Symbole dynamisch über `svg="svg.login"` eingebunden werden; sie lief bis zum Stillstand, weil jede Löschung die nächste Komponente verwaisen lassen kann.
  - **Zwei leere Controller** (`PermissionController`, `RoomController`) — Klassen ohne Inhalt, ohne Route, ohne Referenz.
  - Die veröffentlichte View von **`livewire-ui-modal`**, einem Paket, das seit langem nicht mehr installiert ist.
  - **`alpinejs` und `@fontsource/space-grotesk`** aus `package.json`: Alpine kommt gebündelt aus Livewire, die Schrift wurde nie eingebunden. Das gebaute JavaScript ändert sich dadurch nicht — der Beweis, dass beides ungenutzt war.
  - **`rooms`**: Model, Factory, API-Controller, drei API-Routen, die Relation am Standort und die (leere) Tabelle. Eine Oberfläche gab es nie; der Rack-Standort ist bewusst Freitext. Im API-Controller für Accesspoints entfielen damit auch die Parameter `$site` und `$room`, die keine Route je lieferte und keine Methode je benutzte.

  Das gebaute CSS schrumpft von 78,6 auf 76,7 KiB.

## 26.08.27c

### Added

- **Eigene Fehlerseiten für 403, 404, 419, 500 und 503.** Gemeldet: Die 404 blieb hell, obwohl die Anwendung auf dunkel stand. Der Grund lag nicht am Hell/Dunkel-Schalter, sondern daran, dass es gar keine eigene Seite gab: Laravels eingebaute Seite bringt ihr eigenes CSS mit und entscheidet über `prefers-color-scheme` — also nach der Einstellung des **Betriebssystems**. Die Anwendung schaltet dagegen über die Klasse `dark` aus `localStorage`. Wer die Anwendung auf dunkel, das System aber auf hell gestellt hatte, bekam eine grelle Seite.
  - Die neuen Seiten nutzen dasselbe Skript wie die Layouts und dasselbe CSS wie der Rest — sie folgen also der Anwendung.
  - Bewusst ohne Navigation und ohne Livewire: Eine Fehlerseite muss auch dann noch stehen, wenn darunter etwas kaputt ist. Der eigene Anwendungsname wird über `rescue()` geholt, sonst risse ein Datenbankausfall genau die Seite mit, die ihn melden soll.
  - Zwei Wege hinaus: zur Startseite und dahin, wo man herkam.
  - Dazu ein trockener Satz, klein und grau unter der Erklärung, **zufällig aus einer Liste je Statuscode** — beim zweiten Mal steht etwas anderes da. Auf der 404 etwa „Der Vorgänger wusste, wo das war.", auf der 500 „Es lag nicht am DNS. Diesmal wirklich nicht." Die Sprüche stehen in `config/custom.php`, nicht im Blade.

## 26.08.27b

### Removed

- **Die alten /create- und /edit-Seiten sind weg.** Seit Listen und Formulare als Modal laufen, verlinkte sie niemand mehr — erreichbar waren sie nur noch, wer die Adresse von Hand eintippte. Entfernt: 78 Ansichten, 195 Controller-Methoden und die zugehörigen Routen für 39 Typen. Was bleibt: **Rack und Patchfeld** haben kein Modal und behalten ihre Seiten, ebenso der gesamte Admin-Bereich.
  - Die Ressourcen-Routen dieser Typen stehen jetzt auf `only(['index'])` statt `except(['show'])` — die Adressen liefern 404 statt einer Seite, die niemand mehr pflegt.
  - Die `index()`-Methoden luden zum Teil noch Daten, die die Livewire-Liste gar nicht verwendet — bis zu einer `paginate(25)`-Abfrage bei **jedem** Seitenaufruf. Sie holen jetzt nur noch den Kunden.
  - 93 Übersetzungen entfielen mit den Seiten („Neuer Server", „Stammdaten speichern" …). Gefunden hat sie der Übersetzungstest selbst.
  - Der Dokumentations-Assistent verlinkte erfasste Einträge auf ihre Bearbeiten-Seite; er führt jetzt in die Liste, in der das Modal sitzt.

### Fixed

- **Regeln, die ein anderes Feld heranziehen, griffen im Modal nicht.** „Das Gateway muss im Netz liegen" baut seine Prüfung aus `$this->input('subnet')` des Requests — im Modal hatte der aber keine Eingabe, die Regel prüfte gegen `null` und ließ alles durch. Ein Gateway außerhalb des Netzes wurde damit stillschweigend gespeichert. Das Formular reicht die Werte jetzt an den Request weiter.

- **Ein gelöschter Cluster ließ seine Server mit ungültiger Zugehörigkeit zurück.** Das Auflösen steckte im `destroy` des Controllers, nicht im Model — beim Löschen über das Modal lief es deshalb nie. Es steht jetzt am Cluster selbst und gilt damit auf jedem Weg.

## 26.08.27

### Fixed

- **Der Status eines AD-Benutzers stand im Fenster anders als in der Liste.** Gemeldet für einen aktiven Benutzer, der als `—` erschien. Dahinter steckten zwei Fehler:
  - **Ein deaktivierter Benutzer wurde im Fenster als „Aktiv" angezeigt** — der schwerere Fall. Beim Laden ins Formular wird jeder Wert in Text gewandelt, und `(string) false` ergibt in PHP `''` und nicht `'0'`. Das Feld kam leer an, und eine Auswahl ohne passenden Eintrag zeigt ihren ersten — also das Gegenteil des Gespeicherten. Betraf jedes Ja/Nein-Feld in einer festen Auswahlliste.
  - **Ohne gespeicherten Status behauptete das Fenster einen.** Ist nichts hinterlegt, gibt es jetzt einen Eintrag „— unbekannt —" statt stillschweigend „Aktiv". Bloßes Speichern macht daraus auch keine Aussage.

### Changed

- **Der Status steht als Haken oder Kreuz in der Liste, nicht als Wort.** Ein Zeichen erfasst man beim Überfliegen schneller als „Aktiv"/„Deaktiviert", und die drei Zustände — aktiv, gesperrt, unbekannt — sind auf einen Blick unterscheidbar. **Gesperrte Zeilen treten zurück**: Das Konto ist dokumentiert, aber selten das, wonach man sucht. Ein *unbekannter* Status graut nichts aus — nicht dokumentiert heißt nicht unwichtig. Die Bedeutung hängt nicht allein an der Form: Jedes Zeichen trägt seine Beschriftung für Vorlesewerkzeuge und für alle, denen Grün und Grau gleich aussehen.

- **Die AD-Demo-Daten sehen aus wie ein echtes Verzeichnis.** Vorher wurden Vorname, Nachname, Benutzername und E-Mail unabhängig voneinander gewürfelt — in einer Zeile standen damit drei verschiedene Personen, und jeder hatte eine eigene Mail-Domain.
  - Benutzername und Adresse kommen jetzt aus dem Namen: „Anna Berger" wird `anna.berger` und `anna.berger@kunde.de`. Umlaute werden dabei aufgelöst.
  - **Eine Domain für alle** — daran erkennt man, dass die Daten zusammengehören.
  - Nicht jeder hat eine Adresse: Dienstkonten (`svc-backup`, `svc-scan`) tragen weder Namen noch Mail. Das ist der Fall, in dem eine leere Spalte richtig ist.
  - **Alle drei Status-Zustände kommen vor**, ausdrücklich gemischt statt dem Zufall überlassen: sieben aktive, zwei gesperrte Ex-Mitarbeiter, einer ohne dokumentierten Status. Vorher ließ die Factory `enabled` ganz offen — deshalb stand bei allen 35 Benutzern `—`. Aus echten Importen kam der Wert ohnehin, der Agent liest `Enabled` aus dem AD mit.

## 26.08.26

### Added

- **SSH-Schlüssel lassen sich dokumentieren.** Neue Liste unter *Logins → SSH-Schlüssel*, mit Name, Benutzer, Verfahren (Ed25519, ECDSA, RSA), öffentlichem und privatem Schlüssel, Passphrase und Beschreibung. Beide Schlüsselfelder sind mehrzeilig und in Festbreitenschrift — in einem einzeiligen Feld ist ein Schlüssel ein Strich, den man nicht prüfen kann.
  - Ein Schlüssel liegt technisch in derselben Tabelle wie die Logins und **hängt über dieselbe Verknüpfung an Geräten**. Damit gilt für ihn, was für ein Kennwort gilt: einmal dokumentiert, an drei Servern verknüpft, unter „Verwendet bei" sichtbar, wo er gilt. Ein eigener Speicher daneben hätte das Muster ein zweites Mal gebaut.
  - Getrennt sind die beiden nur in der Anzeige: Ein Schlüssel taucht nicht in *Logins Allgemein* auf und ein Kennwort nicht in der Schlüsselliste — „welcher Key gilt auf SRV-01?" ist eine andere Frage als „wie lautet das Kennwort?".
  - Der private Schlüssel wird verschlüsselt abgelegt, der öffentliche nicht: Der ist zum Verteilen da und muss durchsuchbar bleiben, damit man ihn in einer `authorized_keys` wiederfindet. Im PDF steht er deshalb auch — der private nicht, den bekäme man aus einem weitergereichten Dokument nicht mehr zurück.

- **Am Gerät sind Schlüssel als solche erkennbar.** Gemeldet: In der Auswahl „Vorhandenes Login" sah man einem Namen nicht an, ob dahinter ein Kennwort oder ein Schlüssel steckt.
  - Die Auswahl ist jetzt nach *Kennwörter* und *SSH-Schlüssel* gruppiert.
  - Verknüpfte Schlüssel tragen ein Kürzel **SSH** — in der Tabelle und auf der Gerätekarte. Ohne das stand unter „Passwort" eine Passphrase, ohne dass man es sehen konnte. Ein Schlüssel ohne Passphrase steht als „ohne Passphrase" da statt als Strich: Das ist eine Aussage, kein fehlender Wert.

- **SSH-Schlüssel führen ihren Fingerprint.** Der SHA256-Fingerprint steht in der Liste und ist **durchsuchbar** — das ist der Weg vom `SHA256:…` aus einer `authorized_keys` auf einem Server zurück zum dokumentierten Schlüssel.
  - Abgeleitet, nicht eingegeben: Er wird bei jedem Speichern aus dem öffentlichen Schlüssel neu berechnet und kann so nicht von ihm abweichen.
  - In der Liste steht er **gekürzt mit Kopier-Knopf**, vollständig im Tooltip. Ganz ausgeschrieben sind es 50 Zeichen ohne Trennstellen — die Spalte brach auf fünf Zeilen um und bestimmte die Zeilenhöhe, obwohl man den Wert nur beim Vergleichen liest. Das `SHA256:` davor ist bei jedem gleich und entfällt in der Anzeige.
  - Gerechnet wird in PHP, nicht über `ssh-keygen`: Es ist der Base64-Hash des Schlüsselblocks, ein Unterprozess je Listenzeile wäre unverhältnismäßig. Ein Test vergleicht das Ergebnis für Ed25519, RSA und ECDSA mit dem, was `ssh-keygen -lf` ausgibt.

- **Der Fingerprint steht auch am Gerät.** Im Zugangsdaten-Block und auf der Gerätekarte — dort, wo man ihn braucht: Auf dem Server liefert `ssh-keygen -lf ~/.ssh/authorized_keys` je Eintrag ein `SHA256:…`, und erst der Vergleich damit zeigt, ob ein dokumentierter Schlüssel wirklich noch installiert ist und ob dort einer liegt, den niemand kennt. Die Spalte erscheint nur, wenn am Gerät überhaupt ein Schlüssel hängt — bei reinen Kennwörtern wäre sie durchgehend leer.

- **Ein Schlüsselpaar lässt sich im Fenster erzeugen.** Knopf *Schlüsselpaar erzeugen* im SSH-Schlüssel-Fenster: füllt öffentlichen und privaten Teil, mit optionaler Passphrase. Der Kommentar am öffentlichen Schlüssel wird aus Benutzer und Name gebildet (`deploy@deploy-ci`) — daran erkennt man ihn später in einer `authorized_keys` wieder.
  - Erzeugt wird mit `ssh-keygen`, nicht in PHP nachgebaut. Das OpenSSH-Format des privaten Teils ist eine gepackte Binärstruktur, mit Passphrase kommen bcrypt-KDF und aes256-ctr dazu; ein hier nachgebauter Schlüssel wäre im Zweifel subtil falsch — und das fällt erst auf, wenn ihn nachts ein Server ablehnt. Die Tests lassen `ssh-keygen` das Ergebnis deshalb selbst wieder ableiten.
  - Erzeugen speichert nicht: Erst der Speichern-Knopf legt an. Beim Bearbeiten wird nachgefragt, sonst ist ein dokumentierter Schlüssel mit einem Klick weg.
  - Der Mechanismus ist allgemein (`erzeuger` in `config/forms.php`) — das Fenster kennt nur „dieser Typ hat einen Erzeuger", nicht dessen Innenleben.
  - Mehrzeilige Felder machen das Fenster jetzt auch beim **Anlegen** breit, nicht erst beim Bearbeiten.

### Fixed

- **Der Testlauf brach gelegentlich grundlos ab und blockierte damit den Deploy.** Die Benutzer-Factory zog `fake()->name()` für `username` — eine Spalte mit UNIQUE-Index. Ein Test, der in einer Schleife neunzehn Benutzer anlegt, traf damit rund einmal je 14 000 Läufe denselben Namen zweimal; bei mehreren Matrix-Jobs je Push passiert das irgendwann. Der Deploy hängt am grünen Testlauf und wurde dann übersprungen. Die Factory zieht jetzt eindeutig.

- **Ein Blade-Komponenten-Tag mit `@if` in den Attributen wird nicht übersetzt.** Der Erzeugen-Knopf stand dadurch wörtlich als `<x-input.button …>` im HTML und war unsichtbar. Der Test dazu rief die Methode direkt auf und lief grün — er prüft jetzt das gerenderte Fenster.

- **Ein Schlüssel am Gerät verwies auf die Login-Bearbeitung, die ihn nicht findet.** Die Seite bindet über die Login-Klasse, und die sieht keine Schlüssel — der Verweis lief auf 404. Er zeigt jetzt in die Schlüsselliste.

- **Schlüssel und Kennwörter haben getrennte Rechte, auch am Gerät.** Beide liegen in derselben Tabelle; über den Zugangsdaten-Block hätte bisher jeder mit Login-Recht auch die Schlüssel gesehen und verknüpfen können. Jetzt zeigt und akzeptiert der Block nur, was das eigene Recht abdeckt — die Prüfung sitzt in der Validierung, nicht nur in der Auswahlliste.

- **Feldbeschriftungen der Modale gingen am Übersetzungsabgleich vorbei.** Der Test findet Zeichenketten über `__('…')` im Code; Beschriftungen aus `config/forms.php` laufen aber erst zur Laufzeit hindurch und galten deshalb als unbenutzt. Jetzt werden sie mitgelesen — samt Platzhaltern und festen Auswahlwerten.

## 26.08.25

### Changed

- **Ein FTP-Server hat jetzt beliebig viele Zugänge.** Bisher hing genau ein Benutzername samt Passwort am Server selbst — in der Praxis hat derselbe Server aber einen Zugang für den Steuerberater, einen fürs Backup und einen für den Lieferanten. Wer den zweiten dokumentieren wollte, musste den Server ein zweites Mal anlegen.
  - Die Zugänge stehen **nicht** in einer eigenen FTP-Tabelle, sondern im selben Mechanismus wie bei Server, VM oder NAS: Einträge aus *Logins Allgemein*, per Verknüpfung an den Server gehängt. Ein erster Anlauf mit eigener Tabelle wäre genau das Muster gewesen, das im August für NAS- und Recorder-Logins abgeschafft wurde — ein zweiter verschlüsselter Speicherort mit eigener Pflege daneben.
  - Der praktische Gewinn: Dasselbe Dienstkonto auf drei Servern steht einmal da statt dreimal. Beim Kennwortwechsel gibt es eine Stelle zu ändern, nicht drei — und unter *Logins Allgemein* zeigt „Verwendet bei", auf welchen Servern es gilt.
  - Die Liste zeigt je Server seine Benutzernamen als Kürzel; die Kennwörter stehen im Bearbeiten-Fenster, nicht offen in der Liste.
  - Das Bearbeiten-Fenster des FTP-Servers ist breiter: Zwei Felder, darunter die Zugangsdaten — hier ist der Block der Inhalt und nicht ein Anhang. Die übrigen Gerätetypen behalten ihre Breite, dort tragen die Felder das Fenster.

### Fixed

- **Die Blöcke im Bearbeiten-Fenster richten sich jetzt danach, was ein Gerät wirklich führt.** Vorher zog `bloecke` immer beide Blöcke nach sich, IP-Adressen und Zugangsdaten. Für einen FTP-Server wäre das nicht nur überflüssig gewesen: Der IP-Block hätte eine Beziehung aufgerufen, die es am Model nicht gibt. Ein Test prüft jetzt beide Richtungen — fehlender Block und Block, der nicht hingehört.

- **Ein FTP-Server erscheint unter „Verwendet bei" mit seinem Host.** Die Bezeichnung fiel über Name, IP und ID — der FTP-Server hat nichts davon, dort stand „#1 (FTP-Server)".

## 26.08.23

### Added

- **Die Lizenzlisten lassen sich filtern und sortieren.** Suchen ging schon; was fehlte, war die Frage „welche Lizenz läuft demnächst aus?".
  - **Software-Lizenzen:** Laufzeit (abgelaufen, läuft in 30 oder 90 Tagen ab, läuft noch) und Abonnement (jährlich, monatlich), sortierbar nach Ablauf, Name oder Anlagedatum. „Läuft noch" schließt Dauerlizenzen ohne Enddatum ein — die laufen nicht ab und fielen sonst durch jedes Raster.
  - **Windows-Lizenzen:** nach Betriebssystem. Die Auswahl kommt aus dem Bestand, nicht aus dem ganzen Katalog — ein System ohne Lizenz wäre eine Zeile, die immer nichts findet.
  - **CAL-Lizenzen:** nur Sortierung, dort gibt es weder Laufzeit noch Auswahlfeld.
  - Die Filter sind in `config/forms.php` je Typ beschrieben, nicht fest verdrahtet: Jede der gut zwanzig anderen Listen kann welche bekommen, ohne dass Code dazukommt. Wo nichts beschrieben ist, erscheint auch keine Leiste.

- **Die Dateiliste lässt sich durchsuchen, filtern und sortieren.** Bei einem Kunden mit vielen Dateien war „wo ist der Wartungsvertrag von 2024?" bisher eine Blätterübung — und die zuletzt hochgeladene Datei stand ganz hinten.
  - **Suche** über Bezeichnung und Endung: „alle xlsx" ist eine echte Frage, deshalb zählt die Endung als Suchbegriff.
  - **Art**: PDF, Bild, Text, Tabelle, Archiv oder Sonstige. Die Endung wird gespeichert, wie sie hochgeladen wurde — „Netzplan.PNG" ist ein Bild und fehlt im Filter nicht.
  - **Hochgeladen**: heute, 7, 30 oder 90 Tage, wie im Protokoll.
  - **Sortierung** nach Datum, Bezeichnung oder Größe. **Neueste zuerst ist jetzt die Vorgabe** — vorher stand die älteste Datei oben, was bei einer wachsenden Liste selten das ist, was man sucht. Dateien ohne gespeicherte Größe stehen beim Sortieren nach Größe hinten: Eine fehlende Angabe ist keine kleine Datei.
  - Löschen läuft jetzt über die Liste selbst, ohne Seitenwechsel. Die Datei-Id wird dabei gegen den Kunden geprüft — sonst ließe sich mit einer fremden Id die Datei eines anderen Kunden löschen.
  - Beschriftung und Endungen der Arten stehen jetzt zusammen in `config/custom.php` statt im Model; vorher hätte eine Filterliste daneben entstehen müssen, die auseinanderlaufen kann.

- **Eigener Name und eigene Logos** unter „Administration → Einstellungen → Allgemein". Wer DokuVault beim Kunden oder im eigenen Haus einsetzt, kann die Oberfläche jetzt auf den eigenen Namen und das eigene Logo umstellen.
  - **Drei Logos, einzeln setzbar:** Anmeldeseite, Kopfzeile und Favicon. Das sind in der Praxis verschiedene Dateien — auf der Anmeldeseite darf es groß und breit sein, in der Kopfzeile muss es neben den Namen passen, ein Favicon ist quadratisch. Jede Stelle fällt für sich auf das eingebaute Motiv zurück.
  - Ein leeres Namensfeld heißt „wieder den Namen aus der Konfiguration nehmen", nicht „kein Name".
  - **Kein SVG:** Eine SVG-Datei darf Skript enthalten, und von derselben Herkunft ausgeliefert wäre das ausführbarer Code auf jeder Seite — in einer Dokumentation, in der Kennwörter stehen. Erlaubt sind PNG, JPG und WEBP bis 512 KB.
  - Die Dateien liegen privat auf der Platte und gehen durch einen Controller heraus, wie alle Dateien dieser App — kein `public/storage`-Symlink, der auf jedem Server eingerichtet werden müsste. Ein Logo ersetzt, löscht die alte Datei.
  - Das Favicon stand bisher in vier Layouts einzeln; es ist jetzt eine Komponente.
  - **Kein Speichern-Knopf:** Die Seite läuft über Livewire, jede Änderung gilt sofort. Wer ein Logo auswählt, hat es damit gesetzt; der Name wird beim Tippen übernommen. Ein Formular mit Speichern-Knopf lässt offen, ob die letzte Änderung noch drin war — diesen Zwischenzustand gibt es hier nicht.
  - Entfernt wird mit einem **Knopf**, nicht mit einem Häkchen plus Speichern danach. Auch ohne Rückfrage: Ein Logo ist in zehn Sekunden wieder hochgeladen, und eine Rückfrage wäre derselbe Zweischritt.
  - Nach einem Logo-Wechsel lädt die Seite neu — Kopfzeile und Favicon stehen im Layout, nicht in der Komponente, und zeigten sonst noch das alte Bild neben der neuen Vorschau. Beim Tippen des Namens bleibt das Neuladen aus, das wäre störend.

- **Server-Cluster lassen sich jetzt dokumentieren.** Welche Server zusammengehören und mit welcher Technik sie ihre Daten zusammenhalten — Ceph, Replikation, gemeinsamer Speicher, nur lokal oder Sonstiges. Bisher stand davon nirgends etwas, obwohl es beim Proxmox-Host die erste Rückfrage ist.
  - **Eigenes Objekt statt eines Felds am Server:** Die Technik gilt für den Cluster als Ganzes. An jedem Knoten gepflegt stünde sie mehrfach da und könnte auseinanderlaufen.
  - **Nicht auf Proxmox beschränkt** — der Typ sagt, worum es geht, damit auch ein Hyper-V- oder Datenbank-Cluster hineinpasst. Die Typenliste steht in `config/custom.php`: eine neue Technik ist eine Zeile, keine Migration.
  - Die Liste läuft über dieselbe Livewire-Mechanik wie die Server (`config/forms.php`): Suche während des Tippens, Anlegen und Bearbeiten im Modal, ohne Seitenwechsel.
  - **Zugeordnet wird am Server**, über ein neues Feld „Cluster" — ein Weg für eine Angabe, statt derselben Zuordnung an zwei Stellen. Die Cluster-Karte zeigt die Knoten mit Betriebssystem und EOL-Abzeichen: So fällt auf, wenn ein Knoten nicht auf demselben Stand ist wie die anderen.
  - Ein gelöschter Cluster nimmt seine Server **nicht** mit — sie verlieren nur die Zugehörigkeit.
  - Ein Cluster hängt an einem Standort, wie ein Serverschrank. Papierkorb, Protokoll und PDF-Export sind dabei.

- **Der Betriebssystem-Katalog lässt sich jetzt durchsuchen.** Bei 55 Einträgen über drei Seiten half nur noch Blättern, um ein bestimmtes System zu finden — jetzt filtert ein Suchfeld während des Tippens.
  - Die Liste läuft jetzt über Livewire statt eine statische Blade-Seite zu sein (dasselbe Muster wie Protokoll und Papierkorb); Anlegen und Bearbeiten bleiben eigene Seiten, dafür gibt es hier keinen Grund für ein Livewire-Formular.
  - Rechte und Sortierung unverändert: dieselbe Route, dasselbe `admin_catalog`-Recht, weiterhin alphabetisch.

- **Eine VM läuft auf einem Host oder in einem Cluster.** In einem HA-Cluster wandert sie zwischen den Knoten — ein fest eingetragener Host wäre dort nach der ersten Migration falsch dokumentiert. Beides zugleich lässt sich nicht eintragen: Das wären zwei Antworten auf dieselbe Frage.
  - Jedes der beiden Felder verschwindet, sobald das andere steht.
  - **Die VM-Karte nennt jetzt auch den Cluster.** Vorher stand dort nur der Host — eine Cluster-VM sah damit aus, als liefe sie nirgends, obwohl die Zuordnung dokumentiert war. Host und Cluster werden mit vorgeladen, sonst fragt die Liste sie je Zeile einzeln nach.

- **Der Demo-Datensatz enthält jetzt ein Proxmox-Cluster.** Ohne Beispiel sah man in der Demo nur leere Cluster-Listen. „PVE-Cluster HH" mit drei Knoten (PVE-01 bis 03, Proxmox VE 9, Ceph auf NVMe) und zwei VMs darauf, die bewusst am Cluster hängen und nicht an einem Knoten — genau der Unterschied zur VM auf einem einzelnen Host. Die Knoten stehen auch im Serverschrank, mit eigenen IP- und BMC-Adressen im Management-VLAN.
  - Ein Test hält das fest: drei Knoten, mindestens zwei VMs, keine davon auf einen Knoten gepinnt.

- **Die Knotenliste auf der Cluster-Karte war ausgefranst.** Die Knoten standen als einzeln umrandete Kästchen da — der Kartenkörper läuft aber in CSS-Spalten, und darin brach jedes Kästchen auf eine eigene Zeile um, unterschiedlich breit. Jetzt stehen sie in derselben Tabellenform wie jeder andere Block der Karte: Name links, System rechts, EOL-Abzeichen dahinter. Untereinander ausgerichtet wird der dreimal gleiche Systemname außerdem zur Aussage („alle auf demselben Stand") statt zu Rauschen — ein abweichender Knoten fällt sofort auf.

- **Der Standort einer VM kommt jetzt vom Host bzw. Cluster.** Wer den Host auswählt, hat den Standort schon beantwortet — beides getrennt zu pflegen hieß, dass sie sich widersprechen können. Host und Cluster stehen deshalb an erster Stelle im Formular, und sobald eines gewählt ist, verschwindet das Standortfeld.
  - **Ohne beides bleibt der Standort Pflicht.** Ein vServer beim Anbieter hat keinen dokumentierten Host — dort ist die Angabe die einzige Ortsangabe, und der Standortfilter in der Seitenleiste hängt daran.
  - Wechselt eine VM auf einen Host an einem anderen Standort, zieht sie mit.
  - Die Ableitung sitzt im Model, nicht im Formular-Request: Das Livewire-Modal erzeugt den Request nur, um seine Regeln zu lesen — dessen `prepareForValidation` läuft dort nie. Im Model kommen beide Wege durch, auch der Proxmox-Agent.

### Fixed

- **Der Betriebssystem-Filter sah aus wie ein Textfeld.** Ein Auswahlfeld richtet sich nach seiner längsten Option — „Windows Server 2025 Datacenter" machte es 113 Pixel breiter als seine Rasterzelle. Der Pfeil sitzt am rechten Rand und lag damit außerhalb der Karte. Die Filterfelder füllen ihre Zelle jetzt aus, der Browser kürzt zu lange Beschriftungen.

- **Suche und Filter standen getrennt.** Die Suche saß oben rechts in der Kopfzeile, die Filter in einer Karte darunter links — zwei Bedienfelder für dieselbe Aufgabe. Wo es eine Filterleiste gibt, steht die Suche jetzt als erstes Feld darin. Listen ohne Filter behalten ihre Suche in der Kopfzeile.

- **Windows-Lizenzen boten Debian und Proxmox zur Auswahl.** Eine Windows-Lizenz für Debian gibt es nicht — das Formular führte aber den ganzen Betriebssystem-Katalog. Jetzt stehen dort nur Windows-Systeme.
  - Im **Demo-Datensatz** war es schon passiert: Dort standen Windows-Lizenzen für „Debian 13" und „Proxmox VE 7". Die Factory würfelte eine Betriebssystem-Nummer zwischen 1 und 14 — welches System dahinter steckt, hing an der Reihenfolge im Katalog. Sie zieht jetzt ein echtes Windows-System.

- **Alle Adressen sind jetzt englisch.** `/admin/allgemein` fiel zwischen lauter englischen Pfaden auf und ließ sich in einer Anleitung schlecht zitieren. Deutsch gehört in die Beschriftung, nicht in die Adresse — die Oberfläche bleibt selbstverständlich deutsch.
  - `/admin/allgemein` → `/admin/general`, `/admin/papierkorb` → `/admin/trash`, `/admin/protokoll-historie` → `/admin/log-retention`, `/<kunde>/assistent` → `/<kunde>/wizard`, `/logo/{stelle}` → `/logo/{placement}`.
  - Die drei Adressen, die es vor heute schon gab, bleiben als Weiterleitung stehen — ein Lesezeichen auf `/admin/papierkorb` läuft nicht ins Leere.
  - Ein Test hält fest, dass keine deutsche Adresse zurückkommt.

- **„Bitte melde dich an" ist von der Anmeldeseite verschwunden.** Auf einer Seite mit Benutzername, Kennwort und einem Knopf „Anmelden" sagt der Satz nichts, was nicht ohnehin dasteht.

- **Karteninhalte überschnitten sich bei mittleren Fensterbreiten.** In der Serverliste stand „10.10.30.7**Hersteller**" — die IP-Tabelle lag über der Hardware-Tabelle in der Nachbarspalte, und das Kopiersymbol der Seriennummer ragte aus der Karte heraus. Sichtbar wurde es erst mit echten Daten: langer FQDN als Name, ausgeschriebener Hersteller, lange Seriennummer.
  - **Ursache:** Der Kartenkörper läuft in CSS-Spalten. Die Beschriftungsspalte der Tabellen stand auf `whitespace-nowrap` — damit ist die Mindestbreite der Tabelle die volle Textbreite, und eine Tabelle schrumpft nicht darunter. Sie lief in die Nachbarspalte und aus der Karte.
  - Beschriftungen brechen jetzt um, wenn es sonst nicht passt; lange Werte brechen mit. Betraf `x-minitablecard`, `x-ipcard`, `x-credentialscard` und die Cluster-Karte gleichermaßen.
  - **Zwei Spalten erst ab 1024 px statt ab 768 px:** Bei 768 px blieben neben der Seitenleiste rund 486 px — zwei Spalten wären je gut 200 px breit gewesen, und darin passt „Seriennummer  CZ29470H8K-…" schlicht nicht.
  - Die Wertspalte beansprucht nicht mehr die ganze Breite; vorher drückte sie die Beschriftung auf ein Wort pro Zeile („BMC IP-/Adresse").
  - Geprüft von 375 px bis 1440 px in Schritten, auch zwischen den Breakpoints, für Server, Cluster, VMs und NAS. Ein Test hält fest, dass in diesen Tabellen kein `whitespace-nowrap` zurückkehrt.

- **Die Seitenleiste klappt jetzt erst ab 1024 px auf statt ab 640 px.** Bei 640 px blieben neben ihr rund 360 px Inhalt — auf einem Tablet quer stand mehr Menü als Dokumentation auf dem Schirm. Unterhalb von 1024 px gibt es sie als ausklappbare Schublade, der Inhalt bekommt die volle Breite.
  - Dabei fiel eine alte Unstimmigkeit auf: Der Hamburger-Knopf verschwand ab 768 px, die Seitenleiste erschien aber schon ab 640 px — dazwischen waren beide zu sehen. Jetzt hängen beide am selben Breakpoint.
  - Weil unter 1024 px keine Seitenleiste mehr Platz wegnimmt, stehen die Kartenspalten wieder ab 768 px nebeneinander: Eine Spalte ist dort rund 340 px breit — genauso viel wie bei 1024 px mit Seitenleiste.

- **Die Kacheln im Admin-Dashboard waren abgeschnitten.** „Benutzer" stand als „Benutz…", „Zertifikate" als „Zertifi…", und bei 640 px scrollte die ganze Seite waagerecht. Der Textteil der Kachel war ein Flex-Kind ohne `min-w-0` — damit kann es nicht schmaler werden als sein Inhalt und schiebt die Kachel aus ihrer Rasterzelle. Dieselbe Falle wie bei den Tabellen, nur in Flex statt in Spalten.
  - Das Inventar-Raster beginnt außerdem mit zwei statt drei Kacheln pro Zeile — bei 375 px blieben für die Beschriftung sonst rund 60 px.
  - Nachgemessen über **alle 45 Kundenbereiche und 14 Admin-Seiten** bei 375, 640, 768, 900, 1023, 1024, 1280 und 1440 px, zusätzlich mit künstlich verlängerten Namen, Modellen und Seriennummern: kein Überlauf mehr, keine Seite scrollt waagerecht.

- **Feldübergreifende Prüfregeln griffen im Modal nie.** Im Modal heißen die Felder `form.name`, in den Requests aber `name` — eine Regel wie `required_if:form_factor,rack` suchte deshalb ein Feld, das es dort nicht gibt, und war wirkungslos. Beim Server hieß das: Höheneinheiten und Einbautiefe waren beim Rackeinbau nie Pflicht, ohne dass es auffiel. Aufgefallen ist es erst, weil dieselbe Mechanik für den VM-Standort gebraucht wurde.
  - Damit daraus keine Verschlechterung wird, belegt das Modal Zahlenfelder jetzt vor (Höheneinheiten mit 1, wie das Seitenformular es längst tat) — sonst müsste man die 1 bei jedem Rackserver tippen.

- **Ein neues dokumentiertes Objekt hätte den nächsten Deploy erneut abbrechen lassen.** Die vier Rechte eines Objekts legen zwei Stellen an: eine Migration für bestehende Installationen und der Seeder für frische. Beim `migrate:fresh --seed` des Deploys laufen beide nacheinander über dieselben Namen. Der bisherige Schutz in den Migrationen (nur einfügen, solange die Rechte-Tabelle leer ist) trug nur, solange sie **vor** der ersten Migration lagen, die selbst Rechte einfügt — beim Cluster war das nicht mehr der Fall. Der Seeder verwendet vorhandene Rechte jetzt auch bei den Objekt-Rechten wieder, statt sie erneut anzulegen (bei den Admin-Rechten tat er das schon).

## 26.08.22

### Added

- **Das Protokoll sagt jetzt, wer aus welchem Haus gehandelt hat.** Ein Kundenzugang mit Schreibrecht ändert Daten wie jeder Techniker — genau dann will man nachsehen, was er getan hat. In einer Liste aus lauter Namen ließ sich aber nicht erkennen, wer zu wem gehört.
  - Die Auswahlliste „Benutzer" ist nach Herkunft gruppiert: **Mitarbeiter** oben, darunter je Kunde dessen Zugänge.
  - In der Zeile steht der Kundenname klein unter dem Benutzernamen.
  - **Jeder Eintrag nennt jetzt den Namen des Objekts.** Bisher speicherte das Protokoll nur die geänderten Felder — wer an einer Domain bloß den Registrar änderte, hinterließ einen Eintrag „Domain #1". Der Name wird mitgeschrieben, nicht beim Anzeigen nachgeladen: Ein Eintrag überlebt sein Objekt. Ältere Einträge behalten ihre Nummer.
  - **Auch Objekte ohne `name`-Spalte** werden benannt: eine IP-Adresse mit ihrer Adresse, ein Rack-Einbau mit dem Gerät, eine Zugangsdaten-Verknüpfung mit dem Gerät, an dem sie hängt. Das betraf **27 von 50** sichtbaren Zeilen.
  - Eine Migration trägt den Namen in bestehende Einträge nach, soweit Klasse und Objekt noch da sind (in der Entwicklungsdatenbank: 180 ergänzt, 122 ohne Fundstelle — dort bleibt die Nummer stehen, das ist ehrlicher als ein erfundener Name).
  - Die Feldliste steht jetzt zentral in `config/custom.php`; Protokoll und Papierkorb stellen dieselbe Frage und beantworten sie aus derselben Quelle.

- **API-Token haben jetzt eine Seite** unter „Einstellungen → API-Token". Vorher gab `/admin/apitoken` rohes JSON zurück — und legte bei **jedem Aufruf** einen weiteren Token namens „optin" an, den man nirgends wieder loswurde. Ein Menüpunkt darauf hätte beim Klicken Token erzeugt.
  - Anlegen mit einer Bezeichnung, die sagt, wofür er da ist: Beim Widerrufen ist sie das Einzige, woran sich ein Token erkennen lässt.
  - Der Klartext steht **genau einmal** da, groß und mit Kopierknopf — gespeichert wird nur der Hash. Wer ihn nicht mitnimmt, legt einen neuen an.
  - Die Liste zeigt Bezeichnung, Alter und wann der Token zuletzt benutzt wurde. Ein Token, der „nie" benutzt wurde, ist ein Kandidat zum Widerrufen.
  - Widerrufen läuft über die eigene Beziehung, nicht über die Id allein: Sonst ließe sich mit einer fremden Id der Zugang eines anderen abschneiden.

- **Ein dritter Auto-Dokumentation-Agent: Windows-Arbeitsplatzrechner.** Bisher gab es Scripts für Proxmox-Hosts und Windows-Domaincontroller — ein normaler Client blieb außen vor. Das neue PowerShell-Script läuft auf jedem Windows-PC, ohne RSAT-Modul oder Domaincontroller-Voraussetzung, und meldet sich als „Computer" beim gewählten Standort an.
  - Identifiziert wird über die `MachineGuid` aus der Registry — stabil pro Windows-Installation, übersteht auch einen Hostname-Wechsel (anders als der Hostname selbst).
  - Erneute Läufe aktualisieren denselben Eintrag (Upsert über `agent_identifier`), statt Duplikate anzulegen — wie bei den beiden bestehenden Agenten.
  - Meldet Hersteller, Modell, Seriennummer, Betriebssystem und IP-Adresse; die IP landet im Block „Weitere IP-Adressen".
  - **Das gemeldete Betriebssystem trifft jetzt einen vorhandenen Katalogeintrag.** `Win32_OperatingSystem.Caption` liefert unter Windows immer das Präfix „Microsoft" (z. B. „Microsoft Windows 11 Pro"), der Katalog führt seine Windows-Einträge aber ohne — jeder Lauf hätte eine zweite, nie zusammengeführte Zeile neben der händisch angelegten „Windows 11 Pro" erzeugt. Das Präfix wird jetzt vor dem Abgleich gekappt.
  - **Eine gemeldete IP-Adresse ordnet sich jetzt automatisch dem passenden VLAN zu**, sofern eines zum Adressbereich am Standort passt — das gilt für alle drei Agenten (Proxmox, Windows-Client), nicht nur den neuen. Vorher blieb „Weitere IP-Adressen" ohne Netz stehen, obwohl das VLAN oft längst angelegt war.
    - Nur bei der **Neuanlage** einer Adresse wird gesucht; eine bereits vorhandene Zeile bleibt unangetastet, damit ein zweiter Lauf eine von Hand korrigierte Zuordnung nicht wieder umwirft.
    - Netz- und Broadcast-Adresse zählen bewusst mit dazu — eine gemeldete Gateway-IP soll treffen.

- **Der Betriebssystem-Katalog kennt jetzt 26 zusätzliche Support-Enden.** Windows 7/8.1/XP, Debian 9/10, Rocky Linux 9, AlmaLinux 9, openSUSE Leap 15, VMware ESXi 6/7/8 und macOS Ventura/Sonoma hatten nie ein Datum — beim Anlegen fehlte schlicht der Eintrag in der Zuordnungstabelle des Seeders.
  - **Root Cause bei Ubuntu:** Die drei Ubuntu-Server-Systeme standen zwar in der Tabelle, trafen aber nie — der Seeder verglich mit dem Präfix „Ubuntu 20.04" statt „Ubuntu Server 20.04" (der tatsächliche Katalogname), und `str_starts_with()` verlangt eine exakte Übereinstimmung ab dem ersten Zeichen.
  - **Kein Datum für:** Windows 11 (der Katalog führt keine Versionsnummer wie „24H2" — ohne die wäre „Windows 11 endet am …" schlicht falsch, solange Microsoft laufend neue Versionen nachschiebt), Proxmox Mail Gateway/TrueNAS (kein fester, produktweiter Termin), Synology/QNAP (hängt vom NAS-Modell ab) und Rangee OS (kein öffentlicher Support-Zeitplan bekannt).
  - Quellen: Microsoft Lifecycle, endoflife.date, Broadcom/VMware- und Distributions-Lifecycle-Seiten. Eine Migration trägt die Daten in bestehende Installationen nach — nur dort, wo noch kein Datum gepflegt war.

- **Proxmox VE und Proxmox Backup Server stehen jetzt einzeln je Hauptversion im Katalog** (VE 7/8/9, Backup Server 1–4) statt je einem Sammel-Eintrag — die Versionen haben unterschiedliche, teils schon abgelaufene bzw. bald ablaufende Support-Enden (**Proxmox VE 8 und Backup Server 3 enden schon am 31.08.2026**), ein einziges Datum für alle wäre für die meisten falsch gewesen.
  - Der Proxmox-Agent liest die gemeldete `pve_version` jetzt aus und trifft den passenden VE-Katalogeintrag statt immer denselben unversionierten anzulegen. Ohne auswertbare Version (älteres Script, `pveversion` nicht verfügbar) fällt er auf den unversionierten Namen zurück.
  - Die alten Sammel-Einträge „Proxmox Virtual Environment" und „Proxmox Backup Server" sind jetzt im Papierkorb — durch die versionierten Einträge abgelöst, aber weich statt hart gelöscht: ein Gerät, das noch darauf zeigt, verliert dadurch nicht seine Zuordnung, zeigt aber auch keinen Systemnamen mehr an, bis es von Hand auf einen der neuen Einträge umgestellt wird.

- **Debian 13 „Trixie" fehlte komplett im Katalog** (Release war August 2025). Ergänzt mit demselben Maßstab wie die bereits vorhandenen Debian-Versionen — dem Ende der Langzeitpflege (LTS), nicht nur dem regulären Support.

### Fixed

- **Die Betriebssystem-Liste stand in Anlage-Reihenfolge statt alphabetisch.** Bei 55 Einträgen über drei Seiten war ein bestimmtes System kaum wiederzufinden. `OperatingSystemController::index()` sortiert jetzt nach Name.

- **Der Deploy brach beim Befüllen der Demo ab.** Die neuen Admin-Rechte werden an zwei Stellen angelegt: per Migration für bestehende Installationen und im Seeder für frische. Der Deploy führt `migrate:fresh --seed` aus — erst die Migration, dann den Seeder — und dessen zweites `forceCreate` lief in den UNIQUE-Index auf `permissions.name`. Der Seeder verwendet vorhandene Rechte jetzt wieder, statt sie erneut anzulegen.
  - Ein Test führt den Seeder auf einer frisch migrierten Datenbank aus — genau den Ablauf des Deploys. Die Testsuite selbst hatte den Fehler nicht gefunden, weil sie den Seeder nie aufruft.

- **Drei Stellen blieben auf Englisch stur Deutsch.** Das „Erstaufnahme fortsetzen"-Banner auf dem Kunden-Dashboard reichte seine Texte als rohe PHP-Ternary durch statt durch `__()` — die Sprache hätte dort nie etwas geändert, egal welche eingestellt war. Die Tabellenkopfzeilen von 21 Listenseiten (`x-table.head`) und die Seitentitel der 8 Admin-Listen (`x-sitetopmenu`) reichten ihre Beschriftungen ebenso roh durch; im Rack-Katalog stand deshalb im Menü „Rack catalogue", direkt daneben in der Überschrift „Rack-Katalog".
  - Beide Tabellenkopf- und Titel-Fälle jetzt an einer Stelle behoben statt an 29 Aufrufstellen einzeln: `x-table.head` schickt jedes Label durch `__()`, und die Admin-Seitentitel sind aus dem Blade-Template in `config/custom.php` (`admin_list_titles`) gewandert — dieselbe Art Quelle wie das bestehende `list_titles` für den Rest der App.
  - Drei neue Tests, dazu eine Erweiterung des bestehenden Übersetzungs-Scans (`LocaleTest`) um `x-table.head`-Aufrufe, sonst hätte er die neu übersetzten Tabellenkopf-Strings als unbenutzt gemeldet.

## 26.08.21

### Added

- **Der Admin-Bereich lässt sich jetzt aufteilen.** Bisher hing alles unter `/admin` an einer harten Prüfung auf die Rolle „Admin": entweder ganz oder gar nicht. Eine zweite Technikergruppe, die etwa den Papierkorb und das Protokoll sehen soll, aber keine Benutzer anlegt, war damit nicht baubar. Jetzt gibt es **ein Recht je Menüpunkt** — Kunden, Benutzer, Rollen, Auswahlmenüs, Betriebssysteme, Einstellungen, Papierkorb, Protokoll, API-Token — frei kombinierbar in der Rollenverwaltung.
  - Die **Rolle „Admin" darf weiterhin alles**, unabhängig davon, was angehakt ist. Das ist die Absicherung gegen das Aussperren: Wer versehentlich „Rollen und Rechte verwalten" abwählt, käme sonst nie wieder an die Rollenverwaltung.
  - Das Menü zeigt nur, was der Benutzer auch öffnen darf. Ein Menüpunkt, der beim Klick 403 liefert, ist schlechter als keiner.
  - Auch die **Fernwartungs-Suche** hängt an einem Recht statt an der Rolle „Techniker" — eine zweite Technikergruppe hätte sie sonst nicht öffnen können.
  - In der Rollenverwaltung stehen die Admin-Rechte in einem **eigenen, abgesetzten Block**: Sie gelten für die ganze Installation, nicht für einen einzelnen Kunden.
  - Bestehende Rollen behalten ihren Umfang. Admin und Techniker bekommen die neuen Rechte per Migration, alle anderen nichts — sonst bekäme eine Kundenrolle über Nacht Rechte, die ihr niemand gegeben hat.
  - **Der Weg dorthin steht im Benutzermenü**: „Administration" erscheint für jeden, der mindestens einen Admin-Bereich öffnen darf. Vorher landete nur die Rolle „Admin" beim Anmelden dort — alle anderen hätten `/admin` von Hand tippen müssen. Aus dem Admin-Bereich führt umgekehrt „Zur Kundenauswahl" zurück.
  - Das Admin-Dashboard zeigt nur Kacheln, die auch zu öffnen sind. Eine Kachel, die beim Klick 403 liefert, ist schlechter als keine — und die Zahl darauf verrät etwas über einen Bereich, den der Benutzer nicht sehen soll.
  - **Drei Links führten trotzdem ins Verbotene**: Die Betriebssystem-Liste steht im Menü unter „Auswahlmenüs", hing aber an einem anderen Recht; auf dem Dashboard zeigten „alle →" und die EOL-Zeilen der Ablaufliste auf Seiten, die nicht jeder öffnen darf. Ein Test geht jetzt für **jedes** Recht das Dashboard durch, sammelt alle sichtbaren Admin-Links ein und ruft sie auf — keiner darf 403 liefern.
  - Das Recht heißt jetzt „Support-Ende (EOL) sehen" statt „Betriebssysteme verwalten": Die Liste der Betriebssysteme gehört zu den Auswahlmenüs, das eigene Recht trägt die EOL-Auswertung.
  - Der **Speichern-Knopf im Rollenformular steht ganz unten**, hinter der Rechte-Matrix. Über einer Tabelle mit fünfzig Zeilen sah er aus, als gehörte er nicht dazu.

- **Die Benutzerliste kann jetzt anlegen und löschen.** Der „Neu"-Knopf fehlte, und der rote „Löschen!"-Textknopf unter dem Stift zeigte auf gar keine Adresse — sein Formular ging an die aktuelle Seite. Jetzt ein roter Papierkorb-Symbolknopf neben dem Stift, wie überall sonst, mit der richtigen Route. Das eigene Konto lässt sich nicht löschen: Sonst stünde man vor einer Anmeldemaske ohne Zugang.

- **Das Aktivitätsprotokoll hat Suche und Filter bekommen.** Es war eine feste Liste, 50 Einträge je Seite, absteigend nach Zeit. Bei 863 Einträgen war die Frage „wer hat gestern an der Firewall etwas geändert?" damit eine Blätterübung. Jetzt filterbar nach **Ereignis, Objektart, Benutzer und Zeitraum**, dazu eine **Volltextsuche**.
  - Die Suche geht über die Eigenschaften eines Eintrags, nicht nur über den Namen: In einem Protokoll sucht man nach dem, woran man sich erinnert — einem Gerätenamen, einer IP, einem Registrar.
  - Die Auswahllisten enthalten nur, was vorkommt. Die Tabelle kennt 114 verschiedene Verursacher-Ids, die meisten aus Beispieldaten längst gelöschter Konten; eine Auswahl mit 114 Zeilen, von denen 110 leer sind, hilft niemandem.
  - Die Filter stehen in der Adresse — ein gefilterter Stand lässt sich verlinken. Leere Filter bleiben draußen.
  - Die Kopfzeile nennt beide Zahlen („1 von 863 Einträgen"). Ohne die Gesamtzahl hält man das gefilterte Ergebnis für den Bestand.
  - „heute“ heißt heute, nicht „die letzten 24 Stunden“: Um 18:46 zeigte der Knopf sonst auch Einträge von gestern 18:20 — 46 statt 21. Ab einer Woche ist der Unterschied belanglos, dort bleibt es rollierend.
  - Ein Unterstrich oder ein Prozentzeichen im Suchbegriff wird jetzt als Zeichen gelesen, nicht als Platzhalter. Vorher fand „SRV_01“ auch „SRV101“, und die Suche nach „%“ lieferte alle 863 Einträge. Die Maskierung steckt in einem Query-Macro `whereEnthaelt()`, das auch die übrigen Suchen im Projekt übernehmen können.

- **Dieselbe Maskierung jetzt in allen Suchen.** Globale Suche, Gerätelisten, VLAN-Liste, Kundensuche, Fernwartungs-Suche und die Kunden-API lesen `_` und `%` als Zeichen, nicht als Platzhalter.
  - Drei dieser Stellen maskierten bereits — aber ohne `ESCAPE`-Klausel. Das ging auf MySQL gut und legte auf SQLite die Suche still: Ein Begriff mit Unterstrich fand dort gar nichts mehr. Da die Tests auf SQLite laufen und die Produktion auf MySQL, war der Fehler von beiden Seiten unsichtbar.
  - Die globale Suche behält ihre Präfix-Form für die Massentabellen. Der Unterschied ist gemessen: `%begriff%` kostete bei Millionen Datensätzen 2788 ms, die Präfix-Form auf indizierter Spalte 3 ms.

- **Kennwortänderungen stehen jetzt im Protokoll.** Bisher war eine Kennwortänderung dort unsichtbar: Kennwortfelder sind vom Protokoll ausgeschlossen (ihr Wert darf nie hinein), und wenn nur das Kennwort geändert wurde, entstand deshalb gar kein Eintrag. Neu ist ein eigenes Ereignis **„Kennwort geändert"** mit Zeitpunkt, Benutzer, Objekt und dem betroffenen **Feldnamen** — „Kennwort", „BMC-Kennwort", „USC-PIN" — aber **nie dem Wert**.
  - Gilt für alle protokollierten Objekte, vom Gerätekennwort bis zum **Anmeldekennwort eines DokuVault-Benutzers**.
  - Ein erneutes Speichern desselben Kennworts ist keine Änderung. Die Verschlüsselung erzeugt bei jedem Speichern einen anderen Chiffretext — ohne Klartext-Vergleich hätte jedes Absenden des Formulars eine Kennwortänderung gemeldet, auch wenn niemand das Feld angefasst hat.
  - Der Objektname wird in den Eintrag geschrieben statt beim Anzeigen nachgeladen: Ein Protokolleintrag überlebt sein Objekt, und ein Verweis auf eine entfernte Klasse bricht beim Auflösen die ganze Seite.

- **Vorherige Kennwörter bleiben nachschlagbar — im Protokoll und am Gerät.** Der Fall, um den es geht: Ein Kunde oder Techniker ändert ein Kennwort falsch, und man braucht das alte zurück.
  - **Unter `admin/activity`** verhält sich der Eintrag „Kennwort geändert" wie jeder andere: derselbe „anzeigen"-Link in der Details-Spalte, aufgeklappt dasselbe `Feld: Wert`-Muster — nur dass der Wert maskiert ist und Auge und Kopierknopf dabeistehen. Bei mehreren Feldern eine Zeile je Feld.
  - **Im Bearbeiten-Formular** direkt unter dem Kennwortfeld: „Zuletzt geändert vor 3 Tagen — vorheriges Kennwort anzeigen".
  - Der Wert steht **nicht im Protokolleintrag**, sondern wird beim Anzeigen aus einer eigenen, verschlüsselten Tabelle geholt. Im Eintrag stehen nur Verweise.
  - Geladen wird **erst auf Klick**. Sonst stünden auf einer Protokollseite fünfzig alte Kennwörter im Quelltext, auch wenn niemand danach gefragt hat.
  - Sichtbar am Gerät für jeden, der es bearbeiten darf — das aktuelle Kennwort sieht er dort ohnehin. Im Protokoll zusätzlich mit `see_hidden`.
  - Ein erneutes Speichern desselben Kennworts legt keinen Eintrag an, und beim ersten Setzen gibt es nichts aufzuheben.

- **Neuer Menüpunkt „Einstellungen → Protokoll-Historie": wie lange das Protokoll bleibt.** Bisher wuchs es unbegrenzt. Die Frist gilt für Protokolleinträge **und** die daran hängenden Kennwörter — eine Zahl, nicht zwei: Die alten Werte sind das, was ein Eintrag über eine Kennwortänderung zu zeigen hat.
  - **0 heißt: unbegrenzt** und ist die Vorgabe. Ein Protokoll, das sich ungefragt selbst leert, wäre keines mehr.
  - Die Seite nennt die Folgen, bevor man speichert: Anzahl der Einträge, ältester Eintrag, und wie viele die eingestellte Frist heute treffen würde. „365" sagt einem sonst nicht, ob damit drei Einträge verschwinden oder dreitausend.
  - Ein nächtlicher Lauf um 3:40 Uhr räumt ab. Nach Ablauf zeigt das Protokoll die Änderung weiter an, den alten Wert aber nicht mehr — dort steht dann „Nicht mehr aufbewahrt".

- **Papierkorb über alle Kunden — als eigener Menüpunkt im Admin-Bereich.** Der Papierkorb beim Kunden zeigt dessen eigene Einträge und kann sie zurückholen. Hier geht es um das Gegenteil: sehen, was sich über die Jahre angesammelt hat, und es loswerden. Gelöscht wird von Hand — ein Zeitplan, der im Hintergrund unbemerkt Daten endgültig entfernt, wäre dafür das falsche Werkzeug.
  - **Filter nach Alter, Art und Kunde.** Die Tage sind frei eingebbar; 21, 90 und 365 stehen als Knöpfe daneben, weil sie das Übliche abdecken — aber nicht jede Aufbewahrungsregel hält sich daran.
  - **Einzeln oder alles Angezeigte.** Das Sammellöschen trifft ausschließlich, was der Filter gerade zeigt, und fragt vorher mit der **Anzahl** nach: „Wirklich löschen?" ohne Angabe, wie viel, ist keine Grundlage für ein Ja. Der Warnhinweis nennt, was mitgeht — gespeicherte Kennwörter, hinterlegte Dateien und die daran hängenden IP-Adressen.
  - Endgültig heißt endgültig: Die Datei wird von der Platte gelöscht, IP-Adressen und Zugangsdaten-Verknüpfungen gehen mit. Blieben sie liegen, zeigten sie auf eine Id, die es nicht mehr gibt — und genau daran ist die Zugangsdaten-Seite schon einmal zerbrochen.
  - Die Seite lädt **je Art höchstens 500 Einträge** und sagt es, wenn sie an diese Grenze stößt. Ohne den Hinweis hielte man die Zahl in der Kopfzeile für den ganzen Bestand und wunderte sich, warum nach dem Löschen noch etwas da ist.
  - Zugang nur mit `see_hidden` — geprüft beim Aufruf **und** bei jeder Löschaktion. Die Klasse zum Slug kommt aus der Whitelist in `config/custom.php`, nie aus der Anfrage.

### Security

- **USC-PIN, Cloud-Backup-Kennwort und PPPoE-Kennwort standen im Klartext im Protokoll.** Die Ausschlussliste nannte die Namen der Accessor-Methoden (`uscpin`, `cloudBackupPassword`), die Spalten heißen aber `usc_pin` und `cloud_backup_password`; `pppoe_password` fehlte ganz. Damit hat das Protokoll diese drei Felder mitgeschrieben — alten **und** neuen Wert. In der Entwicklungsdatenbank waren 16 Einträge betroffen.
  - Die Liste steht jetzt in `config/custom.php` und wird von einem Test gegen die tatsächlich verschlüsselten Spalten abgeglichen. Eine neue Kennwortspalte, die dort fehlt, macht den Test rot.
  - Eine Migration entfernt die Werte aus bestehenden Einträgen. Der Eintrag selbst bleibt stehen — dass jemand etwas geändert hat, ist die Information, um die es geht.

### Fixed

- **Die Protokollseite schnitt die Details-Spalte ab und lief seitlich über.** Gemessen bei 839 Pixeln: 25 Pixel der Spalte lagen außerhalb des Rahmens, weil er `overflow-hidden` trug. Solange dort nur „anzeigen" stand, fiel es nicht auf. Die Tabelle scrollt jetzt in ihrem Rahmen.
  - Auch die Seitenzahl-Leiste lief über: 18 Seiten nebeneinander sind 633 Pixel. Sie bekommt einen eigenen Scrollbereich.

- **Der Löschen-Knopf im Admin-Papierkorb tat nichts.** Livewires `updated()`-Hook feuert bei *jeder* Eigenschaft, wenn man den Namen nicht prüft — also auch bei der Rückfrage selbst, die sich damit sofort wieder schloss. Jetzt reagiert der Hook nur noch auf die drei Filter.
- **Zwei Filterknöpfe lagen unter der Nachbarspalte.** Bei 839 Pixeln blieben für die Altersspalte 159 Pixel, gebraucht wurden 238 — „90" und „365" verschwanden hinter der Art-Auswahl. Drei Spalten gibt es jetzt erst ab 1024 Pixeln, und die Knopfreihe darf notfalls umbrechen.
- Bei 839 Pixeln Fensterbreite lag der Löschen-Knopf außerhalb des Sichtbaren: Die Tabelle hatte eine Mindestbreite von 40 rem. Ausgerechnet dieser Knopf ist der Sinn der Seite — jetzt sind es 30 rem, der Kundenname darf dafür umbrechen.

## 26.08.17

### Added

- **Der Papierkorb zeigt jetzt, was er verschweigt.** Er kürzt die Liste je Art auf 100 Einträge — bisher stillschweigend, was sich liest wie „mehr ist nicht da". Ein Hinweis nennt jetzt die tatsächliche Zahl. Dazu Kopfzeile mit Anzahl, die Art als Etikett, „vor 3 Tagen" statt eines nackten Zeitstempels (der genaue steht im Hover), und ein Leerzustand, der erklärt, wozu die Seite da ist.
  - Am Handy war der Wiederherstellen-Knopf abgeschnitten: Die Tabelle stand in einem Rahmen mit `overflow-hidden`. Jetzt scrollt sie darin, ohne dass die Seite selbst überläuft.

- **Die Dateiverwaltung unter „Sonstiges" hat eine Oberfläche bekommen.** Sie hatte bisher nicht einmal einen Titel: Das Upload-Formular klebte oben am Rand, die Tabelle trug zwei leere Spaltenüberschriften, und ob eine Datei 12 KB oder 18 MB groß ist, erfuhr man erst nach dem Herunterladen.
  - Kopfzeile mit Titel und Anzahl, der Upload als eigene Karte, die Liste mit **farbiger Typ-Kachel** (PDF rot, Bild lila, Tabelle grün …), Größe, Alter und getrennten Knöpfen für Herunterladen und Löschen.
  - Die **Größe wird beim Hochladen mitgeschrieben** statt bei jeder Anzeige von der Platte gelesen — das wäre ein Dateizugriff je Zeile und würde bei einer fehlenden Datei zusätzlich abbrechen. Bestandsdateien tragen ihre Größe per Migration nach.
  - Schon **vor** dem Hochladen steht da, wie groß die gewählte Datei ist — samt Hinweis, wenn sie über dem Limit von 20 MB liegt. Das erfuhr man vorher erst hinterher. Und die Bezeichnung füllt sich aus dem Dateinamen, solange das Feld leer ist.

- **Beschaffung und Garantie für jedes Gerät.** Bisher liess sich zu einem Server die Seriennummer erfassen — aber nicht, wann er gekauft wurde, wie lange er Garantie hat und bei wem er bestellt wurde. Damit blieben genau die zwei Fragen offen, für die man die Seriennummer überhaupt notiert: „Ist die Kiste noch in Garantie?" und „Wo haben wir die her?". Neu sind **Kaufdatum, Garantie bis, Support-Ende (EOL) und Lieferant** — auf allen 17 Gerätearten, von der Firewall bis zur USV.
  - Welche Tabellen das betrifft, ist nicht handverlesen, sondern folgt einem Merkmal: Wo eine Seriennummer erfasst wird, ist beschaffte Hardware dokumentiert. VMs, Netze und Konten haben keine und bleiben aussen vor — eine VM hat keine Garantie.
  - In der Geräteliste steht bei der Garantie die Restlaufzeit dabei, sobald es knapp wird („in 10 Tagen", „abgelaufen"). Ein Datum allein liesse jeden selbst rechnen, und genau in dem Moment — Kunde am Telefon, Gerät defekt — will man nicht rechnen.
  - Das Kunden-Dashboard hat eine dritte Ablauf-Karte: **Ablaufende Garantien**, über alle Gerätearten hinweg, mit derselben Frist von 60 Tagen wie Lizenzen und Zertifikate. Sie zeigt nur Gerätearten, deren Liste der angemeldete Nutzer auch öffnen darf. Kostet 5–6 ms bei einem Kunden mit vollem Bestand.
  - Auch im PDF: Die vier Felder stehen bei den Hardware-Stammdaten jedes Geräts.

- **Anlegen und Bearbeiten im Modal — Grundstein für alle Typen.** Das VLAN hatte es vorgemacht: Wer einen Eintrag nachträgt, verliert sonst die Liste, auf die er gerade geschaut hat. Statt das Muster vierzigmal zu kopieren (VLAN kostete rund 630 Zeilen), beschreibt jetzt `config/forms.php` die Felder, und **eine** Livewire-Komponente baut das Formular daraus. Nicht umgestellt bleiben Typen mit eigener Bearbeitungs-Oberfläche: Der **Serverschrank** hat seinen Editor mit Drag-und-Drop, das **Patchfeld** seine Portverwaltung. Beides braucht Platz und passt nicht in ein Modal. Ein Test hält das fest — ein Livewire-Block im Bearbeiten-Formular ist das Zeichen, dass der Typ bei seiner Seite bleibt.

  Auch die **Firewall** läuft über das Modal, ebenfalls zweispaltig. Ihre vier Securepoint-Felder erscheinen erst, wenn „Securepoint" im Herstellerfeld steht — verglichen statt auf Gleichheit geprüft, weil der Hersteller Freitext ist und „Securepoint GmbH" dasselbe meint.

  Das **Server-Modal ist zweispaltig**: Zwanzig Felder untereinander wären eine Scrollstrecke, bei der man den Anfang aus den Augen verliert. Die Dienste spannen über beide Spalten, Einbautiefe und Höheneinheiten erscheinen nur beim Rackeinbau.

  Nach der Dateiwahl schlägt das Modal den Dateinamen als Bezeichnung vor — ohne Endung und nur, solange das Feld leer ist. Wer schon etwas eingetragen hat, behält es.

  Umgestellt sind **37 Typen** — alle bis auf Serverschrank und Patchfeld, die ihre eigene Oberfläche behalten — neben den einfachen jetzt auch die Geräte: Accesspoint, Kamera, Computer, DECT, IoT-Gerät, NAS, Switch, Sonstiger Client, Telefon, TK-Anlage, Drucker, Recorder, Router, USV und VM.
  - Die Felddefinitionen der Geräte sind nicht abgeschrieben, sondern **aus den Validierungsregeln und Beschriftungen der Requests erzeugt**. Damit ist der Abgleich zwischen Modal und Request per Konstruktion erfüllt statt nur geprüft.
  - Die Liste lädt dieselben Nebendaten vor wie die Controller (Zugangsdaten, Adressen, Einbauort, Betriebssystem, Standort). Ohne das kostete eine Seite mit 25 Geräten 88 Abfragen statt acht.
  - Validiert wird mit demselben Request, den auch der Controller benutzt — eine zweite Regelmenge wäre die Stelle, an der die beiden Wege auseinanderlaufen.
  - Die Feldlisten wurden aus den bestehenden Formularen ausgelesen und **gegen die Validierungsregeln geprüft**. Nur Typen, bei denen beide deckungsgleich sind, kommen in Frage: Ein Feld, das aus der Definition fällt, ließe sich im Modal nicht mehr ausfüllen — ohne Fehlermeldung. Ein Test hält das fest.
  - Deshalb bleiben Lizenzen, WLAN, Postfach, AD-Benutzer und Serverschrank vorerst bei Seiten: Dort gibt es Datei-Uploads, Auswahllisten und Schalter, die die Extraktion nicht erfasst.
  - Auswahllisten können statt eines Feldnamens ein Muster tragen (`VLAN {vlanId} · {description}`). Das WLAN zeigt sein Netz damit als „VLAN 20 · Clients" und sortiert nach der Nummer statt alphabetisch — im Netz spricht ohnehin jeder von der VLAN-Nummer. Ein Muster statt einer Closure, weil `config:cache` die Datei einfriert und Closures das nicht überleben.
  - Anlegen, Speichern und Löschen quittieren sich mit derselben Einblendung unten rechts wie beim VLAN („Domain angelegt.", „Postfach gespeichert.", „Serverschrank gelöscht.").
  - Das VLAN-Modal hat die Verbesserungen zurückbekommen, die beim Umbau entstanden sind: Die Knopfleiste haftet am unteren Rand, statt bei zehn Feldern aus dem Bild zu rutschen, und unter der Lösch-Rückfrage steht wieder Abstand.
  - Knopfleiste und Suchfeld sind dieselben Bausteine wie im VLAN-Modal: Löschen links abgesetzt, Abbrechen und Speichern rechts, „Anlegen" statt „Speichern" beim neuen Eintrag, und die Suche mit Lupe im Feld.
  - Die Darstellung bleibt beim Typ: Kartenlisten liefern `_karte.blade.php`, Tabellenlisten `_zeile.blade.php` und `_spalten.blade.php`. Eine erzwungene Vereinheitlichung wäre ein zweiter Umbau im ersten gewesen — fünf der elf Listen sind Tabellen, und das aus gutem Grund.
  - Geräte führen IP-Adressen und Zugangsdaten in eigenen Blöcken mit eigenem Speichern. Die erscheinen im Modal beim Bearbeiten — beim Anlegen hängt noch nichts am Objekt, dort steht derselbe Hinweis wie früher im Formular. Zwei Tests halten das fest: einer prüft, dass die Blöcke im Bearbeiten-Modal stehen, der andere, dass jedes Model, das sie führt, auch als solcher Typ eingetragen ist.
  - Ein Test prüft, dass jeder Typ aus `config/forms.php` auch wirklich umgestellt ist und sein Teilstück hat. Bleibt eine Liste zurück, fällt das sonst erst auf, wenn jemand dort auf „Neu" klickt und auf einer Seite landet statt im Modal.

- **Die Fernwartungslösung ist einstellbar.** Der Verbinden-Knopf war fest auf RustDesk verdrahtet — in vier Views, mit vier Beschriftungen und einem Icon. Wer TeamViewer benutzt, hätte jede Stelle einzeln ändern müssen. Unter **Administration → Einstellungen** steht jetzt zur Wahl: RustDesk, TeamViewer, AnyDesk oder ein eigenes URL-Muster. Bestehende Installationen bleiben ohne Zutun bei RustDesk.
  - Der Knopf kommt aus **einer** Komponente statt aus vier Views, und die Felder am Gerät heißen nach dem eingestellten Werkzeug („TeamViewer ID" statt „Rustdesk ID") — in Formularen, Listen und im Erstaufnahme-Assistenten.
  - **Nur RustDesk übergibt das Kennwort im Link.** TeamViewer und AnyDesk können das nicht; dort öffnet der Knopf die Verbindung, und das Kennwort steht weiterhin zum Kopieren am Gerät. Die Einstellungsseite sagt das bei jeder Lösung dazu, statt es den Anwender herausfinden zu lassen.
  - Erreichbar über **Administration → Einstellungen → Fernwartung**. Als Aufklappmenü angelegt, weil weitere Einstellungen dazukommen werden — eine Kachel im Zähler-Raster des Dashboards war dafür der falsche Ort, sie hatte nichts zu zählen.
  - Beim eigenen Muster wird geprüft, womit es beginnt: Aus dem Muster wird ein anklickbarer Link in jeder Geräteliste, `javascript:` oder `data:` wären damit ausführbarer Code. Fehlt `{id}`, führt der Knopf nirgendwohin — auch das wird abgelehnt.

- **Die Securepoint UTM ist in der Firewall aufgegangen.** Zwei Objekte für dieselbe Gerätegattung bedeuteten zwei Einträge in Sidebar, Dashboard, PDF und Suche — und ein Gerätetausch von Securepoint auf Sophos hieß löschen und neu anlegen. Jetzt unterscheidet der **Hersteller**, nicht der Gerätetyp.
  - Die vier Felder, die es nur bei Securepoint gibt (USC-PIN, Cloud-Backup-Kennwort, Benutzerportal, externer Zugang), erscheinen im Formular erst, wenn „Securepoint" im Herstellerfeld steht — dasselbe Muster, mit dem die Bauform beim Server über Einbautiefe und Höheneinheiten entscheidet. In der Liste blendet sich der Block aus, wenn nichts gefüllt ist.
  - `urlAdmin` ist die Verwaltungsoberfläche, die es ohnehin gibt; `type` („Appliance" oder „VM") wurde zur **Bauform**, die für jede Firewall taugt — eine OPNsense läuft oft als VM.
  - **Kein Datenumzug**, die Anwendung ist noch nicht produktiv: Die Tabelle `securepoint_utms` und ihre vier Berechtigungen werden entfernt, die Demo-Daten entstehen als Firewall mit Hersteller Securepoint neu.
  - Was dabei leicht übersehen wird: IP-Adressen, Zugangsdaten, Schrankeinbauten und das Änderungsprotokoll zeigen mit einem **Klassennamen** auf das Gerät. Bleibt der alte stehen, bricht jede Seite, die ihn auflöst, mit „Class not found" — nachgemessen, nicht vermutet. Die Migration entfernt diese Verweise, statt sie umzubiegen: Die alten Ids würden sonst zufällig auf ein fremdes Gerät zeigen.
  - Die kundenübergreifende UTM-Übersicht unter `/utmsearch` entfällt ersatzlos, samt ihrer drei Verknüpfungen in den Navigationen.

- **Firewall als eigenes Gerät.** Firewalls gab es nur herstellergebunden als Securepoint UTM. Wer eine Sophos, Fortigate, OPNsense oder pfSense dokumentiert, musste sie in „Router" pressen — dabei ist die Firewall in fast jedem Netz das Gerät, nach dem zuerst gefragt wird. Vollständig eingebunden: Liste, Anlegen, Bearbeiten, Papierkorb, Serverschrank, globale Suche, PDF, Erstaufnahme-Assistent und eine Dashboard-Kachel.
  - Drei Felder, die es nur hier braucht: **Firmware** (bei einer Firewall ist der Versionsstand eine Sicherheitsfrage, keine Randnotiz), **Verwaltungsoberfläche** (die hängt selten auf der WAN-Adresse) und **Subscription bis** — ohne gültige Subscription bekommt eine UTM keine Signaturen mehr. Das ist ein anderes Datum als die Hardware-Garantie und deshalb ein eigenes Feld.
  - Das Kennwort liegt verschlüsselt in der Tabelle, der Standort wird gegen den Mandanten geprüft. Beides hält je ein Test fest.

### Fixed

- **Das Anlegen eines Ansprechpartners im Modal wäre abgestürzt.** In der Felddefinition stand `contactpeople` als Relation, am Kunden heißt sie `contactpersons` — `BadMethodCallException` beim ersten Klick auf Speichern. Aufgefallen ist es erst, als ein neuer Test prüfte, ob jede genannte Relation überhaupt existiert; die Listen rendern ja, und die Feldprüfung sieht Relationsnamen nicht an.

- **Das Anlegen im Modal scheiterte an Pflichtfeldern mit Standardwert.** Drei Fehler auf einmal, alle beim Server sichtbar: Die Bauform *zeigte* „19-Zoll", der Wert im Formular war aber leer — dadurch blieben Einbautiefe und Höheneinheiten unsichtbar und das Speichern verlangte etwas, das ausgefüllt aussah. Die Meldung nannte dabei den internen Namen (`form.form factor`) statt der Beschriftung. Und schließlich brach das Anlegen still ab: `Column 'height_units' cannot be null` — leere Felder werden als `null` gespeichert, was bei einer `NOT NULL`-Spalte mit Standardwert nicht geht.
  - Feste Optionslisten sind jetzt beim Anlegen mit ihrem ersten Eintrag belegt, Beschriftungen kommen notfalls aus der Felddefinition, und bei `NOT NULL`-Spalten wird der leere Wert weggelassen, damit die Datenbank ihren Standard setzt.

- **Die ausgewählte Fernwartungslösung war im Dunkelmodus nicht lesbar.** Die Karte trug `dark:bg-cerulean-900/20` — diese Klasse fehlte im ausgelieferten CSS, weil der Build älter war als die Seite. Damit blieb der *helle* Hintergrund `bg-cerulean-50` stehen, mit hellem Text darauf: **Kontrast 1,02:1**, praktisch dieselbe Farbe. Jetzt `dark:bg-cerulean-950` ohne Deckkraft-Angabe (13,5:1), und das CSS ist neu gebaut.
  - Ein Test prüft jetzt, dass jede in einer View verwendete Farbklasse **mit Deckkraft** auch im gebauten CSS steht. Genau diese Klassen sind der Fallstrick: Jede Stufe (`/10`, `/20`, `/30`) braucht eine eigene Regel, und wer eine View ändert ohne neu zu bauen, bekommt kein Fehlerbild — die Darstellung fällt still auf etwas anderes zurück.

- **Der Cache in der Testumgebung war nie isoliert.** `phpunit.xml` setzte `CACHE_DRIVER` — seit Laravel 11 heißt die Variable `CACHE_STORE`. Die Tests liefen damit auf dem echten Treiber, und ein Cache-Eintrag aus einem Test war im nächsten noch da. Gefunden, als ein neuer Test genau daran scheiterte.

- **Vier Spaltengruppen liefen im PDF um.** Die Spaltenbreite wurde in Stufen gesetzt (1 → 97 %, 2 → 47 %, sonst 30 %); bei vier Gruppen ergab das 120 %, also brach die vierte Spalte in die nächste Zeile. Betraf schon „Internet / WAN". Die Breite wird jetzt aus der Gruppenzahl gerechnet.

## 26.08.15

### Added

- **Das PDF entsteht im Hintergrund.** Gemessen an einem Kunden mit 40 Servern, 90 VMs und 160 Computern braucht DomPDF 370 MB und 15 Sekunden — im Request lief das erst in den Speicher und dann gegen das Zeitlimit. Jetzt legt der Klick einen Auftrag an, den der Zeitplan abarbeitet; das Dashboard zeigt den Stand und bietet die fertige Datei zum Laden an. Nur der Besteller darf sie holen — sie enthält alle Zugangsdaten des Kunden —, und nach 24 Stunden wird sie gelöscht. **Der Server braucht dafür eine Cron-Zeile** (`* * * * * php artisan schedule:run`) und `QUEUE_CONNECTION=database`; fehlt sie, sagt das Dashboard nach fünf Minuten, dass der Auftrag liegen bleibt. Beschrieben in [DEPLOYMENT.md](DEPLOYMENT.md).


- **Subnetzmaske und CIDR rechnen sich gegenseitig aus**: Beide sagen dasselbe in zwei Schreibweisen. Wer `255.255.0.0` einträgt, bekommt `16`; wer `28` einträgt, bekommt `255.255.255.240`. Gilt im VLAN-Modal und im Assistenten. Eine unvollständige oder falsche Eingabe lässt das andere Feld in Ruhe, statt es zu leeren — ein Vertipper soll nicht die schon getippte Angabe kosten. Das alte Formular unter `/network/create` ist kein Livewire; dort wird die fehlende Schreibweise beim Speichern ergänzt. Sind beide von Hand gefüllt und widersprechen sich, bleiben beide stehen: Das ist eine Eingabe und keine Lücke. Die vollständige Präfixtabelle von /0 bis /32 liegt als Test bei.

- **Suche in der VLAN-Liste**: Ein Feld in der Kopfleiste filtert während des Tippens über Bezeichnung, VLAN-Nummer, Netzadresse und Gateway — die vier Angaben, nach denen man ein VLAN sucht. DNS und DHCP bleiben draußen, danach sucht niemand. Der Begriff steht in der Adresse (`?search=…`), ein gefiltertes Ergebnis lässt sich also weitergeben; nach jedem Tastendruck geht die Liste zurück auf Seite eins, sonst suchte man auf Seite drei ins Leere. Findet nichts, sagt die Liste „Kein VLAN passt zu …" statt „Noch keine Einträge vorhanden." — das ist ein Unterschied.

- **Erfolgsmeldungen unten rechts**: Anlegen, Speichern und Löschen im VLAN-Modal quittieren sich mit einer Einblendung („VLAN angelegt.", „VLAN gespeichert.", „VLAN gelöscht."), die nach vier Sekunden von selbst geht und einen Schließen-Knopf hat. Den Kasten gab es schon, er hing aber allein an `session('success')` — bei Aktionen ohne Seitenwechsel kam die Meldung frühestens beim nächsten Laden an, also nie. Jetzt steht er immer im Dokument und hört zusätzlich auf ein Ereignis aus Livewire. Für Vorleseprogramme ist er als `role="status"` ausgezeichnet, wird also angesagt, ohne die Eingabe zu unterbrechen.

### Fixed

- **Globale Suche und Admin-Dashboard bei großen Beständen.** Gemessen an 10 Millionen Datensätzen (5.000 Kunden, 4 Mio AD-Benutzer, 2 Mio Computer): Die Suche brauchte allein für die AD-Benutzer 2788 ms, das Admin-Dashboard 3787 ms für seine Zähler. Jetzt 3 ms bzw. 1 ms.
  - Die Massentabellen (AD-Benutzer, Computer, VMs, Telefone, Kameras) werden mit Präfix durchsucht und haben Indizes auf den durchsuchten Spalten — ein `LIKE '%begriff%'` kann keinen Index nutzen. Alle übrigen Tabellen suchen weiter mitten im Wort: Das Rack heißt „Rack HH-01" und wird als „HH-01" gesucht, die Dose steht als „EG 2.14" drin und wird als „2.14" gesucht. Bei diesen Größen ist ein Tabellendurchlauf billiger als der Verlust an Treffern.
  - Die Zähler des Admin-Dashboards werden eine Viertelstunde gemerkt. `COUNT(*)` ohne Einschränkung liest den ganzen Index; es sind Kennzahlen, keine Kontostände.

- **Der Speicherpuffer für die PDF-Ausgabe war zu knapp bemessen.** Ein Testlauf mit größeren Mengen (40 Server, 90 VMs, 160 Computer, 420 AD-Benutzer) zeigt: 370 MB Spitzenverbrauch und 15 Sekunden für ein 1,5-MB-PDF — gegenüber 136 MB und 2 Sekunden beim kleineren Demo-Kunden. Der Puffer liegt jetzt bei 768 MB. Das bleibt ein Puffer und keine Lösung: Bei doppelter Menge reicht auch das nicht, und die 15 Sekunden rücken an jedes übliche Zeitlimit heran. Wer regelmäßig solche Mengen exportiert, braucht die Erzeugung im Hintergrund statt im Request.

- **Die Gerätelisten laden Einbauort, Betriebssystem und Standort jetzt vor.** Bei einem Kunden mit 40 Servern und 22 Switches kostete eine Seite mit 25 Zeilen rund 100 Abfragen, weil `einbauort()` je Gerät Einbau und Schrank einzeln nachlud. Jetzt sind es 5 bis 8. Lokal war der Unterschied kaum messbar — mit Netzwerk zwischen Anwendung und Datenbank werden daraus Sekunden. Zwei Tests halten die Grenze fest.

- **„PDF erstellen" scheiterte an fehlenden Schreibrechten.** DomPDF legt seine Schriftenliste (`installed-fonts.json`) und die aufbereiteten Schriften im konfigurierten Schriftordner ab — der zeigte auf `public/fonts`, wo der Webserver zu Recht nicht schreiben darf: `Permission denied`, Fehlerseite statt PDF. Der Ordner liegt jetzt unter `storage/fonts`, außerhalb des Web-Verzeichnisses, und wird beim Deploy angelegt.

- **Die Testsuite fiel gelegentlich grundlos aus.** `roles.name` trägt einen UNIQUE-Index, die Factory zog aber Personennamen aus einem endlichen Vorrat — auf der CI kam derselbe Name zweimal („Edgar Rudolph") und riss den ganzen Lauf mit. Der übersprungene Deploy war die Folge. Rollennamen sind jetzt fortlaufend nummeriert und können nicht mehr kollidieren.

- **„PDF erstellen" endete auf der Demo in einer Fehlerseite.** DomPDF hält das ganze Dokument im Speicher: Aus 0,4 MB HTML werden bei einem Kunden mit 26 Servern, 46 VMs und 53 Computern **136 MB Spitzenverbrauch**, davon 84 MB allein im PDF-Aufbau. Auf einem PHP mit den üblichen 128 MB bricht das ab — lokal mit 512 MB fiel es nie auf. Die PDF-Ausgabe hebt das Limit jetzt für ihren eigenen Aufruf auf 256 MB an, sonst bleibt alles beim eingestellten Wert.

- **Die USC-PIN der Securepoint UTM wurde nicht gespeichert.** Formular und Anzeige führten das Feld, die Validierung nicht — und der Controller speichert nur Validiertes. Die Eingabe verschwand kommentarlos. Ein Abgleich über alle 40 Formulare zeigt: Das war der einzige Fall dieser Art.
- **Dieselbe IP-Adresse ließ sich mehrfach vergeben** — zweimal am selben Gerät und zusätzlich an einem zweiten. Danach stand in der Dokumentation, die Adresse gehöre zu beiden, und der IP-Plan zählte sie doppelt als belegt. Jetzt ist eine Adresse pro Kunde eindeutig; was im Papierkorb liegt, blockiert sie nicht.
- **Das Bearbeiten eines Ansprechpartners endete im Fehler.** Die Routen laufen in `scopeBindings()`, Laravel leitet aus `{contactperson}` den Relationsnamen „contactpeople" ab — die Relation heißt hier `contactpersons`. Liste und Anlegen funktionierten, deshalb fiel es nie auf. Die Bindung wird jetzt gezielt aufgelöst, ohne dieselbe Beziehung ein zweites Mal zu benennen.
- **Die Löschwarnung war falsch:** „wird das Objekt unwiederruflich gelöscht" — es gibt einen Papierkorb, aus dem sich alles zurückholen lässt. Neuer Text sagt das, samt korrigierter Schreibweise. Betrifft alle 43 Bearbeiten-Formulare.
- **Das Betriebssystem war beim Anlegen vorausgewählt** (der erste Eintrag der Liste). Wer das übersah, dokumentierte still das falsche. Jetzt „— bitte wählen —"; bei VM und Windows-Lizenz wurde die Pflichtregel nachgezogen, deren Spalten NOT NULL sind — eine leere Auswahl hätte sonst einen Datenbankfehler statt einer Meldung ergeben. Nebenbei die Schreibweise „Betriebsystem" korrigiert.

### Added

- **Ansprechpartner haben eine Funktion** („Geschäftsführung", „IT-Verantwortlicher", „Lagerleitung"). Bisher standen nur Name, Telefon und E-Mail da — bei drei Kontakten wusste hinterher niemand mehr, wen er wofür anruft. Steht auch in der Liste und im PDF.
- **Das Kunden-Dashboard zählt die ganze Infrastruktur**: Internetanschluss, Firewall, Router, Switches, Accesspoints, Serverschränke und Patchfelder fehlten in der Übersicht — man konnte sie erfassen und sah sie dort nie wieder. Die Kacheln stehen jetzt von außen nach innen: erst der Anschluss und was daran hängt, dann die Server, dann die Arbeitsplätze.
- **Der Listen-Rauchtest prüft auch Anlegen- und Bearbeiten-Formulare.** Nur die Listen zu prüfen hätte den kaputten Ansprechpartner nie gezeigt.

### Changed

- **Die Kundensuche lädt höchstens 50 Treffer.** Sie holte bisher alle — die einzige Stelle der Anwendung, die mit dem Bestand linear mitwuchs (alle Listen paginieren, die globale Suche begrenzt je Objekttyp auf 20). Gibt es mehr Treffer, steht das jetzt unter der Liste, damit niemand den Kunden vermisst, der knapp nicht mehr dabei ist.

- **Die Inventar-Kacheln auf dem Kunden-Dashboard sind kleiner.** Seit auch Firewall, Router, Switches, Accesspoints, Schränke und Patchfelder mitzählen, sind es siebzehn statt zehn — in der alten Größe füllten sie den Bildschirm, bevor irgendetwas Inhaltliches kam. Kleineres Symbol, kleinere Zahl, mehr Kacheln je Zeile (bis zu acht auf breiten Monitoren, zwei am Telefon, damit dort nichts abgeschnitten wird).

- **Kennwörter ab 32 Zeichen ließen sich nicht speichern**: Die Kennwortfelder werden verschlüsselt abgelegt, ihre Spalten waren aber `varchar(255)` — so breit wie früher der Klartext. Ein Chiffrat ist länger als sein Klartext: 16 Zeichen ergeben 228, ab 32 Zeichen sind es 256. MySQL meldete dann „Data too long for column", das Speichern brach ab — bei erzeugten Kennwörtern also regelmäßig. 26 Spalten in 23 Tabellen sind jetzt `text` (Server, VMs, Switches, Router, WLAN, Accesspoints, Telefone, Kameras, Logins, Lizenzen und weitere). Bestehende Einträge bleiben unverändert und lesbar. Ein Test findet die verschlüsselten Felder künftig selbst und meldet jedes neue, dessen Spalte zu klein ist oder dessen Accessor gar keine Spalte trifft — der Fehler beim DSRM-Kennwort wäre damit aufgefallen.

- **Das DSRM-Kennwort lag im Klartext in der Datenbank**: Das Model trug einen Verschlüsselungs-Accessor namens `password()` — eine Spalte dieses Namens gibt es in `ad_domains` aber nicht, sie heißt `dsrmpassword`. Der Accessor lief also ins Leere, während alle übrigen Gerätekennwörter (BMC, Rustdesk) längst verschlüsselt gespeichert wurden. Model und Spalte passen jetzt zusammen; eine Migration verschlüsselt vorhandene Einträge nach und lässt bereits verschlüsselte in Ruhe. Die Spalte wächst dabei von `varchar(255)` auf `text`: Ein Chiffrat misst schon für ein kurzes Kennwort rund 200 Zeichen, bei den erlaubten 255 Eingabezeichen über 600 — in der alten Spalte wäre es still abgeschnitten und damit unbrauchbar gewesen. An Formular, Anzeige und PDF ändert sich nichts.

- **Die Factory für AD-Domänen war leer**: `domain`, `netbios` und `dsrmpassword` sind Pflichtspalten, die Vorgabe lieferte aber ein leeres Array — jedes `ADDomain::factory()->create()` ohne vollständige Angaben brach an der Datenbank ab. Im Seeder fiel das nie auf, weil der alle drei Felder mitgibt. Jetzt erzeugt sie stimmige Werte (`ad.<firma>.de`, NetBIOS in Großbuchstaben und auf 15 Zeichen begrenzt, ein Kennwort), und der Listen-Rauchtest duldet keine Liste mehr, die mangels Testdaten nur leer geprüft wird.

- **Die Maschinen-Liste antwortete mit 500**: In der Schleife stand ein Zugriff auf `$adressen` — eine Zeile, die aus den Listen mit Kartenansicht stammt, wo sie oberhalb der Schleife gesetzt wird. Sobald eine Maschine angelegt war, war die Seite nicht mehr aufrufbar; leer fiel es nicht auf. Ein Rauchtest ruft jetzt jede der 40 Listen einmal **mit Inhalt** auf und hätte das gefunden.

- **Die Kopfzeile der Gerätekarten am Telefon**: Der Name stand in `text-2xl` und brach mitten durch — aus `srv-hyperv-01.mustermann.local` wurden zwei Zeilen —, und was dahinter gehört (Betriebssystem, Support-Ende) lag unter dem Bearbeiten-Knopf. Am Telefon ist der Name jetzt kleiner gesetzt und passt in eine Zeile; ab 640 px bleibt alles wie bisher. Der Block darf außerdem schmaler werden als sein Inhalt, sonst schiebt er seine Nachbarn aus der Karte, statt umzubrechen. Gilt für alle 27 Listen, die diese Kopfzeile verwenden.

- **Am Handy fehlten Dashboard und die Suchen ganz**: Die fünf Symbole in der Kopfleiste (Dashboard, Kundensuche, Globale Suche, UTM, Rustdesk) tragen `hidden md:flex` und verschwinden unterhalb von 768 px — ersatzlos. Wer am Telefon arbeitete, kam an keinen dieser Wege. Sie stehen jetzt zusätzlich oben in der Seitenleiste, die dort ohnehin die Navigation trägt, mit Beschriftung statt nur als Symbol. Auf breiten Bildschirmen bleibt der Block ausgeblendet, damit nichts doppelt dasteht. Für Kunden-Zugänge sind sie wie bisher nicht sichtbar.

- **„Neu" öffnete nach einem abgebrochenen Bearbeiten das alte VLAN**: „Abbrechen" schloss nur das Fenster und ließ die Kennung des bearbeiteten Netzes stehen. Der nächste Klick auf „Neu" kam deshalb als „VLAN bearbeiten" mit den alten Werten hoch — ein Speichern hätte das bestehende Netz überschrieben statt ein neues anzulegen. Abbrechen, Escape und „Neu" räumen jetzt alle auf, über dieselbe Stelle im Code.

- **Die Überschrift der VLAN-Liste blieb nach jeder Aktion weg**: `x-sitetopmenu` leitet den Seitentitel aus dem Routennamen ab. Das geht, solange die Seite normal geladen wird — beim Rerender einer Livewire-Komponente heißt die laufende Route aber `livewire.update`, und die Überschrift verschwand ersatzlos, nach dem Anlegen, nach dem Löschen und künftig bei jedem Tastendruck in der Suche. Die Kopfleiste nimmt jetzt einen Titel entgegen; die 47 übrigen Listen leiten ihn weiter aus der Route ab.

- **Demo-Daten: DHCP-Bereiche als volle Adressen**: Im Seeder standen `100` und `200` — nur die letzten Oktette. Der IP-Plan versteht beides, das VLAN-Formular verlangt aber `ipv4`: Was die Demo-Daten enthielten, hätte man selbst gar nicht eintragen können. Jetzt `10.10.30.100` bis `10.10.30.200`.
- **Die VLAN-Nummer steht jetzt an der IP-Adresse**: In der Übersicht stand unter der Adresse nur der Netzname („Server & Management"), im Formular dasselbe. Beides zusammen ist das, was man braucht — der Name sagt wofür, die Nummer braucht man am Switch: „Server & Management · VLAN 30". Fehlt eines von beiden, bleibt das andere stehen; heißt die Bezeichnung schon wie das Netz, bleibt nur die Nummer. Gilt für alle 18 Listen und den IP-Block samt Auswahlliste. Die IPAM-Ansicht zeigte beides schon.
- **Alle 19 Geräteformulare auf dasselbe Muster gezogen** (Accesspoint, Kamera, Computer, DECT, IoT, Maschine, NAS, Switch, Sonstige Clients, Telefon, TK-Anlage, Drucker, Recorder, Router, UMA, UTM, USV, VM, Server): Abschnitte nach Identität, Hardware, Zugang, Fernwartung, Diensten und Notizen, zweispaltig auf 1024 px, „← Zurück" oben, IP-Adressen und Zugangsdaten in derselben Karte. 36 Formulare, alle mit einem Rauchtest über sämtliche Anlegen- und Bearbeiten-Routen abgesichert.
- **Bearbeiten läuft über dasselbe Modal**: Der Stift an einer VLAN-Karte öffnet es mit geladenen Werten, Titel und Knopf wechseln auf „VLAN bearbeiten" und „Speichern". Kein zweites Formular, kein Seitenwechsel — die Liste zeigt die Änderung sofort. Löschen gibt es dort ebenfalls — die Rückfrage erscheint als roter Kasten im Modal selbst statt als Browser-Dialog, und der Eintrag landet wie gewohnt im Papierkorb. IP-Adressen behalten dabei ihre VLAN-Zuordnung: Sie zeigen „—", solange das Netz im Papierkorb liegt, und stehen nach dem Wiederherstellen wieder am richtigen VLAN.
- **Das VLAN-Modal gibt es jetzt auch über der VLAN-Liste**: Es ersetzt dort das bisherige „Neu"; die Liste ist dafür selbst eine Livewire-Komponente geworden, damit das neue VLAN ohne Seitenwechsel erscheint, das auf eine eigene Seite führte — sonst stünden zwei Anlegen-Knöpfe nebeneinander. Beide Stellen nutzen dieselbe Komponente, damit das Formular nicht zweimal gepflegt werden muss. Unterschied: Am Gerät erbt das Netz dessen Standort, in der Liste wird er abgefragt — dort gibt ihn nichts vor.
- **VLAN anlegen, ohne das Formular zu verlassen**: Im Block „Weitere IP-Adressen" steht neben der VLAN-Auswahl ein „+ Neues VLAN". Das Modal führt dieselben zehn Felder wie das VLAN-Formular — Bezeichnung, VLAN-ID, Netz, Subnetzmaske, CIDR, Gateway, DNS 1/2 und den DHCP-Bereich. Nach dem Anlegen ist das neue Netz gleich ausgewählt, man macht also dort weiter, wo man war. Vorher kostete ein fehlendes VLAN den Weg aus dem Geräteformular heraus und die halb ausgefüllte Zeile.
- **Suchbegriff in der URL über `#[Url]`**: Die vier Suchkomponenten deklarierten ihn über `$queryString`. Verhalten identisch (`?search=…`), aber die Angabe steht jetzt an der Eigenschaft statt in einer separaten Zeile darunter — ein Test hält fest, dass geteilte Links auf ein Suchergebnis weiter funktionieren.
- **Die globale Suche ist einzeln prüfbar**: Die Trefferlogik über 24 Objekttypen stand inline in `render()` und war nur zusammen mit der View testbar. Sie ist jetzt eine `#[Computed]`-Eigenschaft — dieselbe Ausgabe, aber abrufbar ohne zu rendern.
- **Kennungen der Livewire-Bloecke gegen Manipulation gesperrt**: In den Bausteinen für IP-Adressen, Zugangsdaten und Patchfeld-Ports lagen Geräteklasse, Geräte-ID und Kundennummer als offene Eigenschaften — der Browser konnte sie umbiegen, und erst die Prüfung in der Aktion fing das ab. Mit Livewires `#[Locked]` weist das Framework die Änderung ab, bevor überhaupt eine Aktion läuft. Die bisherigen Prüfungen bleiben als zweite Verteidigungslinie stehen.
- **Zwischen den Schritten springen**: Die Abschnitte der Fortschrittsleiste sind anklickbar und zeigen beim Überfahren Name und Stand des Schritts („Internet-Anschlüsse — erfasst"). Man merkt oft erst drei Schritte weiter, dass etwas fehlt. Der Sprung vermerkt den verlassenen Schritt weder als erledigt noch als übersprungen, und Schritte ohne Anlege-Recht sind nicht erreichbar — der Schlüssel kommt vom Client.
- **Der Assistent zeigt alles, was schon da ist**: „Schon erfasst" listete nur Einträge am Standort des laufenden Durchlaufs — vorhandene Geräte anderer Standorte blieben unsichtbar, obwohl sie längst dokumentiert waren. Jetzt steht dort alles, was der Kunde hat. Der Assistent ist außerdem mittig im Inhaltsbereich statt linksbündig.
- **Schon erfasste Einträge sind anklickbar**: Die Kacheln im Assistenten führen auf das Bearbeiten-Formular des Eintrags — zum Nachtragen dessen, was der Assistent nicht abfragt. Der Link öffnet einen neuen Tab, damit der angefangene Durchlauf nicht verloren geht.
- **Assistent optisch aufgeräumt**: „Bereits erfasst" war eine Zeilenliste mit Trennstrichen mitten im Ablauf — jetzt eine abgesetzte Fläche mit Kacheln, die man überfliegt statt Zeile für Zeile liest. Beim Standort-Schritt entfällt sie ganz: Dieselben Einträge standen schon in der Auswahl „Vorhandenen Standort verwenden" darüber. Im Fortschrittsbalken trägt jeder Abschnitt den Namen seines Schritts als Titel, und der aktuelle ist doppelt so hoch — vorher waren es sechzehn namenlose Striche.
- **Im Assistenten fehlten reihenweise Felder** — was man dort nicht erfassen konnte, musste man hinterher im Formular nachtragen. 52 Felder ergänzt, verteilt auf 13 Schritte: Der Internetanschluss führte vier von dreizehn Feldern (ohne Vertragsnummer, Hotline, Subnetz, PPPoE), beim Server fehlten BMC und Rustdesk-Zugang, bei Switch, Accesspoint und TK-Anlage Seriennummer, Benutzer, Passwort und Port, beim Netzwerk DNS und DHCP-Bereich, bei Router, NAS und Drucker Hersteller, Modell und Seriennummer, beim Backup Quelle, Aufbewahrung und letzter Erfolg. Der Standort bleibt bewusst draußen — den setzt der Durchlauf selbst.
- **Dosen durchnummerieren statt 24-mal tippen**: Im Patchfeld trägt man die erste Dosennummer ein (`1.01`) und der Knopf zählt für die folgenden Ports hoch — `1.02`, `1.03` und so weiter. Führende Nullen und das Präfix bleiben erhalten, egal ob `1.01`, `A-07` oder `EG12`. Bereits ausgefüllte Felder werden **nicht** überschrieben: Eine abweichend beschriftete Dose an Port 10 bleibt stehen. Gefüllt wird nur das Formular, geschrieben wird erst beim Speichern. Daneben steht „Dosen leeren" für den Fall, dass man sich beim ersten Feld vertippt hat — es räumt alle Dosennummern ab, lässt Raum, Switch und Notiz stehen und wirkt ebenfalls erst mit dem Speichern, ein Fehlklick ist also folgenlos.
- **Bandbreiten ohne „Mbit/s" tippen**: Download und Upload sind Zahlenfelder mit fest danebenstehender Einheit — man trägt `250` ein, in der Liste und im PDF steht `250 Mbit/s`. Gespeichert wird nur die Zahl; Altbestand wie „1000 Mbit/s" wird beim Lesen und beim nächsten Speichern auf die Zahl zurückgeführt.
- **Einwahldaten am Internetanschluss** (PPPoE): Dafür gab es bisher keine Stelle — wer Benutzer und Kennwort festhalten wollte, schrieb sie in die Notizen, wo sie unverschlüsselt liegen und in der Suche auftauchen. Jetzt zwei eigene Felder im Formular; das Kennwort wird verschlüsselt abgelegt wie bei Router, NAS und den übrigen Geräten. Liste und PDF zeigen den Block nur, wenn er gepflegt ist.
- **Die IP-Spalten sind aus der Datenbank verschwunden.** `ip`, `ip1` und `ip2` gab es an 19 Gerätetabellen; die Formulare führten sie schon nicht mehr, gelesen wurden sie aber weiter. Jetzt sind sie ganz weg — Adressen stehen ausschließlich in `ip_addresses`, wo Netz und Bezeichnung dranhängen. Die Spalten sind aus den ursprünglichen Migrationen entfernt statt per Nachtrags-Migration: Die Doku ist noch nirgends produktiv im Einsatz, es muss nichts überführt werden.
- **Der Assistent trug die IP noch in die alte Spalte ein.** Er hat sein Feld „IP-Adresse" behalten, legt daraus aber einen Eintrag im Block „Weitere IP-Adressen" an. Dasselbe beim AutoDoc-Agenten: Der meldet Hosts und VMs wiederholt, deshalb `updateOrCreate` statt `create` — sonst stünden dort nach einer Woche sieben gleiche Zeilen, und gepflegte Angaben wie Netz oder Bezeichnung blieben auf der Strecke.
- **Mitgezogen**: IP-Plan, globale Suche, PDF-Export, alle Listenkarten, 19 Request-Klassen, 19 Factories und die Demo-Daten lesen bzw. schreiben keine IP-Spalte mehr. Im PDF zeigte die FTP-Zeile „Host" ohnehin auf ein `ip`-Feld, das es dort nie gab — die Tabelle heißt `host`.
- **Dienste werden ausgewählt statt getippt.** Das Feld war ein Textfeld, in das man die Dienste mit Kommas eintrug — was im Katalog steht, sah man dabei nicht. Jetzt stehen die gewählten Dienste als farbige Kacheln da, darunter der Katalog aus der Administration zum Anklicken, darunter ein Feld für alles, was dort (noch) nicht steht. Bereits gewählte verschwinden aus der Auswahl, und Groß-/Kleinschreibung macht keinen zweiten Dienst daraus. Gespeichert wird unverändert eine Komma-Liste, die Spalte am Gerät bleibt Freitext — es braucht keine Datenmigration.
- **Dienste haben eine Beschreibung.** „DFS" oder „RDS" erklärt sich nur dem, der es schon kennt. Sie wird in der Administration gepflegt und erscheint beim Überfahren — an der Kachel in den Listen und am Katalogknopf im Formular, also genau dort, wo man beim Auswählen wissen will, was der Name bedeutet. Kein `title`-Attribut: Der Browser-Tooltip kommt erst nach einer Sekunde und lässt sich nicht gestalten. Das Fenster hängt am Viewport statt am Element, sonst schneiden der Spaltensatz der Karten und die Scrollbereiche es ab — dieselbe Lösung wie bei den Buchsen der Patchfelder. Der Demo-Katalog bringt für alle zwölf Dienste eine Beschreibung mit.
- **Beim Anlegen steht jetzt dabei, warum IP-Adressen und Zugangsdaten fehlen.** Beide hängen am gespeicherten Objekt und erscheinen erst im Bearbeiten-Formular; der Abschnitt „IP-Adressen und Zugangsdaten — Lassen sich eintragen, sobald das Gerät angelegt ist." sagt das in allen 19 Anlegen-Formularen, statt eine Lücke zu lassen.
- **Die IP-Felder sind aus allen Geräteformularen verschwunden.** Adressen werden nur noch im Block „Weitere IP-Adressen" gepflegt, wo Netz und Bezeichnung dranhängen. Die Spalten `ip`/`ip1`/`ip2` bleiben in der Datenbank — Altbestand und der AutoDoc-Agent schreiben sie weiter, und ein Speichern ohne die Felder lässt vorhandene Werte stehen. Neun Request-Klassen verlangten die IP bisher als Pflichtfeld (Router, Accesspoint, Switch, UTM, UMA, Maschine, Recorder, Kamera, NAS); die Regel ist auf `nullable` gelockert. Alle Listenkarten zeigen die erste dokumentierte Adresse, wenn die Spalte leer ist.
- **Server-Formular in Abschnitte gegliedert**: Anlegen und Bearbeiten sortieren die Felder nach Identität, Hardware, Fernwartung und Diensten und setzen sie zweispaltig auf 1024 statt 768 px Breite. Der Name steht an erster Stelle. Kurze Felder stehen nebeneinander statt untereinander; BMC-IP und Dienste laufen über die volle Breite. Unter 640 px bleibt es einspaltig.
- **Weitere IP-Adressen und Zugangsdaten stehen in derselben Karte** wie das Formular, direkt unter den Abschnitten statt als zwei lose Karten darunter. Ein gemeinsames Speichern ist damit nicht verbunden: HTML erlaubt keine verschachtelten Formulare, und beide sind eigenständige Livewire-Komponenten — deshalb der Hinweis „speichert sofort" an beiden.
- **IP 1 und IP 2 sind aus dem Server-Formular verschwunden.** Adressen werden nur noch im Block „Weitere IP-Adressen" gepflegt, wo Netz und Bezeichnung dranhängen. Die Spalten bleiben in der Datenbank: Altbestand und der AutoDoc-Agent schreiben sie weiter, und ein Speichern ohne die Felder lässt vorhandene Werte stehen. Zwei Folgen davon sind mitgezogen — die Listenkarte zeigt die erste dokumentierte Adresse, wenn `ip1` leer ist, und die globale Suche durchsucht jetzt auch die Adressen aus dem IP-Block (für alle Gerätetypen, nicht nur Server).
- **Die drei Speichern-Stellen sind auseinanderzuhalten**: Der Knopf am Formularende heißt „Stammdaten speichern" — er hieß vorher „Speichern" und ließ glauben, er sichere auch die zwei Karten darunter. Weitere IP-Adressen und Zugangsdaten tragen jetzt den Hinweis „speichert sofort". Das gilt in allen 19 Bearbeiten-Ansichten, die diese Karten einbinden.
- **Beim Anlegen fehlten IP-Adressen und Zugangsdaten kommentarlos.** Beide hängen am gespeicherten Gerät und stehen deshalb erst im Bearbeiten-Formular. Das Anlegen-Formular sagt das jetzt, statt die Lücke zu lassen.

### Added

- Demo-Daten: zwei weitere Serverschränke (Etagenverteiler 1. OG und Technikraum Filiale, je 12 HE) und insgesamt fünf Patchfelder — zwei im großen Schrank, zwei im Etagenverteiler (darunter ein 48er auf 2 HE), eines in der Filiale. Damit sind Gruppierung nach Schrank und die zweireihige Blende im Datensatz sichtbar.
- **Patchfelder nach Schrank gruppiert**, mit Blende auch im Bearbeiten-Formular: Beim Pflegen sieht man direkt, welche Buchse man beschriftet. Ein Hover über einer belegten Buchse zeigt Dose, Raum, Switch, Switch-Port und Notiz; die Dosentabelle darunter klappt man bei Bedarf auf.
- **Patchfelder grafisch**: Die Liste zeigt die Blende mit allen Buchsen — eine Reihe je Höheneinheit, so wie das Gerät gebaut ist (24 Ports auf 1 HE nebeneinander, ein 48er auf 2 HE in zwei Reihen), mit der Lücke nach je sechs Buchsen. Belegte Ports sind gefüllt, freie leer; der Tooltip nennt Dose, Raum und Ziel-Switch. Darunter weiterhin die Tabelle mit allen Angaben.
- **EOL-Übersicht nach Kunde** (Administration → Betriebssysteme): Alle Geräte, deren Betriebssystem aus dem Support läuft, nach Kunde gruppiert — je Kunde die Anzahl ohne Support, je Gerät Typ, System und Datum. Die Gerätenamen verlinken in die Liste des Kunden. Oben zwei Kennzahlen über alle Kunden. Kunden mit den meisten abgelaufenen Systemen stehen oben.
- **Support-Ende (EOL) am Betriebssystem**: In der Administration lässt sich je Betriebssystem das Support-Ende pflegen. Server, VMs und Computer, die darauf laufen, bekommen ein Abzeichen neben dem Namen — rot, sobald es keine Sicherheitsupdates mehr gibt, bernstein im letzten halben Jahr davor. Ohne gepflegtes Datum erscheint nichts. Das Admin-Dashboard listet betroffene Systeme unter „Läuft demnächst ab", aber nur solche, auf denen tatsächlich Geräte laufen. Die bekannten Termine (Windows Server 2012 R2 bis 2025, Debian, Ubuntu, CentOS) sind im Demo-Datensatz hinterlegt.

### Fixed

- **Aus einem Formular kam man nur über das Formularende zurück.** „Abbrechen" steht unten neben Speichern — wer nichts ändern will, musste erst durch das ganze Formular scrollen. Über der Überschrift steht jetzt ein „← Zurück" auf die Liste, in allen Formularen.
- **Die Knöpfe „Hinzufügen" und „Verknüpfen" standen 6 px niedriger als die Eingabefelder daneben** (36 statt 42 px, unten bündig, oben versetzt). `x-input.button` hat dafür eine Größe `feld` bekommen, die auf dieselbe Höhe kommt — kleinere Schrift, aber gleiche Zeilenhöhe und ein durchsichtiger Rand als Ausgleich für den fehlenden Feldrahmen. Die beiden Textknöpfe daneben („oder neu anlegen", „Abbrechen") ziehen mit.
- **Aus der Administration führte kein Weg zurück aufs Dashboard.** Das Logo im Kopf zeigt auf `/`, und das leitet auf die Anmeldung. Die Seitenleiste hat jetzt ganz oben einen Eintrag „Dashboard".

## 26.08.14

### Added

- **Alle Gerätelisten auf ein Layout umgestellt**: Die Kopfzeile trägt jetzt, was man fast immer nachschlägt — primäre IP mit Kopierknopf, Einbauort wo das Gerät einbaubar ist, Host bei VMs. Das Betriebssystem steht klein hinter dem Namen. Betrifft alle 18 Kartenlisten; Maschinen bleiben eine flache Tabelle. Der Rustdesk-Knopf bleibt unverändert das erste Bedienelement der Zeile.
- **Alle IP-Adressen in der Liste**: Die weiteren Adressen eines Geräts (`ipAddresses`) kamen in keiner Listen-Ansicht vor — sie standen ausschließlich im Bearbeiten-Formular. Jetzt zeigt die Karte primäre, sekundäre und alle zusätzlichen Adressen samt VLAN bzw. Bezeichnung.
- **Zähler für Mehrfach-Angaben**: `10.10.30.10 +3` in der Kopfzeile — man sieht schon vor dem Lesen, dass mehr hinterlegt ist. Für IP-Adressen und Zugangsdaten.
- **Fernwartung als Datenblock**: Rustdesk-ID und -Passwort zum Ablesen, wenn der Knopf nicht greift (anderer Rechner, kein Client).
- **Dienste-Katalog in der Administration**: Unter Auswahlmenüs lassen sich Dienste vorgeben und einfärben — freie Hex-Farbe mit Farbwähler, Hex-Feld und Vorschau. Die Schriftfarbe wird aus der Helligkeit berechnet und ist in hellem wie dunklem Erscheinungsbild lesbar. Die Dienste am Gerät bleiben Freitext; der Katalog färbt über den Namen, alles ohne Eintrag bleibt neutral. Ein gelöschter Katalogeintrag nimmt keine Dokumentation mit.

### Changed

- **Kantiger statt rund**: Die Radien sind zentral in der Tailwind-Konfiguration heruntergesetzt (`rounded-xl` 12 → 4 px), die Klassennamen bleiben. Abzeichen und Dienste-Kacheln sind keine Pillen mehr; rund bleiben der Avatar und die dünnen Fortschrittsbalken.
- **Karteninhalt läuft in Spalten** statt in einer Flex-Reihe. Vorher zog die Reihe alle Blöcke auf die Höhe des längsten — unter den kurzen klaffte Leere. Gemessen bei 1440 px: 475 → 323 px Kartenhöhe.
- Leere Felder fallen in den Detailkarten weg, ein Block ohne verbleibende Zeile ganz.
- Die Listen laden auch die weiteren IP-Adressen vor — sonst käme je Gerät eine eigene Abfrage dazu.

### Fixed

- Der Abstand unter dem letzten Block einer Spalte fehlte: Am Spaltenende zählt `margin-bottom` nicht mit, die Dienste-Kacheln klebten mit 0 px am Kartenrand.
- Der Bearbeiten-Knopf rutschte in eine zweite Zeile, sobald Name und Kernwerte breit wurden.

## 26.08.09

### Added

- **Zugangsdaten stehen direkt in der Geräteliste**: Benutzername und Passwort (maskiert, mit Auge und Kopierknopf) je verknüpftem Login – kein Umweg mehr über das Bearbeiten-Formular. In allen 19 Gerätelisten; bei den Maschinen als eigene Tabellenspalte, weil die Liste kein Kartenlayout hat. Sichtbar nur mit `logingeneral_viewAny`.
- Beschriftung ist die Notiz, falls gepflegt („Serielle Konsole"), sonst der Name des Logins – nebeneinander wäre es auf der schmalen Karte eine Dopplung.

### Fixed

- **„Abbrechen" führt zurück in die Liste.** Der Knopf zeigte über `redirect()->back()` auf die Seite, auf der man gerade stand – er lud sie also nur neu. Aus einem Formular kam man nur über die Seitenleiste heraus. Das Ziel kommt jetzt aus dem Routennamen (`vm.edit` → `vm.index`); Admin-Listen bekommen keinen Kunden angehängt.

### Changed

- Die Zugangsdaten stehen als zweiter Block in der Gerätekarte statt als letzter – bei Servern lagen sie hinter Hardware, Netzwerk, BMC, Diensten und Betriebssystem und damit unter dem Falz.
- Die Listen laden die Zugangsdaten vor (`Controller::getFilteredQuery`): ohne das käme je Gerät eine eigene Abfrage dazu, bei 25 Einträgen also 50. Ein Test misst das mit.
- Passwortfeld mit Auge und Kopierknopf als eigene Komponente `x-password`, statt den Block ein drittes Mal zu kopieren.
- Demo-Daten: Server bekommen feste Namen und alle eine Verknüpfung – vorher hießen zwei Paare gleich, und die namentlich angelegten Server oben in der Liste hatten keine Zugangsdaten.

## 26.08.08

### Added

- **Zugangsdaten an Geräte hängen**: Ein Eintrag aus „Logins Allgemein" lässt sich mit beliebig vielen Systemen verknüpfen – Server, VM, Switch, NAS, Router, Drucker, Kamera und die übrigen 19 Gerätetypen. Gedacht für das eine Passwort, das an mehreren Systemen gilt: einmal dokumentiert, mehrfach verknüpft, beim Wechseln eine Stelle statt fünf.
- Je Verknüpfung eine Notiz für den Ausnahmefall, dass dasselbe Login an zwei Geräten Verschiedenes bedeutet („Serielle Konsole" statt SSH). Bleibt normalerweise leer – die Spalte erscheint nur, wenn sie irgendwo gefüllt ist, sonst wiederholte sie den Namen.
- Im Gerät: vorhandenes Login auswählen oder direkt eins anlegen. Passwort maskiert, mit Kopierknopf.
- Umgekehrte Richtung: Login-Liste und Login-Formular zeigen, an welchen Systemen der Eintrag hängt – vor dem Passwortwechsel sichtbar. Auch im PDF.
- „Lösen" trennt nur die Verknüpfung; der Login-Eintrag bleibt. Ein Gerät im Papierkorb verschwindet aus der Liste und kommt beim Wiederherstellen zurück.

### Changed

- Demo-Daten: VMs, NAS, Recorder und die allgemeinen Logins bekommen feste Namen (die Factories ziehen sie zufällig aus kurzen Listen, derselbe Name tauchte mehrfach auf).

### Removed

- **„Logins NAS" und „Logins Recorder" entfallen**: Beide waren derselbe Mechanismus mit fest verdrahteter Geräte-ID – nur ohne Mehrfachverwendung und ohne PDF-Abschnitt. Der Bestand zieht per Migration nach „Logins Allgemein" um und hängt per Verknüpfung am selben Gerät wie vorher; benannt nach Gerät und Benutzer („NAS-Backup (admin)"). Passwörter werden als Geheimtext kopiert, nicht neu verschlüsselt. Einträge im Papierkorb kommen mit, ebenso das Verstecken-Kennzeichen. Die acht zugehörigen Berechtigungen räumt die Migration ab. Danach erscheinen Geräte-Logins zum ersten Mal im PDF-Export.
- Beim Löschen eines NAS oder Recorders verschwinden die Zugangsdaten nicht mehr mit: Sie können an weiteren Systemen hängen.

## 26.08.02

### Added

- **Geroutetes Netz beim Internet-Anschluss**: Optional ein Netz in CIDR-Schreibweise (z. B. `203.0.113.16/28`) samt Gateway – viele Anschlüsse bringen neben der WAN-Adresse einen eigenen Block mit. Beides freiwillig; die Prüfung lehnt eine Hostadresse statt der Netzadresse ab und nennt die richtige, und ein Gateway außerhalb des Netzes fällt auf. Liste und PDF zeigen zusätzlich den nutzbaren Bereich (bei IPv4).
- **Einbauort am Gerät**: Server, Switches, NAS, Router, USV, Recorder, Patchfelder und UMA zeigen in ihrer Liste, wo sie stecken – „Rack HH-01 · HE 4–5 · Vorderseite". Bisher stand das nur im Schrank selbst.
- **Serverschränke in der globalen Suche**: über Name und Ort, mit denselben Berechtigungen wie die Rack-Liste.
- **Umbauten im Aktivitätsprotokoll**: Einbauen, Verschieben, Höhe ändern und Entfernen stehen jetzt im Audit-Log. `RackItem` war bisher das einzige Model ohne `TracksChanges`.
- **Rückseite der Serverschränke**: Der Rack-Editor schaltet zwischen Vorder- und Rückseite um; beide lassen sich bestücken. Ein Gerät in voller Tiefe belegt beide Seiten und erscheint auf der Gegenseite als durchgehender Platzhalter, ein halbtiefes lässt dahinter Platz. Die Tiefe kommt beim Einbauen vom Gerät bzw. Katalogeintrag; Steckdosenleiste und Rangierfeld sind ab Werk halbtief. Bestand liegt vorne und gilt als durchgehend. Liste und PDF zeigen die Rückansicht, sobald dort etwas steht.
- **Englische Oberfläche, Sprache einstellbar**: Auswahl im Profil (Deutsch, English, oder der Browsersprache folgen) und eine Sprachauswahl in der Kopfzeile, der auch auf der Anmeldeseite und bei gesperrten Demo-Zugängen greift. Rund 460 Zeichenketten sind übersetzt – Formulare, Listen, Navigation, Assistent, Meldungen und die Beschriftungen aus der Konfiguration. Deutsch bleibt die Ausgangssprache: Fehlt eine Übersetzung, erscheint der deutsche Text. Auch die Beschriftungen in den Detailkarten und im PDF werden übersetzt.
- **Bauform und Einbautiefe beim Server**: 19-Zoll oder Standserver, und ob das Gerät die volle Schranktiefe belegt. Bei einem Standserver entfällt die Tiefe – das Feld erscheint nur beim Rackeinbau. Dazu die Höheneinheiten: Ein 2-HE-Server belegt beim Einbau direkt zwei HE. Nur 19-Zoll-Server erscheinen im Rack-Editor und lassen sich einbauen – auch bei direktem Aufruf. Bestandsserver gelten als 19-Zoll in voller Tiefe. Die Tiefe ist die Vorarbeit für die geplante Rückansicht der Schränke.
- **Docker-Setup**: `docker compose up` startet DokuVault samt MariaDB auf http://localhost:8000, inklusive Demo-Daten. Geseedet wird nur bei leerer Datenbank. Zum Ausprobieren und für kleine Installationen gedacht – ein Container, kein nginx.
- **Patchfelder mit Dosendokumentation**: Je Port Dosennummer, Raum und Ziel-Switch samt Portnummer. Dosennummer und Raum sind getrennte Felder. Enthalten in globaler Suche, Rack-Einbau und PDF-Export. Portanzahl lässt sich erhöhen; verkleinern wird abgelehnt, solange oberhalb dokumentierte Ports liegen. Bestehende Installationen erhalten die vier Berechtigungen per Migration.
- **Vordefinierte Demo-Zugänge sind gesperrt**: `admin`, `techniker`, `kunde-rw` und `kunde-r` lassen sich bei `DEMO_MODE=true` weder ändern noch löschen – auch der Benutzername nicht, denn daran erkennt der Schutz sie. Selbst angelegte Benutzer bleiben frei bearbeitbar.
- **Nutzung der Demo auswerten**: `php artisan demo:stats` zeigt Besuche und Seitenaufrufe gesamt, je Tag, je Tageszeit, je Rolle und je Herkunftsnetz. Kein User-Agent, keine aufgerufenen Seiten. Aufzeichnung als Datei unter `storage/app/demo-usage/`, damit sie den stündlichen Reset übersteht.

### Changed

- **Screenshots neu aufgenommen**: je Sprache 13 Bilder, dazu die Schrank-Übersicht mit Vorder- und Rückseite. Die Reihenfolge in der Tabelle bleibt wie gehabt, die Schrank-Übersicht kommt hinten dazu.
- **Serverschrank-Liste umgestellt**: Die Eckdaten stehen in einer Zeile, darunter ein Umschalter zwischen Vorder- und Rückseite wie im Editor – je Seite Belegung und Zeichnung nebeneinander. Vorher gab es das beschriftete Schema nur für die Vorderseite.
- **CODE_OF_CONDUCT auf Deutsch und Englisch**: Damit sind alle fünf Projektdokumente zweisprachig – Englisch als Startseite, Deutsch unter `*.de.md`.
- **SECURITY auf Deutsch und Englisch**: Englisch als `SECURITY.md`, Deutsch als `SECURITY.de.md`. Beide nennen jetzt GitHubs private Meldefunktion als ersten Weg und den Hinweis zu `TRUSTED_PROXIES`.
- **DEPLOYMENT auf Deutsch und Englisch**: Englisch als `DEPLOYMENT.md`, Deutsch als `DEPLOYMENT.de.md`. Damit sind README, CONTRIBUTING und DEPLOYMENT zweisprachig.
- **CONTRIBUTING auf Deutsch und Englisch**: Wie beim README ist Englisch die Startseite (`CONTRIBUTING.md`), Deutsch liegt unter `CONTRIBUTING.de.md`. Beide um einen Abschnitt zu Übersetzungen ergänzt.
- **README auf Deutsch und Englisch**: Englisch ist die Startseite (`README.md`), Deutsch liegt unter `README.de.md`; beide verlinken oben aufeinander. Grund: Die Repo-Beschreibung ist englisch, und der erste Besucher soll nicht an der Sprache scheitern. Screenshots neu aufgenommen, je Sprache ein Satz.
- **Anleitung zum Aktualisieren** in DEPLOYMENT.md – mit Backup vorab und Wartungsfenster nur um die Migrationen.
- **Deploy schaltet die Demo nur noch für Sekunden ab**: Wartungsmodus erst ab den Migrationen statt über den ganzen Vorgang. Gemessen: 10 statt 17 Sekunden, bei geänderten Abhängigkeiten deutlich mehr. `deploy.sh` und der `demo:reset`-Cronjob teilen sich eine Dateisperre.
- **Tests laufen gegen mehrere PHP-Versionen und gegen MariaDB**: PHP 8.2 und 8.3 je mit SQLite und MariaDB 11; PHP 8.4 läuft mit, blockiert aber nicht.
- **Vertrauenswürdiger Proxy in der Konfiguration** statt fest im Code: `TRUSTED_PROXIES` in der `.env`, mehrere Einträge und CIDR erlaubt. Ohne Eintrag sieht die App die Adresse des Proxys statt die des Besuchers – betrifft auch das Audit-Log.
- **Herkunft in der Demo-Statistik**: standardmäßig auf das Netz gekürzt (/24 bzw. /48), umschaltbar über `DEMO_IP_LOGGING` auf `aus` oder `voll`. `voll` speichert ein personenbezogenes Datum.
- **Ein Gerät bringt seine Höhe mit ins Rack**: Ein 48er-Patchfeld belegt direkt zwei HE, statt dass man sie nachträgt.
- **Die Rack-Zeichnung nutzt die echte Portanzahl** statt fester 24.

### Fixed

- **500er beim Ändern der E-Mail im Profil**: Der Controller setzte `email_verified_at` – eine Spalte, die es in `users` nicht gibt. Rest aus Breeze; das Projekt kennt kein E-Mail-Bestätigungsverfahren.
- **Profil vordefinierter Demo-Zugänge war offen**: Der Schutz saß nur im Löschen, nicht im Ändern – Name und E-Mail des geteilten Zugangs ließen sich überschreiben.
- **Kein Umschalter für dunkel/hell auf der Anmeldeseite**: Seiten ohne Navigationsleiste hatten keinen. Das Gast-Layout hat ihn jetzt oben rechts; der Knopf ist eine Komponente statt dreimal kopiert.
- **Seitenfehler auf Seiten ohne Navigationsleiste**: Der Theme-Umschalter griff ungeprüft auf Knopf und Icons zu und brach die Ausführung von `app.js` ab. Steigt jetzt früh aus. Dazu das fehlende Semikolon hinter `Livewire.start()`.

### Internal

- **Abhängigkeiten nachgezogen**: Pint 1.30.3, Debugbar 4.4, Livewire 4.3, Tinker 3.0, `laravel-vite-plugin` 0.8.1, Tailwind 3.4.19, Vite 3.2.11, dazu die JS-Patchgruppe; `actions/checkout` und `actions/setup-node` auf v7.
- **`spatie/laravel-pdf` entfernt** – wurde nirgends benutzt, der PDF-Export läuft über DomPDF.
- **Dependabot**: kleine Aktualisierungen gebündelt je Ecosystem, Major-Sprünge einzeln. `vite`, `laravel-vite-plugin`, `tailwindcss` und `flowbite` sind für Majors ausgenommen – sie hängen voneinander ab und gehören in eine gemeinsame Umstellung.
- **Code-Stil wird geprüft**: Pint einmal über das ganze Repository (293 Dateien, rein mechanisch), CI hält den Stand mit `pint --test`.
- **Vorlagen für Issues und Pull Requests**, `.mailmap`, Tag-Schema `vJJ.MM.TT` in CONTRIBUTING.md.

## 26.08.01

### Added

- **Serverschrank im PDF-Export als Zeichnung**: Die Belegung stand bisher als Aufzählung im Text („U1–U2: USV-01, U4–U5: SRV-DC01 …"). Jetzt steht dort dieselbe Frontansicht wie in der Oberfläche – mit HE-Skala, farbigen Blenden je Gerätetyp und offenen Einschüben. Dafür war `phenx/php-svg-lib` nötig: DomPDF bringt von Haus aus keine SVG-Unterstützung mit und ließ den Platz kommentarlos leer. **Nach dem Deployment `composer install` ausführen.**
- **Gezeichnete Frontansicht neben dem Rack-Schema**: Neben der beschrifteten Belegung steht jetzt eine zweite Ansicht, die den Schrank ohne Beschriftung so zeigt, wie er tatsächlich aussieht – Server mit Laufwerksschächten, Switches mit RJ45-Ports, Patchfelder, Rangierfelder, Blindplatten, Fachböden, Kabeldurchführungen, Steckdosenleisten und USV mit Display. Die Zeichnungen sind SVG und passen sich der Höhe an: ein 2-HE-Server bekommt zwei Reihen Schächte, ein 2-HE-Patchfeld zwei Portreihen. Zu sehen im Rack-Editor (ab 1024 px Breite) und in der Serverschrank-Liste. Welche Zeichnung ein Katalogelement bekommt, wählt der Admin je Eintrag aus – mit sofortiger Vorschau im Formular; bei dokumentierten Geräten ergibt sie sich aus dem Gerätetyp. Die Darstellung wird beim Einbau kopiert, ändert also nachträglich keine bestehende Bestückung.
- **Rack-Katalog im Adminbereich pflegbar**: Die passiven Rack-Elemente (Patchfelder, Fachböden, Blindplatten, Kabeldurchführung, PDU) standen fest im Code und ließen sich nur per Deployment erweitern. Sie liegen jetzt in einer eigenen Tabelle und werden unter „Auswahlmenüs → Rack-Katalog" angelegt, bearbeitet und gelöscht – je Eintrag Bezeichnung, Höheneinheiten und Reihenfolge in der Palette. Die elf bisherigen Einträge legt die Migration selbst an, bestehende Installationen brauchen also nur `php artisan migrate`. Beim Einbau wird die Bezeichnung in die Rack-Dokumentation kopiert: ein später umbenannter oder gelöschter Katalogeintrag verändert keine bestehende Bestückung.

## 26.07.31

### Added

- **Serverschränke mit Drag-&-Drop-Bestückung**: Unter „Netzwerk → Serverschränke" lassen sich Racks anlegen (Standort, Ort, Höheneinheiten) und in einer Frontansicht bestücken. Dokumentierte Geräte (Server, Switch, NAS, Router, USV, Recorder, E-Mail-Archiv) werden aus einer Palette auf freie Höheneinheiten gezogen – Name kommt aus der Doku, jedes Gerät ist nur einmal verbaubar. Dazu ein Katalog passiver Elemente (Patchfelder, Fachböden, Blindplatten, Kabeldurchführung, PDU). Einbauten lassen sich verschieben, in der Höhe ändern (＋/－) und entfernen; Kollisionen und Überstände lehnt der Editor mit Meldung ab. Für Touch/Tastatur gibt es je Palette-Eintrag einen „Einbauen"-Knopf (unterster freier Platz). Die Liste zeigt jede Belegung read-only, der PDF-Export bekommt einen Abschnitt mit Belegungsliste (U1–U2: USV-01 …), Racks landen im Papierkorb (Einbauten überleben die Wiederherstellung) und der Standortfilter wirkt. Bestehende Installationen erhalten die vier neuen Berechtigungen per Migration (Admin/Techniker sofort, andere Rollen über die Rollen-Seite).

### Removed

- **Toten Rack-Ansatz von 2023 entfernt**: Models, leere Controller und API-Routen ohne Oberfläche (darunter ein ungeschützter `GET /api/test`, der Rack-Positionen löschte), ein Seeder mit 27 Katalogeinträgen, deren SVG-Dateien nie im Repo lagen, sowie die zugehörigen Tabellen. Die Tabellen waren über keine Oberfläche erreichbar und enthielten keine Nutzdaten.

### Changed

- **README erweitert**: eigener Abschnitt zum Erstaufnahme-Assistenten (Phasen, Reihenfolge, Fortsetzen), ein Abschnitt „Aufbau", der die vier steuernden Listen in `config/custom.php` erklärt, ausführlicherer Test-Abschnitt und aktualisierte Testzahl (134 → 172).
- **Screenshots neu aufgenommen**: alle sechs bestehenden Bilder zeigten noch den Stand vor Schriftart, Logo, IPAM-Überarbeitung und Dashboard-Umbau. Neu dazu: Erstaufnahme-Assistent und Anmeldeseite – die bisherige `login.png` zeigte tatsächlich die Admin-Übersicht und war nirgends eingebunden.
- **Demo-Daten realistischer**: VLANs hießen nach Personen („Frau Prof. Dr. Antonie Dorn B.Eng."), weil die Factory `fake()->name()` nutzte; jetzt stammen Bezeichnung, VLAN-ID und Netzadresse aus einem festen Pool gängiger Zwecke (VoIP, WLAN-Gast, Drucker …). Computer bekamen zufällig ein Windows-**Server**-Betriebssystem und ein Modell, das nicht zum Hersteller passte (ThinkCentre unter „HP"); beides ist jetzt stimmig.

## 26.07.30

### Added

- **Erstaufnahme-Assistent**: Unter „Sonstiges → Erstaufnahme-Assistent" (und über eine Karte auf dem Dashboard) führt ein Assistent in 16 Schritten durch die Dokumentation eines Kunden – Standort, Ansprechpartner, Internet-Anschluss, Router, VLANs, WLAN, Switches, Accesspoints, Server, VMs, NAS, Computer, Drucker, AD-Domäne, TK-Anlage und Backup. Jeder Eintrag wird **sofort** angelegt, bereits vorhandene Einträge werden je Schritt angezeigt, einzelne Bereiche lassen sich überspringen. Der Fortschritt liegt in der Datenbank und übersteht Logout und Gerätewechsel – ein angefangener Durchlauf kann später fortgesetzt werden. Der einmal gewählte Standort gilt für alle Folgeschritte, und Schritte ohne passende Berechtigung werden übersprungen. Die Reihenfolge ist nicht beliebig: WLAN setzt ein bereits angelegtes VLAN voraus und steht deshalb danach.

### Changed

- **Schriftart auf Space Grotesk umgestellt** (Überschriften in Semibold, Fließtext in Regular), selbst gehostet ohne externe Abhängigkeit. Die Monospace-Darstellung von IP-Adressen, Seriennummern und Schlüsseln bleibt unverändert.
- **Logo als Wortmarke und Favicon**: Die Kopfzeile zeigt neben dem App-Namen jetzt ein Logo, dasselbe Motiv liegt als `logo.svg` und ist als Favicon eingebunden (die App hatte bisher gar keins). Die Login-Seite nutzte ein abweichendes Motiv und ist angeglichen.
- **IPAM überarbeitet**: Jede VLAN-Karte zeigt eine Auslastungsleiste (belegt / DHCP / frei), Gateway-Adressen sind wie DHCP-Bereiche als Kennzeichen markiert statt nur im Fließtext, die Kopfzeile nennt VLAN-Anzahl und belegte Adressen, und die zehnfach wiederholten Tabellenköpfe treten optisch zurück.
- **Dashboard umgestellt**: Ablaufende Lizenzen und Zertifikate stehen jetzt in einer eigenen Zeile über Standorten und Ansprechpartnern und sind exakt zwei Inventar-Kacheln breit.
- **Seitentitel auf allen Listen-Seiten**: Jede Liste zeigt oben ihren Namen, vertikal auf einer Höhe mit dem „Neu"-Button. Der Titel ist jetzt auch für Nutzer ohne Anlage-Recht sichtbar – vorher war die ganze Zeile inklusive Überschrift hinter der Berechtigungsprüfung versteckt. Die Titel stehen in der Mehrzahl („Zertifikate" statt „Zertifikat"), passend zur Seitenleiste.
- **Standortfilter wirkt jetzt auch im IPAM und in der Auto-Dokumentation** – die letzten beiden Listen mit Standortbezug, die ihn ignoriert haben. Beim IPAM werden bewusst nur die angezeigten VLANs gefiltert, **nicht** die darin belegten Adressen: Liegt ein Gerät eines anderen Standorts in diesem Netz, muss es sichtbar bleiben, sonst erschiene eine tatsächlich vergebene Adresse als frei.
- Doppelte Relationen auf `Customer` aufgeräumt: `contactpeople()` war ein unbenutztes Duplikat von `contactpersons()`, bei DECT waren zwei Namen für dieselbe Beziehung in Gebrauch.

### Fixed

- **Dateien und Windows-Lizenzen brachen mit HTTP 500 ab, sobald in der Seitenleiste ein Standort gewählt war**: Der Standortfilter hängte ein `where site_id = ?` an, obwohl diese beiden Tabellen gar keine solche Spalte haben. Beide Listen filtern jetzt nur nach Kunde; zusätzlich prüft der Filter selbst, ob die Tabelle überhaupt einen Standortbezug hat, damit derselbe Fehler nicht wiederkehren kann. (Die Testsuite konnte das nicht finden, weil SQLite als Testdatenbank den unbekannten Spaltennamen als Text auswertet und still eine leere Liste liefert, während MySQL hart abbricht – der Regressionstest prüft deshalb die erzeugte Abfrage statt nur den HTTP-Status.)
- **Klicks in Livewire-Komponenten blieben zeitweise wirkungslos**: Die App startete Alpine.js zweimal – einmal selbst und einmal über Livewire. Die zweite Registrierung brach die Initialisierung ab, bevor `wire:click`/`wire:model` verbunden waren. Betraf alle Seiten mit Livewire (u. a. die IP-Adressen in den Geräte-Formularen und die globale Suche). Nebeneffekt: das JavaScript-Bundle ist rund 43 KB kleiner.
- **„Securepoint UMA" als Überschrift bei der E-Mail-Archivierung**: Seitenleiste, Formulare und PDF-Export nannten den Bereich längst „E-Mail-Archivierung", nur die Überschrift nicht.
- Papierkorb und Auto-Dokumentation hatten oben zu wenig Abstand: Beide nutzten einen Außenabstand, der aus dem Inhaltsbereich herausfiel, wodurch der Inhalt bündig an der Kopfzeile klebte.

## 26.07.25

### Added

- **Auto-Dokumentation für Windows Active Directory**: Der Agent kann jetzt neben Proxmox auch AD-Benutzer und -Gruppen automatisch dokumentieren. Unter „Sonstiges → Auto-Dokumentation" liefert der erzeugte Token jetzt zwei Scripts zum Auswählen (Proxmox / Windows AD). Das PowerShell-Script läuft auf einem Domaincontroller (bzw. Rechner mit RSAT-AD-Modul), liest alle Benutzer sowie **nur selbst angelegte Gruppen** aus (Standard-/Built-in-Gruppen und System-Konten wie Gast/krbtgt werden anhand von SID-RID bzw. `isCriticalSystemObject` bereits am DC herausgefiltert – der eingebaute Administrator bleibt erhalten) und meldet sie per Token an `POST /api/agent/windows-ad`. Passwörter werden nie ausgelesen oder übertragen; wiederholte Läufe aktualisieren bestehende Einträge statt sie zu duplizieren.
- AD-Benutzer haben jetzt die Felder **E-Mail** und **Status** (Aktiv/Deaktiviert) – erfassbar manuell im Formular, automatisch durch den AD-Agent, sichtbar in Liste und PDF-Export.

### Changed

- **Demo-Kunden reduziert und angereichert**: Statt 10 spärlich befüllter Zufallskunden erzeugt der Seeder jetzt **5 zusätzliche Demo-Kunden** (neben „Mustermann") – jeweils mit Standorten, Ansprechpartnern, Netzwerk/VLAN, Router, Switches, Access Points, WLAN, Servern, VMs, Computern, Druckern, AD-Benutzern/-Gruppen, Software-Lizenzen und UTM-Firewalls, statt nur Server/VM/UTM.

### Fixed

- Beim Bearbeiten eines AD-Benutzers ohne Passwort (z. B. per Agent importiert) ließ sich das Formular wegen der Pflichtfeld-Validierung für „Passwort" nicht speichern. Das Feld ist jetzt optional.
- **„Kopieren"-Button bei den Auto-Dokumentations-Scripts ohne Funktion**: Die Buttons riefen direkt `navigator.clipboard.writeText()` auf, das nur in einem sicheren Kontext (HTTPS bzw. `localhost`) verfügbar ist – auf einer lokalen `.test`-Domain über HTTP schlug der Aufruf lautlos fehl. Umgestellt auf den bereits im Projekt vorhandenen `copyText()`-Helfer (mit Fallback für unsichere Kontexte), der auch bei den Passwort-/IP-Kopier-Buttons zum Einsatz kommt.
- **Techniker landete nach dem Login ohne Navigation**: Da Techniker (und andere Nutzer ohne festen Kunden) keinen `customer_slug` besitzen, führte der Login-Redirect ins Leere und bounct nur zufällig auf die Kundensuche zurück – dort fehlte zudem jeglicher Link zur globalen Suche. Der Login leitet jetzt anhand von `hasCustomer()` direkt und zuverlässig weiter (Kunde → eigenes Dashboard, alle anderen → Kundensuche), und die schlanke Navigation auf der Kundensuche zeigt jetzt wie gewohnt Kundensuche, Globale Suche, UTM- und Rustdesk-Suche.

## 26.07.23

### Fixed

- **Produktiv-Installation ohne Dev-Pakete möglich**: Die Startdaten-Seeder (Admin, Rollen/Rechte, Betriebssysteme, Mail-Anbieter) nutzten `::factory()` und damit `fakerphp/faker` – eine Dev-Abhängigkeit. Bei `composer install --no-dev` schlug das Seeding mit „Call to undefined function fake()" fehl. Diese Seeder legen ihre festen Referenzdaten jetzt direkt per `create()`/`forceCreate()` an (kein Faker nötig). README um getrennte Demo-/Produktiv-Installationsanleitung ergänzt.

### Added

- **Admin-Dashboard mit echten Kennzahlen**: statt nur vier Zähl-Kacheln jetzt eine globale **Inventar-Statistik** (dokumentierte Objekte je Typ über alle Kunden), eine **globale Ablauf-Übersicht** (Lizenzen, Zertifikate & Domains, die demnächst ablaufen – kundenübergreifend, mit Link), ein **Feed der letzten Aktivitäten**, **Top-Kunden nach Geräteanzahl** und ein **14-Tage-Aktivitätsdiagramm**.

### Changed

- **Rollen-Berechtigungen als Matrix**: Im Rollen-Formular (Anlegen/Bearbeiten) sind die ~160 Rechte jetzt als sortierte Tabelle dargestellt – eine Zeile je Bereich, Spalten *Sehen · Erstellen · Bearbeiten · Löschen* – statt als lange, unsortierte Checkbox-Liste. Mit „Alle auswählen" und Klick auf den Bereichsnamen zum Umschalten der ganzen Zeile. Sonderrechte stehen gesammelt darunter.
- Admin-Kopfzeile zeigt jetzt den App-Namen (statt „Admin - Dokumentation").
- **Startdaten erweitert**: Betriebssystem-Liste ergänzt (Ubuntu Server LTS, Windows Server 2025, VMware ESXi, Windows 10 Enterprise/LTSC, Rocky/AlmaLinux, Synology DSM, TrueNAS, macOS …) und Duplikat „Windows 10 Pro" korrigiert. Mail-Anbieter um Microsoft 365, Google Workspace, Telekom/T-Online, GMX, Web.de, mailbox.org, Posteo und Vodafone ergänzt.

## 26.07.21

### Added

- **Auto-Dokumentation (Agent) – Proxmox**: Geräte können sich per Script selbst dokumentieren. Unter „Sonstiges → Auto-Dokumentation" (Admin/Techniker) wird ein an einen Standort gebundener **Agent-Token** erzeugt und ein fertiges **Proxmox-Bash-Script** zum Download angeboten. Auf dem Proxmox-Host ausgeführt, meldet es Host-Hardware, Version, Storage sowie alle VMs/LXC-Container an die API (`POST /api/agent/proxmox`). Der Host wird als Server, die Gäste als VMs (mit Host-Verknüpfung) angelegt bzw. aktualisiert – wiederholte Läufe erzeugen keine Duplikate. Der Token darf ausschließlich dokumentieren und nur für seinen Kunden/Standort.

### Fixed

- **Auto-Doku: 500 bei größeren Proxmox-Hosts behoben** – das `services`-Feld war auf 255 Zeichen begrenzt (VARCHAR); längere Angaben (Version, CPU, RAM, mehrere Storages) führten auf MySQL zu „Data too long". Feld auf TEXT erweitert (Server + VMs).

### Removed

- **„Funk" (Funkzentrale) entfernt**: Der komplette Bereich inkl. Menü, Formularen, PDF-Abschnitt, Route, Berechtigungen und Datenbanktabelle wurde entfernt.

### Changed

- **Projekt umbenannt in „DokuVault"**: Anzeigename (APP_NAME), README, Screenshots, composer-/npm-Paketname und interne Verweise. Funktionalität unverändert.

### Internal

- **Upgrade auf Laravel 12** (von Laravel 10) inkl. Sanctum 4, Livewire 3.8, Pest 3/PHPUnit 11, dompdf 3, spatie-Pakete (backup 9, pdf 1.9). Klassische App-Struktur beibehalten; PSR-4-Namespace der API-Controller korrigiert. Alle 134 Tests grün.

### Changed

- **E-Mail-Archivierung statt „Securepoint UMA"**: Der Bereich unter E-Mail heißt jetzt „E-Mail-Archivierung" und hat ein Feld **Hersteller / Produkt** (z. B. Reddoxx, Securepoint UMA). So lassen sich verschiedene Archiv-/Mail-Security-Produkte an einem Ort dokumentieren, ohne eigenes Menü. Bestehende Einträge bleiben erhalten.
- **Accesspoint: Raum-Zuordnung entfernt** – das ungenutzte Feld „Room ID" wurde entfernt (Standort bleibt).
- **Telefonanlage: IP 2 und IP 3 entfernt** – zusätzliche IPs werden jetzt über „Weitere IP-Adressen" dokumentiert (wie bei anderen Geräten). Formular, Anzeige, globale Suche, IPAM und PDF-Export entsprechend bereinigt.

## 26.07.20

### Added

- **Passwort kopieren**: Neben dem Auge zum Anzeigen gibt es jetzt einen Kopier-Button, der das Passwort in die Zwischenablage legt (kurzes grünes Häkchen als Bestätigung) — in Listen und Detail-Karten. Mit Fallback für unsichere Kontexte.
- **Kopieren von IP, MAC & Seriennummer**: Auch diese Felder haben in den Detail-Karten jetzt einen Kopier-Button (z. B. IP direkt für RDP/SSH übernehmen).
- **Leerzustände**: Leere Listen zeigen jetzt einen freundlichen Hinweis „Noch keine Einträge vorhanden" statt einer leeren Seite.
- **SSL/TLS-Zertifikate** (Dienste → Zertifikate): Verwaltung von Zertifikaten mit Bezeichnung, Domain/CN, Aussteller, Typ, Ausstell- und Ablaufdatum. Bald ablaufende oder abgelaufene Zertifikate erscheinen als Warnung auf dem Kunden-Dashboard (analog zu ablaufenden Lizenzen), sind über die globale Suche auffindbar und im PDF-Export enthalten.

### Changed

- **Mobile Darstellung verbessert**: Listen-Tabellen (AD-User, Lizenzen, Logins, WLAN, Dateien … und IPAM) sind auf schmalen Bildschirmen jetzt horizontal scrollbar statt abgeschnitten. Formular-Doppelfelder stapeln auf dem Smartphone untereinander statt gequetscht nebeneinander. Detail-Karten nutzen auf kleinen Displays die volle Breite.

### Changed

- **Lösch-Bestätigung**: Vor jedem Löschen (Löschen-Karte und Löschen-Button in Listen) erscheint jetzt eine Sicherheitsabfrage.

### Fixed

- **Abstürze bei Objekten im Papierkorb behoben**: Wurde ein referenziertes Objekt in den Papierkorb verschoben, stürzten abhängige Seiten ab, weil die Beziehung dann leer ist. Betroffen und jetzt null-sicher (mit „—"-Anzeige): Betriebssystem → Server/VM/Computer/Windows-Lizenz (Liste & Bearbeiten); Netzwerk → WLAN; NAS → NAS-Logins; Recorder → Recorder-Logins; Standort → Funkzentrale; Mail-Anbieter → Postfächer; außerdem Standort/Kunde in der UTM-Suche und Rolle in der Admin-Benutzerliste.
- **Auth-Seiten repariert**: Passwort-Zurücksetzen, Registrierung, E-Mail-Bestätigung und Passwort-Bestätigen stürzten beim Aufruf ab (verwiesen auf beim Logo-Umbau entfernte Breeze-Komponenten). Die fehlenden Komponenten wurden wiederhergestellt; alle Auth-Seiten laden wieder.
- Passwort-Feld in Listen/Detail-Karten hob sich beim Überfahren mit der Maus als andersfarbiger Kasten ab (fester weißer Hintergrund statt der Zeilenfarbe) — Hintergrund jetzt transparent, das Feld fügt sich in Normal- und Hover-Zustand nahtlos ein.

## 26.07.19

### Added

- **IPAM (IP-Adressverwaltung) je VLAN** (Netzwerk → IPAM): listet alle Adressen eines Subnetzes auf — belegte Adressen mit Gerätename, freie Bereiche zusammengefasst (z. B. „192.168.1.2 – 192.168.1.9 frei"), Gateway und DHCP-Bereich markiert
- **Mehrere IP-Adressen je Gerät**: Geräte (Router, Firewalls, Switches, Server … alle Typen) können zusätzliche IP-Adressen bekommen — optional je einem VLAN zugeordnet. So erscheint z. B. ein Router im IPAM in jedem VLAN, in dem er Gateway ist. Bearbeitbar direkt auf der Geräte-Bearbeiten-Seite unter „Weitere IP-Adressen". Bei Auswahl eines VLANs wird das IP-Feld automatisch mit dem Netz-Präfix vorbefüllt (nur das letzte Oktett muss noch eingegeben werden).
- **Aktivitätsprotokoll**: Alle Änderungen (Anlegen/Ändern/Löschen/Wiederherstellen) werden mit Benutzer und Zeitpunkt protokolliert — einsehbar im Admin-Bereich unter „Protokoll → Aktivitäten". Passwörter werden niemals protokolliert.
- **Papierkorb**: Gelöschte Objekte können pro Kunde eingesehen und wiederhergestellt werden (Sonstiges → Papierkorb, für Admin/Techniker)
- **Globale Suche**: Suche über alle Gerätetypen nach Name, IP, Seriennummer oder MAC (Icon in der Top-Navigation)
- **Admin-Dashboard** mit Statistik-Kacheln (Benutzer, Kunden, Rollen, Aktivitäten)
- CI (GitHub Actions): Tests laufen automatisch bei jedem Push
- Community-Dateien: CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md, Pint-Konfiguration

### Changed

- Sessions werden jetzt verschlüsselt gespeichert und Cookies in Produktion nur über HTTPS gesendet — **alle Nutzer müssen sich nach dem Update einmal neu anmelden**
- In Produktion werden URLs automatisch auf HTTPS erzwungen

### Fixed

- Sicherheit: Stored-XSS über Dateinamen in der Software-Lizenz-Liste behoben
- Sicherheit: Unescaptes Rendern von Passwörtern in Bearbeiten-Formularen entfernt (Umstellung auf gebundene Attribute); behebt zugleich mögliches Doppel-Escaping von Sonderzeichen

### Internal

- Tote Blade-Komponenten entfernt (deleteFrage/, link-old, table/row)
- Testabdeckung ausgebaut: 112 Tests (Sicherheit/XSS-Roundtrip, Audit-Log, Papierkorb inkl. IDOR, globale Suche, Admin-Dashboard)

## 26.07.18

### Added

- Neue Dokumentations-Bereiche: **Backup**, **Internet/WAN-Anschluss**, **Registrierte Domains** (mit Ablaufdatum) und **USV**
- VMs können jetzt ihrem **Host-Server** zugeordnet werden
- Dashboard: Inventar-Übersicht (klickbare Zähl-Kacheln je Gerätetyp) und Warnliste für ablaufende Software-Lizenzen
- PDF-Export komplett überarbeitet: neues Design und Farben (passend zur App) und jetzt **alle** Objekttypen enthalten (statt bisher nur ~10)

### Changed

- Überarbeitetes UI: neue Farbpalette, einheitliche Karten, Buttons und Tabellen (hell & dunkel)
- Standort-Filter filtert direkt bei Auswahl (ohne separaten Button)
- Listen werden paginiert und laden schneller (Eager Loading, feste Sortierung)
- Login- und Kundensuche-Seite modernisiert inkl. Passwort-Anzeigen-Funktion
- Datenbank-Index auf `computers.operating_system_id` für schnellere Joins

### Fixed

- PDF hat jetzt Druckränder (funktioniert auch bei Druckern ohne Randlosdruck)
- Sicherheit: Standort/Netzwerk eines fremden Kunden kann nicht mehr zugewiesen werden (IDOR)
- Standortfilter: ein gespeicherter Standort eines anderen Kunden führte zu leeren Listen — wird jetzt ignoriert
- Dark-Mode auf der Login-Seite

### Internal

- Testabdeckung ausgebaut: CRUD-Lebenszyklus (Computer), Credential-Verschlüsselung (NAS), Standort-Scoping/IDOR
- Demo-Daten (Mustermann) vollständig & realistisch: alle Objekttypen befüllt, zusammengehörige Hersteller/Modelle, deutsche Namen/Adressen (faker de_DE), VMs mit Host, ablaufende Lizenzen

## 24.07.12

### Changed

- DHCP Start DHCP End muss jetzt eine IP und keine Zahl mehr sein

### Fixed

- NAS Port konnte nicht richtig eingegeben werden



## 24.06.17

### Fixed

- Bug Fixes



## 24.01.28

### Changed

- Livewire Version 2 -> 3



## 24.01.20

### Added

- Funk mit Funkzentrale



## 24.01.12

### Changed

- Migration from Unit Test to Pest
- Man konnte einen Benutzer nur bearbeiten indem man ein neues Passwort vergibt



## 24.01.11

### Fixed

- Wenn NAS gelöscht wurde war die Loginseite nicht mehr aufrufbar
- Drucker konnten nicht bearbeitet werden
- Dateien Konnten nicht runtergeladen werden


## 24.01.06

### Added

- Lizenzen haben Ein Start und Enddatum

### Fixed

- Lizenzen lassen sich wieder runterladen



## 23.11.18

### Changed

- Routen verkürzt



## 23.11.04

### Added

- Switche
- Accesspoints

### Changed

- Bei einigen Objekten Type gegen Modell getauscht. 



## 23.10.31

### Added

- Mail Anbieter im Admin bereich

### Changed

- Etage zum Raum hinzugefügt



## 23.10.30

### Added

- Backuptool

### Changed

- Es können jetzt mehr Objekte versteckt werden



## 23.10.28

### Changed

- PDF Desing



## 23.10.28

### Added

- API-Schnitstelle



## 23.10.26

### Added

- Sonstige Clients



## 23.10.25

### Added

- Maschinen
- Zusätzliche Logins für Recorder



## 23.10.22

### Added

- Datei Upload für Windows Lizenzen
- Datei Upload für CAL Lizenzen
- Datei Upload für Software Lizenzen

### Changed

- Desing anpassung



## 23.10.21

### Added

- IoT Geräte

### Changed

- Seeder erweitert
- Wifi mit Netzwerk verbunden

### Fixed

- Datein Datei Upload



## 23.10.18

### Added

- Permission Tests

### Changed

- Rustdesk Logo
- UTM Logo
- Pakte Updates



## 23.10.14

### Added

- Title der Seite Dynamisch gemacht



## 23.10.10

### Added

- Recht zum erstellen von der PDF Dokumentation
- Zugriffs Lizenzen 

### Fixed

- Im Seitenmenü wurde der Hauptmenü Punkt nur angezeigt wenn man auf alle unterpunkte zugriff hatte



## 23.10.08

### Added

- AD-User können jetzt versteckt werden und nur von Benutzern mit der Permission see_hidden gesehen werden



## 23.10.07

### Added

- Neues Rolen- und Zugriffs- System!!!



## 23.10.03

### Added

- Zentrale Suche für Remoteverbindungen von Servern und VMs
- Changelog öffentlich Sichtbar und automatisiert

### Fixed

- 1+N Fehler bei der Zentralen UTM Suche

### Changed

- Remote Verbindung Logo geändert



## 23.10.02

### Added

- Login Tests
- Permission Tests
- Redirection Tests
- Mange Users from Admin
- Mange Operating Systems from Admin



## 23.10.01

### Added

- Zentrale suche nach UTMs
- UTM Externer Link
- Middelware isTechniker

### Changed

- Admin Bereich
- Top Navigation



## 23.09.27

### Changed

- Admin Bereich



## 23.09.26

### Changed

- Desing Profile Page



## 23.09.19

### Added

- USC-PIN zur Securepoin UTM hinzugefügt
- DECT
- Lizenzen Windows
- Lizenzen Software

### Changed

- Desing

### Fixed

- Phone and PhoneSystem passwort encrypted



## 23.09.09

### Changed

- Desing
- Update dependincies



## 23.08.20

### Added

- Custom Font

### Changed

- Light Desing

### Fixed

- CIDR not shown in edit



## 23.08.20

### Added

- Filter isCustomer behinalttet isCustomerR und is CustomerRW

### Changed

- Admin desing Update

## Fixed

- Erstellen einer neuen VM war nicht möglich
- Kunden haben nichts mehr gesehen bei Geräten die einer Site zugeordnet waren
- Suchleiste für Kunden ausgeblendet
- Kunde konnte sein Profiel nicht bearbeiten



## 23.08.14

### Added

- Ansprechpartner

### Changed

- Add ContactPerson to Dashboard
- Change Hover Color Buttons 


## 23.08.13

### Changed

- Layout der PDF Doku
- Site has now City ZIP Street
- Daschboard shows Sites



## 23.08.12

### Added

- Standort Server
- Standort VM
- Standort NAS
- Standort Drucker
- Standort Telefonanlage
- Standort Telefone
- Menü Kamera
- Kamera + Standort
- Recorder + Standort

### Changed

- Desing Files



## 23.08.08

### Added

- Menü Kunde
- Standort des Kunden



## 23.08.06

### Added

- Router
- Login Allgemein

### Changed

- UTM Standortfähig gemacht
- WLAN Standortfähig gemacht



## 23.08.05

### Added

- Standort

### Changed

- Code angepasst, verkürzt
- Benötigte Felder angepasst
- Tabellen umbennant


## 23.07.30

### Added

- Menü Dienste
- FTP-Server
- DynDNS

### Changed

- Datenbank Tabelle umbenannt


## 23.07.29

### Added

- NAS
- Zusätzliche Logins für NAS

### Changed

- Logo für Login



## 23.07.28

### Added

- Profile page
