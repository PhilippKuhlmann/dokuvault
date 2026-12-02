# 0007. Eine Regel, eine Stelle

- **Status:** Angenommen
- **Datum:** 30.11.2026

## Kontext

Mehrere fachliche Regeln standen mehrfach im Code und liefen auseinander:

- Die Admin-Startseite rechnete Ablauffristen selbst – mit anderen Fristen als Kunden-Dashboard und Ablauf-Mail, ohne Firewalls und ohne die Team-Sichtbarkeit.
- Der Standortfilter der Seitenleiste stand fünfmal im Code (Controller-Basis, Geräteliste, VLAN-Liste, Server- und Netzplan).

Jede Kopie war eine Gelegenheit, eine Bedingung zu vergessen.

## Entscheidung

Eine fachliche Regel, die an mehr als einer Stelle gebraucht wird, bekommt **eine** Klasse in `app/Support/`, und alle Stellen rufen sie auf. Bisher:

- `ExpiringItems` – was bald abläuft, wie ein Benutzer es sehen darf (Mail, Dashboard, Admin-Startseite).
- `SiteFilter` – der gewählte Standort, nur wenn er zum Kunden gehört und die Art einen Standort hat.
- `CustomerAccess` – was ein Benutzer bei welchem Kunden sehen und tun darf.
- `Setting::contractDeadline()` / `eolDeadline()` – die Warnfristen.

## Konsequenzen

- Vor dem Schreiben einer Bedingung in `app/Support/` nachsehen, ob es sie schon gibt.
- Eine Ausnahme (etwa: Standortfilter aussetzen beim Sprung aus der globalen Suche) steht beim Aufrufer, nicht als Kopie der Regel.
- Tests prüfen die Regel einmal direkt und die Aufrufer über ihr Verhalten.
