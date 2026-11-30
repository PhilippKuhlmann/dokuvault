<?php

use App\Models\Customer;
use App\Models\Firewall;
use App\Models\InternetConnection;
use App\Models\Network;
use App\Models\Printer;
use App\Models\Site;
use Illuminate\Support\Facades\View;

// Guards the layout the sheet was rebuilt on. Every one of these stood in a
// rendered PDF before: labels without a value, text printed across its
// neighbour, and headings that no longer told the job which page they are on.

function layoutHtml(Customer $customer): string
{
    View::share('pdfOwner', userWithPermissions([
        'internetconnection_viewAny', 'site_viewAny',
    ]));

    try {
        return view('pdf.customer', [
            'customer' => $customer,
            'svgDir' => sys_get_temp_dir(),
            'toc' => [],
        ])->render();
    } finally {
        View::share('pdfOwner', null);
    }
}

function layoutCustomer(): Customer
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);

    InternetConnection::create([
        'customer_id' => $customer->id,
        'site_id' => $site->id,
        'provider' => 'Deutsche Telekom',
        'product' => 'DeutschlandLAN Glasfaser 1000',
        // PPPoE and the routed subnet stay empty on purpose: those two groups
        // have to disappear, not stand there as bare labels.
        'subnet' => null,
        'pppoe_user' => null,
    ]);

    return $customer;
}

test('a field without a value is left out instead of printed as a bare label', function () {
    $html = layoutHtml(layoutCustomer());

    expect($html)->toContain('Anbieter')
        ->and($html)->not->toContain('PPPoE')
        ->and($html)->not->toContain('Geroutetes Netz');
});

test('an empty group does not stay behind as a placeholder', function () {
    // DomPDF collapses a float without content to zero width, which pushed
    // every group after it into the wrong column. The groups are laid out in
    // a table since, two to a row.
    $html = layoutHtml(layoutCustomer());

    expect($html)->toContain('class="groups"')
        ->and(substr_count($html, 'group-cell'))->toBeGreaterThan(0);
});

test('a card without a single value says so', function () {
    $customer = Customer::factory()->create();
    Site::factory()->create([
        'customer_id' => $customer->id,
        'street' => null, 'house_number' => null, 'zip' => null, 'city' => null,
    ]);

    expect(layoutHtml($customer))->toContain('keine Angaben');
});

test('every section heading carries the mark the page numbers are read from', function () {
    // Without data-toc the job finds no section, and both the table of
    // contents and the running head stay empty - silently.
    $html = layoutHtml(layoutCustomer());

    $ueberschriften = substr_count($html, 'class="heading"');

    expect($ueberschriften)->toBeGreaterThan(0)
        ->and(substr_count($html, 'data-toc='))->toBe($ueberschriften);
});

test('without a table of contents the sheet has no contents page', function () {
    expect(layoutHtml(layoutCustomer()))->not->toContain('class="toc"');
});

test('the cover says the document holds credentials', function () {
    expect(layoutHtml(layoutCustomer()))->toContain('Zugangsdaten und Kennwörter');
});

test('the twelve chapters mark themselves for the contents', function () {
    // The chapters were comments in the template before, and nothing but
    // comments: the sheet ran 45 sections deep with no structure above them.
    $html = layoutHtml(layoutCustomer());

    expect(substr_count($html, 'data-toc-chapter='))->toBe(12)
        ->and($html)->toContain('Active Directory');
});

test('what someone types off stands in a fixed-width font', function () {
    $customer = layoutCustomer();
    $customer->internetconnections()->first()->update([
        'wan_ip' => '203.0.113.2',
        'contract_number' => 'VTR-2368442',
    ]);

    $html = layoutHtml($customer->fresh());

    // IP und Vertragsnummer ja, der Produktname nicht - der ist Fliesstext.
    expect($html)->toContain('<td class="val mono">203.0.113.2</td>')
        ->and($html)->toContain('<td class="val mono">VTR-2368442</td>')
        ->and($html)->toContain('<td class="val">Deutsche Telekom</td>');
});

test('every device in the PDF shows its IP addresses, with role and network', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $firewall = Firewall::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'FW-01']);
    $dmz = Network::create(['customer_id' => $customer->id, 'site_id' => $site->id, 'description' => 'DMZ', 'vlanId' => 20, 'network' => '10.20.0.0']);
    $firewall->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '192.168.10.1', 'label' => 'LAN']);
    $firewall->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '10.20.0.1', 'network_id' => $dmz->id]);
    $firewall->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '10.20.0.2', 'network_id' => $dmz->id]);
    $printer = Printer::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'Drucker-EG']);
    $printer->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '0.0.0.0', 'dhcp' => true]);

    View::share('pdfOwner', userWithPermissions(['firewall_viewAny', 'printer_viewAny']));
    try {
        $html = view('pdf.customer', ['customer' => $customer, 'svgDir' => sys_get_temp_dir(), 'toc' => []])->render();
    } finally {
        View::share('pdfOwner', null);
    }

    expect($html)->toContain('IP-Adressen')
        ->and($html)->toContain('192.168.10.1')
        ->and($html)->toContain('LAN')
        // Two in the same network: both rows stay.
        ->and($html)->toContain('10.20.0.1')
        ->and($html)->toContain('10.20.0.2')
        ->and($html)->toContain('Weitere · DMZ · VLAN 20')
        // DHCP: the address only holds until the next restart.
        ->and($html)->toContain('DHCP')
        ->and($html)->not->toContain('0.0.0.0');
});
