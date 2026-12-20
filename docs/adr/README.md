# Architekturentscheidungen (ADRs)

Ein ADR (Architecture Decision Record) hält **eine** Entscheidung fest: was entschieden wurde, warum, und was daraus folgt. Der Code zeigt, *wie* etwas gebaut ist – ein ADR zeigt, *warum* es so gebaut ist und welche Alternative bewusst nicht genommen wurde.

## Wann ein ADR?

Immer dann, wenn eine Entscheidung

- sich später nur mit Aufwand zurückdrehen lässt (Framework, Datenmodell, Sicherheitsgrenze, Deployment),
- eine naheliegende Alternative bewusst ausschließt („kein Monitoring“, „kein Blue-Green“),
- oder eine Regel festlegt, an die sich künftiger Code halten muss („eine Regel, eine Stelle“).

Kein ADR für Bugfixes, Texte, Design-Kleinigkeiten oder was der Changelog schon ausreichend erklärt.

## Ablauf

1. `vorlage.md` kopieren nach `NNNN-kurzer-titel.md` – fortlaufende Nummer, nie neu vergeben.
2. Status zuerst **Vorgeschlagen**; nach der Entscheidung **Akzeptiert** oder **Abgelehnt**. Datum als `JJJJ-MM-TT`.
3. Unter „Betrachtete Optionen“ auch die Alternativen, die nicht genommen wurden – samt „Bestehende Lösung beibehalten“, wenn das eine echte Option war. Unter „Konsequenzen“ ehrlich beide Seiten.
4. Im selben Commit wie die Umsetzung, oder davor.
5. Unten in die Liste eintragen.

Akzeptierte ADRs werden **nicht umgeschrieben**. Ändert sich die Entscheidung, kommt ein neues ADR; das alte bekommt den Status **Ersetzt durch ADR-NNNN**. So bleibt nachvollziehbar, was wann galt.

## Liste

| Nr. | Entscheidung | Status |
|---|---|---|
| [0001](0001-adrs-einfuehren.md) | Architekturentscheidungen als ADRs festhalten | Akzeptiert |
| [0002](0002-dokumentation-kein-monitoring.md) | DokuVault dokumentiert, es überwacht nicht | Akzeptiert |
| [0003](0003-agent-gruen-heisst-daten.md) | Ein Agent ist grün, wenn er Daten liefert | Akzeptiert |
| [0004](0004-alpine-csp-build.md) | Alpine im CSP-Build, Richtlinie ohne `unsafe-eval` | Akzeptiert |
| [0005](0005-seitenwechsel-livewire-navigate.md) | Seitenwechsel zentral über `Livewire.navigate` | Akzeptiert |
| [0006](0006-demo-reset-wartungsmodus.md) | Demo-Reset im Wartungsmodus statt Blue-Green | Akzeptiert |
| [0007](0007-eine-regel-eine-stelle.md) | Eine Regel, eine Stelle | Akzeptiert |
| [0008](0008-tests-sqlite-produktion-mysql.md) | Tests auf SQLite, Produktion auf MySQL | Akzeptiert |
| [0009](0009-loeschen-heisst-papierkorb.md) | Löschen heißt Papierkorb | Akzeptiert |
| [0010](0010-dateiordner-nur-in-der-datenbank.md) | Dateiordner nur in der Datenbank | Akzeptiert |
| [0011](0011-kunden-archivieren-und-loeschen.md) | Kunden archivieren und löschen | Akzeptiert |
| [0012](0012-kunden-export-und-import.md) | Kunden exportieren und importieren | Akzeptiert, teilweise abgelöst durch 0013 |
| [0013](0013-kundenexport-mit-pdf-im-hintergrund.md) | Kundenexport mit PDF, im Hintergrund erstellt | Akzeptiert |
| [0014](0014-kunden-pdf-ohne-kennwoerter-und-kapitel.md) | Kunden-Dokumentation ansehen und drucken – ohne Kennwörter, mit Kapitelauswahl | Akzeptiert |
| [0015](0015-larastan-mit-baseline.md) | Larastan mit Baseline | Akzeptiert |
| [0016](0016-passkeys.md) | Anmelden mit Passkey | Akzeptiert |
| [0017](0017-lizenz-agpl.md) | Lizenz AGPL-3.0 statt MIT | Akzeptiert |
| [0018](0018-raeume-je-standort.md) | Räume je Standort, optional am Gerät | Akzeptiert |
| [0019](0019-gebuchte-leistungen.md) | Gebuchte Leistungen beim Kunden anhaken | Akzeptiert |
| [0020](0020-versionen-und-selbstaktualisierung.md) | Versionsnummern ab 1.0.0 und Aktualisierung durch einen Cronjob | Akzeptiert |
