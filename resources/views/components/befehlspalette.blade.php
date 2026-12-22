@props(['customer' => null])

{{-- Befehls-/Suchpalette: Cmd/Strg+K öffnet ein Feld, in dem man Seiten per
     Tippen findet und mit Enter dorthin springt. "/" wird von der
     Tastatur-Komponente (keyboard.blade.php) behandelt und öffnet die Palette
     nur ersatzweise (per palette-open-Event), wenn die Seite kein Suchfeld hat.--}}
{{--

     Die Ziele werden hier serverseitig gesammelt und nach Rechten gefiltert -
     so taucht in der Palette nur auf, was der Nutzer auch sehen darf, und die
     Liste steht ohne Server-Roundtrip sofort zum Filtern bereit. Route::has
     schützt vor einem Tippfehler im Routennamen (sonst 500 auf jeder Seite).

     Kundengebundene Ziele brauchen einen Kunden; auf den Admin-Seiten fehlt
     der, dort bleiben nur die globalen und die Admin-Ziele. --}}
@php
    use Illuminate\Support\Facades\Gate;
    use Illuminate\Support\Facades\Route as RouteFacade;

    $ziele = [];

    // Label kommt fertig übersetzt herein (aus __()-Teilen zusammengesetzt),
    // damit es im Englischen mitübersetzt - ein fester deutscher Schlüssel wie
    // "Admin · Rack-Katalog" hätte keine Übersetzung und bliebe deutsch.
    $sammeln = function (array $eintraege, ...$parameter) use (&$ziele) {
        foreach ($eintraege as [$recht, $label, $route]) {
            if (($recht === null || Gate::allows($recht)) && RouteFacade::has($route)) {
                $ziele[] = ['label' => $label, 'url' => route($route, $parameter)];
            }
        }
    };

    if ($customer) {
        $sammeln([
            [null, __('Dashboard'), 'customer.dashboard'],
            ['site_viewAny', __('Standorte'), 'site.index'],
            ['room_viewAny', __('Räume'), 'room.index'],
            ['contactperson_viewAny', __('Ansprechpartner'), 'contactperson.index'],
            ['bookedservice_view', __('Leistungen'), 'bookedservice.index'],
            ['checklist_viewAny', __('Checklisten'), 'checklist.index'],
            ['checklist_manage', __('Checklisten').' · '.__('Einstellungen'), 'checklist.settings'],
            ['internetconnection_viewAny', __('Internet / WAN'), 'internetconnection.index'],
            ['firewall_viewAny', __('Firewalls'), 'firewall.index'],
            ['router_viewAny', __('Router'), 'router.index'],
            ['network_viewAny', __('VLANs'), 'network.index'],
            ['network_viewAny', __('IPAM'), 'ipplan.index'],
            ['network_viewAny', __('Netzplan'), 'networkmap.index'],
            ['wifi_viewAny', __('WLAN-Netze'), 'wifi.index'],
            ['networkswitch_viewAny', __('Switches'), 'networkswitch.index'],
            ['accesspoint_viewAny', __('Accesspoints'), 'accesspoint.index'],
            ['rack_viewAny', __('Serverschränke'), 'rack.index'],
            ['patchpanel_viewAny', __('Patchfelder'), 'patchpanel.index'],
            ['server_viewAny', __('Server'), 'server.index'],
            ['server_viewAny', __('Serverplan'), 'servermap.index'],
            ['cluster_viewAny', __('Cluster'), 'cluster.index'],
            ['vm_viewAny', __('VMs'), 'vm.index'],
            ['nas_viewAny', __('NAS'), 'nas.index'],
            ['ups_viewAny', __('USV'), 'ups.index'],
            ['networkshare_viewAny', __('Netzlaufwerke'), 'networkshare.index'],
            ['computer_viewAny', __('Computer'), 'computer.index'],
            ['printer_viewAny', __('Drucker'), 'printer.index'],
            ['scanner_viewAny', __('Scanner'), 'scanner.index'],
            ['scantarget_viewAny', __('Scan-Ziele'), 'scantarget.index'],
            ['iotdevice_viewAny', __('IoT-Geräte'), 'iotdevice.index'],
            ['machine_viewAny', __('Maschinen'), 'machine.index'],
            ['otherclient_viewAny', __('Sonstige'), 'otherclient.index'],
            ['addomain_viewAny', __('AD-Domänen'), 'addomain.index'],
            ['aduser_viewAny', __('AD-Benutzer'), 'aduser.index'],
            ['adgroup_viewAny', __('AD-Gruppen'), 'adgroup.index'],
            ['phonesystem_viewAny', __('TK-Anlagen'), 'phonesystem.index'],
            ['sipaccount_viewAny', __('SIP-Anschlüsse'), 'sipaccount.index'],
            ['phone_viewAny', __('Telefone'), 'phone.index'],
            ['dect_viewAny', __('DECT'), 'dect.index'],
            ['logingeneral_viewAny', __('Logins').' · '.__('Allgemein'), 'logingeneral.index'],
            ['loginwebsite_viewAny', __('Logins').' · '.__('Webseiten'), 'loginwebsite.index'],
            ['sshkey_viewAny', __('SSH-Schlüssel'), 'sshkey.index'],
            ['securepointuma_viewAny', __('E-Mail-Archivierung'), 'securepointuma.index'],
            ['mailbox_viewAny', __('E-Mail-Postfächer'), 'mailbox.index'],
            ['recorder_viewAny', __('Recorder'), 'recorder.index'],
            ['camera_viewAny', __('Kameras'), 'camera.index'],
            ['licensewindows_viewAny', __('Lizenzen').' · '.__('Windows'), 'licensewindows.index'],
            ['licenseaccess_viewAny', __('Lizenzen').' · '.__('CAL'), 'licenseaccess.index'],
            ['licensesoftware_viewAny', __('Lizenzen').' · '.__('Software'), 'licensesoftware.index'],
            ['ftpserver_viewAny', __('FTP-Server'), 'ftpserver.index'],
            ['dyndns_viewAny', __('DynDNS'), 'dyndns.index'],
            ['domain_viewAny', __('Domains'), 'domain.index'],
            ['certificate_viewAny', __('Zertifikate'), 'certificate.index'],
            ['backup_viewAny', __('Backups'), 'backup.index'],
            ['file_viewAny', __('Dateien'), 'file.index'],
            ['agent_manage', __('Auto-Doku: Agenten'), 'agent.index'],
            ['agent_manage', __('Auto-Doku: Neu gefunden'), 'agent.findings'],
            ['agent_manage', __('Auto-Doku: Token & Installation'), 'agent.tokens'],
            [null, __('Papierkorb'), 'trash.index'],
        ], $customer);
    }

    if (Gate::denies('isCustomer')) {
        $sammeln([[null, __('Kundensuche'), 'customer.search']]);
    }
    // Customer accounts too: both searches stay within their customer.
    $sammeln([
        [null, __('Globale Suche'), 'search.global'],
        ['remote_search', __('Fernwartung'), 'search.remote'],
    ]);

    if (Gate::allows('admin_bereich')) {
        $adminPraefix = __('Admin').' · ';
        $sammeln([
            [null, $adminPraefix.__('Dashboard'), 'admin.dashboard'],
            ['admin_user', $adminPraefix.__('Benutzer'), 'admin.user.index'],
            ['admin_role', $adminPraefix.__('Rollen'), 'admin.role.index'],
            ['admin_team', $adminPraefix.__('Teams'), 'admin.team.index'],
            ['admin_customer', $adminPraefix.__('Kunden'), 'admin.customer.index'],
            ['admin_catalog', $adminPraefix.__('Betriebssysteme'), 'admin.operatingsystem.index'],
            ['admin_catalog', $adminPraefix.__('Mail-Anbieter'), 'admin.mailboxprovider.index'],
            ['admin_catalog', $adminPraefix.__('Dienste'), 'admin.service.index'],
            ['admin_catalog', $adminPraefix.__('Leistungen'), 'admin.managedservice.index'],
            ['admin_catalog', $adminPraefix.__('Rack-Katalog'), 'admin.rackcatalogitem.index'],
            ['admin_catalog', $adminPraefix.__('Gerätemodelle'), 'admin.devicemodel.index'],
            ['admin_operatingsystem', $adminPraefix.__('Support-Ende (EOL)'), 'admin.eol.index'],
            ['admin_backup', $adminPraefix.__('Backups aller Kunden'), 'admin.backups'],
            ['admin_setting', $adminPraefix.__('Allgemein'), 'admin.general.index'],
            ['admin_setting', $adminPraefix.__('Fernwartung'), 'admin.setting.index'],
            ['isAdmin', $adminPraefix.__('Mail'), 'admin.mail.index'],
            ['admin_setting', $adminPraefix.__('Sicherheit'), 'admin.security.index'],
            ['admin_setting', $adminPraefix.__('Fristen'), 'admin.retention.index'],
            ['admin_setting', $adminPraefix.__('Benachrichtigungen'), 'admin.notifications'],
            ['admin_setting', $adminPraefix.__('Agenten-Vorgaben'), 'admin.agents.settings'],
            ['isAdmin', $adminPraefix.__('Backup'), 'admin.backup.settings'],
            ['isAdmin', $adminPraefix.__('Aktualisierung'), 'admin.updates'],
            ['admin_activity', $adminPraefix.__('Protokoll-Historie'), 'admin.logretention'],
            ['admin_apitoken', $adminPraefix.__('API-Token'), 'admin.apitoken'],
            ['admin_trash', $adminPraefix.__('Alle Kunden'), 'admin.trash'],
            ['admin_activity', $adminPraefix.__('Aktivitäten'), 'admin.activity.index'],
            ['admin_stats', $adminPraefix.__('Statistik').' · '.__('System'), 'admin.stats.system'],
            ['admin_stats', $adminPraefix.__('Statistik').' · '.__('API-Auslastung'), 'admin.api-load'],
            ['admin_stats', $adminPraefix.__('Statistik').' · '.__('Datenwachstum'), 'admin.stats.data-growth'],
            ['admin_stats', $adminPraefix.__('Statistik').' · '.__('Agenten'), 'admin.stats.agents'],
            ['admin_stats', $adminPraefix.__('Statistik').' · '.__('Nutzung'), 'admin.stats.usage'],
        ]);
    }
@endphp

<div
    x-data="befehlspalette(@alpineJson($ziele))"
    x-on:keydown.window="taste($event)"
    x-on:keydown.escape.window="schliessen()"
    x-on:palette-open.window="oeffnen()"
>
    <template x-if="offen">
        <div class="fixed inset-0 z-[60] flex items-start justify-center px-4 pt-24">
            {{-- Verdunkelung; Klick daneben schließt. --}}
            <div class="fixed inset-0 bg-black/40" x-on:click="schliessen()"></div>

            <div role="dialog" aria-modal="true" aria-label="{{ __('Seite suchen') }}" class="relative w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-black/5 dark:bg-gray-800 dark:ring-white/10">
                {{-- type="search" und die ignore-Attribute halten Passwortmanager
                     (1Password, LastPass, Bitwarden) vom Suchfeld fern - sonst
                     hielten sie es fuer ein Login-Feld und blendeten ihr Menue ein. --}}
                <input x-ref="feld" type="search" x-model="suche" autocomplete="off"
                    data-1p-ignore data-lpignore="true" data-bwignore data-form-type="other"
                    x-on:input="aktiv = 0"
                    x-on:keydown.arrow-down.prevent="runter()"
                    x-on:keydown.arrow-up.prevent="hoch()"
                    x-on:keydown.enter.prevent="waehlen()"
                    placeholder="{{ __('Seite suchen … (z. B. „Server“)') }}" aria-label="{{ __('Seite suchen') }}"
                    class="w-full border-0 border-b border-gray-200 bg-transparent px-4 py-3 text-sm text-gray-900 focus:ring-0 dark:border-gray-700 dark:text-gray-100">

                <ul class="max-h-80 overflow-y-auto py-1">
                    <template x-for="(z, i) in gefiltert()" :key="z.url">
                        <li>
                            <a :href="z.url"
                                x-on:mouseenter="aktiv = i"
                                :class="i === aktiv ? 'bg-cerulean-50 text-cerulean-800 dark:bg-gray-700 dark:text-cerulean-300' : 'text-gray-700 dark:text-gray-200'"
                                class="block px-4 py-2 text-sm">
                                <span x-text="z.label"></span>
                            </a>
                        </li>
                    </template>
                    <template x-if="gefiltert().length === 0">
                        <li class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ __('Nichts gefunden') }}</li>
                    </template>
                </ul>

                <div class="border-t border-gray-100 px-4 py-2 text-[11px] text-gray-500 dark:text-gray-400 dark:border-gray-700">
                    {{ __('↑↓ wählen · ↵ öffnen · Esc schließen') }}
                </div>
            </div>
        </div>
    </template>
</div>
