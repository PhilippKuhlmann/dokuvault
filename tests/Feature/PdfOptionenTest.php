<?php

use App\Jobs\GenerateCustomerPdf;
use App\Livewire\PdfExportStatus;
use App\Models\ADGroup;
use App\Models\Customer;
use App\Models\Firewall;
use App\Models\LoginGeneral;
use App\Models\NetworkShare;
use App\Models\PdfExport;
use App\Models\Site;
use App\Models\SshKey;
use App\Models\User;
use App\Models\Wifi;
use App\Support\CustomerPdf;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

// ADR-0014: the PDF is ordered without passwords and with the chapters one
// wants; network drives are part of it.

/** The template as CustomerPdf renders it - without the PDF around it. */
function optionenHtml(Customer $customer, ?User $owner, bool $secrets = true, ?array $chapters = null): string
{
    View::share('pdfOwner', $owner);
    View::share('pdfSecrets', $secrets);

    try {
        return view('pdf.customer', [
            'customer' => $customer, 'svgDir' => sys_get_temp_dir(), 'toc' => [],
            'secrets' => $secrets, 'chapters' => $chapters ?? array_keys(CustomerPdf::CHAPTERS),
        ])->render();
    } finally {
        View::share('pdfOwner', null);
        View::share('pdfSecrets', true);
    }
}

/** A customer with passwords in three places and a network drive. */
function optionenKunde(): Customer
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $server = rackTestServer($customer, $site, 'SRV-FS01');
    $server->update(['bmcUser' => 'bmc-admin', 'bmcPassword' => 'BMC-GEHEIM']);
    LoginGeneral::create([
        'customer_id' => $customer->id, 'description' => 'Domain-Admin',
        'username' => 'administrator', 'password' => 'LOGIN-GEHEIM',
    ]);
    Wifi::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'ssid' => 'Buero-WLAN', 'password' => 'WLAN-GEHEIM', 'encryption' => 'WPA2']);

    $lesen = ADGroup::factory()->create(['customer_id' => $customer->id, 'name' => 'GG_Buchhaltung_R']);
    $schreiben = ADGroup::factory()->create(['customer_id' => $customer->id, 'name' => 'GG_Buchhaltung_RW']);
    NetworkShare::create([
        'customer_id' => $customer->id, 'name' => 'Buchhaltung', 'drive_letter' => 'S',
        'path' => '\\\\srv-fs01\\buchhaltung', 'host_type' => $server::class, 'host_id' => $server->id,
        'ad_group_read_id' => $lesen->id, 'ad_group_write_id' => $schreiben->id, 'sensitive' => true,
    ]);

    return $customer;
}

function optionenLeser(): User
{
    return userWithPermissions(['create_pdf', 'server_viewAny', 'logingeneral_viewAny', 'wifi_viewAny', 'networkshare_viewAny']);
}

test('ohne Kennwoerter fehlen die Kennwoerter, der Rest bleibt', function () {
    $customer = optionenKunde();
    $owner = optionenLeser();

    $mit = optionenHtml($customer, $owner);
    expect($mit)->toContain('BMC-GEHEIM')->toContain('LOGIN-GEHEIM')->toContain('WLAN-GEHEIM');

    $ohne = optionenHtml($customer, $owner, secrets: false);
    expect($ohne)->not->toContain('BMC-GEHEIM')
        ->not->toContain('LOGIN-GEHEIM')
        ->not->toContain('WLAN-GEHEIM')
        // Who logs in where stays: that is the documentation.
        ->toContain('administrator')
        ->toContain('bmc-admin')
        ->toContain('Buero-WLAN')
        ->toContain('Ohne Kennwörter erstellt.')
        ->not->toContain('Dieses Dokument enthält Zugangsdaten und Kennwörter.');
});

test('Fernwartung, Firewall und SSH-Passphrase stehen mit Kennwoertern im PDF, ohne nicht', function () {
    // These three were missing from the sheet entirely: every password the
    // card shows belongs in the full PDF, and out of the one without.
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    rackTestServer($customer, $site, 'SRV-RD01')->update(['remoteID' => '123456789', 'remotePassword' => 'FERN-GEHEIM']);
    Firewall::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'usc_pin' => 'PIN-GEHEIM', 'cloud_backup_password' => 'CLOUD-GEHEIM']);
    SshKey::factory()->create(['customer_id' => $customer->id, 'password' => 'PASSPHRASE-GEHEIM']);
    $owner = userWithPermissions(['create_pdf', 'server_viewAny', 'firewall_viewAny', 'sshkey_viewAny']);

    $mit = optionenHtml($customer, $owner);
    foreach (['FERN-GEHEIM', 'PIN-GEHEIM', 'CLOUD-GEHEIM', 'PASSPHRASE-GEHEIM', '123456789'] as $wert) {
        expect(str_contains($mit, $wert))->toBeTrue("$wert is missing from the full PDF");
    }
    // The private key stays out on purpose.
    expect($mit)->not->toContain('BEGIN OPENSSH PRIVATE KEY');

    $ohne = optionenHtml($customer, $owner, secrets: false);
    expect($ohne)->not->toContain('FERN-GEHEIM')->not->toContain('PIN-GEHEIM')
        ->not->toContain('CLOUD-GEHEIM')->not->toContain('PASSPHRASE-GEHEIM')
        // The remote ID is how to reach the machine, not a password.
        ->toContain('123456789');
});

test('jedes Kennwortfeld der Vorlage liest eine Spalte, die als geheim gilt', function () {
    // A new "Passwort" in the template with a column the list does not know
    // would slip into the sheet without passwords. A label naming a
    // password, PIN or code must read a secret column.
    $vorlage = file_get_contents(resource_path('views/pdf/customer.blade.php'));
    preg_match_all("/'([^']*(?:Passwort|Kennwort|PIN|code)[^']*)' => '([A-Za-z_]+)'/u", $vorlage, $treffer, PREG_SET_ORDER);

    expect($treffer)->not->toBeEmpty();
    foreach ($treffer as [, $label, $spalte]) {
        expect(in_array($spalte, CustomerPdf::secretColumns(), true))->toBeTrue("\"$label\" reads $spalte, which is not a secret column");
    }
});

test('nur die gewaehlten Kapitel kommen ins PDF, das erste ohne Seitenumbruch davor', function () {
    $customer = optionenKunde();

    $html = optionenHtml($customer, optionenLeser(), chapters: ['logins', 'netzwerk']);

    expect($html)->toContain('data-toc-chapter="Netzwerk"')
        ->toContain('data-toc-chapter="Logins"')
        ->not->toContain('data-toc-chapter="Stammdaten"')
        ->not->toContain('data-toc-chapter="Server &amp; Storage"')
        ->not->toContain('SRV-FS01')
        ->toContain('LOGIN-GEHEIM');

    // In the order of the sheet: Netzwerk comes first and opens the sheet.
    expect(strpos($html, 'data-toc-chapter="Netzwerk"'))->toBeLessThan(strpos($html, 'data-toc-chapter="Logins"'))
        ->and($html)->toMatch('/class="chapter chapter-first" data-toc-chapter="Netzwerk"/');
});

test('die Netzlaufwerke stehen mit Server, Pfad und Gruppen im PDF', function () {
    $html = optionenHtml(optionenKunde(), optionenLeser());

    expect($html)->toContain('data-toc="Netzlaufwerke"')
        ->toContain('S: Buchhaltung')
        ->toContain('\\\\srv-fs01\\buchhaltung')
        ->toContain('SRV-FS01')
        ->toContain('GG_Buchhaltung_R')
        ->toContain('GG_Buchhaltung_RW');
});

test('ohne das Recht auf Netzlaufwerke fehlen sie im PDF', function () {
    $html = optionenHtml(optionenKunde(), userWithPermissions(['create_pdf', 'server_viewAny']));

    expect($html)->not->toContain('data-toc="Netzlaufwerke"')
        ->not->toContain('GG_Buchhaltung_R');
});

test('die Auswahl wird mit dem Auftrag gespeichert', function () {
    Queue::fake();
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    // Unknown keys fall out, the order is the sheet's.
    $this->post(route('customer.view-pdf', $customer), ['ohne_kennwoerter' => '1', 'kapitel' => ['logins', 'erfunden', 'netzwerk']])
        ->assertRedirect(route('customer.documentation', [$customer, 'ohne_kennwoerter' => 1, 'kapitel' => ['netzwerk', 'logins'], 'pdf' => PdfExport::where('customer_id', $customer->id)->value('id')]));

    $auftrag = PdfExport::where('customer_id', $customer->id)->sole();
    expect($auftrag->options)->toBe(['secrets' => false, 'chapters' => ['netzwerk', 'logins']])
        ->and($auftrag->withSecrets())->toBeFalse()
        ->and($auftrag->chapters())->toBe(['netzwerk', 'logins']);
    Queue::assertPushed(GenerateCustomerPdf::class);
});

test('ohne Aenderung bleibt es das ganze PDF wie bisher', function () {
    Queue::fake();
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $this->post(route('customer.view-pdf', $customer));

    $auftrag = PdfExport::where('customer_id', $customer->id)->sole();
    expect($auftrag->options)->toBeNull()
        ->and($auftrag->withSecrets())->toBeTrue()
        ->and($auftrag->chapters())->toBeNull();
});

test('ohne Kapitel wird nichts bestellt', function () {
    Queue::fake();
    $this->actingAs(userWithPermissions(['create_pdf']));
    $customer = Customer::factory()->create();

    $this->from(route('customer.dashboard', $customer))
        ->post(route('customer.view-pdf', $customer), ['kapitel' => ['erfunden']])
        ->assertSessionHas('warnung', 'Mindestens ein Kapitel auswählen.');

    expect(PdfExport::where('customer_id', $customer->id)->exists())->toBeFalse();
    Queue::assertNothingPushed();
});

test('der Job rendert mit der Auswahl', function () {
    Storage::fake('local');
    $customer = optionenKunde();
    $this->actingAs(optionenLeser());

    $ganz = PdfExport::create(['customer_id' => $customer->id, 'user_id' => auth()->id(), 'status' => PdfExport::OFFEN]);
    $teil = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => auth()->id(), 'status' => PdfExport::OFFEN,
        'options' => ['secrets' => false, 'chapters' => ['stammdaten']],
    ]);

    (new GenerateCustomerPdf($ganz->id))->handle();
    (new GenerateCustomerPdf($teil->id))->handle();

    expect($ganz->refresh()->status)->toBe(PdfExport::FERTIG)
        ->and($teil->refresh()->status)->toBe(PdfExport::FERTIG)
        ->and($teil->size)->toBeLessThan($ganz->size)
        ->and(substr(Storage::disk('local')->get($teil->path), 0, 4))->toBe('%PDF');
});

test('Download und Protokoll sagen, dass die Kennwoerter fehlen', function () {
    Storage::fake('local');
    $customer = Customer::factory()->create(['name' => 'Muster GmbH']);
    $this->actingAs(userWithPermissions(['create_pdf']));

    $auftrag = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => auth()->id(), 'status' => PdfExport::FERTIG,
        'options' => ['secrets' => false, 'chapters' => ['stammdaten']],
        'path' => 'pdf-exports/'.$customer->id.'/x.pdf', 'size' => 4,
    ]);
    Storage::disk('local')->put($auftrag->path, '%PDF');

    $this->get(route('customer.pdf-download', [$customer, $auftrag, 'download' => 1]))
        ->assertOk()
        ->assertDownload('muster-gmbh-dokumentation-ohne-kennwoerter.pdf');

    expect(Activity::where('event', 'pdf_heruntergeladen')->latest('id')->value('description'))
        ->toBe('PDF ohne Kennwörter heruntergeladen');

    Livewire::test(PdfExportStatus::class, ['customer' => $customer])->assertSee('ohne Kennwörter');
});

test('das PDF oeffnet sich zum Ansehen, als Datei nur auf Wunsch', function () {
    Storage::fake('local');
    $customer = Customer::factory()->create(['name' => 'Muster GmbH']);
    $this->actingAs(userWithPermissions(['create_pdf']));

    $auftrag = PdfExport::create([
        'customer_id' => $customer->id, 'user_id' => auth()->id(), 'status' => PdfExport::FERTIG,
        'path' => 'pdf-exports/'.$customer->id.'/x.pdf', 'size' => 4,
    ]);
    Storage::disk('local')->put($auftrag->path, '%PDF');

    // Like the monthly report of PK95 Backup: in the browser's viewer first.
    $ansehen = $this->get(route('customer.pdf-download', [$customer, $auftrag]))->assertOk();
    expect($ansehen->headers->get('content-disposition'))->toStartWith('inline')
        ->and($ansehen->headers->get('content-type'))->toBe('application/pdf')
        ->and($ansehen->headers->get('cache-control'))->toContain('no-store');

    $laden = $this->get(route('customer.pdf-download', [$customer, $auftrag, 'download' => 1]))->assertOk();
    expect($laden->headers->get('content-disposition'))->toStartWith('attachment');

    // Both are in the log - looking at it shows every password as well.
    expect(Activity::where('event', 'pdf_heruntergeladen')->orderBy('id')->get()
        ->map(fn ($a) => $a->properties['attributes']['Art'])->all())->toBe(['angesehen', 'heruntergeladen']);

    Livewire::test(PdfExportStatus::class, ['customer' => $customer])
        ->assertSee('PDF ansehen')
        ->assertSee('Herunterladen');
});

test('Ansehen und drucken oeffnet die Dokumentation als Seite mit Drucken, PDF und HTML', function () {
    $customer = optionenKunde();
    $this->actingAs(optionenLeser());

    $seite = $this->get(route('customer.documentation', [$customer, 'ohne_kennwoerter' => 1, 'kapitel' => ['server', 'logins']]))
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private');
    $html = $seite->getContent();

    expect($html)->toContain('id="web-drucken"')
        ->toContain('PDF herunterladen')
        ->toContain('HTML herunterladen')
        ->toContain('ohne Kennwörter · 2 von 11 Kapiteln')
        ->toContain('href="#kapitel-server"')
        ->toContain('id="kapitel-server"')
        ->toContain('S: Buchhaltung')
        ->toContain('administrator')
        ->not->toContain('LOGIN-GEHEIM')
        ->not->toContain('BMC-GEHEIM')
        ->not->toContain('data-toc-chapter="Netzwerk"')
        // The chapters on the left jump to the chosen ones only.
        ->toContain('data-kapitel="logins"')
        ->not->toContain('data-kapitel="netzwerk"')
        // The script runs under the page's nonce, not inline without one.
        ->toMatch('/<script nonce="[^"]+">/');

    // Ordering the PDF passes the same choice on.
    expect($html)->toContain('name="ohne_kennwoerter" value="1"')
        ->toContain('name="kapitel[]" value="server"')
        ->not->toContain('name="kapitel[]" value="netzwerk"');

    $eintrag = Activity::where('event', 'dokumentation_angesehen')->sole();
    expect($eintrag->description)->toBe('Dokumentation angesehen')
        ->and($eintrag->properties['attributes']['Kennwörter'])->toBe('nein');
});

test('HTML herunterladen liefert dieselbe Seite als Datei, ohne Werkzeugleiste', function () {
    $customer = optionenKunde();
    $customer->update(['name' => 'Muster GmbH']);
    $this->actingAs(optionenLeser());

    $antwort = $this->get(route('customer.documentation', [$customer, 'download' => 1]))->assertOk();

    expect($antwort->headers->get('content-disposition'))->toBe('attachment; filename="muster-gmbh-dokumentation.html"')
        ->and($antwort->getContent())->toContain('LOGIN-GEHEIM')
        ->not->toContain('id="web-drucken"')
        ->not->toContain('<script')
        // Opened from disk, fonts from the server are blocked: they travel inside.
        ->toContain("url('data:font/ttf;base64,")
        ->not->toContain(asset('fonts/SpaceGrotesk-Regular.ttf'));
    expect(Activity::where('event', 'dokumentation_angesehen')->value('description'))->toBe('Dokumentation als HTML heruntergeladen');
});

test('die Seite zeigt den bestellten PDF-Auftrag und fragt nach, bis er fertig ist', function () {
    Queue::fake();
    Storage::fake('local');
    $customer = Customer::factory()->create();
    $this->actingAs($nutzer = userWithPermissions(['create_pdf']));

    $this->post(route('customer.view-pdf', $customer), ['ohne_kennwoerter' => '1']);
    $auftrag = PdfExport::where('customer_id', $customer->id)->sole();

    $this->get(route('customer.documentation', [$customer, 'ohne_kennwoerter' => 1, 'pdf' => $auftrag->id]))
        ->assertOk()
        ->assertSee('PDF wird erstellt …')
        ->assertSee(route('customer.pdf-status', [$customer, $auftrag]), false);

    $this->getJson(route('customer.pdf-status', [$customer, $auftrag]))
        ->assertOk()->assertJson(['status' => PdfExport::OFFEN, 'download' => null, 'hint' => null]);

    // Nobody works the queue: after five minutes the page says so.
    $this->travel(6)->minutes();
    expect($this->getJson(route('customer.pdf-status', [$customer, $auftrag]))->json('hint'))->toContain('schedule:run');
    $this->travelBack();

    $auftrag->update(['status' => PdfExport::FERTIG, 'path' => 'pdf-exports/'.$customer->id.'/x.pdf', 'size' => 4]);
    $this->getJson(route('customer.pdf-status', [$customer, $auftrag]))
        ->assertOk()->assertJson([
            'status' => PdfExport::FERTIG,
            'download' => route('customer.pdf-download', [$customer, $auftrag, 'download' => 1]),
        ]);
    $this->get(route('customer.documentation', [$customer, 'ohne_kennwoerter' => 1, 'pdf' => $auftrag->id]))
        ->assertSee(route('customer.pdf-download', [$customer, $auftrag, 'download' => 1]), false);

    // Someone else's job: neither its state nor its file.
    nutzerWechseln(User::factory()->create(['role_id' => $nutzer->role_id]));
    $this->getJson(route('customer.pdf-status', [$customer, $auftrag]))->assertForbidden();
    $this->get(route('customer.documentation', [$customer, 'pdf' => $auftrag->id]))
        ->assertOk()
        ->assertDontSee(route('customer.pdf-status', [$customer, $auftrag]), false);
});

test('das Dashboard bietet Ansehen und drucken mit der Auswahl an', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['create_pdf']));

    Livewire::test(PdfExportStatus::class, ['customer' => $customer])
        ->assertSee('Ansehen und drucken')
        ->assertSeeHtml('action="'.route('customer.documentation', $customer).'"')
        ->assertSeeHtml('target="_blank"')
        ->assertSeeHtml('name="ohne_kennwoerter"')
        ->assertSeeHtml('name="kapitel[]" value="dienste" checked');
});
