# [ADR-0013] Kundenexport mit PDF, im Hintergrund erstellt

* **Status:** Akzeptiert
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Der Export aus ADR-0012 war für eine DokuVault-Installation gedacht: JSON je Tabelle, Dateien unter Nummern. Er soll jetzt auch dem Kunden selbst übergeben werden können – „dann hat er alles, egal wie er das lesen will“. Dafür fehlen zwei Dinge: eine lesbare Fassung (das Kunden-PDF) und die Dateien unter ihren echten Namen und Ordnern.

Das PDF ist teuer: Bei einem großen Kunden braucht es Minuten und Hunderte MB Speicher. Deshalb entsteht es schon heute in der Warteschlange (`GenerateCustomerPdf`). Ein Export samt PDF passt nicht mehr in eine Web-Anfrage.

## Betrachtete Optionen
* **Option 1:** Export als Hintergrundauftrag in der Tabelle `pdf_exports` (neue Spalte `kind`). Das PDF ist ein Eintrag im ZIP. Die Dateien liegen in einem inneren `Dateien.zip` unter ihren Namen. Eine unverschlüsselte `LIESMICH.txt` erklärt, wie man das ZIP öffnet.
* **Option 2:** Export weiter direkt in der Anfrage, das PDF daneben einzeln herunterladen – zwei Dateien, zwei Passwörter bzw. eine davon ganz ohne Schutz.
* **Option 3:** Eigene Tabelle `customer_exports` für die Aufträge – doppelt, was `pdf_exports` schon kann (Aufbewahrung, Hängen-Erkennung, Aufräumen beim Löschen von Benutzer oder Kunde).

## Entscheidung
**Gewählte Option:** "Option 1", weil sie alles nutzt, was für das PDF schon da ist: Warteschlange, Aufbewahrungsfrist (`pdf:purge`), Anzeige „wartet seit über fünf Minuten“.

* **Ein Auftrag je Klick:** Unter Admin → Kunden legt der Klick eine Zeile in `pdf_exports` an (`kind = archiv`) und reicht `ExportCustomerArchive` in die Warteschlange. Solange ein Auftrag desselben Admins für denselben Kunden läuft, entsteht kein zweiter. Fertige Exporte stehen oben auf der Seite unter „Deine Exporte“. Herunterladen darf nur, wer den Export bestellt hat; das Herunterladen steht im Aktivitätsprotokoll.
* **Das Passwort reist mit dem Auftrag**, aber verschlüsselt (`ShouldBeEncrypted`): In der Tabelle `jobs` steht es nie im Klartext, und mit dem Auftrag ist es weg.
* **Getrennt von den PDFs:** Unter Kunde → PDF erscheint ein Export nicht, und der PDF-Download lehnt ihn ab (`PdfExport::documents()` / `archives()`). Ein Export enthält das PDF schon.
* **Aufbau des ZIP (Format 2):**
  * `manifest.json`, `tables/*.json`, `globals.json` – wie bisher, verschlüsselt.
  * `Dokumentation.pdf` – verschlüsselt; im Dialog abwählbar, auf der Konsole mit `--without-pdf`.
  * `Dateien.zip` – verschlüsselt eingepackt, innen unter `Dateien/<Ordner>/<Name>.<Endung>`. Lizenzdateien liegen unter `Lizenzen/…`, die übrigen unter `Weitere/<Tabelle>/…`. Gleiche Namen bekommen „ (2)“. Weil das innere ZIP als Ganzes verschlüsselt ist, verraten die Dateinamen von außen nichts.
  * `LIESMICH.txt` – unverschlüsselt: was drin ist, dass man 7-Zip oder Keka braucht, dass Kennwörter im Klartext enthalten sind. Kein Kundenname, keine Dateinamen.
* **Import:** Der Import liest Format 2 (über `Dateien.zip`) und weiter Format 1 (Dateien unter Nummern). PDF und LIESMICH werden beim Import übergangen.
* **Gelöschte Kunden:** Auch sie lassen sich bis zum endgültigen Löschen exportieren. Zeile und Status schreiben Controller und Job deshalb direkt in die Datenbank, am Model vorbei – dessen Schreibschutz kennt für einen gelöschten Kunden niemanden mit Schreibrecht.
* **Konsole:** `customer:export` legt das PDF bei und rendert es mit den Rechten des ersten Admins oder des mit `--user` genannten Benutzers.
* Löst die Punkte „Dateien liegen unter Nummern“ und „Export direkt in der Anfrage“ aus ADR-0012 ab; alles andere dort gilt weiter.

## Konsequenzen

### Positiv
* Eine Datei für den Kunden: lesbar als PDF, die Dateien in ihren Ordnern, die Rohdaten für einen späteren Import.
* Große Kunden laufen nicht mehr in die Zeitgrenze der Web-Anfrage.
* Aufräumen, Aufbewahrung und Hängen-Erkennung gelten ohne neuen Code auch für Exporte.

### Negativ / Risiken (Trade-offs)
* Ohne laufende geplante Aufgabe (`schedule:run`) bleibt der Export liegen – wie das PDF. Die Seite sagt das nach fünf Minuten.
* Das fertige ZIP liegt bis zum Ablauf der PDF-Aufbewahrung auf dem Server. Geschützt ist es durch sein Passwort, aber es liegt dort.
* Windows und macOS öffnen AES-verschlüsselte ZIPs nicht mit Bordmitteln. Der Kunde braucht 7-Zip oder Keka; das steht im Dialog und in der LIESMICH.
* Das PDF zeigt, was der Besteller sehen darf – ein Admin sieht alles, die Konsole nimmt den ersten Admin.

## Links & Referenzen (optional)
* ADR-0012 (Export und Import), ADR-0011 (Archivieren und Löschen)
* `app/Jobs/ExportCustomerArchive.php`, `app/Support/CustomerPdf.php`, `tests/Feature/KundenExportPdfTest.php`
