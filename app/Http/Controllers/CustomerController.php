<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateCustomerPdf;
use App\Models\Customer;
use App\Models\DocumentationRun;
use App\Models\PdfExport;
use App\Support\CustomerDashboard;
use App\Support\CustomerPdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function __construct(Customer $customer)
    {
        $this->middleware(['auth', 'isCustomer']);
    }

    public function search()
    {
        // Auch Admins dürfen hier suchen und in die Dokumentation eines Kunden
        // springen - früher landeten sie stattdessen hart auf /admin.
        session()->put('site', 'all');

        $customers = null;

        if (request('search')) {
            $customers = Customer::whereContains('name', request('search'))->get();
            if ($customers->isempty()) {
                $customers = null;
            }
        }

        return view('customer.search', [
            'customers' => $customers,
        ]);
    }

    public function dashboard(Customer $customer)
    {
        // Deadlines, sites, contacts, agents and the latest changes are
        // computed by CustomerDashboard - the same class serves the iOS app,
        // so both show the same days.
        $uebersicht = new CustomerDashboard($customer, auth()->user());

        $sites = $uebersicht->sites();
        $contactpersons = $uebersicht->contactPersons();

        // Inventar-Zähler (in einer Abfrage via loadCount)
        $customer->loadCount([
            'internetconnections', 'firewalls', 'networkswitches', 'accesspoints',
            'servers', 'vms', 'nas', 'backups', 'computers', 'printers',
            'phones', 'adusers',
            // Not tiles, but part of $inventoryCount below.
            'networks', 'wifis', 'cameras',
        ]);

        $tiles = [
            // Only the twelve one looks up most - two full rows of six. With
            // every type (25 at one point) the row was a wall of numbers before
            // anything of substance; the rest is one click away in the sidebar.
            // Outside in, as one searches on site: the line and what hangs off
            // it, then the servers, then the workstations.
            ['label' => 'Internet / WAN', 'icon' => 'svg.link',     'count' => $customer->internetconnections_count, 'route' => route('internetconnection.index', $customer), 'can' => 'internetconnection_viewAny'],
            ['label' => 'Firewalls',      'icon' => 'svg.fire',     'count' => $customer->firewalls_count,           'route' => route('firewall.index', $customer),           'can' => 'firewall_viewAny'],
            ['label' => 'Switches',       'icon' => 'svg.switch',   'count' => $customer->networkswitches_count,     'route' => route('networkswitch.index', $customer),      'can' => 'networkswitch_viewAny'],
            ['label' => 'Accesspoints',   'icon' => 'svg.signal',   'count' => $customer->accesspoints_count,        'route' => route('accesspoint.index', $customer),        'can' => 'accesspoint_viewAny'],
            ['label' => 'Server',         'icon' => 'svg.servers',  'count' => $customer->servers_count,             'route' => route('server.index', $customer),             'can' => 'server_viewAny'],
            ['label' => 'VMs',            'icon' => 'svg.server',   'count' => $customer->vms_count,                 'route' => route('vm.index', $customer),                 'can' => 'vm_viewAny'],
            ['label' => 'NAS',            'icon' => 'svg.db',       'count' => $customer->nas_count,                 'route' => route('nas.index', $customer),                'can' => 'nas_viewAny'],
            ['label' => 'Backups',        'icon' => 'svg.archive',  'count' => $customer->backups_count,             'route' => route('backup.index', $customer),             'can' => 'backup_viewAny'],
            ['label' => 'Computer',       'icon' => 'svg.computer', 'count' => $customer->computers_count,           'route' => route('computer.index', $customer),           'can' => 'computer_viewAny'],
            ['label' => 'Drucker',        'icon' => 'svg.printer',  'count' => $customer->printers_count,            'route' => route('printer.index', $customer),            'can' => 'printer_viewAny'],
            ['label' => 'Telefone',       'icon' => 'svg.phone',    'count' => $customer->phones_count,              'route' => route('phone.index', $customer),              'can' => 'phone_viewAny'],
            ['label' => 'AD-Benutzer',        'icon' => 'svg.user',     'count' => $customer->adusers_count,             'route' => route('aduser.index', $customer),             'can' => 'aduser_viewAny'],
        ];

        $expiringLicenses = $uebersicht->lizenzen();
        $expiringCertificates = $uebersicht->zertifikate();
        $expiringDomains = $uebersicht->domains();
        $expiringSubscriptions = $uebersicht->subscriptions();
        $services = $uebersicht->services();
        $expiringWarranties = $uebersicht->garantien();
        $endOfSupport = $uebersicht->supportEnde();
        $recentChanges = $uebersicht->letzteAenderungen();
        $agentWarnings = $uebersicht->agentenWarnungen();

        // Einstieg zum Dokumentations-Assistenten: anbieten, wenn ein Durchlauf dieses Nutzers
        // offen ist ("Fortsetzen") oder der Kunde insgesamt noch kaum Inventar hat.
        // Wurde die Erstaufnahme für diesen Kunden schon einmal abgeschlossen (auch
        // per "Als erledigt markieren"), wird "Starten" nicht mehr vorgeschlagen.
        $openWizardRun = DocumentationRun::where('customer_id', $customer->id)
            ->where('user_id', auth()->id())
            ->whereNull('completed_at')
            ->exists();

        $wizardCompleted = DocumentationRun::where('customer_id', $customer->id)
            ->whereNotNull('completed_at')
            ->exists();

        $inventoryCount = $customer->servers_count + $customer->computers_count + $customer->vms_count
            + $customer->nas_count + $customer->networks_count + $customer->wifis_count
            + $customer->printers_count + $customer->cameras_count + $customer->phones_count
            + $customer->adusers_count;

        return view('customer.dashboard', compact(
            'customer', 'sites', 'contactpersons', 'tiles', 'expiringLicenses', 'expiringCertificates', 'expiringDomains', 'expiringSubscriptions', 'services',
            'expiringWarranties', 'endOfSupport', 'recentChanges', 'agentWarnings',
            'openWizardRun', 'wizardCompleted', 'inventoryCount'
        ));
    }

    /**
     * Die Dokumentation als PDF - in Auftrag gegeben, nicht sofort gerendert.
     *
     * Gemessen an zwei Kunden: 26 Server, 46 VMs, 53 Computer brauchen 136 MB
     * und 2 Sekunden, 40 Server, 90 VMs, 160 Computer schon 370 MB und 15
     * Sekunden. Im Request war das erst eine Fehlerseite und dann ein Rennen
     * gegen das Zeitlimit. Jetzt legt der Klick einen Auftrag an, den der
     * Scheduler abarbeitet; die Seite fragt den Stand ab.
     */
    public function viewPDF(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorize('create_pdf');

        // Ordered from the documentation page, with what was chosen there
        // (ADR-0014). Without fields it is the whole PDF, as before.
        $options = CustomerPdf::options($request->boolean('ohne_kennwoerter'), (array) $request->input('kapitel', array_keys(CustomerPdf::CHAPTERS)));

        if ($options !== null && $options['chapters'] === []) {
            return back()->with('warnung', __('Mindestens ein Kapitel auswählen.'));
        }

        // Kein zweiter Auftrag, solange einer laeuft: Wer zweimal klickt, soll
        // nicht zweimal 370 MB anfordern. Die Seite zeigt dann den laufenden.
        $export = PdfExport::documents()->current()->where('customer_id', $customer->id)
            ->where('user_id', auth()->id())
            ->whereIn('status', [PdfExport::OFFEN, PdfExport::LAEUFT])
            ->latest('id')
            ->first();

        if (! $export) {
            $export = PdfExport::create([
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'status' => PdfExport::OFFEN,
                'options' => $options,
            ]);

            GenerateCustomerPdf::dispatch($export->id);
        }

        return redirect()->route('customer.documentation', [$customer, ...self::query($options), 'pdf' => $export->id]);
    }

    /**
     * The documentation as a web page, to look at and print - and to keep as
     * PDF or HTML (ADR-0014, like the reports of PK95 Backup).
     *
     * ?download=1 sends the same page as a file, without the tools above it.
     * The page shows every password the PDF would: looking at it is in the
     * log like the PDF download.
     */
    public function documentation(Request $request, Customer $customer): Response
    {
        $this->authorize('create_pdf');

        $options = CustomerPdf::options($request->boolean('ohne_kennwoerter'), (array) $request->input('kapitel', array_keys(CustomerPdf::CHAPTERS)));
        $secrets = $options['secrets'] ?? true;
        $chapters = $options['chapters'] ?? null;
        abort_if($chapters === [], 404);

        $download = $request->boolean('download');

        // The job the page waits for: only one of this user and customer.
        $pdf = $request->filled('pdf')
            ? PdfExport::documents()->current()->where('customer_id', $customer->id)->where('user_id', auth()->id())->find($request->integer('pdf'))
            : null;

        activity()
            ->event('dokumentation_angesehen')
            ->performedOn($customer)
            ->causedBy(auth()->user())
            ->withProperties(['objekt' => $customer->name, 'attributes' => [
                'IP' => $request->ip(),
                'Art' => $download ? 'HTML heruntergeladen' : 'angesehen',
                'Kennwörter' => $secrets ? 'ja' : 'nein',
            ]])
            ->log($download ? 'Dokumentation als HTML heruntergeladen' : 'Dokumentation angesehen');

        ini_set('memory_limit', '512M');

        $html = (new CustomerPdf)->html($customer, auth()->user(), $secrets, $chapters, [
            'tools' => ! $download,
            // The file is opened from disk: fonts from the server would be
            // blocked there (CORS), so they travel inside it.
            'standalone' => $download,
            'query' => self::query($options),
            'pdf' => $pdf,
        ]);

        $headers = ['Content-Type' => 'text/html; charset=utf-8', 'Cache-Control' => 'no-store, private'];

        if ($download) {
            $name = Str::slug($customer->name).'-dokumentation'.($secrets ? '' : '-ohne-kennwoerter').'.html';
            $headers['Content-Disposition'] = 'attachment; filename="'.$name.'"';
        }

        return response($html, 200, $headers);
    }

    /** Where a PDF job stands - asked by the documentation page every three seconds. */
    public function pdfStatus(Customer $customer, PdfExport $pdfExport): JsonResponse
    {
        $this->authorize('create_pdf');

        abort_if($pdfExport->customer_id !== $customer->id || $pdfExport->isArchive(), 404);
        abort_if($pdfExport->user_id !== auth()->id(), 403);

        return response()->json([
            'status' => $pdfExport->status,
            'download' => $pdfExport->istFertig() ? route('customer.pdf-download', [$customer, $pdfExport, 'download' => 1]) : null,
            'label' => __('PDF herunterladen'),
            // Nobody works the queue: say so instead of waiting in silence.
            'hint' => $pdfExport->haengt()
                ? __('Wartet seit über fünf Minuten – läuft auf dem Server die geplante Aufgabe (schedule:run)?')
                : null,
        ]);
    }

    /**
     * The choice as a query: what the page, the HTML download and the PDF
     * order pass on. Nothing for the whole documentation.
     *
     * @param  array{secrets: bool, chapters: list<string>}|null  $options
     * @return array<string, mixed>
     */
    private static function query(?array $options): array
    {
        if ($options === null) {
            return [];
        }

        return array_filter([
            'ohne_kennwoerter' => $options['secrets'] ? null : 1,
            'kapitel' => $options['chapters'],
        ], fn ($wert) => $wert !== null);
    }

    /**
     * Das fertige PDF ausliefern.
     *
     * Nur an den Besteller: Die Datei enthaelt alle Zugangsdaten des Kunden,
     * eine ID in der Adresse darf also nicht genuegen.
     */
    public function downloadPDF(Request $request, Customer $customer, PdfExport $pdfExport)
    {
        $this->authorize('create_pdf');

        abort_if($pdfExport->customer_id !== $customer->id || $pdfExport->isArchive(), 404);
        abort_if($pdfExport->user_id !== auth()->id(), 403);
        abort_unless($pdfExport->istFertig() && $pdfExport->path, 404);
        abort_if($pdfExport->isExpired() || ! Storage::disk('local')->exists($pdfExport->path), 410);

        // Opened in the browser's own viewer by default, as a file only with
        // ?download=1 - look first, then keep it.
        $ansehen = ! $request->boolean('download');

        // The PDF carries every password of the customer - looking at it
        // belongs in the log as much as downloading it, like a single
        // password looked at.
        activity()
            ->event('pdf_heruntergeladen')
            ->performedOn($customer)
            ->causedBy(auth()->user())
            ->withProperties(['objekt' => $customer->name, 'attributes' => [
                'IP' => $request->ip(),
                'Art' => $ansehen ? 'angesehen' : 'heruntergeladen',
            ]])
            ->log($pdfExport->downloadLog());

        // no-store: the viewer tab must not leave it in the browser cache.
        return Storage::disk('local')->response(
            $pdfExport->path,
            $pdfExport->downloadName($customer->name),
            ['Content-Type' => 'application/pdf', 'Cache-Control' => 'no-store, private'],
            $ansehen ? 'inline' : 'attachment',
        );
    }
}
