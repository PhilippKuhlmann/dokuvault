{{-- Eine E-Mail-Archivierung in der Liste. --}}
        @php
            $adressen = $eintrag->relationLoaded('ipAddresses') ? $eintrag->ipAddresses : $eintrag->ipAddresses()->get();
            $primaer = $adressen->first()?->label();
            $anzahlIps = $adressen->count();
        @endphp
        <x-card>
            <x-slot:head>
                <x-show.header can="securepointuma_update" editAction="$dispatch('object-edit', { typ: 'securepointuma', id: {{ $eintrag->id }} })">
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
                        @endif
                    </x-slot>
                </x-show.header>
            </x-slot>

            <x-slot:body>

                <x-ipcard :device="$eintrag" />

                <x-minitablecard :title="__('Allgemein')" :array="[
                    'Hersteller / Produkt' => $eintrag->manufacturer,
                    'Art' => $eintrag->type,
                ]" />

                <x-credentialscard :device="$eintrag" />

                <x-minitablecard :title="__('Verschlüsselung')" :modell="$eintrag" :array="[
                    'Verschlüsselungscode' => $eintrag->encryptionkey,
                ]" />

                <x-minitablecard :title="__('URL')" :array="[
                    'Admin-URL' => $eintrag->urlAdmin,
                    'Benutzer-URL' => $eintrag->urlUser,
                ]" />

            </x-slot>
        </x-card>
    
