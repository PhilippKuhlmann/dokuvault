<aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full text-gray-900 bg-white border-r border-gray-200 lg:translate-x-0 dark:bg-gray-900 dark:border-gray-700"
        aria-label="Sidebar">
        {{-- The gutter stays even without a scrollbar: where the menu fits and where it does not, the entries stand in the same place. --}}
        <div data-aside-scroll class="h-full px-3 pb-4 overflow-y-auto [scrollbar-gutter:stable] bg-white dark:bg-gray-900">
            <ul class="space-y-2">

            {{-- The overview plus the two cross-customer lists. The overview
                 link is exact: /admin is the parent of every admin page. --}}
            <x-aside.dropdown :label="__('Dashboard')" svg="svg.home">
                <x-slot:links>
                    <x-aside.dropdownlink :label="__('Übersicht')" href="{{ route('admin.dashboard') }}" exact />
                    @can('admin_operatingsystem')
                        <x-aside.dropdownlink :label="__('Support-Ende (EOL)')" href="{{ route('admin.eol.index') }}" />
                    @endcan
                    @can('admin_backup')
                        <x-aside.dropdownlink :label="__('Backups aller Kunden')" href="{{ route('admin.backups') }}" />
                    @endcan
                </x-slot:links>
            </x-aside.dropdown>

            {{-- Zwei Bereiche unter einem Menuepunkt: Wer nur Rollen pflegen
                 darf, sieht den Punkt, aber nur die eine Zeile darin. --}}
            @canany(['admin_user', 'admin_role', 'admin_team'])
                <x-aside.dropdown :label="__('Benutzer')" svg="svg.user" >
                    <x-slot:links>
                        @can('admin_user')
                            <x-aside.dropdownlink :label="__('Benutzer')" href="{{ route('admin.user.index') }}" />
                        @endcan
                        @can('admin_role')
                            <x-aside.dropdownlink :label="__('Rollen')" href="{{ route('admin.role.index') }}" />
                        @endcan
                        @can('admin_team')
                            <x-aside.dropdownlink :label="__('Teams')" href="{{ route('admin.team.index') }}" />
                        @endcan
                    </x-slot:links>
                </x-aside.dropdown>
            @endcanany

            @can('admin_customer')
                <x-aside.dropdown :label="__('Kunden')" svg="svg.office" >
                    <x-slot:links>
                        <x-aside.dropdownlink :label="__('Kunden')" href="{{ route('admin.customer.index') }}" />
                    </x-slot:links>
                </x-aside.dropdown>
            @endcan

            @can('admin_catalog')
                <x-aside.dropdown :label="__('Auswahlmenüs')" svg="svg.computer" >
                    <x-slot:links>
                        <x-aside.dropdownlink :label="__('Betriebssysteme')" href="{{ route('admin.operatingsystem.index') }}" />
                        <x-aside.dropdownlink :label="__('Mail-Anbieter')" href="{{ route('admin.mailboxprovider.index') }}" />
                        <x-aside.dropdownlink :label="__('Dienste')" href="{{ route('admin.service.index') }}" />
                        <x-aside.dropdownlink :label="__('Leistungen')" href="{{ route('admin.managedservice.index') }}" />
                        <x-aside.dropdownlink :label="__('Rack-Katalog')" href="{{ route('admin.rackcatalogitem.index') }}" />
                        <x-aside.dropdownlink :label="__('Gerätemodelle')" href="{{ route('admin.devicemodel.index') }}" />
                    </x-slot:links>
                </x-aside.dropdown>
            @endcan


            @canany(['admin_setting', 'admin_activity', 'admin_apitoken'])
                <x-aside.dropdown :label="__('Einstellungen')" svg="svg.settings" >
                    <x-slot:links>
                        @can('admin_setting')
                            <x-aside.dropdownlink :label="__('Allgemein')" href="{{ route('admin.general.index') }}" />
                            <x-aside.dropdownlink :label="__('Fernwartung')" href="{{ route('admin.setting.index') }}" />
                            <x-aside.dropdownlink :label="__('Sicherheit')" href="{{ route('admin.security.index') }}" />
                            <x-aside.dropdownlink :label="__('Anmeldung (AD)')" href="{{ route('admin.directory.index') }}" />
                            <x-aside.dropdownlink :label="__('Fristen')" href="{{ route('admin.retention.index') }}" />
                            <x-aside.dropdownlink :label="__('Benachrichtigungen')" href="{{ route('admin.notifications') }}" />
                            <x-aside.dropdownlink :label="__('Agenten')" href="{{ route('admin.agents.settings') }}" />
                        @endcan
                        @can('isAdmin')
                            <x-aside.dropdownlink :label="__('Mail')" href="{{ route('admin.mail.index') }}" />
                            <x-aside.dropdownlink :label="__('Backup')" href="{{ route('admin.backup.settings') }}" />
                            <x-aside.dropdownlink :label="__('Aktualisierung')" href="{{ route('admin.updates') }}" />
                        @endcan
                        {{-- Die Aufbewahrungsfrist gehoert zum Protokoll, nicht zu
                             den uebrigen Einstellungen. --}}
                        @can('admin_activity')
                            <x-aside.dropdownlink :label="__('Protokoll-Historie')" href="{{ route('admin.logretention') }}" />
                        @endcan
                        @can('admin_apitoken')
                            <x-aside.dropdownlink :label="__('API-Token')" href="{{ route('admin.apitoken') }}" />
                        @endcan
                    </x-slot:links>
                </x-aside.dropdown>
            @endcanany

            {{-- Own section: figures about the installation itself. More
                 pages follow here (as sub-items), not under the settings. --}}
            @can('admin_stats')
                <x-aside.dropdown :label="__('Statistik')" svg="svg.chart" >
                    <x-slot:links>
                        <x-aside.dropdownlink :label="__('System')" href="{{ route('admin.stats.system') }}" />
                        <x-aside.dropdownlink :label="__('API-Auslastung')" href="{{ route('admin.api-load') }}" />
                        <x-aside.dropdownlink :label="__('Datenwachstum')" href="{{ route('admin.stats.data-growth') }}" />
                        <x-aside.dropdownlink :label="__('Agenten')" href="{{ route('admin.stats.agents') }}" />
                        <x-aside.dropdownlink :label="__('Nutzung')" href="{{ route('admin.stats.usage') }}" />
                    </x-slot:links>
                </x-aside.dropdown>
            @endcan


            @can('admin_trash')
                <x-aside.dropdown :label="__('Papierkorb')" svg="svg.trash" >
                    <x-slot:links>
                        <x-aside.dropdownlink :label="__('Alle Kunden')" href="{{ route('admin.trash') }}" />
                    </x-slot:links>
                </x-aside.dropdown>
            @endcan

            @can('admin_activity')
                <x-aside.dropdown :label="__('Protokoll')" svg="svg.document" >
                    <x-slot:links>
                        <x-aside.dropdownlink :label="__('Aktivitäten')" href="{{ route('admin.activity.index') }}" />
                    </x-slot:links>
                </x-aside.dropdown>
            @endcan

        </ul>
    </div>
</aside>

@include('layouts._aside-scroll')
