# [ADR-0016] Anmelden mit Passkey

* **Status:** Akzeptiert
* **Datum:** 2026-12-08
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Angemeldet wird bisher mit Kennwort, auf Wunsch oder auf Verlangen des Administrators dazu mit einem Einmalcode. Kennwörter lassen sich abfangen (Phishing-Seite, mitgelesene Eingabe), Einmalcodes ebenso, solange der Angreifer sie sofort weiterreicht. Passkeys (WebAuthn) sind an die Adresse dieser Installation gebunden und verlassen das Gerät nicht – eine nachgebaute Anmeldeseite bekommt nichts, was sie weiterverwenden könnte.

Offen waren drei Fragen: Ersetzt der Passkey das Kennwort oder kommt er dazu? Dürfen AD-Konten ihn nutzen, obwohl ihr Kennwort im AD geprüft wird? Erfüllt er die vom Administrator verlangte zweite Stufe?

## Betrachtete Optionen
* **Option 1:** Passkey ersetzt Kennwort und Einmalcode. Ein Knopf auf der Anmeldeseite, kein Benutzername nötig. Das Kennwort bleibt als zweiter Weg.
* **Option 2:** Passkey nur als zweite Stufe statt des Einmalcodes – das Kennwort bleibt immer nötig.
* **Option 3:** Nur lokale Konten; AD-Konten melden sich weiter nur über das AD an.

## Entscheidung
**Gewählte Option:** "Option 1", für lokale und AD-Konten, und ein Passkey erfüllt die verlangte zweite Stufe. Entscheidung des Nutzers am 8. Dezember 2026.

* **Paket:** `spatie/laravel-passkeys` (auf `web-auth/webauthn-lib`) prüft Signaturen und Bescheinigungen; im Browser `@simplewebauthn/browser`. Anmeldung, Bremsen, Protokoll und Seiten sind eigene (`PasskeyLoginController`, `PasskeyController`, `resources/js/alpine/passkeys.js`) – Routen und Komponenten des Pakets werden nicht benutzt.
* **Strenger als das Paket:** Das Entsperren des Geräts (Fingerabdruck, Gesicht, PIN) ist Pflicht, nicht nur erwünscht – sonst wäre ein Passkey nur „etwas, das man hat“, und kein Ersatz für Kennwort und Code. Die Herausforderung ist 32 Zufallsbytes lang; ein schon registriertes Gerät wird beim Anlegen ausgeschlossen (`App\Support\Passkeys\RegistrationOptions`, `AuthenticationOptions`).
* **Kennung als Hex:** Das Paket speichert die rohe Kennung des Passkeys als Text; ungültige UTF-8-Folgen wurden dabei zu „?“, und MySQL vergleicht Text ohne Rücksicht auf Groß- und Kleinschreibung. `App\Models\Passkey` speichert sie hexadezimal.
* **Anmelden:** Jede Herausforderung gilt einmal und liegt in der Sitzung. Fehlversuche zählen auf denselben Herkunftszähler wie Kennwort-Versuche (Einstellungen › Sicherheit). Gesperrte Konten, Logins archivierter Kunden und vom AD-Abgleich beendete Konten (`directory_revoked_at`) kommen auch mit Passkey nicht herein.
* **Anlegen** braucht das aktuelle Kennwort (bei AD-Konten das AD-Kennwort). Würde der Passkey die verlangte zweite Stufe erfüllen, braucht es zusätzlich einen Code aus der Mail – wie beim Einmalcode: Sonst könnte jemand, der nur das Kennwort kennt, einen eigenen Passkey anlegen, und dem Besitzer würde ab da das Kennwort allein verweigert. Nach dem Anlegen geht eine Mail an den Besitzer; Anlegen und Entfernen stehen im Protokoll. Demo-Zugänge können keine Passkeys anlegen.
* **Zweite Stufe verlangt:** Ein Passkey erfüllt sie (`User::mustEnrollTwoFactor`). Ist er die einzige zweite Stufe, wird das Kennwort allein abgewiesen – im Browser und in der App (`User::passwordAloneRefused`). Die App kann keine Passkeys; wer sie nutzen will, richtet zusätzlich den Einmalcode ein.
* **Administration:** Im Benutzerformular lassen sich alle Passkeys eines Benutzers entfernen (verlorenes Gerät). In der Benutzerliste zählt ein Passkey als eingerichtete zweite Stufe.

## Konsequenzen

### Positiv
* Anmelden ohne Kennwort und ohne Abtippen eines Codes, und gegen Phishing gefeit.
* Die verlangte zweite Stufe lässt sich ohne Authentifizierungs-App erfüllen.

### Negativ / Risiken (Trade-offs)
* **AD-Konten:** Ein im AD gesperrtes Konto kommt mit seinem Passkey herein, bis der stündliche Abgleich es beendet hat – im ungünstigsten Fall eine Stunde. Ist die AD-Anbindung ganz abgeschaltet, läuft kein Abgleich mehr; Passkeys solcher Konten gelten dann weiter, bis jemand das Konto sperrt.
* **An die Adresse gebunden:** Die Relying-Party-ID ist der Host aus `APP_URL`. Ein Passkey der Demo gilt nicht in der Produktion; nach einem Umzug auf eine andere Domain sind alle Passkeys wertlos (mit Kennwort anmelden, neu anlegen).
* **Nur über HTTPS:** Browser bieten Passkeys nur in sicherem Kontext an. Lokal über `http://….test` bleibt der Knopf verborgen (`valet secure` hilft).
* Die WebAuthn-Zeremonie selbst ist nur mit echtem Gerät prüfbar; die Tests ersetzen die beiden Paket-Aktionen, die ein Gerät brauchen, durch Attrappen.

## Links & Referenzen (optional)
* `config/passkeys.php`, `app/Models/Passkey.php`, `app/Support/Passkeys/`, `app/Http/Controllers/Auth/PasskeyLoginController.php`, `app/Http/Controllers/PasskeyController.php`, `tests/Feature/PasskeyTest.php`
