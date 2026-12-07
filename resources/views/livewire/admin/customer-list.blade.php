<div>
    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Kunden Gesamt')">{{ $total }}</x-adminkachel>
    </div>

    <x-sitetopmenu :neu="false" :titel="__('Kunden')">
        <label class="relative">
            <span class="sr-only">{{ __('Kunden durchsuchen') }}</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <x-input.field wire:model.live.debounce.300ms="search" type="search" :placeholder="__('Name oder Kundennummer')" class="w-64 py-2 pl-9 pr-3 text-sm" />
        </label>

        @can('isAdmin')
            <a href="{{ route('admin.customer.import') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-DINPro-bold text-gray-700 shadow-xs transition-colors hover:bg-gray-50 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                {{ __('Importieren') }}
            </a>
        @endcan

        <a href="{{ route('admin.customer.create') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-cerulean-600 px-4 py-2 text-sm font-DINPro-bold text-white shadow-xs transition-colors hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('Neu') }}
        </a>
    </x-sitetopmenu>

    {{-- Who is meant: active, resting, on the way out - the same buttons as
         Admin › Benutzer, with the count in each. --}}
    <div class="mx-3 mt-3 flex flex-wrap gap-2" role="group" aria-label="{{ __('Filter') }}">
        @foreach (['aktiv' => __('Aktiv'), 'archiv' => __('Archiv'), 'geloescht' => __('Gelöscht')] as $wert => $beschriftung)
            <button type="button" wire:click="$set('status', '{{ $wert }}')" aria-pressed="{{ $status === $wert ? 'true' : 'false' }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 transition-colors hover:bg-gray-50 aria-pressed:border-cerulean-500 aria-pressed:bg-cerulean-50 aria-pressed:text-cerulean-800 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700 dark:aria-pressed:bg-cerulean-900/30 dark:aria-pressed:text-cerulean-200">
                {{ $beschriftung }}
                <span class="tabular-nums text-gray-500 dark:text-gray-400">{{ $anzahl[$wert] }}</span>
            </button>
        @endforeach
    </div>

    {{-- The user's own exports: made in the background (ADR-0013), collected
         here. The poll runs only while one is being made. --}}
    @if ($exporte->isNotEmpty())
        <div class="mx-3 mt-3 rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            @if ($nachfragen)
                <div wire:poll.3s class="hidden"></div>
            @endif
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-2 dark:border-gray-700">
                <h2 class="text-sm font-DINPro-bold text-gray-900 dark:text-gray-100">{{ __('Deine Exporte') }}</h2>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('Sie werden nach :stunden Stunden vom Server gelöscht.', ['stunden' => \App\Models\Setting::pdfStunden()]) }}</span>
            </div>
            <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach ($exporte as $export)
                    <li wire:key="export-{{ $export->id }}" class="flex flex-wrap items-center justify-between gap-3 px-4 py-2 text-sm">
                        <div class="flex flex-col">
                            <span class="text-gray-900 dark:text-gray-100">{{ $export->kundenname }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ \App\Support\LocalTime::display($export->created_at) }}</span>
                        </div>
                        @if ($export->istFertig())
                            <a href="{{ route('admin.customer.export.download', $export->id) }}" download
                                class="inline-flex items-center gap-1.5 rounded-lg bg-cerulean-600 px-3 py-1.5 text-sm font-DINPro-bold text-white shadow-xs transition-colors hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2">
                                <x-svg.download class="h-4 w-4" />
                                {{ __('Herunterladen') }}
                                @if ($export->groesseLesbar())
                                    <span class="font-normal opacity-80">({{ $export->groesseLesbar() }})</span>
                                @endif
                            </a>
                        @elseif ($export->haengt())
                            <span class="text-amber-700 dark:text-amber-400">{{ __('Wartet seit über fünf Minuten – läuft auf dem Server die geplante Aufgabe (schedule:run)?') }}</span>
                        @elseif ($export->laeuftNoch())
                            <span class="inline-flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <svg class="h-4 w-4 animate-spin text-cerulean-600" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                                </svg>
                                {{ __('Wird erstellt …') }}
                            </span>
                        @else
                            <span class="text-red-600 dark:text-red-400" title="{{ $export->error }}">{{ __('Erstellung fehlgeschlagen.') }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Endgueltig loeschen: kein confirm(), sondern den Namen eintippen -
         das laesst sich nicht rueckgaengig machen und betrifft alles. --}}
    @if ($endgueltig)
        <div class="mx-3 mt-3 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950" role="alertdialog" aria-labelledby="endgueltig-titel">
            <h2 id="endgueltig-titel" class="font-DINPro-bold text-red-800 dark:text-red-200">
                {{ __(':name endgültig löschen?', ['name' => $endgueltig->name]) }}
            </h2>
            <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                {{ __('Alle Geräte, Zugangsdaten, Dateien, Checklisten und das Protokoll dieses Kunden werden gelöscht. Das lässt sich nicht rückgängig machen – vorher exportieren, wenn du die Daten noch brauchst.') }}
            </p>
            <form wire:submit="purge" class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-start">
                <div class="flex flex-col gap-1 sm:w-80">
                    <x-input.field wire:model="bestaetigung" class="w-full" autocomplete="off"
                        :placeholder="$endgueltig->name" :aria-label="__('Zum Bestätigen den Namen eintippen')" x-init="$fokus($el)" />
                    <span class="text-xs text-red-700 dark:text-red-300">{{ __('Zum Bestätigen den Namen eintippen') }}</span>
                    <x-input.fehler feld="bestaetigung" />
                </div>
                <x-input.button color="red" size="feld" :label="__('Endgültig löschen')" />
                <x-input.button type="button" color="gray" size="feld" :label="__('Abbrechen')" wire:click="cancelPurge" />
            </form>
        </div>
    @endif

    <div class="m-3">
        @if ($customers->isEmpty())
            <x-emptystate :message="match (true) {
                $search !== '' => __('Kein Kunde passt dazu.'),
                $status === 'archiv' => __('Kein Kunde im Archiv.'),
                $status === 'geloescht' => __('Kein gelöschter Kunde.'),
                default => null,
            }" />
        @else
            <x-table.main>
                <x-table.head :labels="['Name', 'Kundennummer', 'Adresse', 'Zugriff', '']" />
                <x-table.body>
                    @foreach ($customers as $customer)
                        @php $darf = \App\Support\CustomerAccess::canManageCustomer(auth()->user(), $customer->id); @endphp
                        <tr wire:key="kunde-{{ $customer->id }}"
                            class="border-b border-gray-100 bg-white transition-colors last:border-0 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700/50">
                            <td class="px-4 py-2.5">
                                <div class="flex flex-col">
                                    <span>{{ $customer->name }}</span>
                                    @if ($status === 'archiv')
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('archiviert am :datum', ['datum' => $customer->archived_at->format('d.m.Y')]) }}</span>
                                    @elseif ($status === 'geloescht')
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('gelöscht am :datum', ['datum' => $customer->deleted_at->format('d.m.Y')]) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-2.5">{{ $customer->customer_number }}</td>
                            <td class="px-4 py-2.5">
                                @if ($status === 'geloescht')
                                    <span class="text-gray-500 dark:text-gray-400">/{{ $customer->slug }}</span>
                                @else
                                    <a href="/{{ $customer->slug }}" class="text-cerulean-500 hover:text-cerulean-600">/{{ $customer->slug }}</a>
                                @endif
                            </td>
                            <td class="px-4 py-2.5">
                                {{ $customer->teams->isEmpty() ? __('alle Benutzer') : __('nur :teams', ['teams' => $customer->teams->pluck('name')->join(', ')]) }}
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Export: in every tab - a deleted customer is
                                         exported before it is deleted for good. --}}
                                    @can('isAdmin')
                                        <x-loeschdialog :url="route('admin.customer.export', $customer->id)" methode="post"
                                            ton="neutral" symbol="download"
                                            :frage="__('„:name“ exportieren?', ['name' => $customer->name])"
                                            :hinweis="__('Geräte, Zugangsdaten, Dateien und Checklisten als ZIP-Datei – für den Kunden, zum Umziehen in eine andere Installation oder als Sicherung. Sie wird im Hintergrund erstellt und erscheint dann oben auf dieser Seite.')"
                                            :bestaetigen="__('Exportieren')">
                                            <x-slot:ausloeser>
                                                <x-input.symbolknopf x-on:click="offen = true" :titel="__('Exportieren')">
                                                    <x-svg.download class="h-5 w-5" />
                                                </x-input.symbolknopf>
                                            </x-slot:ausloeser>
                                            <x-slot:felder>
                                                {{-- Plain text inside the archive: said loudly, not in the small print (ADR-0012). --}}
                                                <div class="mb-4 flex gap-2 rounded-lg border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-200" role="alert">
                                                    <x-svg.info class="mt-0.5 h-4 w-4 shrink-0" />
                                                    <div>
                                                        <p class="font-DINPro-bold">{{ __('Alle Kennwörter stehen in der Datei im Klartext.') }}</p>
                                                        <p class="mt-1">{{ __('Geschützt sind sie nur durch das Passwort, das du hier festlegst. Wer Datei und Passwort hat, hat alle Zugangsdaten dieses Kunden. Datei sicher ablegen, Passwort getrennt davon aufbewahren – ohne das Passwort lässt sie sich nicht wieder importieren.') }}</p>
                                                        <p class="mt-1">{{ __('Zum Öffnen braucht man ein Programm wie 7-Zip (Windows) oder Keka (macOS) – die Bordmittel können verschlüsselte ZIP-Dateien nicht öffnen.') }}</p>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col gap-2">
                                                    <x-input.field type="password" name="password" required minlength="{{ \App\Http\Controllers\CustomerTransferController::MIN_PASSWORD }}"
                                                        autocomplete="new-password" :placeholder="__('Passwort (mind. :n Zeichen)', ['n' => \App\Http\Controllers\CustomerTransferController::MIN_PASSWORD])" :aria-label="__('Passwort')" />
                                                    <x-input.field type="password" name="password_confirmation" required
                                                        autocomplete="new-password" :placeholder="__('Passwort wiederholen')" :aria-label="__('Passwort wiederholen')" />
                                                    <label class="mt-1 inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                                        <input type="checkbox" name="with_pdf" value="1" checked
                                                            class="rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                                                        {{ __('PDF-Dokumentation beilegen') }}
                                                    </label>
                                                </div>
                                            </x-slot:felder>
                                        </x-loeschdialog>
                                    @endcan
                                    @if ($darf)
                                        @if ($status === 'aktiv')
                                            <x-input.symbolknopf :titel="__('Bearbeiten')" href="{{ route('admin.customer.edit', $customer->id) }}">
                                                <x-svg.edit class="h-5 w-5" />
                                            </x-input.symbolknopf>
                                            <x-loeschdialog :aktion="'archive('.$customer->id.')'" ton="neutral"
                                                :frage="__('„:name“ archivieren?', ['name' => $customer->name])"
                                                :hinweis="__('Der Kunde verschwindet aus Kundenauswahl, Suche und Dashboard und lässt sich nur noch lesen. Unter „Archiv“ jederzeit wieder aktivierbar.')"
                                                :bestaetigen="__('Archivieren')">
                                                <x-slot:ausloeser>
                                                    <x-input.symbolknopf x-on:click="offen = true" :titel="__('Archivieren')">
                                                        <x-svg.archive class="h-5 w-5" />
                                                    </x-input.symbolknopf>
                                                </x-slot:ausloeser>
                                            </x-loeschdialog>
                                        @elseif ($status === 'archiv')
                                            <x-input.button type="button" size="sm" color="gray" :label="__('Wieder aktivieren')" wire:click="unarchive({{ $customer->id }})" />
                                        @endif

                                        @if ($status === 'geloescht')
                                            <x-input.button type="button" size="sm" color="gray" :label="__('Wiederherstellen')" wire:click="restore({{ $customer->id }})" />
                                            @can('isAdmin')
                                                <x-input.button type="button" size="sm" color="red" :label="__('Endgültig löschen')" wire:click="askPurge({{ $customer->id }})" />
                                            @endcan
                                        @else
                                            <x-loeschdialog :aktion="'delete('.$customer->id.')'"
                                                :frage="__('„:name“ löschen?', ['name' => $customer->name])"
                                                :hinweis="__('Der Kunde kommt unter „Gelöscht“ und lässt sich dort wiederherstellen.')">
                                                <x-slot:ausloeser>
                                                    <x-input.symbolknopf x-on:click="offen = true" :titel="__('Löschen')" ton="rot">
                                                        <x-svg.trash class="h-5 w-5" />
                                                    </x-input.symbolknopf>
                                                </x-slot:ausloeser>
                                            </x-loeschdialog>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table.body>
            </x-table.main>

            <div class="mb-10 mt-5">{{ $customers->links() }}</div>
        @endif
    </div>
</div>
