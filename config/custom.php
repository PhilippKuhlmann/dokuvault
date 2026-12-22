<?php

use App\Http\Requests\AccesspointRequest;
use App\Http\Requests\ADDomainRequest;
use App\Http\Requests\BackupRequest;
use App\Http\Requests\ComputerRequest;
use App\Http\Requests\ContactPersonRequest;
use App\Http\Requests\FirewallRequest;
use App\Http\Requests\InternetConnectionRequest;
use App\Http\Requests\LoginGeneralRequest;
use App\Http\Requests\NASRequest;
use App\Http\Requests\NetworkRequest;
use App\Http\Requests\NetworkSwitchRequest;
use App\Http\Requests\PhoneSystemRequest;
use App\Http\Requests\PrinterRequest;
use App\Http\Requests\RouterRequest;
use App\Http\Requests\ServerRequest;
use App\Http\Requests\SiteRequest;
use App\Http\Requests\VMRequest;
use App\Http\Requests\WifiRequest;
use App\Models\Accesspoint;
use App\Models\ADDomain;
use App\Models\ADGroup;
use App\Models\ADUser;
use App\Models\Backup;
use App\Models\BookedService;
use App\Models\Camera;
use App\Models\Certificate;
use App\Models\Checklist;
use App\Models\Cluster;
use App\Models\Computer;
use App\Models\ContactPerson;
use App\Models\CredentialLink;
use App\Models\Customer;
use App\Models\DECT;
use App\Models\DeviceModel;
use App\Models\Domain;
use App\Models\DynDNS;
use App\Models\File;
use App\Models\FileFolder;
use App\Models\Firewall;
use App\Models\FTPServer;
use App\Models\InternetConnection;
use App\Models\IoTDevice;
use App\Models\IpAddress;
use App\Models\IpRange;
use App\Models\LicenseAccess;
use App\Models\LicenseSoftware;
use App\Models\LicenseWindows;
use App\Models\LoginGeneral;
use App\Models\LoginWebsite;
use App\Models\Machine;
use App\Models\Mailbox;
use App\Models\MailboxProvider;
use App\Models\ManagedService;
use App\Models\NAS;
use App\Models\Network;
use App\Models\NetworkShare;
use App\Models\NetworkSwitch;
use App\Models\OperatingSystem;
use App\Models\OtherClient;
use App\Models\PatchPanel;
use App\Models\PatchPort;
use App\Models\Permission;
use App\Models\Phone;
use App\Models\PhoneSystem;
use App\Models\Printer;
use App\Models\Rack;
use App\Models\RackCatalogItem;
use App\Models\RackItem;
use App\Models\Recorder;
use App\Models\Role;
use App\Models\Room;
use App\Models\Router;
use App\Models\Scanner;
use App\Models\ScanTarget;
use App\Models\SecurepointUMA;
use App\Models\Server;
use App\Models\Service;
use App\Models\SipAccount;
use App\Models\Site;
use App\Models\SshKey;
use App\Models\Team;
use App\Models\Ups;
use App\Models\User;
use App\Models\VM;
use App\Models\Wifi;

// Before the return, so that both the own configuration keys and the fields
// of the initial-survey wizard use the same list.
// Available languages of the interface. The key is the locale code, the value
// stands in the select - deliberately in the respective language, so one
// finds one's own even when the interface is currently foreign.
$sprachen = [
    'de' => 'Deutsch',
    'en' => 'English',
];

$serverBauformen = [
    'rack' => '19-Zoll (Rackeinbau)',
    'tower' => 'Standserver (Tower)',
];

// Kind of a guest: a whole virtual machine or a container on the host's
// kernel. Used by the VM form and the documentation wizard alike.
$vmArten = [
    'vm' => 'VM',
    'lxc' => 'Container (LXC)',
];

$serverTiefen = [
    1 => 'Volle Tiefe',
    0 => 'Halbe Tiefe',
];

return [
    'locales' => $sprachen,

    'permissions' => [
        'Site',
        'Room',
        'ContactPerson',
        'Server',
        'VM',
        'NAS',
        'NetworkShare',
        'Firewall',
        'Router',
        'Network',
        'NetworkSwitch',
        'Wifi',
        'Accesspoint',
        'Computer',
        'IoTDevice',
        'Machine',
        'OtherClient',
        'Printer',
        'Scanner',
        'ScanTarget',
        'ADDomain',
        'ADUser',
        'ADGroup',
        'PhoneSystem',
        'SipAccount',
        'Phone',
        'DECT',
        'LoginGeneral',
        'LoginWebsite',
        'SshKey',
        'SecurepointUMA',
        'Mailbox',
        'Recorder',
        'Camera',
        'LicenseSoftware',
        'LicenseWindows',
        'LicenseAccess',
        'FTPServer',
        'DynDNS',
        'File',
        'Ups',
        'InternetConnection',
        'Domain',
        'Certificate',
        'Backup',
        'Rack',
        'PatchPanel',
        'Cluster',
    ],

    /*
     * Order and sections of the rights in the role editor - the same as the
     * customer sidebar (layouts/aside.blade.php), so a right is found where
     * its page is. Section => permission prefixes. What is not listed comes
     * last under "Weitere".
     */
    'rechte_menue' => [
        'Kunde' => ['site', 'room', 'contactperson', 'bookedservice'],
        'Netzwerk' => ['internetconnection', 'firewall', 'router', 'network', 'wifi', 'networkswitch', 'accesspoint', 'rack', 'patchpanel'],
        'Server' => ['server', 'cluster', 'vm', 'nas', 'ups', 'networkshare'],
        'Clients' => ['computer', 'printer', 'scanner', 'scantarget', 'iotdevice', 'machine', 'otherclient'],
        'AD' => ['addomain', 'aduser', 'adgroup'],
        'Telefon' => ['phonesystem', 'sipaccount', 'phone', 'dect'],
        'Logins' => ['logingeneral', 'loginwebsite', 'sshkey'],
        'E-Mail' => ['securepointuma', 'mailbox'],
        'Kamera' => ['recorder', 'camera'],
        'Lizenzen' => ['licensewindows', 'licenseaccess', 'licensesoftware'],
        'Dienste' => ['ftpserver', 'dyndns', 'domain', 'certificate', 'backup'],
        'Sonstiges' => ['file'],
    ],

    /*
     * Allowlist for the trash: URL slug => [model class, display name].
     * Only add models with customer_id and SoftDeletes.
     */
    'trashables' => [
        'site' => [Site::class, 'Standort'],
        'room' => [Room::class, 'Raum'],
        'contactperson' => [ContactPerson::class, 'Ansprechpartner'],
        'server' => [Server::class, 'Server'],
        'cluster' => [Cluster::class, 'Cluster'],
        'vm' => [VM::class, 'VM'],
        'nas' => [NAS::class, 'NAS'],
        'networkshare' => [NetworkShare::class, 'Netzlaufwerk'],
        'securepointuma' => [SecurepointUMA::class, 'E-Mail-Archivierung'],
        'firewall' => [Firewall::class, 'Firewall'],
        'router' => [Router::class, 'Router'],
        'network' => [Network::class, 'Netzwerk'],
        'networkswitch' => [NetworkSwitch::class, 'Switch'],
        'rack' => [Rack::class, 'Serverschrank'],
        'patchpanel' => [PatchPanel::class, 'Patchfeld'],
        'wifi' => [Wifi::class, 'WLAN'],
        'accesspoint' => [Accesspoint::class, 'Accesspoint'],
        'computer' => [Computer::class, 'Computer'],
        'iotdevice' => [IoTDevice::class, 'IoT-Gerät'],
        'machine' => [Machine::class, 'Maschine'],
        'otherclient' => [OtherClient::class, 'Sonstiger Client'],
        'printer' => [Printer::class, 'Drucker'],
        'scanner' => [Scanner::class, 'Scanner'],
        'scantarget' => [ScanTarget::class, 'Scan-Ziel'],
        'addomain' => [ADDomain::class, 'AD-Domäne'],
        'aduser' => [ADUser::class, 'AD-Benutzer'],
        'adgroup' => [ADGroup::class, 'AD-Gruppe'],
        'phonesystem' => [PhoneSystem::class, 'TK-Anlage'],
        'sipaccount' => [SipAccount::class, 'SIP-Anschluss'],
        'phone' => [Phone::class, 'Telefon'],
        'dect' => [DECT::class, 'DECT'],
        'logingeneral' => [LoginGeneral::class, 'Login Allgemein'],
        'sshkey' => [SshKey::class, 'SSH-Schlüssel'],
        'loginwebsite' => [LoginWebsite::class, 'Login Webseite'],
        'mailbox' => [Mailbox::class, 'Postfach'],
        'recorder' => [Recorder::class, 'Recorder'],
        'camera' => [Camera::class, 'Kamera'],
        'licensesoftware' => [LicenseSoftware::class, 'Software-Lizenz'],
        'licensewindows' => [LicenseWindows::class, 'Windows-Lizenz'],
        'licenseaccess' => [LicenseAccess::class, 'CAL-Lizenz'],
        'ftpserver' => [FTPServer::class, 'FTP-Server'],
        'dyndns' => [DynDNS::class, 'DynDNS'],
        'ups' => [Ups::class, 'USV'],
        'internetconnection' => [InternetConnection::class, 'Internet-Anschluss'],
        'domain' => [Domain::class, 'Domain'],
        'certificate' => [Certificate::class, 'Zertifikat'],
        'backup' => [Backup::class, 'Backup'],
        'file' => [File::class, 'Datei'],
        'checklist' => [Checklist::class, 'Checkliste'],
    ],

    /**
     * What the log and the statistics call the kinds without a trash of
     * their own (App\Support\ObjectTypeLabel); the others are named above.
     */
    'activity_types' => [
        BookedService::class => 'Gebuchte Leistung',
        CredentialLink::class => 'Verknüpfte Zugangsdaten',
        Customer::class => 'Kunde',
        DeviceModel::class => 'Gerätemodell',
        FileFolder::class => 'Ordner',
        IpAddress::class => 'IP-Adresse',
        IpRange::class => 'IP-Bereich',
        MailboxProvider::class => 'Mail-Anbieter',
        ManagedService::class => 'Leistung',
        OperatingSystem::class => 'Betriebssystem',
        PatchPort::class => 'Netzwerkdose',
        Permission::class => 'Recht',
        RackCatalogItem::class => 'Rack-Katalogeintrag',
        RackItem::class => 'Einbau im Serverschrank',
        Role::class => 'Rolle',
        Service::class => 'Dienst',
        Team::class => 'Team',
        User::class => 'Benutzer',
    ],

    /**
     * Heading of the list pages. The trashables labels above name a single
     * object ("Zertifikat wiederhergestellt") and therefore do not fit as the
     * title of a list. Here stands the plural, in the spelling from the
     * sidebar - the user clicks there and expects the same word at the top.
     * If a key is missing, the trashables label applies automatically.
     */
    'list_titles' => [
        'site' => 'Standorte',
        'room' => 'Räume',
        'file' => 'Dateien',
        'checklist' => 'Checklisten',
        'vm' => 'VMs',
        'network' => 'VLANs',
        'wifi' => 'WLAN-Netze',
        'machine' => 'Maschinen',
        'otherclient' => 'Sonstige Clients',
        'printer' => 'Drucker',
        'scanner' => 'Scanner',
        'scantarget' => 'Scan-Ziele',
        'networkshare' => 'Netzlaufwerke',
        'addomain' => 'AD-Domänen',
        'aduser' => 'AD-Benutzer',
        'adgroup' => 'AD-Gruppen',
        'phonesystem' => 'TK-Anlagen',
        'sipaccount' => 'SIP-Anschlüsse',
        'phone' => 'Telefone',
        'logingeneral' => 'Logins Allgemein',
        'sshkey' => 'SSH-Schlüssel',
        'loginwebsite' => 'Logins Webseiten',
        'mailbox' => 'E-Mail-Postfächer',
        'recorder' => 'Recorder',
        'camera' => 'Kameras',
        'licensesoftware' => 'Software-Lizenzen',
        'licensewindows' => 'Windows-Lizenzen',
        'licenseaccess' => 'CAL-Lizenzen',
        'ftpserver' => 'FTP-Server',
        'internetconnection' => 'Internet-Anschlüsse',
        'domain' => 'Domains',
        'certificate' => 'Zertifikate',
        'backup' => 'Backups',
        'iotdevice' => 'IoT-Geräte',
        'networkswitch' => 'Switches',
        'rack' => 'Serverschränke',
        'patchpanel' => 'Patchfelder',
        'cluster' => 'Cluster',
        'accesspoint' => 'Accesspoints',
        'contactperson' => 'Ansprechpartner',
    ],

    /**
     * Heading of the admin list pages, the counterpart to list_titles above.
     *
     * Stand vorher als $adminTitles roh in resources/views/components/sitetopmenu.blade.php -
     * without __(), while the non-admin branch right beside it was already
     * translated. The menu therefore read "Rack catalogue" and the heading
     * "Rack-Katalog". Here instead of there, so it is the same source as
     * list_titles and the translation test (LocaleTest) finds it.
     */
    'admin_list_titles' => [
        'admin.customer' => 'Kunden',
        'admin.role' => 'Rollen',
        'admin.team' => 'Teams',
        'admin.user' => 'Benutzer',
        'admin.mailboxprovider' => 'Mail-Anbieter',
        'admin.operatingsystem' => 'Betriebssysteme',
        'admin.rackcatalogitem' => 'Rack-Katalog',
        'admin.devicemodel' => 'Gerätemodelle',
        'admin.service' => 'Dienste',
        'admin.managedservice' => 'Leistungen',
        'admin.eol' => 'Support-Ende (EOL)',
    ],

    /**
     * Schritte des Dokumentations-Assistenten (App\Livewire\DocumentationWizard).
     * Every step asks for a subset of the fields of its FormRequest -
     * required fields plus what matters most, not the complete form.
     *
     * 'request' supplies the base validation (App\Livewire\DocumentationWizard::rulesForStep()
     * takes the rules from it for exactly the fields listed here and replaces what does not
     * work in Livewire: BelongsToCustomer needs the {customer} route, which does not exist
     * under /livewire/update - replaced by Rule::exists(...)->where('customer_id', ...)).
     *
     * 'scope': 'site' => the record automatically gets the run.site_id; 'customer' => the model
     * has no site_id at all (contact_people, ad_domains, backups - checked in the migrations).
     *
     * 'label_field': which field identifies an existing entry in the list.
     *
     * The order is deliberate: 'wifi' needs a VLAN that already exists (network_id),
     * so it has to come after 'network'.
     */
    'wizard_steps' => [
        [
            'key' => 'site', 'group' => 'Grunddaten', 'label' => 'Standorte',
            'question' => 'An welchen Standorten arbeitet der Kunde?',
            'model' => Site::class, 'relation' => 'sites',
            'request' => SiteRequest::class, 'permission' => 'site_create',
            'scope' => 'customer', 'label_field' => 'name', 'sets_site' => true,
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'street', 'label' => 'Straße', 'type' => 'text'],
                ['name' => 'house_number', 'label' => 'Nr.', 'type' => 'text'],
                ['name' => 'zip', 'label' => 'PLZ', 'type' => 'text'],
                ['name' => 'city', 'label' => 'Ort', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'contactperson', 'group' => 'Grunddaten', 'label' => 'Ansprechpartner',
            'question' => 'Wer sind die Ansprechpartner beim Kunden?',
            'model' => ContactPerson::class, 'relation' => 'contactpersons',
            'request' => ContactPersonRequest::class, 'permission' => 'contactperson_create',
            'scope' => 'customer', 'label_field' => 'last_name',
            'fields' => [
                ['name' => 'first_name', 'label' => 'Vorname', 'type' => 'text'],
                ['name' => 'last_name', 'label' => 'Nachname', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Telefon', 'type' => 'text'],
                ['name' => 'mail', 'label' => 'E-Mail', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'internetconnection', 'group' => 'Netzwerk', 'label' => 'Internet-Anschlüsse',
            'question' => 'Welche Internet-Anschlüsse gibt es?',
            'model' => InternetConnection::class, 'relation' => 'internetconnections',
            'request' => InternetConnectionRequest::class, 'permission' => 'internetconnection_create',
            'scope' => 'site', 'label_field' => 'provider',
            'fields' => [
                ['name' => 'provider', 'label' => 'Anbieter', 'type' => 'text'],
                ['name' => 'product', 'label' => 'Produkt', 'type' => 'text'],
                ['name' => 'connection_type', 'label' => 'Anschlussart', 'type' => 'text'],
                ['name' => 'wan_ip', 'label' => 'WAN-IP', 'type' => 'text'],
                ['name' => 'bandwidth_down', 'label' => 'Download', 'type' => 'text'],
                ['name' => 'bandwidth_up', 'label' => 'Upload', 'type' => 'text'],
                ['name' => 'notes', 'label' => 'Notizen', 'type' => 'text'],
                ['name' => 'contract_number', 'label' => 'Vertragsnummer', 'type' => 'text'],
                ['name' => 'hotline', 'label' => 'Hotline', 'type' => 'text'],
                ['name' => 'subnet', 'label' => 'Netz (optional, z. B. 203.0.113.16/28)', 'type' => 'text'],
                ['name' => 'subnet_gateway', 'label' => 'Gateway des Netzes', 'type' => 'text'],
                ['name' => 'pppoe_user', 'label' => 'Einwahl-Benutzer (PPPoE)', 'type' => 'text'],
                ['name' => 'pppoe_password', 'label' => 'Einwahl-Kennwort', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'firewall', 'group' => 'Netzwerk', 'label' => 'Firewall',
            'question' => 'Welche Firewall schützt das Netz?',
            'model' => Firewall::class, 'relation' => 'firewalls',
            'request' => FirewallRequest::class, 'permission' => 'firewall_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'firmware', 'label' => 'Firmware', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'management_url', 'label' => 'Verwaltungsoberfläche', 'type' => 'text'],
                ['name' => 'subscription_until', 'label' => 'Subscription bis', 'type' => 'date'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'router', 'group' => 'Netzwerk', 'label' => 'Router',
            'question' => 'Welche Router sind im Einsatz?',
            'model' => Router::class, 'relation' => 'routers',
            'request' => RouterRequest::class, 'permission' => 'router_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'port', 'label' => 'Port', 'type' => 'number', 'default' => '443'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'network', 'group' => 'Netzwerk', 'label' => 'VLANs',
            'question' => 'Welche VLANs gibt es?',
            'model' => Network::class, 'relation' => 'networks',
            'request' => NetworkRequest::class, 'permission' => 'network_create',
            'scope' => 'site', 'label_field' => 'description',
            'fields' => [
                ['name' => 'description', 'label' => 'Bezeichnung', 'type' => 'text'],
                ['name' => 'vlanId', 'label' => 'VLAN-ID', 'type' => 'number'],
                ['name' => 'network', 'label' => 'Netzadresse', 'type' => 'text', 'placeholder' => '10.10.20.0'],
                ['name' => 'subnetmask', 'label' => 'Subnetzmaske', 'type' => 'text', 'default' => '255.255.255.0'],
                ['name' => 'cidr', 'label' => 'CIDR', 'type' => 'number', 'default' => '24'],
                ['name' => 'gateway', 'label' => 'Gateway', 'type' => 'text'],
                ['name' => 'dns1', 'label' => 'DNS 1', 'type' => 'text'],
                ['name' => 'dns2', 'label' => 'DNS 2', 'type' => 'text'],
                ['name' => 'dhcpStart', 'label' => 'DHCP-Start', 'type' => 'text'],
                ['name' => 'dhcpEnd', 'label' => 'DHCP-Ende', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'wifi', 'group' => 'Netzwerk', 'label' => 'WLAN-Netze',
            'question' => 'Welche WLANs werden ausgestrahlt?',
            'model' => Wifi::class, 'relation' => 'wifis',
            'request' => WifiRequest::class, 'permission' => 'wifi_create',
            'scope' => 'site', 'label_field' => 'ssid',
            // password/network_id are NOT NULL in wifis although WifiRequest does not list
            // them as 'required' (checked in the migration) - see DocumentationWizard::RULE_OVERRIDES.
            'fields' => [
                ['name' => 'ssid', 'label' => 'SSID', 'type' => 'text'],
                ['name' => 'password', 'label' => 'Kennwort', 'type' => 'password'],
                ['name' => 'network_id', 'label' => 'VLAN', 'type' => 'select', 'options' => 'networks'],
                ['name' => 'encryption', 'label' => 'Verschlüsselung', 'type' => 'select', 'options' => [
                    'WPA2' => 'WPA2', 'WPA3' => 'WPA3', 'offen' => 'offen',
                ]],
            ],
        ],
        [
            'key' => 'networkswitch', 'group' => 'Netzwerk', 'label' => 'Switches',
            'question' => 'Welche Switches sind verbaut?',
            'model' => NetworkSwitch::class, 'relation' => 'networkswitches',
            'request' => NetworkSwitchRequest::class, 'permission' => 'networkswitch_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'port', 'label' => 'Port', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'accesspoint', 'group' => 'Netzwerk', 'label' => 'Accesspoints',
            'question' => 'Welche Accesspoints sind verbaut?',
            'model' => Accesspoint::class, 'relation' => 'accesspoints',
            'request' => AccesspointRequest::class, 'permission' => 'accesspoint_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'port', 'label' => 'Port', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'server', 'group' => 'Server & Speicher', 'label' => 'Server',
            'question' => 'Welche physischen Server stehen beim Kunden?',
            'model' => Server::class, 'relation' => 'servers',
            'request' => ServerRequest::class, 'permission' => 'server_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'operating_system_id', 'label' => 'Betriebssystem', 'type' => 'select', 'options' => 'operatingSystems'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'form_factor', 'label' => 'Bauform', 'type' => 'select', 'options' => $serverBauformen, 'default' => 'rack'],
                ['name' => 'full_depth', 'label' => 'Einbautiefe', 'type' => 'select', 'options' => $serverTiefen, 'default' => 1],
                ['name' => 'height_units', 'label' => 'Höheneinheiten (HE)', 'type' => 'number', 'default' => 1],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'bmcIp', 'label' => 'BMC IP', 'type' => 'text'],
                ['name' => 'bmcUser', 'label' => 'BMC User', 'type' => 'text'],
                ['name' => 'bmcPassword', 'label' => 'BMC-Kennwort', 'type' => 'text'],
                ['name' => 'remoteID', 'label' => 'Fernwartungs-ID', 'type' => 'text'],
                ['name' => 'remotePassword', 'label' => 'Fernwartungs-Kennwort', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'vm', 'group' => 'Server & Speicher', 'label' => 'VMs',
            'question' => 'Welche virtuellen Maschinen laufen?',
            'model' => VM::class, 'relation' => 'vms',
            'request' => VMRequest::class, 'permission' => 'vm_create',
            'scope' => 'site', 'label_field' => 'name',
            // operating_system_id is NOT NULL in vms although VMRequest does not demand it
            // (checked in the migration) - see DocumentationWizard::RULE_OVERRIDES.
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'kind', 'label' => 'Art', 'type' => 'select', 'options' => $vmArten, 'default' => 'vm'],
                ['name' => 'server_id', 'label' => 'Host-Server', 'type' => 'select', 'options' => 'servers'],
                ['name' => 'operating_system_id', 'label' => 'Betriebssystem', 'type' => 'select', 'options' => 'operatingSystems'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'remoteID', 'label' => 'Fernwartungs-ID', 'type' => 'text'],
                ['name' => 'remotePassword', 'label' => 'Fernwartungs-Kennwort', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'nas', 'group' => 'Server & Speicher', 'label' => 'NAS',
            'question' => 'Welche NAS-Systeme sind im Einsatz?',
            'model' => NAS::class, 'relation' => 'nas',
            'request' => NASRequest::class, 'permission' => 'nas_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'port', 'label' => 'Port', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'computer', 'group' => 'Clients', 'label' => 'Computer',
            'question' => 'Welche Arbeitsplatzrechner gibt es?',
            'model' => Computer::class, 'relation' => 'computers',
            'request' => ComputerRequest::class, 'permission' => 'computer_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'operating_system_id', 'label' => 'Betriebssystem', 'type' => 'select', 'options' => 'operatingSystems'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'remoteID', 'label' => 'Fernwartungs-ID', 'type' => 'text'],
                ['name' => 'remotePassword', 'label' => 'Fernwartungs-Kennwort', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'printer', 'group' => 'Clients', 'label' => 'Drucker',
            'question' => 'Welche Drucker sind im Einsatz?',
            'model' => Printer::class, 'relation' => 'printers',
            'request' => PrinterRequest::class, 'permission' => 'printer_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'addomain', 'group' => 'Dienste', 'label' => 'AD-Domänen',
            'question' => 'Welche Active-Directory-Domäne wird betrieben?',
            'model' => ADDomain::class, 'relation' => 'addomains',
            'request' => ADDomainRequest::class, 'permission' => 'addomain_create',
            'scope' => 'customer', 'label_field' => 'domain',
            'fields' => [
                ['name' => 'domain', 'label' => 'Domäne', 'type' => 'text', 'placeholder' => 'firma.local'],
                ['name' => 'netbios', 'label' => 'NetBIOS-Name', 'type' => 'text'],
                ['name' => 'dsrmpassword', 'label' => 'DSRM-Kennwort', 'type' => 'password'],
            ],
        ],
        [
            'key' => 'phonesystem', 'group' => 'Dienste', 'label' => 'TK-Anlagen',
            'question' => 'Welche Telefonanlage ist im Einsatz?',
            'model' => PhoneSystem::class, 'relation' => 'phonesystems',
            'request' => PhoneSystemRequest::class, 'permission' => 'phonesystem_create',
            'scope' => 'site', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'placeholder' => 'TK-Zentrale'],
                ['name' => 'manufacturer', 'label' => 'Hersteller', 'type' => 'text'],
                ['name' => 'model', 'label' => 'Modell', 'type' => 'text'],
                ['name' => 'ip_address', 'label' => 'IP-Adresse', 'type' => 'text'],
                ['name' => 'serialNumber', 'label' => 'Seriennummer', 'type' => 'text'],
                ['name' => 'port', 'label' => 'Port', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'backup', 'group' => 'Dienste', 'label' => 'Backups',
            'question' => 'Wie wird gesichert?',
            'model' => Backup::class, 'relation' => 'backups',
            'request' => BackupRequest::class, 'permission' => 'backup_create',
            'scope' => 'customer', 'label_field' => 'name',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                ['name' => 'software', 'label' => 'Software', 'type' => 'text'],
                ['name' => 'destination', 'label' => 'Ziel', 'type' => 'text'],
                ['name' => 'schedule', 'label' => 'Zeitplan', 'type' => 'text'],
                ['name' => 'password', 'label' => 'Kennwort', 'type' => 'text'],
                ['name' => 'notes', 'label' => 'Notizen', 'type' => 'text'],
                ['name' => 'source', 'label' => 'Quelle', 'type' => 'text'],
                ['name' => 'retention', 'label' => 'Aufbewahrung', 'type' => 'text'],
                ['name' => 'last_success', 'label' => 'Letzter Erfolg', 'type' => 'text'],
            ],
        ],
        [
            'key' => 'logingeneral', 'group' => 'Zugangsdaten', 'label' => 'Zugangsdaten',
            'question' => 'Welche Kennwörter sollen erfasst werden? (Die Verknüpfung mit einem Gerät erfolgt später in dessen Liste.)',
            'model' => LoginGeneral::class, 'relation' => 'logingenerals',
            'request' => LoginGeneralRequest::class, 'permission' => 'logingeneral_create',
            'scope' => 'customer', 'label_field' => 'name',
            // LoginGeneral does not set kind itself; without this the global
            // scope (kind = 'password') hides the entry.
            'defaults' => ['kind' => LoginGeneral::KIND],
            'fields' => [
                ['name' => 'name', 'label' => 'Bezeichnung', 'type' => 'text'],
                ['name' => 'username', 'label' => 'Benutzername', 'type' => 'text'],
                ['name' => 'password', 'label' => 'Kennwort', 'type' => 'text'],
                ['name' => 'description', 'label' => 'Beschreibung', 'type' => 'text'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Bauform von Servern
    |--------------------------------------------------------------------------
    |
    | Nur Server der Bauform 'rack' lassen sich in einen Serverschrank
    | einbauen - ein Standserver steht daneben.
    |
    */
    'server_form_factors' => $serverBauformen,

    /*
    |--------------------------------------------------------------------------
    | Dateiarten
    |--------------------------------------------------------------------------
    |
    | Beschriftung und zugehoerige Endungen. Bestimmt Symbolfarbe in der Liste
    | und den Art-Filter. Hier statt im Model, damit Beschriftung und Endungen
    | zusammenbleiben - und damit der Uebersetzungs-Test die Beschriftungen
    | findet, die erst zur Laufzeit durch __() laufen.
    |
    | Was in keiner Liste steht, ist "Sonstige" - das laesst sich nicht
    | aufzaehlen, nur als Gegenteil formulieren.
    |
    */
    'file_arten' => [
        'pdf' => ['PDF', ['pdf']],
        'bild' => ['Bild', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'heic']],
        'text' => ['Text', ['doc', 'docx', 'odt', 'rtf', 'txt', 'md']],
        'tabelle' => ['Tabelle', ['xls', 'xlsx', 'ods', 'csv']],
        'archiv' => ['Archiv', ['zip', 'rar', '7z', 'tar', 'gz']],
    ],

    /*
    |--------------------------------------------------------------------------
    | Stellen, an denen ein eigenes Logo stehen kann
    |--------------------------------------------------------------------------
    |
    | Drei statt einer: Das Logo auf der Anmeldeseite darf gross und breit
    | sein, das in der Kopfzeile muss neben den Namen passen, ein Favicon ist
    | quadratisch. Hier statt im Controller, damit der Uebersetzungs-Test die
    | Beschriftungen findet - sie laufen erst zur Laufzeit durch __().
    |
    */
    'branding_logos' => [
        'login' => ['Anmeldeseite', 'Steht gross über dem Anmeldeformular.'],
        'header' => ['Kopfzeile', 'Steht oben links neben dem Namen — ein schmales, breites Logo passt hier am besten.'],
        'favicon' => ['Favicon', 'Das Symbol im Browser-Tab. Quadratisch, mindestens 32 × 32 Pixel.'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Art eines Server-Clusters
    |--------------------------------------------------------------------------
    |
    | Womit die Knoten ihre Daten zusammenhalten. Bewusst als Konfiguration
    | statt als Datenbank-Enum: Eine neue Technik ist damit eine Zeile hier,
    | keine Migration. "Sonstiges" faengt ab, was die Liste nicht kennt - dann
    | steht die Erklaerung in der Notiz.
    |
    */
    'cluster_types' => [
        'ceph' => 'Ceph (verteilter Speicher)',
        'replication' => 'Replikation (ZFS/Storage-Replikation)',
        'shared_storage' => 'Gemeinsamer Speicher (SAN/NFS/iSCSI)',
        'local' => 'Nur lokaler Speicher (ohne Replikation)',
        'other' => 'Sonstiges',
    ],

    /*
    |--------------------------------------------------------------------------
    | AD functional levels
    |--------------------------------------------------------------------------
    |
    | Domain and forest level. 2019 and 2022 introduced no level of their own -
    | they run at 2016, which is why they are missing here. The empty entry
    | comes first: the form preselects the first one, and a new domain must
    | not claim 2008 just because nobody looked yet.
    |
    */
    'sip_account_types' => [
        '' => 'Unbekannt',
        'trunk' => 'SIP-Trunk (Anlagenanschluss)',
        'single' => 'Einzelnummern (Mehrgeräteanschluss)',
    ],

    'ad_functional_levels' => [
        '' => 'Unbekannt',
        '2008' => 'Windows Server 2008',
        '2008R2' => 'Windows Server 2008 R2',
        '2012' => 'Windows Server 2012',
        '2012R2' => 'Windows Server 2012 R2',
        '2016' => 'Windows Server 2016',
        '2025' => 'Windows Server 2025',
    ],

    /*
    |--------------------------------------------------------------------------
    | Fernwartungsloesungen
    |--------------------------------------------------------------------------
    |
    | Welche im Haus benutzt wird, stellt ein Admin unter Einstellungen ein;
    | hier stehen die Muster. {id} und {password} werden ersetzt.
    |
    | Nur RustDesk uebergibt das Kennwort im Link. TeamViewer und AnyDesk
    | koennen das nicht - dort oeffnet der Knopf die Verbindung, das Kennwort
    | steht weiterhin zum Kopieren daneben. Ein Muster ohne {password} ist
    | deshalb kein Fehler, sondern der Normalfall.
    |
    */
    'remote_tools' => [
        'rustdesk' => [
            'label' => 'RustDesk',
            'url' => 'rustdesk://connection/new/{id}?password={password}',
            'icon' => 'svg.software.rustdesk',
            'id_label' => 'RustDesk ID',
            'password_label' => 'RustDesk-Kennwort',
        ],
        'teamviewer' => [
            'label' => 'TeamViewer',
            'url' => 'teamviewer10://control?device={id}',
            'icon' => 'svg.remote',
            'id_label' => 'TeamViewer ID',
            'password_label' => 'TeamViewer-Kennwort',
        ],
        'anydesk' => [
            'label' => 'AnyDesk',
            'url' => 'anydesk:{id}',
            'icon' => 'svg.remote',
            'id_label' => 'AnyDesk-Adresse',
            'password_label' => 'AnyDesk-Kennwort',
        ],
        'custom' => [
            'label' => 'Andere Lösung',
            // Replaced by the pattern stored in the admin area.
            'url' => '',
            'icon' => 'svg.remote',
            'id_label' => 'Fernwartungs-ID',
            'password_label' => 'Fernwartungs-Kennwort',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Bauform einer Firewall
    |--------------------------------------------------------------------------
    |
    | Eine Appliance steht im Schrank, eine virtuelle Firewall (OPNsense,
    | pfSense, auch die Securepoint UTM) laeuft auf einem Host. Die Bauform
    | entscheidet, ob ein Einbau ueberhaupt in Frage kommt.
    |
    */
    'firewall_form_factors' => [
        'appliance' => 'Appliance',
        'vm' => 'Virtuelle Maschine',
    ],

    // The server map and the VM card group and mark by it.
    'vm_kinds' => $vmArten,

    /*
    |--------------------------------------------------------------------------
    | Einbautiefe
    |--------------------------------------------------------------------------
    |
    | Belegt das Geraet die volle Schranktiefe, oder bleibt hinter ihm Platz
    | fuer einen weiteren Einbau? Wird fuer die kommende Rueckansicht der
    | Schraenke gebraucht.
    |
    */
    'server_depths' => $serverTiefen,

    /*
     * Device kinds that can be mounted into a rack.
     * Key = stable identifier in the editor (never accept class names from the client),
     * value = [model class, display name, appearance in the front view].
     * Order = order of the palette.
     * Precondition: the model has customer_id and a name field.
     */
    'rack_device_types' => [
        'server' => [Server::class, 'Server', 'server'],
        'networkswitch' => [NetworkSwitch::class, 'Switch', 'switch'],
        'patchpanel' => [PatchPanel::class, 'Patchfeld', 'patchpanel'],
        'nas' => [NAS::class, 'NAS', 'nas'],
        'router' => [Router::class, 'Router', 'router'],
        'firewall' => [Firewall::class, 'Firewall', 'router'],
        'ups' => [Ups::class, 'USV', 'ups'],
        // Name is optional for phone systems - PhoneSystem::rackName() falls
        // back to make and model.
        'phonesystem' => [PhoneSystem::class, 'TK-Anlage', 'router'],
        'recorder' => [Recorder::class, 'Recorder', 'server'],
        'securepointuma' => [SecurepointUMA::class, 'E-Mail-Archiv', 'server'],
    ],

    /*
     * Users that cannot be deleted on a demo instance (DEMO_MODE=true) and
     * whose password and role cannot be changed.
     *
     * Without this protection the first visitor who changes the admin
     * password or deletes the account locks out everyone else - until the
     * next hourly reset. Outside demo mode the list has no effect.
     */
    'demo_protected_users' => ['admin', 'techniker', 'kunde-rw', 'kunde-r'],

    /*
    |--------------------------------------------------------------------------
    | First start
    |--------------------------------------------------------------------------
    |
    | Optional fixed setup code for /setup, where the first administrator is
    | created. Without it, the production seeder generates one and prints it.
    | Has no effect once an administrator exists.
    |
    */

    'setup_token' => env('SETUP_TOKEN'),

    /*
    |--------------------------------------------------------------------------
    | Sprueche auf den Fehlerseiten
    |--------------------------------------------------------------------------
    |
    | Je Statuscode mehrere, zufaellig gezogen - beim zweiten Mal steht etwas
    | anderes da. Trocken statt albern: Wer hier landet, hatte gerade etwas
    | anderes vor, und ein Ausrufezeichen macht es nicht besser.
    |
    */

    'fehler_sprueche' => [
        403 => [
            'Diese Seite ist dokumentiert. Für dich aber nicht.',
            'Dafür braucht es Rechte, die seit dem Weggang des Kollegen niemand mehr vergeben kann.',
            'Zutritt nur für Personal mit Schlüssel. Der Schlüssel ist nicht dokumentiert.',
        ],
        404 => [
            'Der Vorgänger wusste, wo das war.',
            'Umbenannt, verschoben, vergessen. In dieser Reihenfolge.',
            'Nicht gefunden. Wie das Kennwort für den alten Switch.',
        ],
        419 => [
            'Deine Sitzung ist abgelaufen. Wie die Zertifikate, die du erneuern wolltest.',
            'Du warst kurz weg. Der Server hat die Gelegenheit genutzt, dich zu vergessen.',
        ],
        500 => [
            'Es lag nicht am DNS. Diesmal wirklich nicht.',
            'Wir haben es aus- und wieder eingeschaltet. Hat nicht geholfen.',
            'Irgendwo hat jemand etwas nicht dokumentiert.',
        ],
        503 => [
            'Das Update dauert fünf Minuten. Schon seit zwanzig.',
            'Wir dokumentieren gerade uns selbst. Gleich zurück.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Erlaubte Bildformate beim Hochladen
    |--------------------------------------------------------------------------
    |
    | Ohne SVG: Eine SVG-Datei darf Skript enthalten, und von derselben
    | Herkunft ausgeliefert waere das ausfuehrbarer Code auf jeder Seite - in
    | einer Dokumentation, in der Kennwoerter stehen.
    |
    | Eine Liste fuer alle drei Stellen (Logos, Rack-Katalog, Geraetemodelle):
    | Sie stand vorher zweimal wortgleich im Code, und ein spaeter erlaubtes
    | Format haette man an beiden Stellen nachtragen muessen.
    |
    */
    'bild_formate' => ['png', 'jpg', 'jpeg', 'webp'],

    /*
    |--------------------------------------------------------------------------
    | Verfahren eines SSH-Schluessels
    |--------------------------------------------------------------------------
    |
    | Feste Liste statt Freitext: "ed25519", "ED25519" und "Ed25519" waeren
    | sonst drei Verfahren. Die Beschriftungen sind Eigennamen und werden
    | nicht uebersetzt.
    |
    */
    'ssh_key_types' => [
        'ed25519' => 'Ed25519',
        'ecdsa' => 'ECDSA',
        'rsa' => 'RSA',
    ],

    /*
    |--------------------------------------------------------------------------
    | Spalten, deren Inhalt nie ins Protokoll darf
    |--------------------------------------------------------------------------
    |
    | spatie/activitylog liest die Werte ueber die Eloquent-Accessoren - ein
    | verschluesseltes Feld stuende sonst im Klartext im Protokoll, alter und
    | neuer Wert.
    |
    | Geschrieben wie die SPALTE heisst, nicht wie die Accessor-Methode: Die
    | Liste nannte einmal "uscpin" und "cloudBackupPassword", die Spalten heissen
    | "usc_pin" und "cloud_backup_password" - und damit standen USC-PIN und
    | Cloud-Backup-Kennwort im Protokoll. Ein Test in VerschluesselteSpaltenTest
    | gleicht diese Liste gegen die tatsaechlich verschluesselten Spalten ab.
    |
    */
    'secret_columns' => [
        'password',
        'private_key',
        'remotePassword',
        'bmcPassword',
        'dsrmpassword',
        'cloud_backup_password',
        'pppoe_password',
        'encryptionkey',
        'usc_pin',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Davon sind keine Kennwoerter
    |--------------------------------------------------------------------------
    |
    | Das remember_token ist ein Sitzungsmerkmal: Es aendert sich bei jeder
    | Anmeldung und waere als "Kennwort geaendert" schlicht falsch.
    |
    | Dasselbe gilt fuer die zweite Stufe: Das TOTP-Geheimnis und die
    | Wiederherstellungscodes gehoeren aus dem Protokoll heraus, sind aber
    | keine Kennwoerter - sie haetten im Kennwortverlauf nichts zu suchen.
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Welche Dateien hochgeladen werden duerfen
    |--------------------------------------------------------------------------
    |
    | Eine Positivliste, keine Sperrliste: Was hier nicht steht, kommt nicht
    | herein. Andersherum muesste man jede gefaehrliche Endung kennen, die es
    | gibt - und die naechste, die dazukommt.
    |
    | Gilt fuer die Dateien an Lizenzen und Zertifikaten. Bilder haben ihre
    | eigene, engere Liste (bild_formate).
    |
    */
    'datei_formate' => [
        // No SVG: an SVG may contain scripts, and one has no business on a
        // licence or a certificate anyway. For images it is absent for the
        // same reason in bild_formate.
        'pdf', 'png', 'jpg', 'jpeg', 'webp', 'gif',
        'txt', 'csv', 'rtf',
        'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods',
        'zip', '7z',
        'pem', 'crt', 'cer', 'key', 'p12', 'pfx',
    ],

    /** Largest allowed file in kilobytes. 20 MB, as with the customer files. */
    'datei_max_kb' => 20480,

    /*
    |--------------------------------------------------------------------------
    | Wie lange "Angemeldet bleiben" gilt
    |--------------------------------------------------------------------------
    |
    | Laravel laesst das Cookie ohne Angabe fuenf Jahre gelten. Fuer ein
    | Werkzeug, in dem die Kennwoerter ganzer Kundennetze liegen, ist das zu
    | lang: Ein gestohlenes Notebook waere damit ein Dauerzugang.
    |
    | 30 Tage - lang genug, dass niemand sich taeglich neu anmeldet, kurz
    | genug, dass ein vergessenes Geraet von selbst zufaellt. Eine
    | Kennwortaenderung beendet es ohnehin sofort, seit die Sitzung am
    | Kennwort-Hash haengt.
    |
    */
    'remember_days' => 30,

    /*
    |--------------------------------------------------------------------------
    | Farben der reservierten Bereiche im IPAM
    |--------------------------------------------------------------------------
    |
    | Je Netz bekommt jeder Bereich die naechste Farbe. Zwei Reservierungen,
    | die aneinanderstossen, waeren in einer Farbe eine einzige Flaeche - man
    | saehe nicht, wo die eine aufhoert.
    |
    | Die Klassen stehen ausgeschrieben da und werden nicht zusammengesetzt:
    | Tailwind erzeugt nur, was es im Quelltext findet. Ein 'border-'.$farbe
    | ergaebe eine Klasse, die es im CSS nicht gibt - und einen Bereich ohne
    | Farbe, ohne dass irgendwo ein Fehler erscheint. Tailwind findet diese
    | Datei ueber seine automatische Quellsuche, und ein Test prueft, dass
    | jede Klasse hier auch im gebauten CSS steht.
    |
    | Sechs reichen: Wer in einem Netz mehr als sechs Bereiche hat, bekommt ab
    | dem siebten wieder die erste Farbe - und die liegt dann weit genug weg.
    |
    */
    'ipam_farben' => [
        [
            'rand' => 'border-amber-400 dark:border-amber-500',
            'marke' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
            'text' => 'text-amber-800 dark:text-amber-200',
            'chip' => 'border-amber-200 bg-amber-50 dark:border-amber-900 dark:bg-amber-900/20',
            'chipText' => 'text-amber-800 dark:text-amber-200',
            'chipLeise' => 'text-amber-600 dark:text-amber-400',
            'balken' => 'bg-amber-400 dark:bg-amber-500',
        ],
        [
            'rand' => 'border-sky-400 dark:border-sky-500',
            'marke' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-200',
            'text' => 'text-sky-800 dark:text-sky-200',
            'chip' => 'border-sky-200 bg-sky-50 dark:border-sky-900 dark:bg-sky-900/20',
            'chipText' => 'text-sky-800 dark:text-sky-200',
            'chipLeise' => 'text-sky-600 dark:text-sky-400',
            'balken' => 'bg-sky-400 dark:bg-sky-500',
        ],
        [
            'rand' => 'border-violet-400 dark:border-violet-500',
            'marke' => 'bg-violet-100 text-violet-800 dark:bg-violet-900/40 dark:text-violet-200',
            'text' => 'text-violet-800 dark:text-violet-200',
            'chip' => 'border-violet-200 bg-violet-50 dark:border-violet-900 dark:bg-violet-900/20',
            'chipText' => 'text-violet-800 dark:text-violet-200',
            'chipLeise' => 'text-violet-600 dark:text-violet-400',
            'balken' => 'bg-violet-400 dark:bg-violet-500',
        ],
        [
            'rand' => 'border-emerald-400 dark:border-emerald-500',
            'marke' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
            'text' => 'text-emerald-800 dark:text-emerald-200',
            'chip' => 'border-emerald-200 bg-emerald-50 dark:border-emerald-900 dark:bg-emerald-900/20',
            'chipText' => 'text-emerald-800 dark:text-emerald-200',
            'chipLeise' => 'text-emerald-600 dark:text-emerald-400',
            'balken' => 'bg-emerald-400 dark:bg-emerald-500',
        ],
        [
            'rand' => 'border-rose-400 dark:border-rose-500',
            'marke' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200',
            'text' => 'text-rose-800 dark:text-rose-200',
            'chip' => 'border-rose-200 bg-rose-50 dark:border-rose-900 dark:bg-rose-900/20',
            'chipText' => 'text-rose-800 dark:text-rose-200',
            'chipLeise' => 'text-rose-600 dark:text-rose-400',
            'balken' => 'bg-rose-400 dark:bg-rose-500',
        ],
        [
            'rand' => 'border-cyan-400 dark:border-cyan-500',
            'marke' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-200',
            'text' => 'text-cyan-800 dark:text-cyan-200',
            'chip' => 'border-cyan-200 bg-cyan-50 dark:border-cyan-900 dark:bg-cyan-900/20',
            'chipText' => 'text-cyan-800 dark:text-cyan-200',
            'chipLeise' => 'text-cyan-600 dark:text-cyan-400',
            'balken' => 'bg-cyan-400 dark:bg-cyan-500',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Wie viele Zeilen eine Seite hat
    |--------------------------------------------------------------------------
    |
    | Die Vorgabe; geaendert wird sie unter Einstellungen > Allgemein. Die
    | Adminlisten sind kuerzer, weil sie schmaler sind - eine Rollenliste mit
    | 25 Zeilen ist Scrollen ohne Gewinn.
    |
    | Das Protokoll bleibt bei 50 und ist bewusst nicht dabei: Dort sucht man
    | nach einem Vorgang und ueberfliegt, statt zu lesen.
    |
    */
    'seiten' => [
        'liste' => 25,
        'admin' => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Bremse gegen Durchprobieren
    |--------------------------------------------------------------------------
    |
    | Die Vorgabe. Geaendert wird sie unter Einstellungen > Sicherheit.
    | Gelesen wird ausschliesslich ueber App\Models\Setting - dieselben drei
    | Zahlen standen vorher in LoginRequest und im TwoFactorChallengeController,
    | die zweite Stelle mit dem Kommentar "wie bei der Anmeldung selbst".
    |
    */
    'anmeldung' => [

        // Failed attempts per account and origin. Laravel ships five attempts
        // per minute; the same number applies here, but with a longer lockout.
        'versuche' => 5,

        // How long the lockout lasts, in minutes. One minute - the framework's
        // default - allows 300 attempts per hour and account. A quarter of an
        // hour makes that 20.
        'sperre_minuten' => 15,

        // Failed attempts per origin across all accounts. The counter above
        // includes the username - whoever tries one password against many
        // names never triggers it. Deliberately high: a whole office sits
        // behind one IP, and nobody should be able to lock it out because a
        // few people mistype in the morning.
        'versuche_je_herkunft' => 30,
    ],

    // How many passwords per minute and user: Admin -> Einstellungen ->
    // Sicherheit (Setting::passwordRevealsPerMinute, default 30).

    /*
    |--------------------------------------------------------------------------
    | Agent-Token
    |--------------------------------------------------------------------------
    |
    | Ein Agent-Token braucht eine Frist - unbegrenzte Token, die auf jedem
    | dokumentierten Rechner im Klartext liegen, sind ein Dauerzugang. Dieser
    | Wert füllt das Ablauffeld beim Anlegen vor und ist die Frist, die ein
    | Erneuern setzt.
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Installable agents (services)
    |--------------------------------------------------------------------------
    |
    | As opposed to the scripts in 'agenten' below, which run once by hand:
    | an agent is installed once and reports by itself. The agent page lets
    | the user choose between the two, and lists one tab per entry here - a
    | future Linux agent is an entry, not a new block in the view.
    |
    | 'download': route that hands out the file with URL and token embedded
    | (only shortly after creating a token). 'befehl': the command-line
    | alternative, :url and :token are filled in.
    |
    */
    'dienste' => [
        'windows' => [
            'name' => 'Windows',
            'kurz' => 'Dienst für Windows-Server und -PCs, meldet stündlich',
            'datei' => 'dokuvault-agent.exe',
            'download' => 'agent.service',
            'beschreibung' => 'Auf den Rechner kopieren und doppelklicken – Adresse und Token sind schon enthalten. Der Dienst erkennt die Rollen des Rechners selbst (Server, Domänencontroller, Hyper-V, Arbeitsplatz) und meldet stündlich; was er meldet und wie oft, stellst du danach hier unter „Installierte Agenten“ ein – dort gibt es auch „Jetzt melden“. Der Download ist 30 Minuten lang möglich und so vertraulich wie der Token.',
            'befehl' => '.\dokuvault-agent.exe install -url :url -token :token',
            // What an installed agent can do - switched on and off per
            // machine on the agent page (AgentInstallation).
            'rollen' => [
                'windows-server' => 'Server',
                'windows-ad' => 'Active Directory',
                'hyperv' => 'Hyper-V',
                'windows-client' => 'Arbeitsplatz',
                'veeam' => 'Veeam Backup',
                'windows-backup' => 'Windows-Sicherung',
                // Never switched on by detection - see AgentInstallation.
                'network-scan' => 'Netzwerk-Scan (SNMP)',
            ],
            // Shown always, not only after creating a token - one looks this
            // up months later.
            'deinstallieren' => [
                'Einstellungen → Apps → „DokuVault Agent“ → Deinstallieren (oder Systemsteuerung → Programme und Features).',
                'Oder als Administrator: C:\ProgramData\DokuVault\dokuvault-agent.exe uninstall',
                'Entfernt Dienst, Konfiguration samt Token und den Ordner C:\ProgramData\DokuVault. Den Token danach in DokuVault widerrufen.',
            ],
            'hinweise' => [
                'Was der Agent meldet, legst du nach der ersten Meldung unter „Installierte Agenten“ fest. Vorschlag statt Erkennung: -agents windows-server,windows-ad.',
                'Intervall: auf dieser Seite unter „Installierte Agenten“; -interval 15 ist nur der Vorschlag für den ersten Kontakt.',
                'Testen: run-once · Status: status · Token erneuern: set-token -token doc_…',
                'Protokoll: Ereignisanzeige (Quelle „DokuVault Agent“) und C:\ProgramData\DokuVault\agent.log. Unter einer Gruppenrichtlinie „AllSigned“ laufen die Scripte nicht.',
                'Netzwerk-Scan (SNMP): schaltet sich nie von selbst ein. Der Agent fragt die gewählten Netze einmal am Tag per SNMP (UDP 161) ab – Firewalls zwischen den Netzen müssen das durchlassen, und manche EDR- oder IDS-Produkte melden einen Scan als Angriff.',
            ],
        ],
        // systemd timer on the host instead of a program: Proxmox is Debian,
        // systemd and curl are always there.
        'proxmox' => [
            'name' => 'Proxmox',
            'kurz' => 'systemd-Timer auf dem Proxmox-Host, meldet stündlich',
            'datei' => 'dokuvault-agent-proxmox.sh',
            'download' => 'agent.service.proxmox',
            'beschreibung' => 'Auf den Proxmox-Host kopieren und als root ausführen – Adresse und Token sind schon enthalten. Der Agent meldet sofort und dann stündlich Host, VMs und Container; Intervall und „Jetzt melden“ hier unter „Installierte Agenten“. Der Download ist 30 Minuten lang möglich und so vertraulich wie der Token.',
            'befehl' => 'bash dokuvault-agent-proxmox.sh',
            'rollen' => [
                'proxmox' => 'Proxmox-Host',
            ],
            'deinstallieren' => [
                'Als root auf dem Proxmox-Host: dokuvault-agent-uninstall',
                'Entfernt Timer, Dienst, Konfiguration samt Token und /etc/dokuvault. Den Token danach in DokuVault widerrufen.',
            ],
            'hinweise' => [
                'Intervall: auf dieser Seite unter „Installierte Agenten“; INTERVAL=15 ist nur der Vorschlag für den ersten Kontakt.',
                'Sofort melden: „Jetzt melden“ unter „Installierte Agenten“ · Protokoll: journalctl -u dokuvault-agent.service',
                'Neuer Token: Agent mit der neuen Datei einfach erneut einrichten.',
            ],
        ],
        // Same installer as Proxmox (resources/agents/install/linux-agent.sh),
        // it runs linux-server.sh instead of proxmox.sh.
        'linux' => [
            'name' => 'Linux',
            'kurz' => 'systemd-Timer auf Debian/Ubuntu-Servern, meldet stündlich',
            'datei' => 'dokuvault-agent-linux.sh',
            'download' => 'agent.service.linux',
            'beschreibung' => 'Auf den Linux-Server (Debian/Ubuntu) kopieren und als root ausführen – Adresse und Token sind schon enthalten. Der Agent meldet Hardware, Betriebssystem, IP-Adresse und laufende Dienste; eine VM ergänzt den Eintrag, den der Proxmox- oder Hyper-V-Agent schon angelegt hat. Für Proxmox-Hosts den Proxmox-Agenten nehmen. Der Download ist 30 Minuten lang möglich und so vertraulich wie der Token.',
            'befehl' => 'bash dokuvault-agent-linux.sh',
            'rollen' => [
                'linux-server' => 'Linux-Server',
            ],
            'deinstallieren' => [
                'Als root auf dem Server: dokuvault-agent-uninstall',
                'Entfernt Timer, Dienst, Konfiguration samt Token und /etc/dokuvault. Den Token danach in DokuVault widerrufen.',
            ],
            'hinweise' => [
                'Intervall: auf dieser Seite unter „Installierte Agenten“; INTERVAL=15 ist nur der Vorschlag für den ersten Kontakt.',
                'Sofort melden: „Jetzt melden“ unter „Installierte Agenten“ · Protokoll: journalctl -u dokuvault-agent.service',
                'Braucht curl; für Hersteller/Modell/Seriennummer dmidecode (bei Debian/Ubuntu meist vorhanden).',
            ],
        ],
    ],

    // How often an installed agent reports, chosen per agent on the agent
    // page (minutes => label). The agents ask every five minutes whether a
    // run is due, so nothing below that makes sense.
    'agent_intervalle' => [
        15 => 'alle 15 Minuten',
        30 => 'alle 30 Minuten',
        60 => 'stündlich',
        120 => 'alle 2 Stunden',
        240 => 'alle 4 Stunden',
        1440 => 'täglich',
    ],
    // Fallback only - set under Admin -> Einstellungen -> Agenten, like the
    // silence threshold and the token validity (Setting::agent*).
    'agent_intervall_standard' => 60,

    /*
    |--------------------------------------------------------------------------
    | API-Token (persönliche Zugriffstoken)
    |--------------------------------------------------------------------------
    |
    | Wie das Agent-Token braucht auch ein persönliches Zugriffstoken eine
    | Frist - es spricht mit den Rechten seines Benutzers und liegt im Skript,
    | das es nutzt. Dieser Wert füllt das Ablauffeld beim Anlegen vor.
    |
    */
    'api_token' => [
        'gueltigkeit_tage_standard' => 365,
    ],

    /*
    |--------------------------------------------------------------------------
    | Anmeldung aus der iOS-App
    |--------------------------------------------------------------------------
    |
    | Die App bekommt bei der Anmeldung ein eigenes Token. Kuerzer als ein
    | Skript-Token: Ein Telefon geht eher verloren als ein Server, und neu
    | anmelden kostet in der App einen Blick (Face ID haelt nur das Token).
    | Die Anmeldung mit zweiter Stufe hat dazwischen wenige Minuten Zeit.
    |
    */
    'mobil' => [
        'token_tage' => 30,
        'zweite_stufe_minuten' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Fristen: wie lange vorher gewarnt wird
    |--------------------------------------------------------------------------
    |
    | Diese Werte sind die Vorgabe. Wer sie aendern will, tut das unter
    | Einstellungen > Fristen; erst wenn dort nichts steht, gilt, was hier
    | steht. Gelesen wird ausschliesslich ueber App\Models\Setting - die
    | Zahlen standen vorher an sieben Stellen einzeln im Code, und wer eine
    | davon aendert, laesst die uebrigen stehen.
    |
    */
    'fristen' => [

        // Licences, certificates and domains. All three are renewed, not
        // replaced - one deadline is enough for all three.
        'vertraege_tage' => 60,

        // Warranties. Kept apart from the contracts because that is the other
        // kind of work: a licence is renewed, a device without a warranty has
        // to be replaced. Replacement needs budget and a date.
        'garantie_tage' => 60,

        // Support end of the operating systems. Half a year, because
        // replacing a server wants planning, budgeting and a maintenance
        // window.
        'eol_tage' => 180,

        // How long a finished PDF export stays. The file holds every
        // credential of a customer in plain text, hence in hours rather than
        // days.
        'pdf_stunden' => 24,
    ],

    'non_password_secrets' => [
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Woran man ein Objekt erkennt
    |--------------------------------------------------------------------------
    |
    | Nicht jedes Model hat eine name-Spalte: Ein WLAN heisst ssid, eine
    | IP-Adresse address, ein Postfach mailAdress. Protokoll und Papierkorb
    | stellen dieselbe Frage - welcher Eintrag ist das eigentlich - und
    | beantworten sie jetzt aus derselben Liste. Die Reihenfolge entscheidet.
    |
    | Ein Model, das etwas Besseres weiss, ueberschreibt protokollName().
    |
    */
    'name_fields' => [
        'name',
        'ssid',
        'address',
        // Before username: a phone is named after its extension, a DECT
        // device after its role. Both carry a username beside that, often
        // "admin" - as a label that would be worse than a number.
        // worse than a number.
        'extension',
        'role',
        'username',
        'mailAdress',
        'domain',
        'provider',
        'description',
        'host',
        'key',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rechte fuer den Admin-Bereich
    |--------------------------------------------------------------------------
    |
    | Bis hierhin hing alles unter /admin an einer harten Pruefung auf die
    | Rolle 1: entweder ganz oder gar nicht. Eine zweite Technikergruppe, die
    | zum Beispiel den Papierkorb und das Protokoll sehen soll, aber keine
    | Benutzer anlegen darf, war damit nicht baubar.
    |
    | Ein Recht je Menuepunkt. Sie tauchen in der Rollenverwaltung von selbst
    | auf - dort landet alles, was nicht ins Sehen/Erstellen/Bearbeiten/Loeschen-
    | Schema passt, im Abschnitt "Weitere Rechte".
    |
    | Die Rolle 1 darf unabhaengig davon alles (Gate::before im
    | AppServiceProvider). Das schuetzt davor, sich selbst auszusperren: Wer
    | versehentlich "Rollen verwalten" abwaehlt, kaeme sonst nie wieder an die
    | Rollenverwaltung.
    |
    */
    'admin_permissions' => [
        // The description stands like this in the role management - hence with
        // umlauts, unlike the comments in this file.
        'admin_customer' => 'Kunden verwalten',
        'admin_user' => 'Benutzer verwalten',
        'admin_role' => 'Rollen und Rechte verwalten',
        'admin_team' => 'Teams verwalten',
        'admin_catalog' => 'Auswahlmenüs verwalten',
        'admin_operatingsystem' => 'Support-Ende (EOL) sehen',
        'admin_setting' => 'Einstellungen der Installation',
        'admin_trash' => 'Papierkorb über alle Kunden',
        'admin_activity' => 'Protokoll sehen',
        'admin_apitoken' => 'API-Token verwalten',
        'admin_backup' => 'Backups aller Kunden sehen',
        'admin_stats' => 'Statistik sehen',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rechte ausserhalb des Admin-Bereichs
    |--------------------------------------------------------------------------
    |
    | Die Fernwartungs-Suche hing an einer harten Pruefung auf die Rolle 10.
    | Eine zweite Technikergruppe haette sie damit nicht oeffnen koennen -
    | genau das, was hier moeglich werden soll.
    |
    */
    'extra_permissions' => [
        'remote_search' => 'Fernwartungs-Suche benutzen',
        // Agent page: tokens, downloads, installed agents. Was "see_hidden"
        // ("Verstecke Objekte sehen") before - a different matter.
        'agent_manage' => 'Agenten verwalten',
        // On- and offboarding checklists: IT works through them, the
        // customer reports new employees and approves sensitive drives.
        'checklist_manage' => 'Checklisten bearbeiten',
        'checklist_request' => 'Neue Mitarbeiter melden',
        'checklist_approve' => 'Berechtigungen freigeben',
        // What a customer has booked (ADR-0019). The catalog itself is
        // admin_catalog.
        'bookedservice_view' => 'Gebuchte Leistungen sehen',
        'bookedservice_manage' => 'Gebuchte Leistungen ändern',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ereignisse im Aktivitaetsprotokoll
    |--------------------------------------------------------------------------
    |
    | Beschriftung und Farbe je Ereignis. "password_changed" ist keines von
    | spatie, sondern unseres: Der Wert eines Kennworts darf nie ins Protokoll,
    | die Tatsache der Aenderung sehr wohl.
    |
    */
    'activity_events' => [
        'created' => ['Erstellt', 'text-green-700 bg-green-50 dark:text-green-400 dark:bg-green-900/30'],
        'updated' => ['Geändert', 'text-cerulean-700 bg-cerulean-50 dark:text-cerulean-400 dark:bg-gray-700'],
        'deleted' => ['Gelöscht', 'text-red-700 bg-red-50 dark:text-red-400 dark:bg-red-900/30'],
        'restored' => ['Wiederhergestellt', 'text-amber-700 bg-amber-50 dark:text-amber-400 dark:bg-amber-900/30'],
        'password_changed' => ['Kennwort geändert', 'text-purple-700 bg-purple-50 dark:text-purple-300 dark:bg-purple-900/30'],
        'kennwort_angesehen' => ['Kennwort angesehen', 'text-sky-700 bg-sky-50 dark:text-sky-300 dark:bg-sky-900/30'],
        'fernwartung_verbunden' => ['Fernwartung verbunden', 'text-sky-700 bg-sky-50 dark:text-sky-300 dark:bg-sky-900/30'],
        'pdf_heruntergeladen' => ['PDF mit Zugangsdaten', 'text-sky-700 bg-sky-50 dark:text-sky-300 dark:bg-sky-900/30'],
        'dokumentation_angesehen' => ['Dokumentation angesehen', 'text-sky-700 bg-sky-50 dark:text-sky-300 dark:bg-sky-900/30'],
        'anmeldung' => ['Angemeldet', 'text-gray-600 bg-gray-100 dark:text-gray-300 dark:bg-gray-700'],
        'anmeldung_gescheitert' => ['Anmeldung gescheitert', 'text-amber-700 bg-amber-50 dark:text-amber-400 dark:bg-amber-900/30'],
        'anmeldung_gesperrt' => ['Anmeldung gesperrt', 'text-red-700 bg-red-50 dark:text-red-400 dark:bg-red-900/30'],
        'zweite_stufe' => ['Zweite Stufe zurückgesetzt', 'text-purple-700 bg-purple-50 dark:text-purple-300 dark:bg-purple-900/30'],
        'agent_locked' => ['Agent gesperrt', 'text-red-700 bg-red-50 dark:text-red-400 dark:bg-red-900/30'],
        'agent_unlocked' => ['Agent entsperrt', 'text-green-700 bg-green-50 dark:text-green-400 dark:bg-green-900/30'],
        'members_changed' => ['Team-Mitglieder geändert', 'text-purple-700 bg-purple-50 dark:text-purple-300 dark:bg-purple-900/30'],
        'access_changed' => ['Zugriff geändert', 'text-purple-700 bg-purple-50 dark:text-purple-300 dark:bg-purple-900/30'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Wie ein Kennwortfeld heisst, wenn man es benennen muss
    |--------------------------------------------------------------------------
    |
    | Ein Geraet hat oft mehrere Kennwoerter. "Kennwort geaendert" allein waere
    | die halbe Auskunft - welches denn?
    |
    */
    'secret_field_labels' => [
        'password' => 'Kennwort',
        'remotePassword' => 'Fernwartungs-Kennwort',
        'bmcPassword' => 'BMC-Kennwort',
        'dsrmpassword' => 'DSRM-Kennwort',
        'cloud_backup_password' => 'Cloud-Backup-Kennwort',
        'pppoe_password' => 'PPPoE-Kennwort',
        'encryptionkey' => 'Verschlüsselungsschlüssel',
        'usc_pin' => 'USC-PIN',
    ],

    /*
    |--------------------------------------------------------------------------
    | Aufzeichnung der Herkunft auf der Demo
    |--------------------------------------------------------------------------
    |
    | Steuert, ob RecordDemoUsage die IP-Adresse mitschreibt:
    |
    |   'aus'    - gar nicht, die Aufzeichnung bleibt ohne Personenbezug
    |   'anonym' - gekuerzt auf /24 (IPv4) bzw. /48 (IPv6), Standard
    |   'voll'   - vollstaendig
    |
    | 'anonym' ist der Standard, weil es die Frage "woher kommen die Besucher"
    | genauso beantwortet: eine GeoIP-Abfrage liefert aus 91.65.42.0 dasselbe
    | Land wie aus der vollen Adresse. Die vollstaendige IP ist ein
    | personenbezogenes Datum und gehoert dann in die Datenschutzerklaerung.
    |
    */
    'demo_ip_logging' => env('DEMO_IP_LOGGING', 'anonym'),

    /*
    |--------------------------------------------------------------------------
    | Vertrauenswuerdige Proxys
    |--------------------------------------------------------------------------
    |
    | Steht ein Reverse-Proxy vor der App, sieht sie dessen Adresse statt der
    | des Besuchers - es sei denn, der Proxy steht hier. Dann wird stattdessen
    | X-Forwarded-For ausgewertet.
    |
    | Mehrere Eintraege mit Komma trennen, CIDR ist erlaubt:
    |
    |   TRUSTED_PROXIES=172.18.0.0/16,127.0.0.1
    |
    | '*' vertraut jedem. Bequem, aber dann kann jeder, der die App direkt
    | erreicht, per X-Forwarded-For eine beliebige Herkunft vortaeuschen -
    | vertretbar nur, wenn ausschliesslich der Proxy sie erreicht.
    |
    */
    'trusted_proxies' => env('TRUSTED_PROXIES', '10.0.254.2'),

    /*
    |--------------------------------------------------------------------------
    | HSTS
    |--------------------------------------------------------------------------
    |
    | Wie lange ein Browser nach dem ersten Besuch ueber https nur noch https
    | fuer diese Adresse und ihre Subdomains verwendet (Sekunden, ein Jahr als
    | Vorgabe). Gesendet wird der Header nur, wenn https im Spiel ist - siehe
    | SicherheitsHeader.
    |
    | HSTS_MAX_AGE=0 schaltet ihn ab. Gedacht fuer Installationen, deren
    | TLS-Endpunkt den Header selbst setzt: Stehen zwei davon in einer
    | Antwort, gilt im Browser der erste (RFC 6797), und das waere dann
    | unserer - auch wenn der Proxy die strengere Politik faehrt.
    |
    */
    'hsts_max_age' => (int) env('HSTS_MAX_AGE', 31536000),

    /*
     * Appearances of the drawn front view (x-rack.face).
     * Devices get them from rack_device_types, catalog items are chosen by
     * the admin per entry from this list.
     */
    'rack_appearances' => [
        'server' => 'Server (Laufwerksschächte)',
        'switch' => 'Switch (RJ45-Ports)',
        'nas' => 'NAS (Laufwerksschächte)',
        'router' => 'Router',
        'ups' => 'USV (Display)',
        'patchpanel' => 'Patchfeld',
        'cablering' => 'Rangierfeld (Kabelbügel)',
        'brush' => 'Kabeldurchführung (Bürste)',
        'shelf' => 'Fachboden',
        'pdu' => 'Steckdosenleiste',
        'blank' => 'Blindplatte',
    ],

    /*
    |--------------------------------------------------------------------------
    | Eigene Zeichnungen einzelner Geraetemodelle
    |--------------------------------------------------------------------------
    |
    | Die Blende des Geraetetyps (x-rack.face) trifft die Bauart:
    | Ein Switch sieht aus wie ein Switch. Wo ein Geraet ein Gesicht hat, das
    | man wiedererkennt, bekommt es stattdessen eine eigene Zeichnung.
    |
    | Schluessel => Beschriftung. Zu jedem Schluessel gehoert eine Ansicht
    | resources/views/components/rack/modelle/<schluessel>.blade.php, die
    | innerhalb des SVG von x-rack.face zeichnet und $ink, $h, $he, $mid und
    | $inset mitbekommt.
    |
    | Der Schluessel wird gegen diese Liste geprueft, bevor die Ansicht geladen
    | wird - sonst waere der Name einer Blade-Datei von aussen bestimmbar.
    |
    */
    'rack_model_drawings' => [
        'unifi-usw-pro-24-poe' => 'UniFi Switch Pro 24 PoE',
        'unifi-usw-pro-48-poe' => 'UniFi Switch Pro 48 PoE',
        'apc-smart-ups-rack' => 'APC Smart-UPS (Rack)',
        'dell-poweredge-1he' => 'Dell PowerEdge (1 HE)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Agenten der Auto-Dokumentation
    |--------------------------------------------------------------------------
    |
    | Ein Eintrag je Agent. Das Skript selbst liegt als Datei unter
    | resources/agents/ und traegt die Platzhalter __API_URL__ und
    | __AGENT_TOKEN__, die beim Erzeugen eines Tokens ersetzt werden.
    |
    | Dieselbe Liste traegt beides: den Download im AgentTokenController und
    | die Reiter auf der Agent-Seite. Vorher standen die Skripte als Heredoc im
    | Controller und die Reiter als fest verdrahtete Bloecke in der Ansicht -
    | jeder neue Agent haette beide Stellen erneut anfassen muessen.
    |
    | 'endpunkt' ist das letzte Segment der API-Route (/api/agent/<endpunkt>).
    | AgentenListeTest prueft, dass zu jeder Route unter middleware('agent')
    | ein Eintrag und eine Skriptdatei existiert - und umgekehrt.
    |
    | 'varianten': dieselbe Aufgabe, verschiedene Wege sie auszufuehren. Die
    | Agenten, die auf dem Geraet selbst laufen, haben genau eine - Windows.
    | Die drei, die eine fremde Schnittstelle abfragen, haben zusaetzlich eine
    | Bash-Fassung: sie laufen ohnehin irgendwo im Netz, und wer einen Mac vor
    | sich hat, soll dafuer nicht erst PowerShell nachinstalluieren muessen.
    |
    | 'zugangsdaten': true bei Agenten, die eine fremde Schnittstelle abfragen
    | (vCenter, UniFi, Graph) statt auf dem Geraet selbst zu laufen. Diese
    | Zugangsdaten werden dem Skript beim Aufruf mitgegeben und NICHT in
    | DokuVault gespeichert - sonst waere "der Token darf ausschliesslich
    | dokumentieren" nur die halbe Wahrheit.
    |
    */
    'agenten' => [

        'proxmox' => [
            'name' => 'Proxmox',
            'endpunkt' => 'proxmox',
            'kurz' => 'Host, VMs und LXC-Container',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Gerät aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest Host-Daten (Hersteller, Modell, Seriennummer, IP, CPU, Arbeitsspeicher, Proxmox-Version, Kernel, Storage-Pools) sowie alle laufenden VMs und LXC-Container (Name, IP, Status, Kerne, Arbeitsspeicher) – rein lesend, verändert nichts auf dem Host.',
                'Legt den Host als Server an und jede VM bzw. jeden Container als eigenen Eintrag – oder aktualisiert sie, wenn sie schon existieren. Nichts wird gelöscht.',
                'Das Betriebssystem wird nur zugeordnet, nie angelegt: Gemeldet wird, was im Gast in /etc/os-release steht („debian 12"), und eingetragen wird nur, was der Katalog schon führt. Passt nichts, bleibt das Feld leer – „Debian 12" und „Debian 13" haben verschiedene Support-Enden, ein Sammeleintrag „Linux" hätte gar keins. Bei VMs setzt das den QEMU-Gastagenten voraus, bei Containern einen laufenden Container.',
                'Im Cluster legt der erste Knoten den Cluster an (Name aus corosync.conf), jeder weitere findet ihn wieder; Knoten und Gäste werden ihm zugeordnet, solange sie noch keinem angehören. Ein von Hand angelegter Cluster gleichen Namens wird übernommen. Die Technik ergibt sich beim Anlegen aus Ceph, Replikation oder gemeinsamem Speicher und bleibt danach, wie man sie wählt.',
                'Dienste, Zugangsdaten und andere manuell gepflegte Angaben bleiben unangetastet.',
                'Mehrfaches Ausführen aktualisiert dieselben Einträge, statt Duplikate anzulegen – das Script lässt sich also gefahrlos per Cronjob wiederholen.',
            ],
            'varianten' => [
                [
                    'name' => 'Bash',
                    'skript' => 'proxmox.sh',
                    'datei' => 'proxmox-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf dem Proxmox-Host (als root):',
                    'aufruf' => 'bash proxmox-doku.sh',
                    'ueberschreiben' => 'bash proxmox-doku.sh https://euer-server/api/agent/proxmox',
                ],
            ],
        ],

        'hyperv' => [
            'name' => 'Hyper-V',
            'endpunkt' => 'hyperv',
            'kurz' => 'Host und virtuelle Maschinen',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Host aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest Host-Daten (Hersteller, Modell, Seriennummer, Betriebssystem, IP, CPU, Arbeitsspeicher) über WMI/CIM sowie alle virtuellen Maschinen mit Name, Status, Kernen, Arbeitsspeicher und IP-Adresse – rein lesend, verändert nichts am Host und startet keine VM.',
                'Legt den Host als Server an und jede VM als eigenen Eintrag – oder aktualisiert sie, wenn sie schon existieren. Nichts wird gelöscht.',
                'Dienste, Zugangsdaten und andere manuell gepflegte Angaben bleiben unangetastet.',
                'Mehrfaches Ausführen aktualisiert dieselben Einträge, statt Duplikate anzulegen – als geplante Aufgabe wiederholbar.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'hyperv.ps1',
                    'datei' => 'hyperv-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf dem Hyper-V-Host (als Administrator):',
                    'aufruf' => '.\\hyperv-doku.ps1',
                    'ueberschreiben' => '.\\hyperv-doku.ps1 -ApiUrl "https://euer-server/api/agent/hyperv"',
                ],
            ],
        ],

        'windows-server' => [
            'name' => 'Windows-Server',
            'endpunkt' => 'windows-server',
            'kurz' => 'Server samt installierter Rollen',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Server aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest lokale Systeminformationen (Hersteller, Modell, Seriennummer, Betriebssystem, IP, CPU, Arbeitsspeicher) über WMI/CIM sowie die installierten Serverrollen über Get-WindowsFeature – rein lesend, keine Benutzerdaten.',
                'Legt den Rechner als Server-Eintrag an – nicht als Client. Der Windows-Client-Agent ist für Arbeitsplatzrechner gedacht; auf einem Server ausgeführt landet er unter „Clients".',
                'Trägt die gefundenen Rollen (AD, DNS, DHCP, Dateiserver …) als Dienste ein, sofern das Feld noch leer ist. Selbst eingetragene Dienste bleiben stehen.',
                'Mehrfaches Ausführen aktualisiert denselben Eintrag, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'windows-server.ps1',
                    'datei' => 'windows-server-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf dem Server (als Administrator):',
                    'aufruf' => '.\\windows-server-doku.ps1',
                    'ueberschreiben' => '.\\windows-server-doku.ps1 -ApiUrl "https://euer-server/api/agent/windows-server"',
                ],
            ],
        ],

        'windows-ad' => [
            'name' => 'Windows AD',
            'endpunkt' => 'windows-ad',
            'kurz' => 'AD-Benutzer und -Gruppen',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom DC aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest alle Active-Directory-Benutzer und -Gruppen über das ActiveDirectory-Modul – rein lesend, verändert nichts im Verzeichnis.',
                'Gemeldet werden nur „echte" Benutzer (inkl. dem eingebauten Administrator, ohne Gast/krbtgt/DefaultAccount) und selbst angelegte Gruppen – Standard-/Built-in-Gruppen werden ausgelassen.',
                'Legt sie als AD-Benutzer bzw. AD-Gruppen an oder aktualisiert Name, Anmeldename, E-Mail-Adresse und Aktiv-Status. Kennwörter werden nie ausgelesen oder gesetzt – die bleiben ausschließlich manuell gepflegt.',
                'Mehrfaches Ausführen aktualisiert dieselben Einträge, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'windows-ad.ps1',
                    'datei' => 'windows-ad-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Domaincontroller bzw. Rechner mit RSAT-AD-Modul:',
                    'aufruf' => '.\\windows-ad-doku.ps1',
                    'ueberschreiben' => '.\\windows-ad-doku.ps1 -ApiUrl "https://euer-server/api/agent/windows-ad"',
                ],
            ],
        ],

        'linux-server' => [
            'name' => 'Linux-Server',
            'endpunkt' => 'linux-server',
            'kurz' => 'Debian-/Ubuntu-Server',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Server aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest Hersteller, Modell, Seriennummer (dmidecode), Betriebssystem (/etc/os-release), IP-Adresse und laufende Dienste (systemctl) – rein lesend.',
                'Hardware wird als Server angelegt oder aktualisiert. Eine VM ergänzt den Eintrag gleichen Namens, den der Proxmox- oder Hyper-V-Agent angelegt hat; ohne Treffer entsteht eine VM.',
                'Dienste werden nur eingetragen, solange das Feld leer ist – von Hand gepflegte bleiben.',
            ],
            'varianten' => [
                [
                    'name' => 'Bash',
                    'skript' => 'linux-server.sh',
                    'datei' => 'linux-server-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf dem Linux-Server (als root):',
                    'aufruf' => 'bash linux-server-doku.sh',
                    'ueberschreiben' => 'bash linux-server-doku.sh https://euer-server/api/agent/linux-server',
                ],
            ],
        ],

        // Backups: both report to the same endpoint, each job carries its
        // software. Proxmox vzdump jobs come with the Proxmox report.
        'veeam' => [
            'name' => 'Veeam',
            'endpunkt' => 'backup',
            'kurz' => 'Backup-Jobs aus Veeam B&R',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Veeam-Server aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest die Backup-Jobs über die Veeam-PowerShell (Get-VBRJob) – rein lesend, startet und ändert keine Jobs.',
                'Legt je Job einen Backup-Eintrag an oder aktualisiert ihn: gesicherte Objekte, Ziel-Repository, Zeitplan, Aufbewahrung, Ergebnis und Zeitpunkt des letzten Laufs, letzter Erfolg.',
                'Ein von Hand angelegtes Backup mit gleichem Namen wird übernommen; Kennwort und Notizen bleiben unangetastet.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'veeam.ps1',
                    'datei' => 'veeam-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf dem Veeam-Backup-Server (als Administrator):',
                    'aufruf' => '.\\veeam-doku.ps1',
                    'ueberschreiben' => '.\\veeam-doku.ps1 -ApiUrl "https://euer-server/api/agent/backup"',
                ],
            ],
        ],

        'windows-backup' => [
            'name' => 'Windows-Sicherung',
            'endpunkt' => 'backup',
            'kurz' => 'Windows Server-Sicherung (wbadmin)',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Server aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest die eingerichtete Windows Server-Sicherung (Get-WBPolicy, Get-WBSummary) – rein lesend.',
                'Legt einen Backup-Eintrag je Server an oder aktualisiert ihn: Volumes/Systemstatus, Sicherungsziel, Zeiten, Ergebnis der letzten Sicherung, letzter Erfolg.',
                'Ohne eingerichtete Sicherung wird nichts gemeldet.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'windows-backup.ps1',
                    'datei' => 'windows-backup-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf dem Windows-Server (als Administrator):',
                    'aufruf' => '.\\windows-backup-doku.ps1',
                    'ueberschreiben' => '.\\windows-backup-doku.ps1 -ApiUrl "https://euer-server/api/agent/backup"',
                ],
            ],
        ],

        'windows-client' => [
            'name' => 'Windows-Client',
            'endpunkt' => 'windows-client',
            'kurz' => 'Arbeitsplatzrechner',
            'zugangsdaten' => false,
            'erreichbar_von' => 'Diese URL muss vom Client aus erreichbar sein. Falls nicht, beim Aufruf überschreiben:',
            'macht' => [
                'Liest ausschließlich lokale Systeminformationen (Hersteller, Modell, Seriennummer, Betriebssystem, IP-Adresse) über WMI/CIM sowie die MachineGuid aus der Registry – rein lesend, keine Benutzerdaten, keine installierte Software.',
                'Legt den Rechner als Computer-Eintrag an oder aktualisiert ihn, wenn er schon existiert.',
                'Mehrfaches Ausführen aktualisiert denselben Eintrag, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'windows-client.ps1',
                    'datei' => 'windows-client-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf dem Arbeitsplatzrechner:',
                    'aufruf' => '.\\windows-client-doku.ps1',
                    'ueberschreiben' => '.\\windows-client-doku.ps1 -ApiUrl "https://euer-server/api/agent/windows-client"',
                ],
            ],
        ],

        'unifi' => [
            'name' => 'UniFi',
            'endpunkt' => 'unifi',
            'kurz' => 'Switches, Accesspoints und WLANs',
            'zugangsdaten' => true,
            'erreichbar_von' => 'Diese URL muss von diesem Rechner aus erreichbar sein. Falls nicht, zusätzlich überschreiben:',
            'macht' => [
                'Meldet sich am UniFi-Controller an und liest Switches, Accesspoints und WLANs (Name, Modell, Seriennummer, MAC, IP, SSID, Verschlüsselung) – rein lesend, verändert nichts am Controller.',
                'Die WLAN-Passphrase kommt mit und liegt verschlüsselt im WLAN-Eintrag – in einer Dokumentation ist genau sie das, was man nachschlägt. Ändert sie jemand am Controller, zieht der nächste Lauf nach. Wer das nicht will, ruft das Script mit „--ohne-kennwoerter" bzw. „-OhneKennwoerter" auf; dann bleibt eine gepflegte Passphrase unangetastet.',
                'Legt Switches, Accesspoints und WLANs als eigene Einträge an oder aktualisiert sie. Nichts wird gelöscht.',
                'Bezieht ein Gerät seine Adresse per DHCP, steht es im IPAM am DHCP-Bereich und nicht auf einer festen Adresse – die kann morgen eine andere sein. Bekommt das Gerät später eine feste Adresse, bekommt es wieder eine eigene Zeile; eine selbst geschriebene Bezeichnung bleibt unangetastet.',
                'Die Zugangsdaten des Controllers werden dem Script beim Aufruf mitgegeben und nicht in DokuVault gespeichert. Ein Konto mit reinen Leserechten genügt.',
                'Hat der Controller mehrere Sites, muss eine gewählt werden – der Token gehört zu genau einem Kunden. Ohne Angabe zeigt das Script die vorhandenen Sites und bricht ab, statt die falsche zu dokumentieren.',
                'Mehrfaches Ausführen aktualisiert dieselben Einträge, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'unifi.ps1',
                    'datei' => 'unifi-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Windows-Rechner, der den UniFi-Controller erreicht:',
                    'aufruf' => '.\\unifi-doku.ps1 -Controller "https://unifi.local" -User "doku" -Password "…" -Site "Kunde A" -ZertifikatIgnorieren',
                    'ueberschreiben' => '.\\unifi-doku.ps1 -Controller "https://unifi.local" -User "doku" -Password "…" -ApiUrl "https://euer-server/api/agent/unifi"',
                ],
                [
                    'name' => 'Bash',
                    'skript' => 'unifi.sh',
                    'datei' => 'unifi-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf einem Mac oder Linux-Rechner, der den UniFi-Controller erreicht (braucht curl und jq; das Kennwort wird abgefragt):',
                    'aufruf' => 'bash unifi-doku.sh --controller https://unifi.local --user doku --site "Kunde A" --unsicher',
                    'ueberschreiben' => 'bash unifi-doku.sh --controller https://unifi.local --user doku --api-url https://euer-server/api/agent/unifi',
                ],
            ],
        ],

        // Its own script per vendor - the endpoint is shared and neutral, so
        // Securepoint gets a script of its own reporting there as well.
        'opnsense' => [
            'name' => 'Firewall OPNsense',
            'endpunkt' => 'firewall',
            'kurz' => 'Firmware, Schnittstellen, VLANs mit DHCP, VPNs, Portweiterleitungen',
            'zugangsdaten' => true,
            'erreichbar_von' => 'Diese URL muss von diesem Rechner aus erreichbar sein. Falls nicht, zusätzlich überschreiben:',
            'macht' => [
                'Fragt die REST-API der OPNsense nach Version, Schnittstellen, VPNs (IPsec, OpenVPN, WireGuard), Portweiterleitungen und Gateways – rein lesend, verändert nichts an der Firewall.',
                'Legt die Firewall an oder aktualisiert sie. Eine schon von Hand dokumentierte Firewall wird über die Seriennummer gefunden und übernommen. Name, Zugangsdaten, Notizen und Einbauort bleiben, wie sie sind.',
                'Jede interne Schnittstelle wird ein Netz unter Netzwerk → VLAN – mit VLAN-ID, der Firewall als Gateway, dem DHCP-Bereich aus Dnsmasq oder Kea und den DNS-Servern, die DHCP dort verteilt (ohne eigene Angabe die Firewall). Ein schon angelegtes Netz wird über Netzadresse und Maske gefunden und nur in leeren Feldern ergänzt; WAN wird übersprungen, gelöscht wird nichts. Die Adressen der Firewall landen im IPAM, VPNs, Portweiterleitungen und Gateways auf ihrer Karte.',
                'API-Key und Secret werden dem Script beim Aufruf mitgegeben und nicht in DokuVault gespeichert.',
                'Rechte des API-Benutzers (System → Zugang → Benutzer): Lobby: Dashboard, System: Firmware, Status: Interfaces, Interfaces: VLAN, VPN: IPsec: Connections, VPN: OpenVPN: Instances, VPN: WireGuard: Configuration, Firewall: NAT: Destination NAT, System: Gateways – dazu für DHCP „Services: Dnsmasq DNS/DHCP: Settings“ oder „Services: DHCP: Kea(v4)“, je nachdem, welcher läuft. Fehlt eines, nennt das Script den Bereich und lässt nur ihn weg.',
                'Reine Leserechte kennt die OPNsense nicht – das Script liest nur, der Schlüssel könnte mehr. Deshalb einen eigenen Benutzer nur dafür anlegen und den Schlüssel nicht weitergeben.',
                'Mehrfaches Ausführen aktualisiert denselben Eintrag, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'opnsense.ps1',
                    'datei' => 'opnsense-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Windows-Rechner, der die OPNsense erreicht:',
                    'aufruf' => '.\\opnsense-doku.ps1 -Url "https://opnsense.local" -Key "…" -Secret "…" -ZertifikatIgnorieren',
                    'ueberschreiben' => '.\\opnsense-doku.ps1 -Url "https://opnsense.local" -Key "…" -Secret "…" -ApiUrl "https://euer-server/api/agent/firewall"',
                ],
                [
                    'name' => 'Bash',
                    'skript' => 'opnsense.sh',
                    'datei' => 'opnsense-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf einem Mac oder Linux-Rechner, der die OPNsense erreicht (braucht curl und jq; das Secret wird abgefragt):',
                    'aufruf' => 'bash opnsense-doku.sh --url https://opnsense.local --key … --unsicher',
                    'ueberschreiben' => 'bash opnsense-doku.sh --url https://opnsense.local --key … --api-url https://euer-server/api/agent/firewall',
                ],
            ],
        ],

        'securepoint' => [
            'name' => 'Firewall Securepoint',
            'endpunkt' => 'firewall',
            'kurz' => 'UTM: Version, Lizenz, Schnittstellen, VLANs mit DHCP, VPNs, Portweiterleitungen',
            'zugangsdaten' => true,
            'erreichbar_von' => 'Diese URL muss von diesem Rechner aus erreichbar sein. Falls nicht, zusätzlich überschreiben:',
            'macht' => [
                'Die UTM hat keine REST-API: Das Script meldet sich per SSH an und liest alles mit „spcli“ – in einer einzigen Verbindung, rein lesend, verändert nichts an der UTM.',
                'Legt die Firewall an oder aktualisiert sie, mit Seriennummer, Version und Lizenzlaufzeit (für die Ablauf-Mail). Eine schon von Hand dokumentierte UTM wird über die Seriennummer gefunden und übernommen. Name, Zugangsdaten, Notizen und Einbauort bleiben, wie sie sind.',
                'Jede interne Schnittstelle wird ein Netz unter Netzwerk → VLAN – benannt nach ihrer Zone, mit VLAN-ID, der UTM als Gateway, DHCP-Bereich und DNS-Servern. Ein schon angelegtes Netz wird nur in leeren Feldern ergänzt; WAN wird übersprungen, gelöscht wird nichts.',
                'VPNs (IPsec, OpenVPN, WireGuard) erscheinen mit Name und Gegenstelle – Pre-Shared Keys und andere Geheimnisse liest spcli zwar mit, das Script schickt sie aber nicht weiter. Portweiterleitungen (Regeln mit DESTNAT) stehen mit aufgelöstem Ziel und Port auf der Karte.',
                'Gebraucht wird ein SSH-Zugang, der spcli aufrufen darf (root). Kennwort oder Schlüssel werden beim Aufruf abgefragt bzw. mitgegeben und nicht in DokuVault gespeichert. SSH muss auf der UTM für den Rechner freigegeben sein.',
                'Mehrfaches Ausführen aktualisiert denselben Eintrag, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'securepoint.ps1',
                    'datei' => 'securepoint-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Windows-Rechner, der die UTM per SSH erreicht (OpenSSH-Client, ab Windows 10 dabei):',
                    'aufruf' => '.\\securepoint-doku.ps1 -Host "192.168.175.1"',
                    'ueberschreiben' => '.\\securepoint-doku.ps1 -Host "192.168.175.1" -ApiUrl "https://euer-server/api/agent/firewall"',
                ],
                [
                    'name' => 'Bash',
                    'skript' => 'securepoint.sh',
                    'datei' => 'securepoint-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf einem Mac oder Linux-Rechner, der die UTM per SSH erreicht (braucht ssh und jq; das Kennwort wird abgefragt):',
                    'aufruf' => 'bash securepoint-doku.sh --host 192.168.175.1',
                    'ueberschreiben' => 'bash securepoint-doku.sh --host 192.168.175.1 --api-url https://euer-server/api/agent/firewall',
                ],
            ],
        ],

        'vmware' => [
            'name' => 'VMware',
            'endpunkt' => 'vmware',
            'kurz' => 'ESXi-Hosts und virtuelle Maschinen',
            'zugangsdaten' => true,
            'erreichbar_von' => 'Diese URL muss von diesem Rechner aus erreichbar sein. Falls nicht, zusätzlich überschreiben:',
            'macht' => [
                'Fragt die vSphere-REST-Schnittstelle nach Hosts und virtuellen Maschinen (Name, Status, Kerne, Arbeitsspeicher) – rein lesend, kein PowerCLI nötig, verändert nichts an der Umgebung.',
                'Legt jeden ESXi-Host als Server an und jede VM als eigenen Eintrag – oder aktualisiert sie. Nichts wird gelöscht.',
                'Die vCenter-Zugangsdaten werden dem Script beim Aufruf mitgegeben und nicht in DokuVault gespeichert. Ein Konto mit der Rolle „Read-only" genügt.',
                'Mehrfaches Ausführen aktualisiert dieselben Einträge, statt Duplikate anzulegen.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'vmware.ps1',
                    'datei' => 'vmware-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Windows-Rechner, der vCenter erreicht:',
                    'aufruf' => '.\\vmware-doku.ps1 -Server "vcenter.local" -User "doku@vsphere.local" -Password "…" -ZertifikatIgnorieren',
                    'ueberschreiben' => '.\\vmware-doku.ps1 -Server "vcenter.local" -User "doku@vsphere.local" -Password "…" -ApiUrl "https://euer-server/api/agent/vmware"',
                ],
            ],
        ],

        'microsoft365' => [
            'name' => 'Microsoft 365',
            'endpunkt' => 'microsoft365',
            'kurz' => 'Postfächer, Domains und Lizenzen',
            'zugangsdaten' => true,
            'erreichbar_von' => 'Diese URL muss von diesem Rechner aus erreichbar sein. Falls nicht, zusätzlich überschreiben:',
            'macht' => [
                'Fragt Microsoft Graph nach Postfächern, verifizierten Domains und gebuchten Lizenzen (Name, Adresse, Anzahl) – rein lesend, verändert nichts im Tenant.',
                'Legt Postfächer, Domains und Lizenzen als eigene Einträge an oder aktualisiert sie. Nichts wird gelöscht.',
                'Voraussetzung ist eine einmalig angelegte App-Registrierung mit ausschließlich lesenden Berechtigungen: User.Read.All, Domain.Read.All, Organization.Read.All.',
                'Tenant-Id, Client-Id und Secret werden dem Script beim Aufruf mitgegeben und nicht in DokuVault gespeichert.',
            ],
            'varianten' => [
                [
                    'name' => 'PowerShell',
                    'skript' => 'microsoft365.ps1',
                    'datei' => 'microsoft365-doku.ps1',
                    'ausfuehren_auf' => 'Ausführen auf einem Windows-Rechner mit Internetzugang:',
                    'aufruf' => '.\\microsoft365-doku.ps1 -TenantId "…" -ClientId "…" -ClientSecret "…"',
                    'ueberschreiben' => '.\\microsoft365-doku.ps1 -TenantId "…" -ClientId "…" -ClientSecret "…" -ApiUrl "https://euer-server/api/agent/microsoft365"',
                ],
                [
                    'name' => 'Bash',
                    'skript' => 'microsoft365.sh',
                    'datei' => 'microsoft365-doku.sh',
                    'ausfuehren_auf' => 'Ausführen auf einem Mac oder Linux-Rechner mit Internetzugang (braucht curl und jq; das Secret wird abgefragt):',
                    'aufruf' => 'bash microsoft365-doku.sh --tenant-id "…" --client-id "…"',
                    'ueberschreiben' => 'bash microsoft365-doku.sh --tenant-id "…" --client-id "…" --api-url https://euer-server/api/agent/microsoft365',
                ],
            ],
        ],

    ],
];
