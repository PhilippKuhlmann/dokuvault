{{-- Knopf plus Modal fuer jeden Typ aus config/forms.php.

     Aufbau und Knopfleiste folgen dem VLAN-Modal: Loeschen links abgesetzt,
     Abbrechen und Speichern rechts, die Rueckfrage ersetzt die Felder. --}}
<div class="inline">
    @if ($mitKnopf)
        @can($typ.'_create')
            <button type="button" wire:click="neu"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-cerulean-600 text-white text-sm font-DINPro-bold shadow-xs hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('Neu') }}
            </button>
        @endcan
    @endif

    @if ($offen)
        {{-- Beim Oeffnen ins erste Feld springen (nicht bei der Loeschen-Rueckfrage,
             die hat kein Eingabefeld); Cmd/Strg+Enter speichert ohne Mausweg.
             Bei einer Auswahl der sichtbare Knopf (role=combobox), nicht das
             versteckte <select>: Das oeffnet die Liste beim Fokus, und sie
             stand beim Oeffnen jedes Dialogs mit Standort aufgeklappt da. --}}
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            x-init="$fokusErstesFeld()"
            x-on:keydown.escape.window="$wire.cancel()"
            x-on:keydown.meta.enter.prevent="$wire.save()"
            x-on:keydown.ctrl.enter.prevent="$wire.save()">

            @php
                // Die Breite richtet sich nach dem, was drinsteht: Ein
                // Formular mit zwei Feldern braucht keine halbe Bildschirm-
                // breite, die Bloecke schon - Zugangsdaten und IP-Adressen sind
                // Tabellen mit vier Spalten und standen in max-w-md
                // ineinandergequetscht.
                //
                // 'breit' geht darueber hinaus und ist die Ausnahme: Wo das
                // Formular selbst fast nichts enthaelt, ist der Block der
                // eigentliche Inhalt und bekommt den Platz (FTP-Server: zwei
                // Felder, darunter die Zugangsdaten).
                $breite = match (true) {
                    $spalten > 1 => 'max-w-3xl',
                    $mehrzeiligeFelder => 'max-w-3xl',
                    $breitesModal && $bearbeiteId => 'max-w-3xl',
                    $mitBloecken && $bearbeiteId => 'max-w-2xl',
                    default => 'max-w-md',
                };
            @endphp
            <div role="dialog" aria-modal="true" aria-label="{{ $bearbeiteId ? __($einzahl).' '.__('bearbeiten') : __('Neu').': '.__($einzahl) }}"
                class="max-h-[90vh] w-full {{ $breite }} overflow-y-auto rounded-xl border border-gray-200 bg-white px-5 pt-5 text-left shadow-lg dark:border-gray-700 dark:bg-gray-800">

                @unless ($loeschenGefragt)
                    <div class="mb-4 text-lg font-CoconPro text-chathams-blue-800 dark:text-gray-100">
                        {{ $bearbeiteId ? __($einzahl).' '.__('bearbeiten') : __('Neu').': '.__($einzahl) }}
                    </div>

                    {{-- Zwei Spalten, wo es viele Felder sind: Zwanzig Eingaben untereinander
                         ergeben eine Scrollstrecke, bei der man den Anfang aus den
                         Augen verliert. Felder mit 'breit' spannen ueber beide. --}}
                    <div @class([
                        'gap-x-4 gap-y-3',
                        'flex flex-col' => $spalten === 1,
                        'grid grid-cols-1 sm:grid-cols-2' => $spalten > 1,
                    ])>
                        @php
                            $vorherigeGruppe = null;
                        @endphp
                        @foreach ($felder as $feld)
                            {{-- Technische Felder wie "hidden" gehoeren ins
                                 Formular, aber nicht vor die Augen: Sie werden
                                 beim Bearbeiten geladen und beim Speichern
                                 unveraendert zurueckgeschrieben. --}}
                            @continue($feld['type'] === 'versteckt')

                            {{-- 'gruppe' ist optional - nur Formulare mit vielen
                                 Feldern (etwa Server) setzen es. Ohne den Key
                                 aendert sich am Rendering nichts, die anderen
                                 Typen bleiben unberuehrt. --}}
                            @if (! empty($feld['gruppe']) && $feld['gruppe'] !== $vorherigeGruppe)
                                <div @class(['sm:col-span-2' => $spalten > 1])>
                                    <div @class([
                                        'text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400',
                                        'border-t border-gray-100 pt-3 dark:border-gray-700' => $vorherigeGruppe !== null,
                                    ])>
                                        {{ __($feld['gruppe']) }}
                                    </div>
                                </div>
                                @php
                                    $vorherigeGruppe = $feld['gruppe'];
                                @endphp
                            @endif
                            <div wire:key="feld-{{ $feld['name'] }}"
                                @class([
                                    'flex flex-col',
                                    'sm:col-span-2' => $spalten > 1 && ($feld['breit'] ?? false),
                                ])
                                {{-- Felder, die nur zu einer Bauform gehoeren: Ein
                                     Standserver hat keine Einbautiefe. --}}
                                @if (! empty($feld['sichtbar_wenn']))
                                    @php
                                        // Mehrere Bedingungen werden mit UND verknuepft: Der
                                        // Standort einer VM erscheint erst, wenn weder Host
                                        // noch Cluster gesetzt sind.
                                        //
                                        // Ein Freitextfeld wie der Hersteller wird verglichen,
                                        // nicht auf Gleichheit geprueft: "Securepoint GmbH" ist
                                        // dasselbe wie "Securepoint".
                                        //
                                        // 'leer': sichtbar, solange das andere Feld nichts
                                        // enthaelt - der Standort einer VM eruebrigt sich,
                                        // sobald ein Host gewaehlt ist, der seinen eigenen
                                        // mitbringt.
                                        $ausdruck = collect($feld['sichtbar_wenn'])
                                            ->map(fn ($erwartet, $anderesFeld) => match (true) {
                                                is_array($erwartet) && isset($erwartet['enthaelt']) => "(\$wire.form.{$anderesFeld} || '').toLowerCase().includes('".strtolower($erwartet['enthaelt'])."')",
                                                is_array($erwartet) && isset($erwartet['leer']) => "! \$wire.form.{$anderesFeld}",
                                                default => "\$wire.form.{$anderesFeld} === '{$erwartet}'",
                                            })
                                            ->implode(' && ');
                                    @endphp
                                    {{-- Unescaped, weil der Ausdruck JavaScript ist und aus
                         config/forms.php stammt, nicht aus einer Eingabe. Mit
                         {{ }} wuerden die Anfuehrungszeichen zu &#039; und der
                         Vergleich schluege immer fehl. --}}
                    x-show="{!! $ausdruck !!}"
                                    x-cloak
                                @endif>
                                {{-- The prefix keeps them apart from the ids of the
                                     components embedded in this window. --}}
                                @php ($inputId = 'form-'.$feld['name'])
                                @unless (in_array($feld['type'], ['dienste', 'einheit', 'raum']))
                                    <x-input.label :for="$inputId" :value="__($feld['label'])" />
                                @endunless

                                @if ($feld['type'] === 'standort')
                                    <x-input.select :id="$inputId" :name="$feld['name']" :feld="'form.'.$feld['name']" wire:model.live="form.{{ $feld['name'] }}" class="mt-1">
                                        <option value="">— {{ __('bitte wählen') }} —</option>
                                        @foreach ($sites as $site)
                                            <option value="{{ $site->id }}">{{ $site->name }}</option>
                                        @endforeach
                                    </x-input.select>
                                @elseif ($feld['type'] === 'raum')
                                    {{-- Optional. The list follows the chosen site; a missing
                                         room is added right here, without leaving the form. --}}
                                    <div class="flex items-baseline justify-between gap-2">
                                        @if ($newRoom === null)
                                            <x-input.label :for="$inputId" :value="__($feld['label'])" />
                                        @else
                                            <x-input.label for="new-room" :value="__('Neuer Raum')" />
                                        @endif
                                        @can('room_create')
                                            @if ($newRoom !== null)
                                                <button type="button" wire:click="$set('newRoom', null)"
                                                    class="text-xs text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">{{ __('Abbrechen') }}</button>
                                            @elseif (filled($form['site_id'] ?? null))
                                                <button type="button" wire:click="$set('newRoom', '')"
                                                    class="text-xs text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">{{ __('Neuer Raum') }}</button>
                                            @endif
                                        @endcan
                                    </div>
                                    @if ($newRoom !== null)
                                        <div class="mt-1 flex gap-2" wire:key="new-room">
                                            <x-input.text id="new-room" feld="newRoom" wire:model="newRoom" wire:keydown.enter.prevent="addRoom"
                                                type="text" :placeholder="__('z. B. Serverraum')" class="min-w-0 flex-1" x-init="$el.focus()" />
                                            <button type="button" wire:click="addRoom"
                                                class="shrink-0 rounded-lg border border-cerulean-600 px-3 text-sm text-cerulean-600 transition-colors hover:bg-cerulean-50 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 dark:border-cerulean-400 dark:text-cerulean-400 dark:hover:bg-gray-700">{{ __('Anlegen') }}</button>
                                        </div>
                                        <x-input.fehler feld="newRoom" />
                                    @else
                                        {{-- The key follows the site: the select decides once, when
                                             it is built, whether its list gets a search field. --}}
                                        <div wire:key="rooms-{{ $form['site_id'] ?? '' }}-{{ $rooms->count() }}">
                                            <x-input.select :id="$inputId" :name="$feld['name']" :feld="'form.'.$feld['name']" wire:model.live="form.{{ $feld['name'] }}" class="mt-1">
                                                <option value="">— {{ match (true) {
                                                    blank($form['site_id'] ?? null) => __('erst Standort wählen'),
                                                    $rackRoom !== null => __('wie der Schrank: :raum', ['raum' => $rackRoom]),
                                                    default => __('kein Raum'),
                                                } }} —</option>
                                                @foreach ($rooms as $room)
                                                    <option value="{{ $room->id }}">{{ $room->label() }}</option>
                                                @endforeach
                                            </x-input.select>
                                        </div>
                                    @endif
                                @elseif ($feld['type'] === 'dienste')
                                    {{-- Dieselbe Auswahl wie auf der Seite: Kacheln,
                                         Katalog aus der Administration, Freitext.
                                         Sie meldet jede Aenderung an Livewire, statt
                                         ein verstecktes Formularfeld zu fuellen. --}}
                                    <x-create.dienste :default="$form[$feld['name']] ?? ''"
                                        wire-model="form.{{ $feld['name'] }}" />
                                @elseif ($feld['type'] === 'optionen')
                                    {{-- Feste Liste aus config/custom.php, etwa die
                                         Bauform eines Servers. --}}
                                    @php ($auswahlwerte = $feld['werte'] ?? config($feld['quelle']))
                                    {{-- Ist nichts gespeichert, zeigt eine Auswahl ohne
                                         passenden Eintrag ihren ersten an - beim
                                         AD-Status stand dann "Aktiv" im Fenster,
                                         waehrend die Liste "—" zeigte und in der
                                         Datenbank NULL stand. Ein eigener Eintrag
                                         sagt stattdessen, dass es niemand weiss. --}}
                                    @php ($wertBekannt = in_array(
                                        (string) ($form[$feld['name']] ?? ''),
                                        array_map('strval', array_keys($auswahlwerte)),
                                        true
                                    ))
                                    <x-input.select :id="$inputId" :name="$feld['name']" :feld="'form.'.$feld['name']" wire:model.live="form.{{ $feld['name'] }}" class="mt-1">
                                        @unless ($wertBekannt)
                                            <option value="">— {{ __('unbekannt') }} —</option>
                                        @endunless
                                        @foreach ($auswahlwerte as $wert => $beschriftung)
                                            <option value="{{ $wert }}">{{ __($beschriftung) }}</option>
                                        @endforeach
                                    </x-input.select>
                                @elseif ($feld['type'] === 'einheit')
                                    {{-- Zahl mit fester Einheit dahinter, etwa
                                         "250 | Mbit/s". Die Einheit ist
                                         Beschriftung, kein Eingabewert. --}}
                                    <x-create.einheit :label="__($feld['label'])" :name="$feld['name']"
                                        :einheit="$feld['einheit']" wire-model="form.{{ $feld['name'] }}" />
                                @elseif ($feld['type'] === 'datei')
                                    <x-input.file :id="$inputId" wire:model="datei" />

                                    {{-- Was schon hinterlegt ist: Ohne diesen
                                         Hinweis weiss man beim Bearbeiten nicht,
                                         ob ueberhaupt eine Datei da ist - und
                                         ueberschreibt sie womoeglich blind. --}}
                                    @if ($objekt?->{$feld['pfad_feld']})
                                        <span class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            {{ __('Hinterlegt:') }}
                                            {{ $objekt->{$feld['name_feld']} ?: basename($objekt->{$feld['pfad_feld']}) }}
                                            — {{ __('eine neue Datei ersetzt sie') }}
                                        </span>
                                    @endif

                                    <div wire:loading wire:target="datei" class="mt-1 text-xs text-cerulean-600 dark:text-cerulean-400">
                                        {{ __('Datei wird übertragen …') }}
                                    </div>

                                    <x-input.fehler feld="datei" />
                                @elseif ($feld['type'] === 'schalter')
                                    <label class="mt-1 inline-flex items-center gap-2">
                                        <input type="checkbox" id="{{ $inputId }}" {{ \App\Support\FieldError::attributes($errors, 'form.'.$feld['name']) }} wire:model.live="form.{{ $feld['name'] }}"
                                            class="rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700" />
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('Ja') }}</span>
                                    </label>
                                @elseif ($feld['type'] === 'host' && ($feld['mehrfach'] ?? false))
                                    {{-- Several machines, e.g. the domain controllers:
                                         looks like the single select below, but ticks. --}}
                                    <x-input.mehrfachauswahl :id="$inputId" :optionen="$hosts" :feld="'form.'.$feld['name']"
                                        wire:model="form.{{ $feld['name'] }}" class="mt-1 w-full" />
                                @elseif ($feld['type'] === 'verknuepfung')
                                    {{-- Many-to-many, e.g. the groups of an AD user. --}}
                                    <x-input.mehrfachauswahl :id="$inputId" :optionen="$verknuepfungen[$feld['name']] ?? []" :feld="'form.'.$feld['name']"
                                        wire:model="form.{{ $feld['name'] }}" class="mt-1 w-full" />
                                @elseif ($feld['type'] === 'host')
                                    <x-input.select :id="$inputId" :name="$feld['name']" :feld="'form.'.$feld['name']" wire:model.live="form.{{ $feld['name'] }}" class="mt-1 w-full">
                                        <option value="">— {{ __('keiner') }} —</option>
                                        @foreach ($hosts as $schluessel => $beschriftung)
                                            <option value="{{ $schluessel }}">{{ $beschriftung }}</option>
                                        @endforeach
                                    </x-input.select>
                                @elseif ($feld['type'] === 'auswahl')
                                    <x-input.select :id="$inputId" :name="$feld['name']" :feld="'form.'.$feld['name']" wire:model.live="form.{{ $feld['name'] }}" class="mt-1 w-full">
                                        <option value="">— {{ __('bitte wählen') }} —</option>
                                        @foreach (($auswahlen[$feld['name']] ?? []) as $id => $beschriftung)
                                            <option value="{{ $id }}">{{ $beschriftung }}</option>
                                        @endforeach
                                    </x-input.select>
                                @elseif ($feld['type'] === 'mehrzeilig')
                                    {{-- Werte, die keine Zeile sind, etwa ein
                                         SSH-Schluessel. --}}
                                    <x-input.textarea :id="$inputId" wire:model.live.blur="form.{{ $feld['name'] }}"
                                        :rows="$feld['zeilen'] ?? 3"
                                        :placeholder="$feld['platzhalter'] ?? ''" class="mt-1" />
                                @else
                                    {{-- Hersteller und Modell werden bei Geraeten
                                         mit Frontblende ohne Platzhalter
                                         gezeigt; der Block unten meldet beim
                                         Verlassen des Felds, ob es zu dieser
                                         Schreibweise schon ein Bild gibt.
                                         .live.blur statt .live.debounce: Ein
                                         noch ausstehender verzoegerter Abgleich
                                         ging nach dem Speichern raus und
                                         schrieb den alten Wert zurueck. --}}
                                    @if ($mitModellbild && in_array($feld['name'], ['manufacturer', 'model'], true))
                                        <x-input.text :id="$inputId" :feld="'form.'.$feld['name']" wire:model.live.blur="form.{{ $feld['name'] }}"
                                            type="{{ $feld['type'] }}" class="mt-1" />
                                    @else
                                        <x-input.text :id="$inputId" :feld="'form.'.$feld['name']" wire:model.live.blur="form.{{ $feld['name'] }}"
                                            type="{{ $feld['type'] }}" :placeholder="$feld['platzhalter'] ?? ''" class="mt-1" />
                                    @endif
                                @endif

                                <x-input.fehler :feld="'form.'.$feld['name']" />

                                {{-- Vorherige Kennwoerter. Der Fall dahinter: Jemand
                                     hat falsch geaendert, und man braucht das alte
                                     zurueck. Der Wert wird erst auf Klick geholt. --}}
                                @if (! empty($verlauf[$feld['name']]))
                                    <div class="mt-1.5">
                                        @if (isset($gezeigterVerlauf[$feld['name']]))
                                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-2.5 dark:border-gray-600 dark:bg-gray-900/40">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300">{{ __('Bisherige Kennwörter') }}</span>
                                                    <button type="button" wire:click="hideHistory('{{ $feld['name'] }}')"
                                                        class="text-xs text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">{{ __('verbergen') }}</button>
                                                </div>
                                                <div class="mt-1.5 space-y-1.5">
                                                    @foreach ($gezeigterVerlauf[$feld['name']] as $eintrag)
                                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                                            <x-password :value="$eintrag['wert']" width="w-40" />
                                                            <span class="text-xs text-gray-500 dark:text-gray-400" title="{{ $eintrag['wann'] }}">
                                                                {{ $eintrag['seit'] }}@if ($eintrag['wer']) · {{ $eintrag['wer'] }}@endif
                                                            </span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <button type="button" wire:click="showHistory('{{ $feld['name'] }}')"
                                                class="text-xs text-gray-500 hover:text-cerulean-600 dark:text-gray-400 dark:hover:text-cerulean-400">
                                                {{ __('Zuletzt geändert') }} {{ $verlauf[$feld['name']]['zuletzt'] }} —
                                                <span class="underline">{{ trans_choice('{1}vorheriges Kennwort anzeigen|[2,*]:anzahl vorherige anzeigen', $verlauf[$feld['name']]['anzahl'], ['anzahl' => $verlauf[$feld['name']]['anzahl']]) }}</span>
                                            </button>
                                            @error('verlauf.'.$feld['name'])
                                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                            @enderror
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($mitModellbild)
                        {{-- Ein Foto der Frontblende - fuer das Modell, nicht
                             fuer dieses eine Geraet. Deshalb der Hinweis:
                             Wer es hier hinterlegt, hinterlegt es fuer jeden
                             Kunden, bei dem dasselbe Geraet steht. --}}
                        <div class="mt-4 border-t border-gray-200 pt-3 dark:border-gray-700">
                            <x-input.label for="modellbild" :value="__('Bild der Frontblende')" />

                            <div class="mt-1 flex flex-wrap items-start gap-4">
                                <x-input.file id="modellbild" wire:model="modellbild"
                                    accept="{{ collect(config('custom.bild_formate'))->map(fn ($e) => '.'.$e)->join(',') }}" />

                                @if ($modell?->imageUrl())
                                    {{-- Im Seitenverhaeltnis einer Blende, nicht in
                                         einem festen Kasten: Sonst schwebt ein
                                         1-HE-Geraet als duenner Streifen in der
                                         Mitte einer leeren Flaeche. --}}
                                    <figure class="w-48">
                                        <img src="{{ $modell->imageUrl() }}" alt=""
                                            style="aspect-ratio: 1086 / {{ 100 * max(1, (int) $modell->height_units) }};"
                                            class="w-full rounded border border-gray-300 bg-gray-100 object-contain dark:border-gray-600 dark:bg-gray-900">
                                        <figcaption class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">
                                            {{ __('Hinterlegt für') }} {{ $modell->bezeichnung() }} —
                                            {{ __('ein neues Bild ersetzt es') }}
                                        </figcaption>
                                    </figure>
                                @endif

                                {{-- Waehrend die Runde laeuft, steht die Meldung
                                     von der vorigen Schreibweise noch da. Ein
                                     stiller Hinweis ist ehrlicher als eine
                                     Auskunft, die gerade veraltet. --}}
                                <span wire:loading wire:target="form.manufacturer, form.model"
                                    class="self-center text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('wird geprüft …') }}
                                </span>
                            </div>

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Das Bild gehört zum Modell, nicht zu diesem Gerät: Es erscheint überall dort, wo Hersteller und Modell übereinstimmen — auch bei anderen Kunden. Gepflegt wird es im Adminbereich unter „Auswahlmenüs → Gerätemodelle".') }}
                            </p>

                            <div wire:loading wire:target="modellbild" class="mt-1 text-xs text-cerulean-600 dark:text-cerulean-400">
                                {{ __('Datei wird übertragen …') }}
                            </div>

                            <x-input.fehler feld="modellbild" />
                        </div>
                    @endif

                    @if ($erzeugerLabel)
                        {{-- Fuellt Felder, speichert aber nicht: Erst der
                             Speichern-Knopf legt an. Beim Bearbeiten wird
                             nachgefragt, sonst ist ein dokumentierter
                             Schluessel mit einem Klick weg. --}}
                        <div class="mt-3 flex items-center gap-3">
                            {{-- Zwei Varianten statt einer mit @if in den
                                 Attributen: Ein @if innerhalb eines
                                 Komponenten-Tags uebersetzt Blade nicht - der
                                 Tag stand woertlich im HTML. Und beim Anlegen
                                 gibt es nichts zu ueberschreiben, also auch
                                 nichts zu fragen. --}}
                            @if ($bearbeiteId)
                                <x-loeschdialog aktion="generate" ton="neutral" symbol="info"
                                    :frage="__('Vorhandene Werte überschreiben?')"
                                    :hinweis="__('Gespeichert wird erst mit „Speichern“.')"
                                    :bestaetigen="__('Überschreiben')">
                                    <x-slot:ausloeser>
                                        <x-input.button type="button" size="feld" color="gray" x-on:click="offen = true"
                                            :label="__($erzeugerLabel)" />
                                    </x-slot:ausloeser>
                                </x-loeschdialog>
                            @else
                                <x-input.button type="button" size="feld" color="gray" wire:click="generate"
                                    :label="__($erzeugerLabel)" />
                            @endif
                            <span wire:loading wire:target="generate" class="text-xs text-cerulean-600 dark:text-cerulean-400">
                                {{ __('wird erzeugt …') }}
                            </span>
                        </div>
                    @endif

                    @if ($mitBloecken)
                        @if ($bearbeiteId)
                            {{-- Eigene Livewire-Bloecke mit eigenem Speichern -
                                 deshalb ausserhalb der Felder darueber. --}}
                            {{-- Keine Trennlinien zwischen den Bloecken: Jeder
                                 traegt eine Ueberschrift, das trennt genug. --}}
                            <div class="mt-1">
                                @if ($mitIpAdressen)
                                    <livewire:device-ip-addresses :model="$objekt" :customer="$kunde" eingebettet randlos
                                        :key="'ip-'.$typ.'-'.$objekt->id" />
                                @endif
                                @if ($mitZugangsdaten)
                                    <livewire:device-credentials :model="$objekt" :customer="$kunde" eingebettet randlos
                                        :key="'zug-'.$typ.'-'.$objekt->id" />
                                @endif
                                @if ($mitScanZielen)
                                    <livewire:scan-targets :model="$objekt" :customer="$kunde" eingebettet randlos
                                        :key="'scan-'.$typ.'-'.$objekt->id" />
                                @endif
                            </div>
                        @else
                            {{-- Beim Anlegen haengt noch nichts am Objekt. Der Hinweis
                                 stand auch im alten Formular, damit das Fehlen nicht
                                 wie ein Mangel aussieht. --}}
                            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                @if ($mitScanZielen)
                                    {{ __('IP-Adressen, Zugangsdaten und Scan-Ziele lassen sich eintragen, sobald der Eintrag angelegt ist.') }}
                                @elseif ($mitIpAdressen && $mitZugangsdaten)
                                    {{ __('IP-Adressen und Zugangsdaten lassen sich eintragen, sobald der Eintrag angelegt ist.') }}
                                @elseif ($mitIpAdressen)
                                    {{ __('IP-Adressen lassen sich eintragen, sobald der Eintrag angelegt ist.') }}
                                @else
                                    {{ __('Zugangsdaten lassen sich eintragen, sobald der Eintrag angelegt ist.') }}
                                @endif
                            </p>
                        @endif
                    @endif
                @endunless

                @if ($loeschenGefragt)
                    {{-- Die Rueckfrage ersetzt die Felder, statt unter ihnen zu
                         haengen: Bei vielen Feldern stand sie sonst ausserhalb
                         des Sichtbereichs. --}}
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-900/20">
                        <div class="text-sm font-medium text-red-800 dark:text-red-300">
                            {{ __($einzahl) }} {{ __('löschen?') }}
                        </div>
                        <p class="mt-1 text-xs text-red-700/80 dark:text-red-400/80">
                            {{ __('Der Eintrag landet im Papierkorb und lässt sich von dort wiederherstellen.') }}
                        </p>

                        <div class="mt-4 flex justify-end gap-2">
                            <x-input.button type="button" color="gray"
                                wire:click="$set('loeschenGefragt', false)" :label="__('Abbrechen')" />
                            <x-input.button type="button" color="red" wire:click="delete" :label="__('Löschen')" />
                        </div>
                    </div>
                @else
                    {{-- Am unteren Rand haften: Mit den Bloecken fuer IP-Adressen und
                         Zugangsdaten wird das Modal so hoch, dass Speichern sonst
                         ausserhalb des Bildes liegt und erst gescrollt werden muss.
                         Der eigene Hintergrund verhindert, dass Felder darunter
                         durchscheinen. --}}
                    <div class="sticky bottom-0 -mx-5 mt-5 flex flex-wrap items-center justify-end gap-2 rounded-b-xl border-t border-gray-100 bg-white px-5 py-4 dark:border-gray-700 dark:bg-gray-800">
                        @if ($bearbeiteId)
                            <div class="mr-auto flex flex-wrap items-center gap-2">
                                @can($typ.'_delete')
                                    <x-input.button type="button" color="red"
                                        wire:click="$set('loeschenGefragt', true)" :label="__('Löschen')" />
                                @endcan

                                {{-- Rarely needed, so here and not on the card: a server
                                     that is in truth a VM. The page says what moves. --}}
                                @if ($typ === 'server')
                                    @can('server_delete')
                                        <x-input.linkbutton color="gray" :link="route('server.to-vm', [\App\Models\Customer::find($customerId), $bearbeiteId])" :label="__('In VM umwandeln…')" />
                                    @endcan
                                @endif
                            </div>
                        @endif

                        {{-- abbrechen() statt offen=false: sonst bleibt bearbeiteId stehen
                             und das naechste "Neu" oeffnet das Bearbeiten-Modal. --}}
                        <x-input.button type="button" color="gray" wire:click="cancel" :label="__('Abbrechen')" />
                        <x-input.button type="button" wire:click="save"
                            :label="$bearbeiteId ? __('Speichern') : __('Anlegen')" />
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
