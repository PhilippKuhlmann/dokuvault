# [ADR-0007] Eine Regel, eine Stelle

* **Status:** Akzeptiert
* **Datum:** 2026-11-30
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
Mehrere fachliche Regeln standen mehrfach im Code und liefen auseinander:

* Die Admin-Startseite rechnete Ablauffristen selbst – mit anderen Fristen als Kunden-Dashboard und Ablauf-Mail, ohne Firewalls und ohne die Team-Sichtbarkeit.
* Der Standortfilter der Seitenleiste stand fünfmal im Code (Controller-Basis, Geräteliste, VLAN-Liste, Server- und Netzplan).

Jede Kopie war eine Gelegenheit, eine Bedingung zu vergessen.

## Betrachtete Optionen
* **Option 1:** Eine Klasse in `app/Support/` je Regel, alle Stellen rufen sie auf
* **Option 2:** Bestehende Lösung beibehalten – jede Stelle hat ihre eigene Kopie

## Entscheidung
**Gewählte Option:** "Eine Klasse je Regel", weil eine Regel dann nur an einer Stelle geändert werden muss und nicht auseinanderlaufen kann.

Bisher:

* `ExpiringItems` – was bald abläuft, wie ein Benutzer es sehen darf (Mail, Dashboard, Admin-Startseite).
* `SiteFilter` – der gewählte Standort, nur wenn er zum Kunden gehört und die Art einen Standort hat.
* `CustomerAccess` – was ein Benutzer bei welchem Kunden sehen und tun darf.
* `Setting::contractDeadline()` / `eolDeadline()` – die Warnfristen.

## Konsequenzen
* Vor dem Schreiben einer Bedingung in `app/Support/` nachsehen, ob es sie schon gibt.
* Eine Ausnahme (etwa: Standortfilter aussetzen beim Sprung aus der globalen Suche) steht beim Aufrufer, nicht als Kopie der Regel.

### Positiv
* Eine Änderung an der Regel wirkt überall gleich.
* Tests prüfen die Regel einmal direkt und die Aufrufer über ihr Verhalten.

### Negativ / Risiken (Trade-offs)
* Eine Indirektion mehr: Wer eine Stelle liest, muss in die Support-Klasse springen.
* Eine Änderung an der Regel trifft alle Aufrufer – auch die, an die man gerade nicht denkt.
