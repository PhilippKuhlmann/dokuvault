{{-- Eigenstaendig: Wrapper haelt dieselbe zentrierte Spaltenbreite wie das
     Formular darueber (x-create.main), plus eigener Kartenrahmen.
     Eingebettet: beides faellt weg, der Block sitzt in der Karte des Formulars
     und bekommt statt des Rahmens nur Abstand - keine Trennlinie, die
     Ueberschrift trennt die Abschnitte schon. --}}
<div @class([
    'mx-auto max-w-3xl px-3' => ! $eingebettet,
    'px-5 sm:px-6' => $eingebettet && ! $randlos,
])>
<div @class([
    'my-3 p-5 sm:p-6 rounded-xl border border-gray-200 bg-white shadow-xs dark:bg-gray-800 dark:border-gray-700' => ! $eingebettet,
    'py-5' => $eingebettet,
])>
    {{-- Der Hinweis trennt diese Karte vom Formular darueber: Dort speichert ein
         Knopf am Ende, hier wirkt jede Verknuepfung sofort. --}}
    <div class="mb-1 flex flex-wrap items-baseline gap-x-3 gap-y-1">
        <div class="text-lg font-CoconPro text-chathams-blue-800 dark:text-gray-100">{{ __('Zugangsdaten') }}</div>
        <span class="rounded bg-cerulean-50 px-2 py-0.5 text-xs text-cerulean-700 dark:bg-cerulean-950 dark:text-cerulean-300">{{ __('speichert sofort') }}</span>
    </div>
    <div class="text-xs text-gray-500 dark:text-gray-400 mb-4">
        {{ __('Kennwörter und SSH-Schlüssel – derselbe Eintrag kann an mehreren Systemen hängen.') }}
    </div>

    @if ($entries->isNotEmpty())
        {{-- Die Spalte nur zeigen, wenn irgendwo etwas drinsteht: Sie ist fuer den
             Ausnahmefall gedacht, dass dasselbe Login an zwei Geraeten
             Verschiedenes bedeutet. Sonst wiederholt sie nur den Namen. --}}
        @php ($zeigeVerwendung = $entries->contains(fn ($e) => filled($e->note)))

        {{-- Nur wo ein Schluessel haengt: Bei reinen Kennwoertern waere die
             Spalte durchgehend leer. Sie ist das, was man mit
             "ssh-keygen -lf ~/.ssh/authorized_keys" auf dem Server vergleicht -
             erst damit laesst sich pruefen, ob das Dokumentierte noch stimmt. --}}
        @php ($zeigeFingerprint = $entries->contains(fn ($e) => $e->login->istSchluessel()))

        {{-- Eigener Scrollbereich: die Spalten passen auf 375 px nicht nebeneinander,
             und die ganze Seite soll deswegen nicht seitlich wandern. --}}
        <div class="overflow-x-auto mb-4">
        <table class="w-full min-w-104 text-sm">
            <thead class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700">
                <tr>
                    <th class="py-2 pr-4 text-left font-semibold">{{ __('Name') }}</th>
                    <th class="py-2 pr-4 text-left font-semibold">{{ __('Benutzername') }}</th>
                    <th class="py-2 pr-4 text-left font-semibold">{{ __('Kennwort') }}</th>
                    @if ($zeigeFingerprint)
                        <th class="py-2 pr-4 text-left font-semibold">{{ __('Fingerprint') }}</th>
                    @endif
                    @if ($zeigeVerwendung)
                        <th class="py-2 pr-4 text-left font-semibold">{{ __('Verwendung') }}</th>
                    @endif
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr wire:key="link-{{ $entry->id }}" class="border-b border-gray-50 last:border-0 dark:border-gray-700/50">
                        <td class="py-2 pr-4 text-gray-900 dark:text-gray-100">
                            @php ($istSchluessel = $entry->login->istSchluessel())
            {{-- Je Art in die eigene Liste: Beide werden im Modal bearbeitet,
                 eigene Bearbeiten-Seiten gibt es nicht mehr. --}}
                            @if ($istSchluessel && auth()->user()->can('sshkey_viewAny'))
                                <a href="{{ route('sshkey.index', $kunde) }}"
                                    class="text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">{{ $entry->login->name }}</a>
                            @elseif (! $istSchluessel && auth()->user()->can('logingeneral_viewAny'))
                                <a href="{{ route('logingeneral.index', $kunde) }}"
                                    class="text-cerulean-600 hover:text-cerulean-700 dark:text-cerulean-400">{{ $entry->login->name }}</a>
                            @else
                                {{ $entry->login->name }}
                            @endif

                            {{-- Ohne das Merkmal sieht man der Zeile nicht an, dass
                                 unter "Kennwort" eine Passphrase steht. --}}
                            @if ($istSchluessel)
                                <span class="ml-1 rounded bg-gray-100 px-1.5 py-0.5 align-middle text-[10px] font-semibold uppercase tracking-wide text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ __('SSH') }}</span>
                            @endif
                        </td>
                        <td class="py-2 pr-4 font-mono text-gray-600 dark:text-gray-300">{{ $entry->login->username ?: '—' }}</td>
                        <td class="py-2 pr-4">
                            @if ($entry->login->password)
                                <div class="flex items-center gap-2" x-data="{ show: false, copied: false }">
                                    <input x-ref="pw{{ $entry->id }}" aria-label="{{ __('Kennwort') }}" :type="show ? 'text' : 'password'" disabled
                                        value="{{ $entry->login->password }}"
                                        class="w-28 p-0 text-sm font-mono bg-transparent border-0 text-gray-900 dark:text-gray-100">
                                    <button type="button" tabindex="-1" x-on:click="show = !show"
                                        title="{{ $entry->login->istSchluessel() ? __('Passphrase anzeigen') : __('Kennwort anzeigen') }}"
                                        class="text-gray-400 hover:text-cerulean-600 dark:text-gray-500 dark:hover:text-gray-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button type="button" tabindex="-1" title="{{ __('Kennwort kopieren') }}"
                                        x-on:click="$kopieren($refs.pw{{ $entry->id }}.value)"
                                        class="text-gray-400 hover:text-cerulean-600 dark:text-gray-500 dark:hover:text-gray-300">
                                        <svg x-show="!copied" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" />
                                        </svg>
                                        <svg x-show="copied" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-green-600 dark:text-green-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </button>
                                </div>
                            @elseif ($entry->login->istSchluessel())
                                {{-- Ein Schluessel ohne Passphrase ist eine Aussage,
                                     kein fehlender Wert. --}}
                                <span class="text-gray-500 dark:text-gray-400">{{ __('ohne Passphrase') }}</span>
                            @else
                                <span class="text-gray-500 dark:text-gray-400">—</span>
                            @endif
                        </td>
                        @if ($zeigeFingerprint)
                            <td class="py-2 pr-4">
                                @if ($entry->login->istSchluessel())
                                    <x-fingerprint :value="$entry->login->fingerprint" />
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">—</span>
                                @endif
                            </td>
                        @endif
                        @if ($zeigeVerwendung)
                            <td class="py-2 pr-4 text-gray-600 dark:text-gray-300">{{ $entry->note ?: '—' }}</td>
                        @endif
                        <td class="py-2 text-right">
                            {{-- Neutral: Der Login bleibt, die Verknuepfung ist schnell wieder gesetzt. --}}
                            <x-loeschdialog :aktion="'detach('.$entry->id.')'" ton="neutral" symbol="link"
                                :frage="__('Verknüpfung lösen?')"
                                :hinweis="__('Der Login-Eintrag selbst bleibt bestehen.')"
                                :bestaetigen="__('Lösen')">
                                <x-slot:ausloeser>
                                    <button type="button" x-on:click="offen = true"
                                        class="text-red-600 hover:text-red-700 text-sm">{{ __('Lösen') }}</button>
                                </x-slot:ausloeser>
                            </x-loeschdialog>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ __('Noch keine Zugangsdaten verknüpft.') }}</div>
    @endif

    {{-- Eingabebereich wie bei "Weitere IP-Adressen" und "Scan-Ziele":
         gestrichelt abgesetzt, oben der Umschalter, darunter ein Raster. Vorher
         stand alles in einer Zeile mit einem Textlink "oder neu anlegen" - im
         Modal brachen die Felder unregelmaessig um. --}}
    <div class="rounded-lg border border-dashed border-gray-200 p-3 dark:border-gray-600">
        <div class="mb-3 inline-flex rounded-lg border border-gray-200 p-0.5 dark:border-gray-600" role="tablist">
            <button type="button" wire:click="$set('neu', false)" role="tab" aria-selected="{{ $neu ? 'false' : 'true' }}"
                @class([
                    'rounded-md px-3 py-1 text-xs transition-colors',
                    'bg-cerulean-500 text-white' => ! $neu,
                    'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700' => $neu,
                ])>{{ __('Vorhandenes verknüpfen') }}</button>
            <button type="button" wire:click="$set('neu', true)" role="tab" aria-selected="{{ $neu ? 'true' : 'false' }}"
                @class([
                    'rounded-md px-3 py-1 text-xs transition-colors',
                    'bg-cerulean-500 text-white' => $neu,
                    'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700' => ! $neu,
                ])>{{ __('Neues anlegen') }}</button>
        </div>

        {{-- wire:key auf beiden Rastern: sonst verwendet Livewire beim Umschalten
             dieselben Input-Elemente weiter und haengt sie an ein anderes wire:model. --}}
        @unless ($neu)
            {{-- Vorhandenes Login anhaengen. Der haeufige Fall: das root-Kennwort gibt es schon. --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" wire:key="anhaengen">
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-login" :value="__('Vorhandenes Login')" />
                    <x-input.select id="credential-login" name="login_id" wire:model.live="login_id" class="mt-1 w-full">
                        <option value="">{{ __('— bitte wählen —') }}</option>
                        {{-- Benutzername nur anhaengen, wenn der Name ihn nicht schon nennt:
                             umgezogene Geraete-Logins heissen bereits "NAS-01 (admin)". --}}
                        @foreach (['password' => __('Kennwörter'), 'sshkey' => __('SSH-Schlüssel')] as $art => $ueberschrift)
                            @if (($logins[$art] ?? collect())->isNotEmpty())
                                <optgroup label="{{ $ueberschrift }}">
                                    @foreach ($logins[$art] as $login)
                                        <option value="{{ $login->id }}">{{ $login->name }}{{ $login->username && ! str_contains($login->name, $login->username) ? ' ('.$login->username.')' : '' }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </x-input.select>
                    <x-input.fehler feld="login_id" />
                </div>
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-note" :value="__('Abweichende Verwendung (optional)')" />
                    <x-input.text id="credential-note" wire:model.live.blur="note" type="text" class="mt-1 w-full" :placeholder="__('z. B. Serielle Konsole')" />
                </div>
                <div class="flex justify-end sm:col-span-2">
                    <x-input.button type="button" size="feld" wire:click="attach" :label="__('Verknüpfen')" />
                </div>
            </div>
        @else
            {{-- Neues Login anlegen und in einem Rutsch anhaengen, damit man fuer den
                 ersten Eintrag nicht die Seite verlassen muss. --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" wire:key="neu-anlegen">
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-name" :value="__('Name')" />
                    <x-input.text id="credential-name" feld="name" wire:model.live.blur="name" type="text" class="mt-1 w-full" :placeholder="__('z. B. Linux root')" />
                    <x-input.fehler feld="name" />
                </div>
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-new-note" :value="__('Abweichende Verwendung (optional)')" />
                    <x-input.text id="credential-new-note" wire:model.live.blur="note" type="text" class="mt-1 w-full" :placeholder="__('z. B. Serielle Konsole')" />
                </div>
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-username" :value="__('Benutzername')" />
                    <x-input.text id="credential-username" wire:model.live.blur="username" type="text" class="mt-1 w-full" placeholder="root" />
                </div>
                <div class="flex min-w-0 flex-col">
                    <x-input.label for="credential-password" :value="__('Kennwort')" />
                    <x-input.text id="credential-password" wire:model.live.blur="password" type="text" class="mt-1 w-full font-mono" />
                </div>
                <div class="flex justify-end sm:col-span-2">
                    <x-input.button type="button" size="feld" wire:click="create" :label="__('Anlegen und verknüpfen')" />
                </div>
            </div>
        @endunless
    </div>
</div>
</div>
