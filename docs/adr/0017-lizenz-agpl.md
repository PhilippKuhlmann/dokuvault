# [ADR-0017] Lizenz AGPL-3.0 statt MIT

* **Status:** Akzeptiert
* **Datum:** 2026-12-16
* **Entscheider:** Philipp Kuhlmann

## Kontext und Problemstellung
DokuVault ist öffentlich und stand unter der MIT-Lizenz. Sie erlaubt alles, auch ein geschlossenes Produkt oder einen Cloud-Dienst aus dem Code zu machen, ohne Änderungen zurückzugeben.

## Betrachtete Optionen
* **Option 1:** MIT beibehalten
* **Option 2:** GPL-3.0 – verlangt den Quellcode nur bei Weitergabe, nicht beim Betrieb als Webdienst
* **Option 3:** AGPL-3.0 – verlangt ihn auch dann, wenn andere die geänderte Fassung übers Netz benutzen

## Entscheidung
**Gewählte Option:** "AGPL-3.0" (SPDX `AGPL-3.0-only`), weil DokuVault eine Webanwendung ist und die GPL beim reinen Betrieb nicht greift.

## Konsequenzen

### Positiv
* Wer DokuVault ändert und anbietet, muss seine Änderungen den Nutzern offenlegen.
* Nutzung, auch gewerblich, bleibt frei.

### Negativ / Risiken
* Manche Firmen setzen grundsätzlich keine AGPL-Software ein.
* Was vor dem 16.12.2026 veröffentlicht wurde, bleibt unter MIT. Das lässt sich nicht zurücknehmen.
* Fremde Beiträge stehen künftig ebenfalls unter der AGPL. Ein späterer Lizenzwechsel oder eine zusätzliche kommerzielle Lizenz braucht dann die Zustimmung der Beitragenden.

### Regel für künftigen Code
* Neue Abhängigkeiten müssen zur AGPL-3.0 passen: MIT, BSD, ISC, Apache-2.0, MPL-2.0, LGPL und GPL-3.0 gehen, reine GPL-2.0 (`GPL-2.0-only`) und proprietäre Pakete nicht.
