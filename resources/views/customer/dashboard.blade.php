<x-app-layout :$customer>
    <div class="p-3 sm:p-5">

        {{-- flex-wrap: on a phone the name, the PDF button and "neu erstellen"
             do not fit in one row - the button broke into two lines and the
             link ran out of the screen. Now the PDF block moves below the
             name when the row is too narrow. --}}
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 mb-5">
            <x-page.title>
                {{ $customer->name }}
                <x-access-level-badge class="ml-2" />
            </x-page.title>
            @can('create_pdf')
                {{-- Knopf und Stand in einer Komponente: Das PDF entsteht im
                     Hintergrund, ohne Anzeige waere nach dem Klick nichts zu
                     sehen. --}}
                <livewire:pdf-export-status :customer="$customer" />
            @endcan
        </div>

        {{-- What the customer has booked, at a glance - the same for every
             technician who opens the page. --}}
        @if ($services?->isNotEmpty())
            <a href="{{ route('bookedservice.index', $customer) }}" class="mb-5 -mt-2 flex flex-wrap items-center gap-2" aria-label="{{ __('Gebuchte Leistungen') }}">
                @foreach ($services as $service)
                    <span class="rounded-md bg-cerulean-50 px-2 py-1 text-xs font-medium text-cerulean-700 dark:bg-cerulean-900/30 dark:text-cerulean-300">{{ $service }}</span>
                @endforeach
            </a>
        @endif

        @php $wizardPermissions = collect(config('custom.wizard_steps'))->pluck('permission')->all(); @endphp
        @canany($wizardPermissions)
            @if ($openWizardRun || ($inventoryCount <= 2 && ! $wizardCompleted))
                {{-- Kein umschließender Link mehr: das Formular für "Als erledigt
                     markieren" darf nicht in einem <a> stecken. --}}
                <div class="flex flex-wrap items-center justify-between gap-3 p-4 mb-5 rounded-xl border border-cerulean-200 bg-cerulean-50 shadow-xs transition hover:border-cerulean-400 dark:bg-cerulean-900/10 dark:border-cerulean-800 dark:hover:border-cerulean-600">
                    {{-- basis-64: on a phone the buttons move below the text. --}}
                    <a href="{{ route('wizard.index', $customer) }}" class="min-w-0 flex-1 basis-64">
                        <div class="font-DINPro-bold text-cerulean-900 dark:text-cerulean-200">
                            {{ $openWizardRun ? __('Erstaufnahme fortsetzen') : __('Erstaufnahme starten') }}
                        </div>
                        <div class="text-sm text-cerulean-700 dark:text-cerulean-400">
                            {{ $openWizardRun ? __('Ein Durchlauf ist noch offen — weiter geht es dort, wo du aufgehört hast.') : __('Der Assistent fragt Standort, Netzwerk, Server und mehr Schritt für Schritt ab.') }}
                        </div>
                    </a>
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('wizard.complete', $customer) }}">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 rounded-lg border border-cerulean-300 bg-white text-cerulean-700 text-sm font-DINPro-bold transition-colors hover:bg-cerulean-100 dark:bg-transparent dark:border-cerulean-700 dark:text-cerulean-300 dark:hover:bg-cerulean-900/30">
                                {{ __('Als erledigt markieren') }}
                            </button>
                        </form>
                        <a href="{{ route('wizard.index', $customer) }}"
                            class="px-4 py-2 rounded-lg bg-cerulean-600 text-white text-sm font-DINPro-bold transition-colors hover:bg-cerulean-700">
                            {{ $openWizardRun ? __('Fortsetzen') : __('Starten') }}
                        </a>
                    </div>
                </div>
            @endif
        @endcanany

        {{-- Inventar-Übersicht.

             Die Zahlen sind Nachschlagewerte, keine Schlagzeilen: kleines
             Symbol, kleine Zahl. Höchstens zwölf (zwei Zeilen à sechs), die
             Auswahl steht im CustomerController - mit allen Typen wurde die
             Leiste zur Zahlenwand. --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2 mb-6">
            @foreach ($tiles as $tile)
                @can($tile['can'])
                    <a href="{{ $tile['route'] }}"
                        class="group flex items-center gap-2 px-2.5 py-2 bg-white rounded-lg border border-gray-200 shadow-xs transition hover:border-cerulean-300 hover:shadow-md dark:bg-gray-800 dark:border-gray-700 dark:hover:border-cerulean-500">
                        <span class="flex items-center justify-center w-7 h-7 rounded-md bg-cerulean-50 text-cerulean-600 transition-colors group-hover:bg-cerulean-100 dark:bg-gray-700 dark:text-cerulean-400 shrink-0">
                            <x-dynamic-component :component="$tile['icon']" class="w-4 h-4" />
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="text-base font-bold leading-none text-chathams-blue-800 dark:text-gray-100">{{ $tile['count'] }}</span>
                            {{-- Lange Beschriftungen wie "Serverschränke" passen
                                 in der schmalen Kachel nur gekuerzt; der volle
                                 Text steht im title. --}}
                            <span class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400"
                                title="{{ __($tile['label']) }}">{{ __($tile['label']) }}</span>
                        </span>
                    </a>
                @endcan
            @endforeach
        </div>

        {{-- One grid for all five tiles, each the same size (x-dashboard-tile).
             Before, expiry lists and sites/contacts stood in two different
             layouts with different widths, and every tile was as tall as its
             content. --}}
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">

            {{-- The deadline tiles. Every row is the same
                 (x-dashboard-frist); the days and the permissions live in
                 CustomerDashboard, which serves the iOS app as well. Without
                 the permission the tile comes back empty and is left out. --}}

            @if ($expiringLicenses->isNotEmpty())
                <x-dashboard-tile :title="__('Ablaufende Lizenzen')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($expiringLicenses as $frist)
                            <x-dashboard-frist :$frist />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            @if ($expiringCertificates->isNotEmpty())
                <x-dashboard-tile :title="__('Ablaufende Zertifikate')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($expiringCertificates as $frist)
                            <x-dashboard-frist :$frist />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            @if ($expiringDomains->isNotEmpty())
                <x-dashboard-tile :title="__('Ablaufende Domains')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($expiringDomains as $frist)
                            <x-dashboard-frist :$frist />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            @if ($expiringSubscriptions->isNotEmpty())
                <x-dashboard-tile :title="__('Ablaufende Subscriptions')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($expiringSubscriptions as $frist)
                            <x-dashboard-frist :$frist />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            {{-- Garantien über alle Gerätearten hinweg: Die Frage "ist die
                 Kiste noch in Garantie?" stellt sich nicht je Liste, sondern
                 beim Kunden. Deshalb hier die Art unter dem Namen. --}}
            @if ($expiringWarranties->isNotEmpty())
                <x-dashboard-tile :title="__('Ablaufende Garantien')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($expiringWarranties as $frist)
                            <x-dashboard-frist :$frist untertitel />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            {{-- Support-Ende: Hardware und Betriebssysteme zusammen - "keine
                 Sicherheitsupdates mehr" ist bei beiden dieselbe Frage. Mit
                 der EOL-Frist, also später gelb und weit Entferntes als
                 Monat. --}}
            @if ($endOfSupport->isNotEmpty())
                <x-dashboard-tile :title="__('Support-Ende')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($endOfSupport as $frist)
                            <x-dashboard-frist :$frist untertitel :schwelle="90" fern-datum :vorbei="__('EOL')" />
                        @endforeach
                    </div>
                </x-dashboard-tile>
            @endif

            {{-- Standorte --}}
            <x-dashboard-tile :title="__('Standorte')">
                <div class="space-y-4">
                    @forelse ($sites as $site)
                        <div>
                            <div class="text-lg text-gray-900 dark:text-gray-100">{{ $site->name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $site->street }} {{ $site->house_number }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $site->zip }} {{ $site->city }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Keine Standorte') }}</div>
                    @endforelse
                </div>
            </x-dashboard-tile>

            {{-- Ansprechpartner --}}
            <x-dashboard-tile :title="__('Ansprechpartner')">
                <div class="space-y-4">
                    @forelse ($contactpersons as $contactperson)
                        <div>
                            <div class="text-lg text-gray-900 dark:text-gray-100">{{ $contactperson->first_name }} {{ $contactperson->last_name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $contactperson->phone }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $contactperson->mail }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('Keine Ansprechpartner') }}</div>
                    @endforelse
                </div>
            </x-dashboard-tile>

            {{-- Agents: only for those who manage them, and only where there
                 are agents or tokens. Everything links to the agent page. --}}
            @if ($agentWarnings !== null)
                <x-dashboard-tile :title="__('Agenten')">
                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse ($agentWarnings as $warnung)
                            <a href="{{ $warnung['url'] ?? route('agent.index', $customer) }}"
                                class="flex items-center justify-between gap-3 py-2.5 -mx-2 px-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <span class="min-w-0">
                                    <span class="block truncate text-gray-800 dark:text-gray-100">{{ $warnung['name'] }}</span>
                                    <span class="block truncate text-xs text-gray-500 dark:text-gray-400">{{ $warnung['art'] }}</span>
                                </span>
                                <span @class([
                                    'shrink-0 text-sm font-medium',
                                    'text-red-600 dark:text-red-400' => $warnung['schwer'],
                                    'text-amber-600 dark:text-amber-400' => ! $warnung['schwer'],
                                ])>{{ $warnung['text'] }}</span>
                            </a>
                        @empty
                            <div class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ __('Alle Agenten melden 🎉') }}</div>
                        @endforelse
                    </div>
                </x-dashboard-tile>
            @endif

            {{-- Latest changes. A full row: seven tiles fill 3+3+1 or
                 2+2+2+1 columns, and the list reads better wide. With the
                 agents tile there are eight: 3+3+2 at xl, and at md the eight
                 fill four rows by themselves. --}}
            <x-dashboard-tile :title="__('Zuletzt geändert')"
                :class="$agentWarnings === null ? 'md:col-span-2 xl:col-span-3' : 'xl:col-span-2'">
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($recentChanges as $aenderung)
                        <a @if ($aenderung['url']) href="{{ $aenderung['url'] }}" @endif
                            class="flex items-center justify-between gap-3 py-2.5 -mx-2 px-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <span class="min-w-0">
                                <span class="block truncate text-gray-800 dark:text-gray-100">{{ $aenderung['name'] }}</span>
                                <span class="block truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $aenderung['art'] }} ·
                                    {{ match ($aenderung['ereignis']) {
                                        'created' => __('angelegt'),
                                        'deleted' => __('gelöscht'),
                                        'restored' => __('wiederhergestellt'),
                                        default => __('geändert'),
                                    } }}
                                    @if ($aenderung['wer'])
                                        {{ __('von') }} {{ $aenderung['wer'] }}
                                    @endif
                                </span>
                            </span>
                            <span class="shrink-0 text-sm text-gray-500 dark:text-gray-400" title="{{ $aenderung['wann']->format('d.m.Y H:i') }}">
                                {{ $aenderung['wann']->diffForHumans() }}
                            </span>
                        </a>
                    @empty
                        <div class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ __('Noch keine Änderungen protokolliert.') }}</div>
                    @endforelse
                </div>
            </x-dashboard-tile>

        </div>
    </div>
</x-app-layout>
