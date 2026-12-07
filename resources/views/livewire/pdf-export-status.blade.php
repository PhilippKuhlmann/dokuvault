{{-- wire:poll nur solange etwas laeuft: Ein Dauer-Poll auf jeder
     Dashboard-Seite waere eine Anfrage alle drei Sekunden, fuer nichts. --}}
<div class="flex flex-wrap items-center gap-3" @if ($nachfragen) wire:poll.3s @endif>

    {{-- Der Stand des letzten PDFs - bestellt wird es auf der Seite, die
         "Ansehen und drucken" oeffnet. --}}
    @if ($auftrag?->istFertig())
        <a href="{{ route('customer.pdf-download', [$kunde, $auftrag]) }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-1.5 whitespace-nowrap text-sm text-cerulean-700 hover:underline dark:text-cerulean-400">
            <x-svg.document class="w-4 h-4" />
            {{ __('PDF ansehen') }}
        </a>
        <a href="{{ route('customer.pdf-download', [$kunde, $auftrag, 'download' => 1]) }}" download
            class="inline-flex items-center gap-1 whitespace-nowrap text-sm text-gray-600 hover:text-cerulean-700 dark:text-gray-300 dark:hover:text-cerulean-400">
            <x-svg.download class="w-4 h-4" />
            {{ __('Herunterladen') }}
            @if ($auftrag->groesseLesbar())
                <span class="opacity-70">({{ $auftrag->groesseLesbar() }})</span>
            @endif
        </a>
        @unless ($auftrag->withSecrets())
            <span class="whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">{{ __('ohne Kennwörter') }}</span>
        @endunless
    @elseif ($auftrag?->haengt())
        {{-- Ohne Cron-Zeile bleibt der Auftrag liegen. Das ist die einzige
             Stelle, an der das jemandem auffaellt - also hier auch sagen,
             woran es liegt. --}}
        <div class="text-sm text-amber-700 dark:text-amber-400">
            {{ __('Der Auftrag wartet seit über fünf Minuten.') }}
            <span class="block text-xs opacity-80">{{ __('Läuft auf dem Server die geplante Aufgabe (schedule:run)?') }}</span>
        </div>
    @elseif ($auftrag?->laeuftNoch())
        <div class="flex items-center gap-2 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
            <svg class="w-4 h-4 animate-spin text-cerulean-600" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
            </svg>
            {{ __('PDF wird erstellt …') }}
        </div>
    @elseif ($auftrag?->status === \App\Models\PdfExport::FEHLER)
        <div class="text-sm text-red-600 dark:text-red-400" title="{{ $auftrag->error }}">
            {{ __('Erstellung fehlgeschlagen.') }}
        </div>
    @endif

    {{-- Ansehen und drucken wie bei PK95 Backup: Die Rueckfrage nimmt die
         Auswahl auf (ohne Kennwoerter, welche Kapitel), die Seite oeffnet in
         einem neuen Tab. Dort: drucken, PDF oder HTML herunterladen. --}}
    <x-loeschdialog :url="route('customer.documentation', $kunde)" methode="get" ziel="_blank"
        ton="neutral" symbol="document"
        :frage="__('Ansehen und drucken')"
        :hinweis="__('Die Dokumentation öffnet sich in einem neuen Tab. Dort lässt sie sich drucken oder als PDF oder HTML herunterladen.')"
        :bestaetigen="__('Ansehen')">
        <x-slot:ausloeser>
            <button type="button" x-on:click="offen = true"
                class="inline-flex items-center gap-1.5 whitespace-nowrap px-4 py-2 rounded-lg bg-cerulean-600 text-white text-sm font-DINPro-bold shadow-xs hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2 transition-colors">
                <x-svg.document class="w-4 h-4" />
                {{ __('Ansehen und drucken') }}
            </button>
        </x-slot:ausloeser>

        <x-slot:felder>
            <label class="flex items-start gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="ohne_kennwoerter" value="1"
                    class="mt-0.5 rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                <span>
                    {{ __('Ohne Kennwörter') }}
                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('Kennwörter, Schlüssel und PINs bleiben weg – etwa zum Weitergeben an den Kunden.') }}</span>
                </span>
            </label>

            <fieldset class="mt-4">
                <legend class="text-sm font-DINPro-bold text-gray-700 dark:text-gray-300">{{ __('Kapitel') }}</legend>
                <div class="mt-2 grid grid-cols-2 gap-x-4 gap-y-1.5">
                    @foreach (\App\Support\CustomerPdf::CHAPTERS as $schluessel => $titel)
                        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                            <input type="checkbox" name="kapitel[]" value="{{ $schluessel }}" checked
                                class="rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                            {{ __($titel) }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        </x-slot:felder>
    </x-loeschdialog>

</div>
