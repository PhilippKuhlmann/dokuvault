{{-- One entry in the list. The card stays with the kind. --}}
        @php
            $adressen = $eintrag->relationLoaded('ipAddresses') ? $eintrag->ipAddresses : $eintrag->ipAddresses()->get();
            $primaer = $adressen->first()?->label();
            $anzahlIps = $adressen->count();
        @endphp
        <x-card>
            <x-slot:head>
                <x-show.header can="networkswitch_update" editAction="$dispatch('object-edit', { typ: 'networkswitch', id: {{ $eintrag->id }} })">
                    {{ $eintrag->name }}

                    {{-- Was man fast immer sucht, neben dem Namen. --}}
                    <x-slot:kernwerte>
                        @if ($primaer)
                            <x-kernwert :label="__('IP')" :zaehler="$anzahlIps - 1">
                                <x-ip-anzeige :adresse="$adressen->first()" />
                            </x-kernwert>
                        @endif

                        @if ($eintrag->mountLocation())
                            <x-kernwert :label="__('Rack')">{{ $eintrag->mountLocation() }}</x-kernwert>
                        @elseif ($eintrag->roomName())
                            <x-kernwert :label="__('Raum')">{{ $eintrag->roomName() }}</x-kernwert>
                        @endif
                    </x-slot>
                </x-show.header>
            </x-slot>

            <x-slot:body>

                <x-ipcard :device="$eintrag" />

                <x-minitablecard :title="__('Allgemein')" :array="[
                    'Raum' => $eintrag->roomName(),
                    'Montageort' => $eintrag->location,
                    'Hersteller' => $eintrag->manufacturer,
                    'Modell' => $eintrag->model,
                    'Seriennummer' => $eintrag->serialNumber,
                ]" />

                <x-credentialscard :device="$eintrag" />

                <x-minitablecard :title="__('Netzwerk')" :array="[
                    'Port' => $eintrag->port,
                ]" />

                <x-beschaffungcard :device="$eintrag" />

            </x-slot>
        </x-card>
    
