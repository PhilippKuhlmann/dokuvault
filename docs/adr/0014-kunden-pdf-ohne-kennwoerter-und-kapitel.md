# [ADR-0014] Kunden-Dokumentation ansehen und drucken – ohne Kennwörter, mit Kapitelauswahl

* **Status:** Akzeptiert
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Das Kunden-PDF enthält bisher immer alles: jedes Kapitel und jedes Kennwort. Für das Notfallblatt im Serverraum ist das richtig. Wer aber dem Kunden, einem Dienstleister oder dem Geschäftsführer eine Übersicht geben will, braucht oft nur ein paar Kapitel – und keine Kennwörter. Außerdem fehlten die Netzlaufwerke ganz, obwohl gerade sie (wer darf wohin) beim Kunden nachgefragt werden.

## Betrachtete Optionen
* **Option 1:** Beim Bestellen wählen: „Ohne Kennwörter“ und die Kapitel. Die Wahl wird mit dem Auftrag in `pdf_exports.options` gespeichert. Kennwörter fallen über die Liste der geheimen Spalten heraus, die es schon gibt (`config('custom.secret_columns')` plus `OTHER_SECRETS`).
* **Option 2:** In der Vorlage jedes Kennwortfeld einzeln mit `@if` umschließen – vierzehn Stellen, und das fünfzehnte vergisst man.
* **Option 3:** Zwei feste Varianten („Notfallblatt“, „Für den Kunden“) – einfacher zu bedienen, aber jede andere Zusammenstellung bräuchte wieder Code.

## Entscheidung
**Gewählte Option:** "Option 1", weil es eine Stelle bleibt, die festlegt, was geheim ist (ADR-0007).

* **Auswählen:** „Ansehen und drucken“ auf dem Dashboard öffnet eine Rückfrage mit dem Schalter „Ohne Kennwörter“ und den elf Kapiteln (`CustomerPdf::CHAPTERS`). Vorbelegt ist alles. Die Rückfrage schickt ein GET-Formular an `customer.documentation` in einen neuen Tab; die Auswahl steht in der Adresse (`ohne_kennwoerter`, `kapitel[]`).
* **Ansehen als Webseite** (nach dem Vorbild der Berichte von PK95 Backup): `CustomerPdf::html()` rendert dieselbe Vorlage `pdf.customer` wie das PDF, mit `html => true`. Dazu kommen Bildschirm- und Druck-CSS (`pdf/_web-head`), ein Inhaltsverzeichnis mit Sprungmarken statt Seitenzahlen und eine Leiste (`pdf/_web-tools`) mit *Drucken* (`window.print()`), *PDF herunterladen* und *HTML herunterladen*. Das kleine Skript der Leiste trägt die CSP-Nonce und braucht weder Alpine noch Livewire.
* **Kapitel links:** Ab 1100 px Fensterbreite stehen die gewählten Kapitel fest neben dem Blatt (`pdf/_web-nav`); ein Klick springt hin, ein kleines Skript markiert das gelesene. In der HTML-Datei steht die Leiste ohne Skript.
* **HTML herunterladen:** dieselbe Seite mit `?download=1` als Anhang, ohne Leiste. Rack-Grafiken, Fotos und die drei Schriftschnitte sind als `data:`-URI eingebettet, damit die Datei für sich allein steht – von der Festplatte geöffnet, sperrt der Browser Schriften vom Server (CORS), und das Blatt stünde in Times da. Die Seite selbst lädt die Schrift weiter vom Server.
* **PDF herunterladen:** bestellt einen Auftrag mit derselben Auswahl (POST `customer.view-pdf`), die Seite kommt mit `?pdf=<Auftrag>` zurück und fragt alle drei Sekunden `customer.pdf-status` ab (nur der eigene Auftrag). Ist er fertig, lädt der Browser das PDF selbst herunter. Ein laufender Auftrag wird wiederverwendet. Ohne Kapitel wird nichts bestellt.
* **Warum die Webseite im Request rendert, das PDF aber nicht:** Ohne DomPDF braucht das HTML nur Blade und die Abfragen; das schafft der Request (Speichergrenze dafür auf 512 MB). Das PDF bleibt im Hintergrund (ADR-0013).
* **Gespeichert:** `options = {secrets, chapters}` am Auftrag. Das ganze PDF speichert `null` – so sieht es aus wie jeder Auftrag von vorher. Unbekannte Kapitel fallen heraus, die Reihenfolge ist die des Blatts.
* **Vollständig:** Ein Abgleich jeder geheimen Spalte gegen das Blatt fand Lücken – Fernwartung (Computer, Server, VMs), USC-PIN und Cloud-Backup-Kennwort der Firewall, die SSH-Passphrase. Sie stehen jetzt drin. Der private SSH-Schlüssel bleibt bewusst draußen.
* **Kennwörter:** `x-pdf.section` lässt jedes Feld weg, das eine geheime Spalte liest – samt Beschriftung, wie ein leeres Feld. Ein Test prüft, dass jede Beschriftung mit „Passwort“, „PIN“ oder „code“ in der Vorlage eine solche Spalte liest. Benutzernamen, IP-Adressen und Lizenzschlüssel bleiben: Sie sind die Dokumentation, kein Zugang.
* **Kapitel:** Jedes Kapitel der Vorlage steht in einem `@if`. Das erste gewählte trägt keinen Seitenumbruch davor. Inhaltsverzeichnis und Kopfzeile ergeben sich wie bisher aus dem, was gerendert wurde.
* **Kenntlich:** Ohne Kennwörter sagt es der Deckel, der Dateiname endet auf `-ohne-kennwoerter.pdf` bzw. `.html`, das Protokoll schreibt „PDF ohne Kennwörter heruntergeladen“.
* **Protokoll:** Jedes Ansehen und jedes HTML-Herunterladen schreibt `dokumentation_angesehen` mit IP, Art und „Kennwörter: ja/nein“ – auch die Webseite zeigt jedes Kennwort. Antworten tragen `Cache-Control: no-store, private`.
* **Das letzte PDF** steht weiter auf dem Dashboard: „PDF ansehen“ (`Content-Disposition: inline`, Betrachter des Browsers) und „Herunterladen“ (`?download=1`, als Anhang). Beides im Protokoll („Art: angesehen / heruntergeladen“).
* **Netzlaufwerke** stehen als Abschnitt unter „Server & Storage“: Buchstabe und Name, Pfad, Server, AD-Gruppen für Lesen und Schreiben, „sensibel“. Wie jeder Abschnitt nur mit dem Leserecht des Bestellers.
* **Unverändert:** Wer keine Kennwörter sehen darf, darf weiter kein PDF erstellen und die Dokumentation nicht ansehen – auch nicht ohne Kennwörter. Das wäre eine eigene Entscheidung. Der Kundenexport (ADR-0013) legt immer das ganze PDF bei; die Kennwörter stehen im Archiv ohnehin.

## Konsequenzen

### Positiv
* Ein PDF, das man weitergeben kann, ohne die Zugänge mitzugeben.
* Ansehen und Drucken ohne Warten: Die Webseite steht sofort, das PDF nur, wenn man es wirklich als Datei will.
* Eine neue geheime Spalte fällt automatisch heraus, sobald sie in `secret_columns` steht – dort muss sie für JSON und Kennwortverlauf ohnehin hin.

### Negativ / Risiken (Trade-offs)
* Ein Kennwort, das die Vorlage über eine Closure statt über den Spaltennamen liest, fällt nicht heraus. Der Test erkennt nur Spaltennamen; die Vorlage liest Geheimes bisher nur so.
* Auch ohne Kennwörter verrät das Blatt viel (Benutzer, Netzaufbau). Der Deckel sagt das; es bleibt Vertrauenssache.
* Zwei Ausgaben derselben Vorlage: Was nur im PDF richtig aussieht (Seitenumbrüche, Kopfzeile), muss am Bildschirm und im Browser-Druck nicht gleich aussehen.

## Links & Referenzen (optional)
* ADR-0007 (eine Regel, eine Stelle), ADR-0013 (Kundenexport mit PDF)
* `app/Support/CustomerPdf.php`, `resources/views/pdf/_web-head.blade.php`, `resources/views/pdf/_web-tools.blade.php`, `resources/views/components/pdf/section.blade.php`, `tests/Feature/PdfOptionenTest.php`
