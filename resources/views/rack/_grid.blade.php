{{--
    Eine Seite eines Racks als CSS-Grid.
    Erwartet: $rack (mit items.device geladen), $interactive (bool), $seite ('front'|'rear').
    Interaktiv (im Livewire-Editor): jede HE ist Dropzone, Einbauten sind draggable —
    den Alpine-Zustand (drag/hover/handleDrop/previewStyle) stellt der umgebende Editor bereit.
    HE zählen von unten: Zeile 1 im Grid ist die oberste Höheneinheit.
--}}
@php
    $seite = $seite ?? 'front';
    $he = $rack->height_units;
    // Model-Klasse => Palette-Schlüssel (für die Typfarbe)
    $typeKeys = collect(config('custom.rack_device_types'))->map(fn ($v) => $v[0])->flip();
    $typeLabels = collect(config('custom.rack_device_types'))->map(fn ($v) => $v[1]);

    $colors = [
        'server' => 'bg-sky-100 border-sky-300 text-sky-900 dark:bg-sky-900/40 dark:border-sky-700 dark:text-sky-100',
        'networkswitch' => 'bg-emerald-100 border-emerald-300 text-emerald-900 dark:bg-emerald-900/40 dark:border-emerald-700 dark:text-emerald-100',
        'nas' => 'bg-amber-100 border-amber-300 text-amber-900 dark:bg-amber-900/40 dark:border-amber-700 dark:text-amber-100',
        'router' => 'bg-violet-100 border-violet-300 text-violet-900 dark:bg-violet-900/40 dark:border-violet-700 dark:text-violet-100',
        'ups' => 'bg-rose-100 border-rose-300 text-rose-900 dark:bg-rose-900/40 dark:border-rose-700 dark:text-rose-100',
    ];
    $defaultDeviceColor = 'bg-cerulean-100 border-cerulean-300 text-cerulean-900 dark:bg-cerulean-900/40 dark:border-cerulean-700 dark:text-cerulean-100';
    $passiveColor = 'bg-gray-100 border-gray-300 text-gray-600 dark:bg-gray-700/60 dark:border-gray-600 dark:text-gray-300';

    // Sichtbar ist, was diese Seite belegt: die hier eingebauten Geraete und
    // die von der Gegenseite, die in voller Tiefe durchreichen.
    $sichtbar = $rack->itemsFuerSeite($seite);

    $occupied = [];
    foreach ($sichtbar as $item) {
        for ($u = $item->position; $u <= $item->topUnit(); $u++) {
            $occupied[$u] = true;
        }
    }

    // Zeilenhoehe einer HE. Gross genug, dass Name, Typ und die Knoepfe
    // nebeneinander lesbar bleiben und das Ziehen sicher trifft.
    $rowHeight = '2rem';
@endphp

<x-rack.chassis>
    {{-- Ohne Zeilenabstand. Der Abstand summiert sich ueber 42 HE auf 41 px und
         haette das Schema hoeher gemacht als die Frontansicht daneben - beide
         muessen Zeile fuer Zeile auf gleicher Hoehe liegen. --}}
    {{-- minmax(0, 1fr) statt 1fr: Eine fr-Spalte schrumpft von sich aus nicht
         unter die Inhaltsbreite ihrer Zeilen. Das Raster wurde dadurch breiter
         als das Gehaeuse, und die Geraetezeilen standen rechts darueber hinaus -
         Entfernen-Kreuz ausserhalb des Rahmens, die unterste Zeile abgeschnitten.
         Dieselbe Falle wie min-w-0 bei Flex, eine Ebene hoeher. --}}
    <div class="grid" style="grid-template-columns: 2.5rem minmax(0, 1fr);"
        @if ($interactive)
            {{-- Vorschau nur ausblenden, wenn der Zeiger den Schrank wirklich verlaesst --}}
            x-on:dragleave="verlassen($event, $el)"
        @endif>

        {{-- HE-Skala links --}}
        @for ($u = $he; $u >= 1; $u--)
            <div wire:key="rack-scale-{{ $u }}"
                class="flex items-center justify-end pr-2 text-[11px] font-mono text-gray-400 dark:text-gray-500"
                style="grid-column: 1; grid-row: {{ $he - $u + 1 }}; min-height: {{ $rowHeight }};">{{ $u }}</div>
        @endfor

        {{-- Freie Höheneinheiten (im Editor zugleich Dropzonen).
             wire:key ist hier Pflicht: ohne Schlüssel ordnet Livewires Morph die
             Zellen beim Neuzeichnen falsch zu und die Alpine-Handler verlieren
             ihre Bindung - dann reagiert das Ziehen nicht mehr. Die HE steht
             zusätzlich als data-Attribut, damit der Handler sie zur Ereigniszeit
             aus dem DOM liest statt aus einem einmal eingebackenen Wert. --}}
        @for ($u = $he; $u >= 1; $u--)
            @unless ($occupied[$u] ?? false)
                <div wire:key="rack-free-{{ $u }}" data-unit="{{ $u }}"
                    style="grid-column: 2; grid-row: {{ $he - $u + 1 }}; min-height: {{ $rowHeight }};"
                    @if ($interactive)
                        x-on:dragover.prevent="ueber($el)"
                        x-on:drop.prevent="ablegen($el)"
                    @endif
                    class="bg-white dark:bg-gray-800"></div>
            @endunless
        @endfor

        {{-- Einbauten --}}
        @foreach ($sichtbar as $item)
            @php
                $key = $item->device_type ? ($typeKeys[$item->device_type] ?? null) : null;
                $color = $item->device_type ? ($colors[$key] ?? $defaultDeviceColor) : $passiveColor;
            @endphp
            @php
                // Von der Gegenseite durchreichend: belegt den Platz, gehoert
                // aber dorthin - hier nur als Geist, nicht bearbeitbar.
                $geist = $item->side !== $seite;
                $bearbeitbar = $interactive && ! $geist;
            @endphp
            <div wire:key="rack-item-{{ $item->id }}"
                @unless ($geist) data-item-id="{{ $item->id }}" @endunless
                data-unit="{{ $item->position }}" data-he="{{ $item->height_units }}"
                @if ($geist) data-geist="1" @endif
                style="grid-column: 2; grid-row: {{ $he - $item->topUnit() + 1 }} / span {{ $item->height_units }}; min-height: {{ $rowHeight }};"
                @if ($bearbeitbar)
                    draggable="true"
                    x-on:dragstart="ziehen('move', $el)"
                    x-on:dragend="loslassen()"
                    {{-- Auch belegte Zeilen melden sich: so zeigt die Vorschau dort rot statt gar nichts --}}
                    x-on:dragover.prevent="ueber($el)"
                    x-on:drop.prevent="ablegen($el)"
                @elseif ($interactive)
                    {{-- Auch der Geist meldet sich, sonst zeigt die Vorschau dort nichts --}}
                    x-on:dragover.prevent="ueber($el)"
                @endif
                class="flex items-center justify-between gap-2 rounded border px-2 text-xs
                       {{ $geist ? 'border-dashed bg-gray-50 text-gray-400 dark:bg-gray-800/60 dark:border-gray-600 dark:text-gray-500' : $color }}
                       {{ $bearbeitbar ? 'cursor-grab active:cursor-grabbing' : '' }}">
                {{-- min-w-0 zu truncate: Ohne das schrumpft ein Flex-Element nicht
                     unter seine Textbreite - die Zeile wuchs stattdessen und stand
                     rechts aus dem Gehaeuse heraus, samt Entfernen-Kreuz. truncate
                     allein sieht richtig aus und wirkt nicht. --}}
                <span class="min-w-0 truncate {{ $geist ? '' : 'font-medium' }}">{{ $item->label() }}</span>
                <span class="flex shrink-0 items-center gap-2">
                    @if ($geist)
                        <span class="text-[10px] uppercase tracking-wide">{{ __('durchgehend') }}</span>
                    @endif
                    @if (! $geist && $item->device_type && isset($typeLabels[$key]))
                        <span class="hidden sm:inline text-[10px] uppercase tracking-wide opacity-70">{{ $typeLabels[$key] }}</span>
                    @endif
                    <span class="text-[10px] font-mono opacity-70">{{ $item->height_units }} HE</span>
                    @if ($bearbeitbar)
                        <button type="button" wire:click="setHeight({{ $item->id }}, {{ $item->height_units + 1 }})"
                            class="opacity-60 hover:opacity-100" title="{{ __('1 HE höher') }}">＋</button>
                        @if ($item->height_units > 1)
                            <button type="button" wire:click="setHeight({{ $item->id }}, {{ $item->height_units - 1 }})"
                                class="opacity-60 hover:opacity-100" title="{{ __('1 HE niedriger') }}">－</button>
                        @endif
                        <x-loeschdialog :aktion="'remove('.$item->id.')'"
                            :frage="__('Einbau entfernen?')" :bestaetigen="__('Entfernen')">
                            <x-slot:ausloeser>
                                <button type="button" x-on:click="offen = true"
                                    class="text-red-600 hover:text-red-700 dark:text-red-400"
                                    title="{{ __('Entfernen') }}" aria-label="{{ __('Entfernen') }}">✕</button>
                            </x-slot:ausloeser>
                        </x-loeschdialog>
                    @endif
                </span>
            </div>
        @endforeach

        @if ($interactive)
            {{-- Drop-Vorschau: liegt ueber allem, deckt genau die HE ab, die belegt wuerden.
                 pointer-events-none, damit sie das darunterliegende drop-Ereignis nicht abfaengt. --}}
            <div wire:key="rack-preview"
                x-show="drag && hover !== null"
                x-bind:style="previewStyle()"
                x-bind:class="fits()
                    ? 'border-cerulean-500 bg-cerulean-400/30'
                    : 'border-red-500 bg-red-400/30'"
                class="pointer-events-none relative z-10 flex items-center justify-center rounded border-2 border-dashed"
                style="display: none;">
                <span class="rounded px-1.5 text-[11px] font-medium tracking-wide"
                    x-bind:class="fits() ? 'text-cerulean-800 dark:text-cerulean-100' : 'text-red-800 dark:text-red-100'"
                    x-text="previewLabel()"></span>
            </div>
        @endif

    </div>
</x-rack.chassis>
