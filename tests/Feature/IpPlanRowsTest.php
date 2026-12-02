<?php

use App\Models\Customer;
use App\Models\IpRange;
use App\Models\Network;
use App\Models\Server;
use App\Models\Site;
use App\Support\IpPlan;

/*
 * App\Support\IpPlan on its own, without a page around it: the rows of a
 * network (devices, free, DHCP, reserved), the counts, and the edge cases
 * of the address arithmetic. The pages (IpPlanController, the app) only
 * show what comes out of here.
 */

/** The plan of one network, devices named as the browser names them. */
function ipPlanOf(Network $network): array
{
    $plan = new IpPlan(fn ($geraet, string $zusatz) => ['name' => IpPlan::deviceName($geraet).$zusatz]);

    return $plan->plans($network->customer, collect([$network]))->first()['plan'];
}

function ipPlanNetwork(array $values = []): Network
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);

    return Network::factory()->create(array_merge([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'network' => '192.168.10.0', 'cidr' => '24', 'subnetmask' => '255.255.255.0',
        'gateway' => '192.168.10.1', 'dhcpStart' => null, 'dhcpEnd' => null,
    ], $values));
}

function ipPlanServer(Network $network, string $name, ?string $address = null, array $ip = []): Server
{
    $server = Server::forceCreate(['customer_id' => $network->customer_id, 'site_id' => $network->site_id, 'name' => $name, 'form_factor' => 'tower']);

    if ($address !== null || $ip !== []) {
        $server->ipAddresses()->create(array_merge(['customer_id' => $network->customer_id, 'address' => $address], $ip));
    }

    return $server;
}

/** The rows as "kind from-to label" - readable in a failing test. */
function ipPlanRows(array $plan): array
{
    return array_map(fn ($r) => trim($r['kind'].' '.$r['from'].($r['single'] ? '' : '-'.$r['to']).' '.$r['label']), $plan['rows']);
}

test('a /24 splits into gateway, devices, DHCP, reserved and free runs', function () {
    $network = ipPlanNetwork(['dhcpStart' => '100', 'dhcpEnd' => '199']);
    ipPlanServer($network, 'SRV-DC01', '192.168.10.10');
    IpRange::create(['customer_id' => $network->customer_id, 'network_id' => $network->id,
        'from_ip' => '192.168.10.20', 'to_ip' => '192.168.10.29', 'label' => 'Drucker']);

    $plan = ipPlanOf($network);

    expect($plan['error'])->toBeNull()
        ->and(ipPlanRows($plan))->toBe([
            'device 192.168.10.1 Gateway',
            'free 192.168.10.2-192.168.10.9 frei',
            'device 192.168.10.10 SRV-DC01',
            'free 192.168.10.11-192.168.10.19 frei',
            'reserved 192.168.10.20-192.168.10.29 Drucker',
            'free 192.168.10.30-192.168.10.99 frei',
            'dhcp 192.168.10.100-192.168.10.199 DHCP-Bereich',
            'free 192.168.10.200-192.168.10.254 frei',
        ])
        ->and($plan['counts'])->toBe(['device' => 2, 'dhcp' => 100, 'free' => 142, 'reserved' => 10])
        ->and($plan['total'])->toBe(254)
        ->and($plan['usedCount'])->toBe(2)
        ->and($plan['reserviert'][0]['anzahl'])->toBe(10);
});

test('a fixed address inside the DHCP pool stays visible on the pool instead of cutting it in two', function () {
    $network = ipPlanNetwork(['dhcpStart' => '100', 'dhcpEnd' => '199']);
    ipPlanServer($network, 'VM-TEST', '192.168.10.150');

    $plan = ipPlanOf($network);
    $pool = collect($plan['rows'])->where('kind', 'dhcp')->values();

    expect($pool)->toHaveCount(1)
        ->and($pool[0]['from'])->toBe('192.168.10.100')
        ->and($pool[0]['to'])->toBe('192.168.10.199')
        ->and($pool[0]['geraete'][0]['name'])->toBe('VM-TEST (192.168.10.150)')
        ->and($pool[0]['geraete'][0]['imPool'])->toBeTrue()
        // The pool counts whole; the address is not counted twice.
        ->and($plan['counts']['dhcp'])->toBe(100)
        ->and($plan['usedCount'])->toBe(1);
});

test('two devices on one address share a row, so the conflict shows', function () {
    $network = ipPlanNetwork();
    ipPlanServer($network, 'SRV-ALT', '192.168.10.50');
    ipPlanServer($network, 'SRV-NEU', '192.168.10.50');

    $row = collect(ipPlanOf($network)['rows'])->firstWhere('from', '192.168.10.50');

    expect($row['kind'])->toBe('device')
        ->and($row['geraete'])->toHaveCount(2)
        ->and($row['label'])->toBe('SRV-ALT / SRV-NEU');
});

test('DHCP clients sit on the range, or apart when the network has none', function () {
    $mitPool = ipPlanNetwork(['dhcpStart' => '100', 'dhcpEnd' => '199']);
    ipPlanServer($mitPool, 'NB-01', null, ['dhcp' => true, 'network_id' => $mitPool->id]);

    $pool = collect(ipPlanOf($mitPool)['rows'])->firstWhere('kind', 'dhcp');
    expect(array_column($pool['geraete'], 'name'))->toBe(['NB-01']);

    $ohnePool = ipPlanNetwork();
    ipPlanServer($ohnePool, 'NB-02', null, ['dhcp' => true, 'network_id' => $ohnePool->id]);

    expect(array_column(ipPlanOf($ohnePool)['dhcpOhneBereich'], 'name'))->toBe(['NB-02']);
});

test('the BMC address of a server is part of the plan', function () {
    $network = ipPlanNetwork();
    $server = ipPlanServer($network, 'SRV-HV01');
    $server->forceFill(['bmcIp' => '192.168.10.200'])->save();

    $row = collect(ipPlanOf($network)['rows'])->firstWhere('from', '192.168.10.200');

    expect($row['label'])->toBe('SRV-HV01 (BMC)');
});

test('addresses outside the network stay out of its plan', function () {
    $network = ipPlanNetwork();
    ipPlanServer($network, 'SRV-ANDERSWO', '10.0.0.5');

    expect(ipPlanOf($network)['counts']['device'])->toBe(1); // only the gateway
});

test('subnet mask instead of CIDR, /31, /32 and an invalid network', function () {
    $maske = ipPlanNetwork(['cidr' => null, 'subnetmask' => '255.255.255.252', 'gateway' => null]);
    expect(ipPlanOf($maske)['total'])->toBe(2);

    $punktZuPunkt = ipPlanNetwork(['network' => '10.0.0.0', 'cidr' => '31', 'gateway' => null]);
    expect(ipPlanRows(ipPlanOf($punktZuPunkt)))->toBe(['free 10.0.0.0-10.0.0.1 frei']);

    $host = ipPlanNetwork(['network' => '10.0.0.9', 'cidr' => '32', 'gateway' => null]);
    expect(ipPlanRows(ipPlanOf($host)))->toBe(['free 10.0.0.9 frei']);

    $kaputt = ipPlanNetwork(['network' => 'kein Netz', 'gateway' => null]);
    expect(ipPlanOf($kaputt)['error'])->not->toBeNull()
        ->and(ipPlanOf($kaputt)['rows'])->toBe([]);
});

test('a huge network is cut off after MAX_HOSTS addresses and says so', function () {
    $network = ipPlanNetwork(['network' => '10.0.0.0', 'cidr' => '8', 'gateway' => null]);

    $plan = ipPlanOf($network);

    expect($plan['truncated'])->toBeTrue()
        ->and($plan['total'])->toBe(IpPlan::MAX_HOSTS + 1);
});

test('a device without a name is called by maker and model, or by its kind', function () {
    $mitModell = new Server(['manufacturer' => 'Dell', 'model' => 'R650']);

    expect(IpPlan::deviceName(null))->toBe('Gerät')
        ->and(IpPlan::deviceName(new Server(['name' => 'SRV-01'])))->toBe('SRV-01')
        ->and(IpPlan::deviceName($mitModell))->toBe('Dell R650')
        ->and(IpPlan::deviceName(new Server))->toBe('Server');
});
