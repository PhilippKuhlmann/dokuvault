@use('App\Support\LocalTime')
<div>
    {{-- Titel ausdruecklich: aus dem Routennamen abgeleitet waere er beim
         Livewire-Rerender leer. --}}
    <x-sitetopmenu :neu="false" :titel="__('Dateien')">
        <span class="text-sm text-gray-500 dark:text-gray-400">
            @if ($gefiltert)
                {{-- Im gefilterten Fall der Dativ: "1 von 83 Datei" waere
                     falsch, die Zahl davor bestimmt hier nicht den Fall. --}}
                {{ $files->total() }} {{ __('von') }} {{ $gesamt }}
                {{ $gesamt === 1 ? __('Datei') : __('Dateien') }}
            @else
                {{ $gesamt }} {{ $gesamt === 1 ? __('Datei') : __('Dateien') }}
            @endif
        </span>
    </x-sitetopmenu>

    @can('file_create')
        {{-- Hochladen ohne Seitenwechsel, eine Datei nach der anderen (siehe
             dateiupload in resources/js/alpine/komponenten.js). wire:ignore:
             Livewire soll Auswahl und Fortschritt beim Neuzeichnen der Liste
             nicht zuruecksetzen; den offenen Ordner liest das Skript beim
             Hochladen selbst. --}}
        <div wire:ignore class="mx-3 mt-3">
            {{-- Das ganze Feld nimmt gezogene Dateien an; der Rahmen zeigt,
                 dass man loslassen kann. --}}
            <x-panel polster="eng" class="transition-shadow"
                x-data="dateiupload('/{{ $customer->slug }}/file', {{ \App\Models\Setting::uploadMaxKb() * 1024 }}, {{ \Illuminate\Support\Js::from(__(':fertig von :gesamt Dateien hochgeladen.')) }})"
                x-on:dateien-ablegen.window="ablegen($event.detail)"
                x-bind:class="rahmen()"
                x-on:dragenter.prevent="ueber()"
                x-on:dragover.prevent="halten()"
                x-on:dragleave="weg()"
                x-on:drop.prevent="fallen($event)">

                <form x-on:submit.prevent="hochladen()">
                    {{-- Erst ab lg nebeneinander: Der Browser gibt dem Dateifeld eine
                         Mindestbreite von rund 270 Pixeln. --}}
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-end">
                        <div class="flex min-w-0 flex-col lg:flex-1">
                            <div class="flex items-baseline justify-between gap-2">
                                <x-input.label for="file" :value="__('Dateien')" />
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ __('oder hierher, in die Liste oder auf einen Ordner ziehen') }}</span>
                            </div>
                            <x-input.file id="file" name="file" multiple class="mt-1" x-ref="feld" x-on:change="uebernehmen($el)" />

                            {{-- Anzahl und Groesse noch vor dem Hochladen: das
                                 Limit gilt je Datei, und das erfaehrt man
                                 sonst erst hinterher. --}}
                            <span x-show="dateien.length" x-cloak class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                <span x-show="mehrere()"><span x-text="dateien.length"></span> {{ __('Dateien') }} ·</span>
                                <span x-text="lesbar()"></span>
                                <span x-show="zuGross()" class="text-red-600 dark:text-red-400">
                                    — <span x-show="mehrere()"><span x-text="zuGross()"></span> {{ __('davon') }}</span>
                                    {{ __('über dem Limit von :mb MB', ['mb' => intdiv(\App\Models\Setting::uploadMaxKb(), 1024)]) }}
                                </span>
                            </span>
                        </div>

                        {{-- Die Bezeichnung nur bei einer Datei: bei mehreren
                             behaelt jede ihren Dateinamen. --}}
                        <div class="flex min-w-0 flex-col lg:flex-1" x-show="einzeln()">
                            <x-input.label for="name" :value="__('Bezeichnung')" />
                            <x-input.field id="name" name="name" x-model="dateiname" class="mt-1"
                                :placeholder="__('z. B. Wartungsvertrag 2026')" />
                        </div>

                        <x-input.button size="feld" :label="__('Hochladen')" class="w-full shrink-0 lg:w-auto"
                            x-bind:disabled="laeuft" />
                    </div>

                    <p x-show="laeuft" x-cloak class="mt-2 text-sm text-gray-600 dark:text-gray-300" role="status" aria-live="polite">
                        <span x-text="fertig"></span> {{ __('von') }} <span x-text="dateien.length"></span> {{ __('hochgeladen') }} …
                    </p>

                    <x-banner x-show="fehler.length" x-cloak class="mt-3">
                        <ul class="space-y-0.5">
                        <template x-for="meldung in fehler">
                            <li x-text="meldung"></li>
                        </template>
                    </ul>
                    </x-banner>
                </form>
            </x-panel>
        </div>
    @endcan

    {{-- Filterleiste wie im Protokoll: Suche, Einschraenkung, Zeitraum. --}}
    <x-panel polster="eng" class="m-3">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-input.label for="file-search" :value="__('Suche')" />
                <x-input.field id="file-search" wire:model.live.debounce.400ms="suche" type="search" class="mt-1 w-full"
                    :placeholder="__('Bezeichnung oder Endung …')" />
            </div>

            <div class="min-w-0">
                <x-input.label for="file-kind" :value="__('Art')" />
                <x-input.select id="file-kind" name="art" wire:model.live="art" class="mt-1 w-full">
                    <option value="">{{ __('Alle Arten') }}</option>
                    @foreach ($arten as $schluessel => $beschriftung)
                        <option value="{{ $schluessel }}">{{ __($beschriftung) }}</option>
                    @endforeach
                    <option value="datei">{{ __('Sonstige') }}</option>
                </x-input.select>
            </div>

            <div class="min-w-0">
                <x-input.label for="file-sort" :value="__('Sortierung')" />
                <x-input.select id="file-sort" name="sortierung" wire:model.live="sortierung" class="mt-1 w-full">
                    <option value="neueste">{{ __('Neueste zuerst') }}</option>
                    <option value="aelteste">{{ __('Älteste zuerst') }}</option>
                    <option value="name">{{ __('Bezeichnung') }}</option>
                    <option value="groesse">{{ __('Größte zuerst') }}</option>
                </x-input.select>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4 dark:border-gray-700">
            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('Hochgeladen') }}</span>
            <div class="flex flex-wrap gap-1">
                @foreach ([0 => __('alles'), 1 => __('heute'), 7 => __('7 Tage'), 30 => __('30 Tage'), 90 => __('90 Tage')] as $wert => $beschriftung)
                    <button type="button" wire:click="$set('tage', {{ $wert }})"
                        @class([
                            'rounded-md border px-2.5 py-1 text-xs transition-colors',
                            'border-cerulean-500 bg-cerulean-50 text-cerulean-800 dark:bg-cerulean-950 dark:text-cerulean-100' => $tage === $wert,
                            'border-gray-200 text-gray-600 hover:border-cerulean-300 dark:border-gray-600 dark:text-gray-300' => $tage !== $wert,
                        ])>
                        {{ $beschriftung }}
                    </button>
                @endforeach
            </div>

            <div class="ml-auto flex items-center gap-4">
                @can('file_update')
                    <button type="button" wire:click="selectAll"
                        class="text-sm text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">
                        {{ __('Alle auf dieser Seite auswählen') }}
                    </button>
                @endcan
                @if ($gefiltert)
                    <button type="button" wire:click="clearFilters"
                        class="text-sm text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">
                        {{ __('Filter zurücksetzen') }}
                    </button>
                @endif
            </div>
        </div>
    </x-panel>

    {{-- Wo man gerade ist, direkt ueber der Liste: Dateien und die Ordner
         darunter. Mit Filter sucht die Liste in allen Ordnern, der Pfad sagt
         das dann auch. Rechts ein neuer Ordner an genau dieser Stelle - der
         Name kommt in eine Zeile oben in der Liste, nicht in ein Feld, das
         immer dasteht. --}}
    <div class="mx-3 flex flex-wrap items-center justify-between gap-3">
        <nav aria-label="{{ __('Ordnerpfad') }}" class="flex min-w-0 flex-wrap items-center gap-1 text-sm">
            @if ($gefiltert)
                <span class="text-gray-500 dark:text-gray-400">{{ __('Suche in allen Ordnern') }}</span>
            @else
                <button type="button" wire:click="oeffnen"
                    @class([
                        'inline-flex items-center gap-1.5 rounded px-1.5 py-0.5',
                        'font-semibold text-gray-900 dark:text-gray-100' => $pfad->isEmpty(),
                        'text-cerulean-700 hover:underline dark:text-cerulean-400' => $pfad->isNotEmpty(),
                    ])>
                    <x-svg.archive class="h-4 w-4" />
                    {{ __('Dateien') }}
                </button>
                @foreach ($pfad as $stufe)
                    <span class="text-gray-400" aria-hidden="true">›</span>
                    @if ($loop->last)
                        <span class="rounded px-1.5 py-0.5 font-semibold text-gray-900 dark:text-gray-100" aria-current="page">{{ $stufe->name }}</span>
                    @else
                        <button type="button" wire:click="oeffnen({{ $stufe->id }})"
                            class="rounded px-1.5 py-0.5 text-cerulean-700 hover:underline dark:text-cerulean-400">{{ $stufe->name }}</button>
                    @endif
                @endforeach
            @endif
        </nav>

        @can('file_create')
            @unless ($gefiltert)
                <button type="button" wire:click="startNewFolder"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-DINPro-bold text-gray-700 shadow-xs transition-colors hover:bg-gray-50 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                    {{ __('Neuer Ordner') }}
                </button>
            @endunless
        @endcan
    </div>

    {{-- Was angehakt ist, laesst sich in einem Zug verschieben - fuer
         fuenfzig OTP-Codes, die noch oben liegen. --}}
    @can('file_update')
        @if ($auswahlDateien || $auswahlOrdner)
            <x-panel polster="eng" class="mx-3 mt-3">
                <form wire:submit="moveSelected" class="flex flex-col gap-3 lg:flex-row lg:items-center">
                    <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                        {{ count($auswahlDateien) + count($auswahlOrdner) }} {{ __('ausgewählt') }}
                    </span>
                    <div class="flex min-w-0 flex-col gap-1 lg:w-96">
                        <x-input.select name="ziel" wire:model="ziel" class="w-full" :aria-label="__('Verschieben nach')">
                            <option value="">{{ __('Verschieben nach …') }}</option>
                            <option value="oben">{{ __('Dateien') }} ({{ __('oberste Ebene') }})</option>
                            @foreach ($ziele as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </x-input.select>
                        <x-input.fehler feld="ziel" />
                    </div>
                    <x-input.button size="feld" :label="__('Verschieben')" class="shrink-0" />
                    <button type="button" wire:click="auswahlLeeren"
                        class="text-sm text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400 lg:ml-auto">
                        {{ __('Auswahl aufheben') }}
                    </button>
                </form>
            </x-panel>
        @endif
    @endcan

    {{-- Die Liste nimmt gezogene Dateien an - fuer den offenen Ordner, eine
         Ordnerzeile darin fuer sich selbst (ablage in komponenten.js). Die
         Mindesthoehe gibt auch unter einer kurzen Liste Platz zum Ablegen. --}}
    @php
        $darfHochladen = auth()->user()->can('file_create') ? 'true' : 'false';
        $offenName = $pfad->last()?->name ?? __('Dateien');
    @endphp
    <div x-data="ablage({{ $darfHochladen }}, {{ \Illuminate\Support\Js::from($offenName) }}, {{ \Illuminate\Support\Js::from(__('In „:name“ ablegen')) }})"
        class="relative mx-3 mb-3 min-h-64"
        x-on:dragenter.prevent="ueber($event)" x-on:dragover.prevent="ziel($event)"
        x-on:dragleave="weg()" x-on:drop.prevent="fallen($event)">

        {{-- Die Ablageflaeche liegt ueber der Liste, mit etwas Luft rundherum,
             und laesst die Maus durch (pointer-events-none) - sonst kaeme
             nie heraus, ueber welcher Ordnerzeile man gerade ist. --}}
        <div x-show="aktiv()" x-cloak
            class="pointer-events-none absolute -inset-2 z-10 rounded-xl border-2 border-dashed border-cerulean-400 bg-cerulean-500/5 dark:border-cerulean-500 dark:bg-cerulean-400/5">
            <span x-text="hinweis()"
                class="absolute bottom-4 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-cerulean-600 px-4 py-1.5 text-sm font-DINPro-bold text-white shadow-lg"></span>
        </div>

    @if ($files->isNotEmpty() || $ordnerListe->isNotEmpty() || $ordnerFormular)
        <div class="mt-3">
            <x-table.main>
                <x-table.head :labels="['', 'Datei', 'Größe', 'Hochgeladen', '']" />

                <x-table.body>
                    @if ($ordnerFormular)
                        <tr wire:key="ordner-neu"
                            class="border-t border-hawkes-blue-200 bg-hawkes-blue-100 dark:border-gray-600 dark:bg-gray-700">
                            <td class="w-10 px-4 py-2.5"></td>
                            <td class="px-4 py-2.5" colspan="4">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-11 shrink-0 items-center justify-center rounded-md bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                        </svg>
                                    </span>
                                    <form wire:submit="createFolder" class="flex min-w-0 flex-1 flex-col gap-1">
                                        <div class="flex max-w-xl gap-2">
                                            <x-input.field wire:model="neuerOrdner" class="w-full" maxlength="100"
                                                :placeholder="__('Name des neuen Ordners')" :aria-label="__('Name des neuen Ordners')"
                                                x-init="$fokus($el)" x-on:keydown.escape="$wire.cancelNewFolder()" />
                                            <x-input.button size="sm" :label="__('Anlegen')" />
                                            <x-input.button type="button" size="sm" color="gray" :label="__('Abbrechen')" wire:click="cancelNewFolder" />
                                        </div>
                                        <x-input.fehler feld="neuerOrdner" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endif

                    @foreach ($ordnerListe as $eintrag)
                        {{-- Auf die Zeile gezogen landen Dateien in diesem
                             Ordner; welche Zeile gemeint ist, liest die
                             Ablage oben aus data-ablage-ordner. --}}
                        <tr wire:key="ordner-{{ $eintrag->id }}"
                            data-ablage-ordner="{{ $eintrag->id }}" data-ablage-name="{{ $eintrag->name }}"
                            class="relative border-t border-hawkes-blue-200 bg-hawkes-blue-100 transition-colors dark:border-gray-600 dark:bg-gray-700"
                            x-bind:class="istZiel({{ $eintrag->id }}) ? 'z-20 bg-cerulean-100! dark:bg-cerulean-900! outline-2 -outline-offset-2 outline-cerulean-500' : ''">
                            <td class="w-10 px-4 py-2.5">
                                @can('file_update')
                                    <input type="checkbox" wire:model.live="auswahlOrdner" value="{{ $eintrag->id }}"
                                        aria-label="{{ __('Auswählen') }}: {{ $eintrag->name }}"
                                        class="rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-500 dark:bg-gray-800">
                                @endcan
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-11 shrink-0 items-center justify-center rounded-md bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                        </svg>
                                    </span>

                                    @if ($umbenennen === $eintrag->id)
                                        <form wire:submit="saveRename" class="flex min-w-0 flex-1 flex-col gap-1">
                                            <div class="flex gap-2">
                                                <x-input.field wire:model="umbenennenName" class="w-full" maxlength="100"
                                                    :aria-label="__('Neuer Name')" x-init="$fokus($el)" />
                                                <x-input.button size="sm" :label="__('Speichern')" />
                                                <x-input.button type="button" size="sm" color="gray" :label="__('Abbrechen')" wire:click="cancelRename" />
                                            </div>
                                            <x-input.fehler feld="umbenennenName" />
                                        </form>
                                    @else
                                        <button type="button" wire:click="oeffnen({{ $eintrag->id }})"
                                            class="min-w-0 wrap-break-word text-left font-medium text-cerulean-700 hover:underline dark:text-cerulean-400">
                                            {{ $eintrag->name }}
                                        </button>
                                    @endif
                                </div>
                            </td>

                            {{-- Statt einer Groesse, was drin ist: ein Ordner
                                 mit "0" wirkt sonst kaputt. --}}
                            @php
                                $inhalt = array_filter([
                                    $eintrag->files_count ? trans_choice(':count Datei|:count Dateien', $eintrag->files_count) : null,
                                    $eintrag->children_count ? trans_choice(':count Ordner|:count Ordner', $eintrag->children_count) : null,
                                ]);
                            @endphp
                            <td class="whitespace-nowrap px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300">
                                {{ $inhalt ? implode(', ', $inhalt) : __('leer') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300"
                                title="{{ LocalTime::display($eintrag->created_at) }}">
                                {{ $eintrag->created_at->diffForHumans() }}
                            </td>

                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    @can('file_update')
                                        <x-input.symbolknopf wire:click="startRename({{ $eintrag->id }})" :titel="__('Umbenennen')">
                                            <x-svg.edit class="h-5 w-5" />
                                        </x-input.symbolknopf>
                                    @endcan

                                    {{-- Nur ein leerer Ordner laesst sich loeschen;
                                         er haelt dann nichts, das man zurueckwollte. --}}
                                    @can('file_delete')
                                        @if ($eintrag->files_count + $eintrag->children_count === 0)
                                            <x-loeschdialog :aktion="'deleteFolder('.$eintrag->id.')'" :frage="__('Leeren Ordner löschen?')">
                                                <x-slot:ausloeser>
                                                    <x-input.symbolknopf x-on:click="offen = true" :titel="__('Löschen')" ton="rot">
                                                        <x-svg.trash class="h-5 w-5" />
                                                    </x-input.symbolknopf>
                                                </x-slot:ausloeser>
                                            </x-loeschdialog>
                                        @else
                                            <x-input.symbolknopf disabled :titel="__('Nur leere Ordner lassen sich löschen')" class="opacity-40">
                                                <x-svg.trash class="h-5 w-5" />
                                            </x-input.symbolknopf>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @foreach ($files as $file)
                        @php
                            // Farbe je Art: Man ueberfliegt eine Liste nach Form
                            // und Farbe, nicht nach Text.
                            $farben = [
                                'pdf' => 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                                'bild' => 'bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
                                'text' => 'bg-cerulean-50 text-cerulean-700 dark:bg-cerulean-900/30 dark:text-cerulean-300',
                                'tabelle' => 'bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300',
                                'archiv' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                                'datei' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
                            ];
                        @endphp

                        <tr wire:key="datei-{{ $file->id }}"
                            class="border-t border-hawkes-blue-200 bg-hawkes-blue-100 dark:border-gray-600 dark:bg-gray-700">
                            <td class="w-10 px-4 py-2.5">
                                @can('file_update')
                                    <input type="checkbox" wire:model.live="auswahlDateien" value="{{ $file->id }}"
                                        aria-label="{{ __('Auswählen') }}: {{ $file->name }}"
                                        class="rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-500 dark:bg-gray-800">
                                @endcan
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-11 shrink-0 items-center justify-center rounded-md text-xs font-DINPro-bold uppercase {{ $farben[$file->art()] }}">
                                        {{ Str::limit($file->extension, 4, '') ?: '—' }}
                                    </span>

                                    <div class="flex min-w-0 flex-col">
                                        <a href="/{{ $customer->slug }}/file/{{ $file->id }}"
                                            class="min-w-0 wrap-break-word font-medium text-cerulean-700 hover:underline dark:text-cerulean-400">
                                            {{ $file->name }}.{{ $file->extension }}
                                        </a>

                                        {{-- Bei der Suche ueber alle Ordner: wo die
                                             Datei liegt, und ein Klick dorthin. --}}
                                        @if ($gefiltert && $file->file_folder_id)
                                            <button type="button" wire:click="oeffnen({{ $file->file_folder_id }})"
                                                class="self-start text-left text-xs text-gray-500 hover:underline dark:text-gray-400">
                                                {{ $pfadNamen[$file->file_folder_id] ?? '' }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-4 py-2.5 text-sm tabular-nums text-gray-600 dark:text-gray-300">
                                {{ $file->groesseLesbar() ?? '—' }}
                            </td>

                            {{-- Das genaue Datum im Hover: "vor 3 Tagen" liest sich
                                 schneller, aber manchmal braucht man den Tag. --}}
                            <td class="whitespace-nowrap px-4 py-2.5 text-sm text-gray-600 dark:text-gray-300"
                                title="{{ LocalTime::display($file->created_at) }}">
                                {{ $file->created_at->diffForHumans() }}
                            </td>

                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    <x-input.symbolknopf :titel="__('Herunterladen')"
                                        href="/{{ $customer->slug }}/file/{{ $file->id }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>
                                    </x-input.symbolknopf>

                                    @can('file_delete')
                                        <x-loeschdialog :aktion="'delete('.$file->id.')'"
                                            :frage="__('Datei in den Papierkorb verschieben?')"
                                            :hinweis="__('Der Eintrag landet im Papierkorb und lässt sich von dort wiederherstellen.')">
                                            <x-slot:ausloeser>
                                                <x-input.symbolknopf x-on:click="offen = true" :titel="__('Löschen')" ton="rot">
                                                    <x-svg.trash class="h-5 w-5" />
                                                </x-input.symbolknopf>
                                            </x-slot:ausloeser>
                                        </x-loeschdialog>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table.body>
            </x-table.main>
        </div>

        <div class="pt-3">{{ $files->links() }}</div>
    @else
        {{-- Ohne Filter ist wirklich nichts da, mit Filter hat nur nichts
             gepasst - das ist ein Unterschied. Und ein leerer Ordner ist
             etwas anderes als ein Kunde ohne Dateien. --}}
        <x-emptystate :message="match (true) {
            $gefiltert => __('Keine Datei passt zu den Filtern.'),
            $pfad->isNotEmpty() => __('Dieser Ordner ist leer.'),
            default => __('Noch keine Einträge vorhanden.'),
        }" />
    @endif
    </div>
</div>
