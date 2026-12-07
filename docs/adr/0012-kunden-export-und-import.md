# [ADR-0012] Kunden exportieren und importieren

* **Status:** Akzeptiert, teilweise abgelöst durch [ADR-0013](0013-kundenexport-mit-pdf-im-hintergrund.md) (Aufbau des ZIP, Export im Hintergrund)
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Ein Kunde soll sich aus einer DokuVault-Installation herauslösen und in eine andere (oder dieselbe) wieder einspielen lassen – für den Umzug zwischen Instanzen und als Sicherung eines einzelnen Kunden, etwa vor dem endgültigen Löschen (ADR-0011).

Zwei Hürden: Die Zugangsdaten liegen mit dem `APP_KEY` der Installation verschlüsselt, den die andere Seite nicht hat. Und jede Zeile verweist per Id auf andere – auf der Zielseite sind diese Ids längst vergeben.

## Betrachtete Optionen
* **Option 1:** ZIP mit AES-256 und einem Passwort, das der Admin beim Export setzt. Darin die Zeilen je Tabelle als JSON (Geheimes im Klartext), die Dateien des Kunden, gemeinsame Einträge (Betriebssysteme, Mail-Anbieter …) als Kopie. Der Import vergibt neue Ids und schreibt alle Verweise um.
* **Option 2:** Export ohne Kennwörter – sicher, aber für Umzug und Sicherung nutzlos.
* **Option 3:** Kennwörter verschlüsselt lassen und den `APP_KEY` mitgeben – der Schlüssel öffnet dann jeden Kunden der Quellinstallation, nicht nur diesen.

## Entscheidung
**Gewählte Option:** "Option 1".

* **Nur Admins**, Export im Aktivitätsprotokoll. Passwort mindestens 12 Zeichen. Alle Einträge im ZIP sind verschlüsselt; Dateien liegen unter Nummern, weil Eintragsnamen in einem ZIP lesbar bleiben.
* **Welche Tabellen mitreisen, steht an einer Stelle** (`TransferMap`, ADR-0007): jede Tabelle mit `customer_id`, außer denen in `SKIPPED` (mit Grund) – Kunden-Logins, Agents, Protokoll, Teams, PDF-Exporte, Statistik. Eine neue Tabelle reist ohne weiteres Zutun mit; ein Test schlägt an, wenn eine ihrer Id-Spalten irgendwohin zeigt, das der Import nicht kennt.
* **Verweise** kommen aus den Fremdschlüsseln der Datenbank, ergänzt um Spalten ohne Fremdschlüssel (`LOOSE`), polymorphe Paare (`MORPHS`) und Ids in JSON (`JSON_IDS`).
* **Import immer als neuer Kunde**, nie über einen bestehenden. Zeilen gehen am Model vorbei direkt in die Datenbank – keine Model-Events, kein Protokolleintrag je Zeile. Alles in einer Transaktion; schlägt sie fehl, verschwinden auch die geschriebenen Dateien.
* **Gemeinsame Einträge** werden über ihren Namen gefunden oder angelegt; Benutzer (etwa „erledigt von“) über den Benutzernamen, sonst bleibt das Feld leer.
* **Versionen:** Ein Export aus einer neueren Installation wird abgelehnt (letzte Migration unbekannt). Ein älterer geht: fehlende Spalten bekommen ihren Standardwert.
* Große Exporte über die Konsole: `php artisan customer:export` / `customer:import`.

## Konsequenzen

### Positiv
* Umzug und Sicherung eines Kunden ohne Datenbankzugriff, samt Kennwörtern und Dateien.
* Neue Tabellen müssen nicht von Hand nachgetragen werden.

### Negativ / Risiken (Trade-offs)
* Die Datei ist so sicher wie ihr Passwort – wer beides hat, hat alle Zugangsdaten des Kunden.
* Agents müssen auf der neuen Instanz neu eingerichtet werden; Kunden-Logins neu angelegt.
* Der Web-Upload endet an der Upload-Grenze des Servers (Produktion: 32 MB); darüber nur per Konsole.
