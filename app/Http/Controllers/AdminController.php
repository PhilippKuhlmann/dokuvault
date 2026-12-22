<?php

namespace App\Http\Controllers;

use App\Models\Accesspoint;
use App\Models\ADUser;
use App\Models\Camera;
use App\Models\Certificate;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Firewall;
use App\Models\LicenseAccess;
use App\Models\LicenseSoftware;
use App\Models\LicenseWindows;
use App\Models\NAS;
use App\Models\NetworkSwitch;
use App\Models\OperatingSystem;
use App\Models\Phone;
use App\Models\Printer;
use App\Models\Role;
use App\Models\Router;
use App\Models\Server;
use App\Models\Setting;
use App\Models\User;
use App\Models\VM;
use App\Models\Wifi;
use App\Support\CustomerAccess;
use App\Support\ExpiringItems;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

class AdminController extends Controller
{
    /** Contracts that run out - warranties and silent agents belong to the customer dashboard. */
    private const EXPIRY_KINDS = ['licensesoftware', 'certificate', 'domain', 'firewall'];

    public function __construct()
    {
        $this->middleware(['isAdmin']);
    }

    /**
     * Die Zahlen des Dashboards, fuer eine Viertelstunde gemerkt.
     *
     * COUNT(*) ohne WHERE liest bei InnoDB den ganzen Index. Bei 10 Millionen
     * Datensaetzen kostete das 1595 ms fuer vier Tabellen - und das Dashboard
     * zeigt sechzehn. Eine Viertelstunde alte Zahl ist hier voellig genug: Es
     * sind Kennzahlen, keine Kontostaende.
     *
     * Wer die Zahl sofort braucht, oeffnet die Liste dahinter - die zaehlt
     * ihre Eintraege selbst und ist durch den Kundenfilter schnell.
     */
    protected function numbers(): array
    {
        // One cache per set of hidden customers (teams): what one admin may
        // count is not what the next one may see.
        $hidden = CustomerAccess::hiddenIds(auth()->user());
        $key = 'admin.zahlen'.($hidden ? '.'.md5(implode(',', $hidden)) : '');

        return Cache::remember($key, now()->addMinutes(15), fn () => [
            'users' => CustomerAccess::exceptHidden(User::query())->count(),
            'customers' => Customer::count(),
            'roles' => Role::count(),
            'activities' => CustomerAccess::exceptHidden(Activity::query())->count(),
            'servers' => Server::count(),
            'vms' => VM::count(),
            'computers' => Computer::count(),
            'nas' => NAS::count(),
            'netzwerk' => NetworkSwitch::count() + Accesspoint::count() + Router::count() + Firewall::count(),
            'wifis' => Wifi::count(),
            'printers' => Printer::count(),
            'cameras' => Camera::count(),
            'phones' => Phone::count(),
            'adusers' => ADUser::count(),
            'lizenzen' => LicenseSoftware::count() + LicenseWindows::count() + LicenseAccess::count(),
            'certificates' => Certificate::count(),
        ]);
    }

    public function index()
    {
        // Gezaehlt wird nicht bei jedem Aufruf: COUNT(*) ohne Einschraenkung
        // liest den ganzen Index. Gemessen bei 10 Millionen Datensaetzen: 1595
        // ms fuer vier Tabellen, mit allen Kacheln zusammen mehrere Sekunden -
        // fuer Zahlen, die niemand sekundengenau braucht.
        $zahlen = $this->numbers();

        // Nur Kacheln, die auch zu oeffnen sind. Eine Kachel, die beim Klick
        // 403 liefert, ist schlechter als keine - und die Zahl darauf verraet
        // ohnehin etwas ueber einen Bereich, den der Benutzer nicht sehen soll.
        $tiles = collect([
            ['label' => 'Benutzer', 'icon' => 'svg.user',     'count' => $zahlen['users'],      'route' => route('admin.user.index'),     'can' => 'admin_user'],
            ['label' => 'Kunden',   'icon' => 'svg.office',   'count' => $zahlen['customers'],  'route' => route('admin.customer.index'), 'can' => 'admin_customer'],
            ['label' => 'Rollen',   'icon' => 'svg.group',    'count' => $zahlen['roles'],      'route' => route('admin.role.index'),     'can' => 'admin_role'],
            ['label' => 'Aktivitäten', 'icon' => 'svg.document', 'count' => $zahlen['activities'], 'route' => route('admin.activity.index'), 'can' => 'admin_activity'],
        ])->filter(fn ($tile) => Gate::allows($tile['can']))->values()->all();

        // What expires or has expired, across all customers - built by
        // ExpiringItems like the expiry mail: the same deadlines (Admin ->
        // Fristen), only kinds the role may see, no customer hidden by teams.
        $expiring = ExpiringItems::forUser(auth()->user(), self::EXPIRY_KINDS)
            ->merge($this->operatingSystemsAtEol())
            ->sortBy('date')
            ->take(12)
            ->values();
        $horizon = Setting::contractDeadline();

        // Globale Inventar-Statistik (über alle Kunden)
        $inventory = [
            ['label' => 'Server',      'icon' => 'svg.servers',  'count' => $zahlen['servers']],
            ['label' => 'VMs',         'icon' => 'svg.server',   'count' => $zahlen['vms']],
            ['label' => 'Computer',    'icon' => 'svg.computer', 'count' => $zahlen['computers']],
            ['label' => 'NAS',         'icon' => 'svg.db',       'count' => $zahlen['nas']],
            ['label' => 'Netzwerk',    'icon' => 'svg.wifi',     'count' => $zahlen['netzwerk']],
            ['label' => 'WLAN',        'icon' => 'svg.signal',   'count' => $zahlen['wifis']],
            ['label' => 'Drucker',     'icon' => 'svg.printer',  'count' => $zahlen['printers']],
            ['label' => 'Kameras',     'icon' => 'svg.cam',      'count' => $zahlen['cameras']],
            ['label' => 'Telefone',    'icon' => 'svg.phone',    'count' => $zahlen['phones']],
            ['label' => 'AD-Benutzer',     'icon' => 'svg.user',     'count' => $zahlen['adusers']],
            ['label' => 'Lizenzen',    'icon' => 'svg.document', 'count' => $zahlen['lizenzen']],
            ['label' => 'Zertifikate', 'icon' => 'svg.document', 'count' => $zahlen['certificates']],
        ];

        // Letzte Aktivitäten
        $activities = CustomerAccess::exceptHidden(Activity::with('causer'))->latest()->limit(10)->get();

        // Top-Kunden nach dokumentierten Geräten
        $topCustomers = Customer::withCount(['servers', 'computers', 'vms', 'nas', 'printers', 'cameras', 'networkswitches', 'accesspoints', 'routers', 'wifis', 'phones'])
            ->get()
            ->map(fn ($c) => [
                'name' => $c->name,
                'slug' => $c->slug,
                'count' => $c->servers_count + $c->computers_count + $c->vms_count + $c->nas_count + $c->printers_count
                    + $c->cameras_count + $c->networkswitches_count + $c->accesspoints_count + $c->routers_count + $c->wifis_count + $c->phones_count,
            ])
            ->sortByDesc('count')->take(6)->values();

        // Aktivitäts-Verlauf der letzten 14 Tage
        // Counted in the database: reading every entry of two weeks took
        // 1.2 s with 2000 customers. DATE() exists in MySQL and SQLite.
        $byDay = CustomerAccess::exceptHidden(Activity::query())->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('DATE(created_at) as tag, COUNT(*) as anzahl')
            ->groupBy('tag')
            ->pluck('anzahl', 'tag');
        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $chart[] = ['label' => $day->format('d.m.'), 'count' => $byDay[$day->format('Y-m-d')] ?? 0];
        }

        return view('admin.index', compact('tiles', 'expiring', 'horizon', 'inventory', 'activities', 'topCustomers', 'chart'));
    }

    /**
     * Operating systems whose support ends within the EOL deadline - the
     * one the customer dashboard uses, not the shorter one for contracts:
     * a server wants replacing further ahead than a licence wants renewing.
     * They have no customer; what counts is how many systems run them.
     * Without any, an EOL system is no problem.
     */
    private function operatingSystemsAtEol()
    {
        return OperatingSystem::whereNotNull('eol_date')
            ->whereDate('eol_date', '<=', now()->addDays(Setting::eolDeadline()))
            ->withCount(['servers', 'vms', 'computers'])
            ->get()
            ->map(function (OperatingSystem $os) {
                $systems = $os->servers_count + $os->vms_count + $os->computers_count;
                $date = $os->eol_date->copy()->startOfDay();

                return [
                    'kind' => 'eol',
                    'slug' => 'operatingsystem',
                    'label' => __('Betriebssystem'),
                    'name' => trans_choice(':name (:count System)|:name (:count Systeme)', $systems, ['name' => $os->name]),
                    'customer' => null,
                    'date' => $date,
                    'days' => (int) now()->startOfDay()->diffInDays($date, false),
                    // Only where the page is open - otherwise the row leads to a 403.
                    'url' => Gate::allows('admin_operatingsystem') ? route('admin.eol.index') : null,
                    'systems' => $systems,
                ];
            })
            ->filter(fn ($row) => $row['systems'] > 0)
            ->values();
    }
}
