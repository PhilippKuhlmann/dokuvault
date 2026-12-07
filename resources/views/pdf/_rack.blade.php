{{--
    Eine Rackseite für den PDF-Export. Erwartet: $rack (mit items.device) und
    $seite ('front'|'rear').

    Bewusst als Tabelle mit rowspan statt als CSS-Grid: DomPDF beherrscht
    weder Grid noch Flexbox, Tabellen dagegen zuverlässig. Farben und Maße
    stehen inline - Tailwind-Klassen gibt es im PDF nicht.

    Die Blenden kommen als <img> auf eine kurzlebige SVG-Datei. DomPDF rendert
    SVG weder inline im HTML noch als Daten-URI - nur als Bilddatei innerhalb
    seines chroot (dem Projektverzeichnis). Den Ordner legt CustomerController
    ::viewPDF an und löscht ihn nach dem Rendern wieder.

    Erwartet zusätzlich: $svgDir (absoluter Pfad; null auf der Webseite - dann stehen die Bilder als data:-URI in der Seite).
--}}
@php
    $seite = $seite ?? 'front';
    $he = $rack->height_units;

    $typeKeys = collect(config('custom.rack_device_types'))->map(fn ($v) => $v[0])->flip();

    // Druckfarben: kräftig genug für Papier, ohne Flächen zu schwärzen.
    $tints = [
        'server' => '#0369a1',
        'networkswitch' => '#047857',
        'nas' => '#b45309',
        'router' => '#6d28d9',
        'ups' => '#be123c',
    ];
    $deviceDefault = '#1d4ed8';
    $passiveTint = '#4b5563';
    $plate = '#e5e7eb';

    // Oberste belegte HE => Einbau; alle übrigen belegten HE nur merken,
    // damit dort keine eigene Zeile entsteht (die deckt der rowspan ab).
    $startsAt = [];
    $covered = [];
    foreach ($rack->itemsFuerSeite($seite) as $item) {
        $startsAt[$item->topUnit()] = $item;
        for ($u = $item->position; $u < $item->topUnit(); $u++) {
            $covered[$u] = true;
        }
    }

    // px je Höheneinheit. Die Zeichnung ist genau 10,857-mal so breit wie
    // eine HE hoch - das Seitenverhältnis einer 19"-Blende (482,6 mm zu
    // 44,45 mm), wie in rack/_rackview. Vorher stand sie 330 px breit auf
    // 16 px: doppelt so flach wie echt, die Blenden waren kaum zu erkennen.
    // 20 px halten auch einen 42-HE-Schrank auf einer A4-Seite.
    $rowHeight = 20;
    $faceWidth = (int) round($rowHeight * 10.857);

    $typeLabels = collect(config('custom.rack_device_types'))->map(fn ($v) => __($v[1]));
@endphp

<table class="rackview" cellspacing="0" cellpadding="0">
    @for ($u = $he; $u >= 1; $u--)
        <tr>
            <td class="rackview-scale">{{ $u }}</td>

            @if (isset($startsAt[$u]))
                @php
                    $item = $startsAt[$u];
                    $key = $item->device_type ? ($typeKeys[$item->device_type] ?? null) : null;
                    $tint = $item->device_type ? ($tints[$key] ?? $deviceDefault) : $passiveTint;
                    $slotHeight = $rowHeight * $item->height_units;

                    // Ein hinterlegtes Foto tritt an die Stelle der Zeichnung -
                    // wie am Bildschirm, mit derselben Reihenfolge
                    // (Katalogelement, dann Geraetemodell). Es geht direkt als
                    // Datei heraus: Die Zeichnung braucht den Umweg ueber eine
                    // SVG-Datei, ein Foto liegt bereits als Datei vor.
                    $bild = $item->imagePath();

                    if (! $bild) {
                        $svg = view('components.rack.face', [
                            'appearance' => $item->faceAppearance(),
                            'he' => $item->height_units,
                            'ports' => $item->device?->port_count,
                            'drawing' => $item->zeichnung(),
                            'plate' => $plate,
                            'tint' => $tint,
                            'width' => $faceWidth,
                            'height' => $slotHeight,
                        ])->render();

                        // Auf der Webseite steht die Zeichnung in der Seite
                        // selbst - auch in der heruntergeladenen HTML-Datei,
                        // die sonst auf Dateien zeigte, die es nicht gibt.
                        if ($svgDir === null) {
                            $bild = 'data:image/svg+xml;base64,' . base64_encode($svg);
                        } else {
                            $bild = $svgDir . '/item-' . $item->id . '.svg';
                            file_put_contents($bild, $svg);
                        }
                    } elseif ($svgDir === null) {
                        $bild = is_file($bild)
                            ? 'data:' . (mime_content_type($bild) ?: 'image/png') . ';base64,' . base64_encode(file_get_contents($bild))
                            : null;
                    }
                @endphp
                <td class="rackview-slot" rowspan="{{ $item->height_units }}">
                    <img src="{{ $bild }}" width="{{ $faceWidth }}" height="{{ $slotHeight }}"
                        alt="{{ $item->label() }}">
                </td>
                {{-- Die Belegung daneben, wie am Bildschirm: Die Zeichnung
                     zeigt, wie der Schrank aussieht, die Zeile, was darin steckt. --}}
                <td class="rackview-label" rowspan="{{ $item->height_units }}" style="border-left-color: {{ $tint }};">
                    <span class="rackview-name">{{ $item->label() }}</span>
                    <span class="rackview-meta">{{ $key ? $typeLabels[$key] . ' · ' : '' }}{{ $item->height_units }} HE</span>
                </td>
            @elseif (! isset($covered[$u]))
                <td class="rackview-empty">&nbsp;</td>
                <td class="rackview-free">&nbsp;</td>
            @endif
        </tr>
    @endfor
</table>
