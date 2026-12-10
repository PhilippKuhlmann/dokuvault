<div class="p-3 sm:p-5">

    <div class="mx-auto mb-6 max-w-2xl text-center">
        <div class="text-[11px] font-DINPro-bold uppercase tracking-[0.25em] text-cerulean-600 dark:text-cerulean-400">{{ __('Erstaufnahme') }}</div>
        <x-page.title class="mt-1.5">{{ __('Dokumentations-Assistent') }}</x-page.title>
        <a href="{{ route('customer.dashboard', $customer) }}" class="mt-1 inline-block text-sm text-gray-500 transition-colors hover:text-cerulean-600 dark:text-gray-400 dark:hover:text-cerulean-400">
            {{ $customer->name }} · {{ __('Zum Dashboard') }}
        </a>
    </div>

    @if ($finished)
        <x-panel polster="weit" class="mx-auto max-w-xl text-center">
            <div class="text-2xl font-CoconPro text-gray-900 dark:text-gray-100 mb-2">{{ __('Durchlauf abgeschlossen') }}</div>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                {{-- trans_choice, not Str::plural: that pluralises in English
                     and made "18 Bereiches". --}}
                {{ trans_choice(':n Bereich erfasst|:n Bereiche erfasst', count($run->completed_steps ?? []), ['n' => count($run->completed_steps ?? [])]) }},
                {{ __(':n übersprungen.', ['n' => count($run->skipped_steps ?? [])]) }}
            </p>

            @if (! empty($zusammenfassung))
                {{-- Was dieser Durchlauf angelegt hat, je Bereich mit Absprung in
                     die Liste (neuer Tab) - siehe DocumentationRun::created_records. --}}
                <div class="mb-6 rounded-lg bg-gray-50 p-4 text-left dark:bg-gray-700/40">
                    <div class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('In diesem Durchlauf erfasst') }}</div>
                    <div class="space-y-3">
                        @foreach ($zusammenfassung as $bereich)
                            <div wire:key="zus-{{ $loop->index }}">
                                <div class="mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    @if ($bereich['route'])
                                        <a href="{{ route($bereich['route'], $customer) }}" target="_blank" rel="noopener" class="hover:text-cerulean-600 dark:hover:text-cerulean-400">{{ $bereich['label'] }}</a>
                                    @else
                                        {{ $bereich['label'] }}
                                    @endif
                                    <span class="text-gray-400 dark:text-gray-500">({{ count($bereich['namen']) }})</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($bereich['namen'] as $name)
                                        <span class="rounded border border-gray-200 bg-white px-2 py-0.5 text-xs text-gray-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">{{ $name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex justify-center gap-3">
                <a href="{{ route('customer.dashboard', $customer) }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg font-DINPro-bold shadow-xs transition-colors focus:outline-hidden focus:ring-2 focus:ring-offset-2 px-4 py-2 text-sm bg-cerulean-600 text-white hover:bg-cerulean-700 focus:ring-cerulean-500">
                    {{ __('Zum Dashboard') }}
                </a>
                <x-input.button type="button" wire:click="restart" :label="__('Neuen Durchlauf starten')" color="gray" />
            </div>
        </x-panel>
    @elseif ($step)
        {{-- Fortschritt: schlanke segmentierte Leiste statt einzelner Pillen je Schritt
             (Muster aus der IPAM-Auslastungsleiste) - ein Segment je Schritt, Position in Worten. --}}
        @php
            $currentIndex = collect($steps)->search(fn ($s) => $s['key'] === $step['key']);
            // Bereiche in Reihenfolge, jeder mit seinen Schritten.
            $gruppen = collect($steps)->groupBy('group');
            $gruppenNamen = collect($steps)->pluck('group')->unique()->values();
            $done = $run->completed_steps ?? [];
            $skip = $run->skipped_steps ?? [];
        @endphp
        <div class="mb-6 mx-auto max-w-2xl">
            {{-- Bereiche als Kette statt achtzehn gleicher Striche: So sieht man,
                 wo im Ganzen man steht, nicht nur wie weit. Jeder Knoten führt zum
                 ersten Schritt seines Bereichs. --}}
            <ol class="flex items-start">
                @foreach ($gruppenNamen as $gi => $gname)
                    @php
                        $gschritte = $gruppen[$gname];
                        $gErledigt = $gschritte->every(fn ($s) => in_array($s['key'], $done, true) || in_array($s['key'], $skip, true));
                        $gAktiv = $gname === $step['group'];
                    @endphp
                    <li class="flex min-w-0 flex-1 flex-col items-center" wire:key="grp-{{ $gi }}">
                        <div class="flex w-full items-center">
                            <span class="h-0.5 flex-1 rounded {{ $loop->first ? 'opacity-0' : 'bg-gray-200 dark:bg-gray-700' }}"></span>
                            <button type="button" wire:click="gotoStep('{{ $gschritte->first()['key'] }}')" title="{{ __($gname) }}"
                                @class([
                                    'mx-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[11px] font-DINPro-bold transition-colors',
                                    'bg-cerulean-600 text-white ring-4 ring-cerulean-100 dark:ring-cerulean-900/50' => $gAktiv,
                                    'bg-cerulean-100 text-cerulean-700 hover:bg-cerulean-200 dark:bg-cerulean-900/40 dark:text-cerulean-300' => $gErledigt && ! $gAktiv,
                                    'bg-gray-100 text-gray-400 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-500' => ! $gAktiv && ! $gErledigt,
                                ])>
                                @if ($gErledigt && ! $gAktiv)
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                @else
                                    {{ $gi + 1 }}
                                @endif
                            </button>
                            <span class="h-0.5 flex-1 rounded {{ $loop->last ? 'opacity-0' : 'bg-gray-200 dark:bg-gray-700' }}"></span>
                        </div>
                        <span @class([
                            'mt-1.5 max-w-full truncate px-1 text-center text-[11px] leading-tight transition-colors',
                            'font-DINPro-bold text-gray-900 dark:text-gray-100' => $gAktiv,
                            'text-gray-400 dark:text-gray-500' => ! $gAktiv,
                        ])>{{ __($gname) }}</span>
                    </li>
                @endforeach
            </ol>

            {{-- Ein Gesamtbalken über alle Schritte - dieselbe Aussage wie der Zähler
                 daneben. Vorher stand hier ein Strich je Schritt der aktuellen Gruppe;
                 über die volle Breite gezogen sah das neben der Bereichskette darüber
                 wie eine zweite, widersprüchliche Leiste aus (halb gefüllt, aber "2/18"). --}}
            <div class="mt-3 flex items-center gap-3">
                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                    <div class="h-full rounded-full bg-cerulean-600 transition-all"
                        style="width: {{ round(($currentIndex + 1) / max(count($steps), 1) * 100) }}%"></div>
                </div>
                <span class="shrink-0 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">{{ __('Schritt :n von :total', ['n' => $currentIndex + 1, 'total' => count($steps)]) }}</span>
            </div>
        </div>

        <x-panel class="sm:p-6 mx-auto max-w-2xl">
            <div class="text-xs uppercase tracking-wide text-gray-400 dark:text-gray-500 mb-1">{{ __($step['group']) }}</div>
            <div class="text-xl font-CoconPro text-gray-900 dark:text-gray-100 mb-1">{{ __($step['label']) }}</div>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">{{ __($step['question']) }}</p>

            {{-- The site the following devices go to. Shown always, with the
                 chosen one marked: adding a second site silently made it the
                 site of the whole run, and every device of the next steps
                 landed there - with nothing on this step saying so. --}}
            @if ($step['key'] === 'site' && $existingSites->isNotEmpty())
                <div class="mb-5 space-y-1.5" wire:key="existing-sites">
                    <div class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Standort für diesen Durchlauf') }}</div>
                    <p class="mb-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Die Geräte der folgenden Schritte werden diesem Standort zugeordnet.') }}</p>
                    @foreach ($existingSites as $site)
                        <div @class([
                            'flex items-center justify-between rounded-lg border px-3 py-2',
                            'border-cerulean-300 bg-cerulean-50 dark:border-cerulean-700 dark:bg-cerulean-900/20' => $site->id === $run->site_id,
                            'border-gray-100 dark:border-gray-700' => $site->id !== $run->site_id,
                        ])>
                            <span class="text-sm text-gray-800 dark:text-gray-100">{{ $site->name }}</span>
                            @if ($site->id === $run->site_id)
                                <span class="text-xs font-semibold text-cerulean-700 dark:text-cerulean-300">{{ __('gewählt') }}</span>
                            @else
                                <button type="button" wire:click="selectSite({{ $site->id }})" class="text-sm text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">
                                    {{ __('Verwenden') }}
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($step['key'] !== 'site' && $run->site_id)
                <div class="mb-4 flex items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-sm dark:bg-gray-700/40">
                    <span class="text-gray-500 dark:text-gray-400">{{ __('Standort:') }}</span>
                    <span class="font-medium text-gray-800 dark:text-gray-100">{{ $run->site?->name }}</span>
                    <button type="button" wire:click="gotoStep('site')" class="ml-auto text-xs text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('ändern') }}</button>
                </div>
            @endif

            {{-- Beim Standort-Schritt stehen dieselben Eintraege schon oben in der
                 Auswahl "Vorhandenen Standort verwenden" - zweimal dieselbe Liste
                 untereinander sagt nichts Zusaetzliches. --}}
            @if ($entries->isNotEmpty() && $step['key'] !== 'site')
                {{-- Edit right here in the modal if the user may change it: most
                     steps through the config-driven ObjectModal component
                     ($imModal, event object-edit), 'network' through its own VLAN
                     modal NetworkQuickCreate ($netzModal, event vlan-edit).
                     Without the right to change, the entry leads on to its list
                     (new tab). --}}
                @php($imModal = array_key_exists($step['key'], config('forms')) && auth()->user()?->can($step['key'].'_update'))
                @php($netzModal = $step['key'] === 'network' && auth()->user()?->can('network_update'))
                @php($ziel = Route::has($step['key'].'.edit') ? $step['key'].'.edit' : ($step['key'].'.index'))
                @php($bearbeitbar = Route::has($ziel))

                {{-- Abgesetzte Flaeche mit Kacheln statt einer Zeilenliste: Was
                     schon erfasst ist, soll man ueberfliegen und nicht Zeile fuer
                     Zeile lesen. --}}
                <div class="mb-5 rounded-lg bg-gray-50 p-3 dark:bg-gray-700/40" wire:key="entries-{{ $step['key'] }}">
                    <div class="mb-2 flex flex-wrap items-baseline gap-x-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ __('Schon erfasst') }} ({{ $entries->count() }})

                        @if ($imModal || $netzModal)
                            <span class="font-normal normal-case tracking-normal text-gray-400 dark:text-gray-500">
                                {{ __('zum Bearbeiten anklicken') }}
                            </span>
                        @elseif ($bearbeitbar)
                            {{-- Der Durchlauf soll nicht verloren gehen, wenn man
                                 etwas nachtraegt - deshalb ein neuer Tab. --}}
                            <span class="font-normal normal-case tracking-normal text-gray-400 dark:text-gray-500">
                                {{ __('zum Nachtragen anklicken, öffnet die Liste in einem neuen Tab') }}
                            </span>
                        @endif
                    </div>

                    <div class="flex max-h-40 flex-wrap gap-1.5 overflow-y-auto">
                        @foreach ($entries as $entry)
                            @if ($imModal)
                                <button type="button" wire:key="entry-{{ $step['key'] }}-{{ $entry->id }}"
                                    wire:click="$dispatch('object-edit', { typ: '{{ $step['key'] }}', id: {{ $entry->id }} })"
                                    class="rounded border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 transition-colors hover:border-cerulean-400 hover:text-cerulean-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-cerulean-500 dark:hover:text-cerulean-300">
                                    {{ \App\Livewire\DocumentationWizard::bezeichnung($entry, $step['label_field']) }}
                                </button>
                            @elseif ($netzModal)
                                <button type="button" wire:key="entry-{{ $step['key'] }}-{{ $entry->id }}"
                                    wire:click="$dispatch('vlan-edit', { id: {{ $entry->id }} })"
                                    class="rounded border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 transition-colors hover:border-cerulean-400 hover:text-cerulean-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-cerulean-500 dark:hover:text-cerulean-300">
                                    {{ \App\Livewire\DocumentationWizard::bezeichnung($entry, $step['label_field']) }}
                                </button>
                            @elseif ($bearbeitbar)
                                <a href="{{ $ziel === $step['key'].'.edit' ? route($ziel, [$customer, $entry]) : route($ziel, $customer) }}" target="_blank" rel="noopener"
                                    class="rounded border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 transition-colors hover:border-cerulean-400 hover:text-cerulean-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-cerulean-500 dark:hover:text-cerulean-300">
                                    {{ \App\Livewire\DocumentationWizard::bezeichnung($entry, $step['label_field']) }}
                                </a>
                            @else
                                <span class="rounded border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                    {{ \App\Livewire\DocumentationWizard::bezeichnung($entry, $step['label_field']) }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                @if ($imModal)
                    {{-- Nur das Bearbeiten-Modal, ohne eigenen "Neu"-Knopf (der Assistent
                         legt selbst an). Faengt das oben ausgeloeste object-edit und
                         meldet nach dem Speichern object-saved; darauf rendert der
                         Assistent neu und die "Schon erfasst"-Liste ist aktuell. --}}
                    <livewire:object-modal :typ="$step['key']" :customer="$customer" :mitKnopf="false"
                        wire:key="wizard-objektformular-{{ $step['key'] }}" />
                @elseif ($netzModal)
                    {{-- Netzwerk hat sein eigenes VLAN-Modal. Faengt vlan-edit und
                         meldet nach dem Speichern vlan-created (darauf rendert der
                         Assistent neu, siehe objektGespeichert()). --}}
                    <livewire:network-quick-create :customer="$customer" :mitKnopf="false"
                        wire:key="wizard-netzformular" />
                @endif
            @endif

            @if (($step['requires'] ?? null) === 'operatingsystems' && empty($selectOptions['operating_system_id'] ?? null) && \App\Models\OperatingSystem::count() === 0)
                <div class="mb-5 p-3 rounded-lg bg-amber-50 text-amber-700 text-sm dark:bg-amber-900/20 dark:text-amber-400">
                    {{ __('Es ist noch kein Betriebssystem hinterlegt. Bitte zuerst unter') }}
                    <a href="{{ route('admin.operatingsystem.create') }}" class="underline" target="_blank">{{ __('Admin → Betriebssysteme') }}</a>
                    {{ __('eines anlegen.') }}
                </div>
            @endif

            {{-- Nach "Hinzufuegen" hat der Server das Formular geleert, der
                 Browser aber nicht: Livewire schuetzt Eingabefelder beim
                 Morphen, der getippte Name blieb stehen und ein zweiter Klick
                 legte denselben Eintrag noch einmal an. Siehe resetForm(). --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6"
                x-data
                {{-- $nextTick ist Pflicht, nicht Kosmetik: Livewire feuert dieses
                     Event, morpht das DOM aber gleich danach und stellt die als
                     "dirty" geschuetzten (gerade getippten) Eingaben wieder her -
                     sofort geleert waeren sie danach wieder voll. Erst nach dem
                     Morph leeren. --}}
                @wizard-form-cleared.window="$felderLeeren()"
                {{-- Enter in einem Textfeld fügt hinzu (kein Mausklick nötig); in
                     select/textarea bleibt Enter, was es ist. --}}
                x-on:keydown.enter.prevent="$event.target.matches('input') && $wire.save()"
                {{-- Beim Schrittwechsel ans erste Feld springen und nach oben
                     scrollen - siehe DocumentationWizard::dispatch('wizard-step'). --}}
                @wizard-step.window="$schrittZeigen()">
                @foreach ($step['fields'] as $field)
                    <div class="flex flex-col" wire:key="{{ $step['key'] }}-{{ $field['name'] }}">
                        <x-input.label for="wizard-{{ $field['name'] }}" :value="__($field['label'])" />

                        @if (($field['type'] ?? 'text') === 'select')
                            <x-input.select id="wizard-{{ $field['name'] }}" :name="$field['name']" wire:model.live="form.{{ $field['name'] }}" class="mt-1">
                                <option value="">— {{ __('bitte wählen') }} —</option>
                                @if (is_array($field['options'] ?? null))
                                    @foreach ($field['options'] as $value => $optionLabel)
                                        <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                                    @endforeach
                                @else
                                    @foreach (($selectOptions[$field['name']] ?? []) as $option)
                                        <option value="{{ $option->id }}">
                                            {{ $option->name ?? $option->description ?? ('VLAN ' . $option->vlanId) }}
                                        </option>
                                    @endforeach
                                @endif
                            </x-input.select>
                        @else
                            {{-- .live.blur, not .live.debounce: a debounced update
                                 still pending when "Hinzufügen" is clicked went out
                                 after the save and wrote the old text back into the
                                 emptied field - a second click created the same
                                 record again. Livewire does not cancel the timer.
                                 Blur fires before the click, so nothing trails it.
                                 Mask and CIDR ('sofort' in the config) fill each
                                 other when the field is left. --}}
                            <x-input.field id="wizard-{{ $field['name'] }}" :name="$field['name']" wire:model.live.blur="form.{{ $field['name'] }}"
                                type="{{ $field['type'] ?? 'text' }}" class="mt-1"
                                placeholder="{{ $field['placeholder'] ?? '' }}" />
                        @endif

                        <x-input.fehler :feld="'form.' . $field['name']" />
                    </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-input.button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save" :label="__('Hinzufügen')" />

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <button type="button" wire:click="previousStep" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        {{ __('Zurück') }}
                    </button>
                    <button type="button" wire:click="skipStep" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        {{ __('Überspringen') }}
                    </button>
                    {{-- Ganze Gruppe auf einmal weglassen, z. B. "keine Telefonie". --}}
                    <button type="button" wire:click="skipGroup" class="text-sm text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
                        title="{{ __('Alle offenen Schritte der Gruppe :gruppe überspringen', ['gruppe' => __($step['group'])]) }}">
                        {{ __('Gruppe überspringen') }}
                    </button>
                    <x-input.button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep" :label="__('Weiter')" color="gray" />
                </div>
            </div>

            {{-- Erstaufnahme vorzeitig beenden: der Durchlauf gilt als abgeschlossen,
                 das Dashboard schlägt den Assistenten danach nicht mehr vor. --}}
            <div class="mt-4 border-t border-gray-100 pt-3 text-right dark:border-gray-700">
                <x-loeschdialog aktion="finish" ton="neutral" symbol="info"
                    :frage="__('Erstaufnahme als erledigt markieren?')"
                    :hinweis="__('Das Dashboard schlägt den Assistenten danach nicht mehr vor.')"
                    :bestaetigen="__('Als erledigt markieren')">
                    <x-slot:ausloeser>
                        <button type="button" x-on:click="offen = true"
                            class="text-sm text-gray-400 hover:text-cerulean-600 dark:text-gray-500 dark:hover:text-cerulean-400">
                            {{ __('Als erledigt markieren') }}
                        </button>
                    </x-slot:ausloeser>
                </x-loeschdialog>
            </div>
        </x-panel>
    @endif

</div>
