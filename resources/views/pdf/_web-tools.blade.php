{{--
    Die Werkzeugleiste ueber der Dokumentation als Webseite (ADR-0014), nach
    dem Vorbild der Berichte von PK95 Backup: ansehen, drucken - und
    behalten als PDF oder als HTML.

    Das PDF entsteht im Hintergrund (370 MB und 15 Sekunden bei einem grossen
    Kunden). "PDF herunterladen" bestellt es mit derselben Auswahl, die Seite
    kommt mit ?pdf=<Auftrag> zurueck und fragt nach, bis es fertig ist - dann
    laedt der Browser es von selbst herunter.

    Erwartet: $customer, $secrets, $chapters, $page['query'] (die Auswahl als
    Abfrage), $page['pdf'] (der Auftrag oder null).
--}}
@php
    $abfrage = $page['query'] ?? [];
    $auftrag = $page['pdf'] ?? null;
    $alleKapitel = count($chapters) === count(\App\Support\CustomerPdf::CHAPTERS);
@endphp

<div class="web-tools">
    <div class="info">
        <b>{{ __('Dokumentation') }} · {{ $customer->name }}</b><br>
        {{ $secrets ? __('mit Kennwörtern') : __('ohne Kennwörter') }} · {{ $alleKapitel ? __('alle Kapitel') : __(':anzahl von :von Kapiteln', ['anzahl' => count($chapters), 'von' => count(\App\Support\CustomerPdf::CHAPTERS)]) }}
    </div>

    <div class="actions">
        <button type="button" id="web-drucken">{{ __('Drucken') }}</button>

        @if ($auftrag?->laeuftNoch())
            {{-- role=status: Ein Screenreader sagt an, wenn sich der Text aendert. --}}
            <span class="status" role="status" data-pdf-status="{{ route('customer.pdf-status', [$customer, $auftrag]) }}"
                data-fehler="{{ __('Das PDF ließ sich nicht erstellen.') }}">
                @if ($auftrag->haengt())
                    <span class="status-text">{{ __('Wartet seit über fünf Minuten – läuft auf dem Server die geplante Aufgabe (schedule:run)?') }}</span>
                @else
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="status-text">{{ __('PDF wird erstellt …') }}</span>
                @endif
            </span>
        @elseif ($auftrag?->istFertig())
            <a class="primary" href="{{ route('customer.pdf-download', [$customer, $auftrag, 'download' => 1]) }}" download>
                {{ __('PDF herunterladen') }}
                @if ($auftrag->groesseLesbar())
                    ({{ $auftrag->groesseLesbar() }})
                @endif
            </a>
        @else
            @if ($auftrag)
                <span class="error">{{ __('Das PDF ließ sich nicht erstellen.') }}</span>
            @endif
            <form method="POST" action="{{ route('customer.view-pdf', $customer) }}">
                @csrf
                @if (! $secrets)
                    <input type="hidden" name="ohne_kennwoerter" value="1">
                @endif
                @foreach ($chapters as $schluessel)
                    <input type="hidden" name="kapitel[]" value="{{ $schluessel }}">
                @endforeach
                <button type="submit" class="primary">{{ __('PDF herunterladen') }}</button>
            </form>
        @endif

        <a href="{{ route('customer.documentation', [$customer, ...$abfrage, 'download' => 1]) }}" download>{{ __('HTML herunterladen') }}</a>
    </div>
</div>

{{-- Ein eigenes kleines Skript statt Alpine: Die Seite laedt die
     Anwendung nicht, sie soll auch als heruntergeladene Datei nichts
     nachladen. Die Nonce laesst es an der Content-Security-Policy vorbei. --}}
<script nonce="{{ $cspNonce ?? '' }}">
    document.getElementById('web-drucken').addEventListener('click', () => window.print());

    (() => {
        const stand = document.querySelector('[data-pdf-status]');
        if (!stand) {
            return;
        }

        const nachfragen = async () => {
            try {
                const antwort = await fetch(stand.dataset.pdfStatus, { headers: { Accept: 'application/json' } });
                if (antwort.ok) {
                    const auftrag = await antwort.json();
                    if (auftrag.status === 'fertig') {
                        const link = document.createElement('a');
                        link.className = 'primary';
                        link.href = auftrag.download;
                        link.setAttribute('download', '');
                        link.textContent = auftrag.label;
                        stand.replaceWith(link);
                        link.click();
                        return;
                    }
                    if (auftrag.hint) {
                        // Waiting, not working: the spinner would promise progress.
                        stand.querySelector('.spinner')?.remove();
                        stand.querySelector('.status-text').textContent = auftrag.hint;
                    }
                    if (auftrag.status === 'fehler') {
                        stand.className = 'error';
                        stand.textContent = stand.dataset.fehler;
                        return;
                    }
                }
            } catch (e) {
                // Offline for a moment - the next round asks again.
            }
            setTimeout(nachfragen, 3000);
        };

        setTimeout(nachfragen, 3000);
    })();
</script>
