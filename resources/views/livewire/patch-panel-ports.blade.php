{{-- Breiter als das Formular darüber (max-w-3xl): sechs Spalten passen dort
     nicht ohne Querlauf. Bleibt wie das Formular mittig - dasselbe Muster wie
     beim Rack-Editor. --}}
<div class="mx-auto max-w-5xl px-3">
<x-panel class="my-3 sm:p-6">

    <div class="flex flex-wrap items-baseline justify-between gap-2 mb-1">
        <div class="text-lg font-CoconPro text-chathams-blue-800 dark:text-gray-100">{{ __('Ports') }}</div>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ __(':dokumentiert von :gesamt dokumentiert', ['dokumentiert' => $ports->filter(fn ($p) => $p->isDocumented())->count(), 'gesamt' => $panel->port_count]) }}
        </div>
    </div>

    {{-- Blende ueber dem Formular: Beim Pflegen sieht man direkt, welche Buchse
         man gerade beschriftet und wo noch Luecken sind. Sie zeigt den
         gespeicherten Stand und aktualisiert sich beim Speichern mit. --}}
    <x-patchpanel.face :panel="$panel" />

    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
        {{ __('Je Port die Dosennummer, den Raum und den Switch-Port eintragen. Die Portanzahl ändert man oben im Formular.') }}
    </p>

    @if ($saved)
        <x-banner tone="success" class="mb-4">
            {{ __('Gespeichert.') }}
        </x-banner>
    @endif

    @foreach ($errors->get('switchId.*') as $key => $messages)
        <x-banner id="{{ \App\Support\FieldError::id($key) }}" class="mb-4">
            {{ implode(' ', $messages) }}
        </x-banner>
    @endforeach

    {{-- overflow-x-auto: bei vier Spalten wird es auf dem Smartphone sonst zu schmal --}}
    <div class="overflow-x-auto">
        <table class="w-full min-w-176 text-sm">
            <thead class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                <tr>
                    <th class="py-2 pr-2 text-left font-semibold w-10">{{ __('Port') }}</th>
                    <th class="py-2 pr-2 text-left font-semibold w-28">{{ __('Dose') }}</th>
                    <th class="py-2 pr-2 text-left font-semibold">{{ __('Raum / Bezeichnung') }}</th>
                    <th class="py-2 pr-2 text-left font-semibold">{{ __('Switch') }}</th>
                    <th class="py-2 pr-2 text-left font-semibold w-24">{{ __('Switch-Port') }}</th>
                    <th class="py-2 pr-2 text-left font-semibold">{{ __('Notiz') }}</th>
                    <th class="py-2 w-8"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ports as $port)
                    <tr wire:key="port-{{ $port->id }}" class="border-b border-gray-50 last:border-0 dark:border-gray-700/50">
                        <td class="py-1 pr-2 font-mono text-gray-500 dark:text-gray-400">{{ $port->number }}</td>
                        <td class="py-1 pr-2">
                            <x-input.text type="text" class="w-full text-sm py-1 font-mono"
                                wire:model.live.blur="outlet.{{ $port->id }}" :aria-label="__('Dose').', '.__('Port').' '.$port->number" :placeholder="__('EG 1.01')" />
                        </td>
                        <td class="py-1 pr-2">
                            <x-input.text type="text" class="w-full text-sm py-1"
                                wire:model.live.blur="label.{{ $port->id }}" :aria-label="__('Raum / Bezeichnung').', '.__('Port').' '.$port->number" :placeholder="__('z. B. Besprechung')" />
                        </td>
                        <td class="py-1 pr-2">
                            <x-input.select name="switch-{{ $port->id }}" class="w-full text-sm py-1"
                                wire:model.live="switchId.{{ $port->id }}" :aria-label="__('Switch').', '.__('Port').' '.$port->number">
                                <option value="">—</option>
                                @foreach ($switches as $switch)
                                    <option value="{{ $switch->id }}">{{ $switch->name }}</option>
                                @endforeach
                            </x-input.select>
                        </td>
                        <td class="py-1 pr-2">
                            <x-input.text type="text" class="w-full text-sm py-1"
                                wire:model.live.blur="switchPort.{{ $port->id }}" :aria-label="__('Switch-Port').', '.__('Port').' '.$port->number" placeholder="12" />
                        </td>
                        <td class="py-1 pr-2">
                            <x-input.text type="text" class="w-full text-sm py-1"
                                wire:model.live.blur="note.{{ $port->id }}" :aria-label="__('Notiz').', '.__('Port').' '.$port->number" />
                        </td>
                        <td class="py-1 text-right">
                            <button type="button" wire:click="clearPort({{ $port->id }})"
                                class="text-gray-400 hover:text-red-600 dark:hover:text-red-400"
                                title="{{ __('Zeile leeren') }}">✕</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        {{-- Fuellt aus der ersten Dosennummer die leeren Felder darunter hoch
             (1.01 -> 1.02, 1.03 ...). Bereits Eingetragenes bleibt stehen,
             damit eine abweichende Dose an Port 10 nicht ueberschrieben wird. --}}
        <div class="flex flex-wrap items-center gap-2">
            <x-input.button type="button" color="gray" wire:click="durchnummerieren"
                :label="__('Dosen durchnummerieren')" wire:loading.attr="disabled" />

            {{-- Vertippt beim ersten Feld? Alles leeren und neu zaehlen. Wirkt
                 nur im Formular - ohne Speichern bleibt der Stand erhalten. --}}
            <x-input.button type="button" color="gray" wire:click="clearPorts"
                :label="__('Dosen leeren')" wire:loading.attr="disabled" />

            <span class="text-xs text-gray-500 dark:text-gray-400">
                {{ __('Zählt ab der ersten Dosennummer hoch und lässt Ausgefülltes stehen. Leeren wirkt erst mit „Ports speichern“.') }}
            </span>
        </div>

        <x-input.button type="button" wire:click="save" :label="__('Ports speichern')"
            wire:loading.attr="disabled" />
    </div>
</x-panel>
</div>
