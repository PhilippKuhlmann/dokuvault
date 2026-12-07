# [ADR-0011] Kunden archivieren und löschen

* **Status:** Akzeptiert
* **Datum:** 2026-12-07
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Ein Kunde, der kündigt, stand bisher weiter in jeder Kundenauswahl, in der Suche, auf dem Dashboard und in der Agent-Auswertung. Löschen gab es nur als Papierkorb (ADR-0009), und ein endgültiges Löschen samt Dateien fehlte ganz. Gewünscht: einen Kunden ruhen lassen, ohne die Doku zu verlieren, und ihn wirklich loswerden können.

## Betrachtete Optionen
* **Option 1:** Archiv als eigener Zustand (`customers.archived_at`): ausgeblendet und nur lesbar, jederzeit wieder aktivierbar. Daneben Papierkorb und – nur für Admins – endgültiges Löschen.
* **Option 2:** Archiv = Papierkorb; wer einen Kunden ruhen lassen will, löscht ihn.
* **Option 3:** Archiv nur als Filter in der Kundenliste, sonst alles wie bei aktiven Kunden.

## Entscheidung
**Gewählte Option:** "Option 1". Der Papierkorb heißt „weg, aber noch zu retten“ – ein archivierter Kunde soll dagegen lesbar bleiben (wer fragt in zwei Jahren nach dem alten Firewall-Kennwort?). Ein reiner Filter (Option 3) hätte ihn in Suche, Dashboard und Agent-Auswertung stehen lassen.

* **Archiviert heißt nur lesen, für alle – Admins eingeschlossen.** Umgesetzt an einer Stelle (ADR-0007): `CustomerAccess::levelFor` kappt „voll“ auf „lesen“. Damit folgen Gates, Knöpfe und der Schreibschutz der Modelle von selbst.
* **Ausgeblendet aus den Listen:** `VisibleCustomerScope` lässt archivierte Kunden weg, `OwnCustomerScope` ihre Zeilen (Geräte, Logins …) – außer für den Kunden, auf dessen Seite man gerade ist. Über die Adresse öffnet sich die Seite weiter, mit einem Hinweis oben.
* **Wieder aktivieren, löschen und wiederherstellen** prüfen die Team-Stufe ohne Kappung (`CustomerAccess::canManageCustomer`), sonst käme man aus dem Archiv nicht mehr heraus.
* **Kunden-Logins und Agents eines archivierten oder gelöschten Kunden kommen nicht hinein** (`User::isBlocked`, `AuthenticateAgent`).
* **Endgültig löschen** nur aus dem Papierkorb, nur für Admins und nur, wenn der Name des Kunden eingetippt wird (`CustomerPurge`): alle Zeilen per Fremdschlüssel-Kaskade, dazu die Kunden-Logins, das Aktivitätsprotokoll und die Ordner `{kunde}/files|licenseaccess|licensesoftware|licensewindows` auf der Platte. Das Kundenverzeichnis selbst nur, wenn es danach leer ist – ein Kunde namens „Branding“ nimmt die Logos nicht mit.

## Konsequenzen

### Positiv
* Ein archivierter Kunde stört im Alltag nicht mehr und ist trotzdem in Sekunden wieder da.
* Neue Seiten und Gates müssen nichts vom Archiv wissen – die Kappung greift zentral.

### Negativ / Risiken (Trade-offs)
* Pro Anfrage eine zusätzliche Abfrage auf `customers` (gecacht im Request), um archivierte und gelöschte Kunden zu kennen.
* Endgültiges Löschen ist endgültig: was nicht vorher exportiert wurde, ist weg.
