<?php

use App\Models\Customer;
use App\Models\OperatingSystem;
use App\Models\Server;
use App\Models\Setting;
use App\Models\Site;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

test('ohne Einstellung bleibt es bei RustDesk', function () {
    // Die Loesung war fest verdrahtet, bevor es die Einstellung gab - eine
    // bestehende Installation darf sich durch das Update nicht aendern.
    $tool = Setting::remoteAccess();

    expect($tool['key'])->toBe('rustdesk');
    expect(Setting::remoteAccessLink('123456789', 'geheim'))
        ->toBe('rustdesk://connection/new/123456789?password=geheim');
});

test('die Umstellung wirkt auf Link und Beschriftung', function () {
    Setting::setzen(Setting::REMOTE_TOOL, 'teamviewer');

    expect(Setting::remoteAccess()['id_label'])->toBe('TeamViewer ID');
    expect(Setting::remoteAccessLink('123456789', 'geheim'))
        ->toBe('teamviewer10://control?device=123456789');

    // TeamViewer kennt keine Kennwortuebergabe - der Knopf verbindet trotzdem.
    expect(Setting::remoteAccessLink('123456789', null))
        ->toBe('teamviewer10://control?device=123456789');
});

test('RustDesk verlangt beides, sonst gibt es keinen Knopf', function () {
    // Ein rustdesk-Link ohne Passwort landet in der Kennwortabfrage - dann ist
    // kein Knopf ehrlicher als ein Knopf, der nicht durchkommt.
    expect(Setting::remoteAccessLink('123456789', null))->toBeNull();
    expect(Setting::remoteAccessLink(null, 'geheim'))->toBeNull();
});

test('die Geraeteliste zeigt den Knopf der eingestellten Loesung', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $this->actingAs(userWithPermissions(['server_viewAny']));

    Server::factory()->create([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Debian 13'])->id,
        'name' => 'SRV-Fern', 'remoteID' => '987654321', 'remotePassword' => 'Pw-9x7Q',
    ]);

    $server = Server::where('name', 'SRV-Fern')->first();
    $verbinden = route('remote.connect', ['server', $server->id]);

    // The list carries only the link to DokuVault - the tool link with the
    // password comes from the redirect.
    $this->get(route('server.index', $customer))
        ->assertSee($verbinden, false)
        ->assertDontSee('rustdesk://', false)
        ->assertDontSee('Pw-9x7Q', false);
    $this->get($verbinden)->assertRedirect('rustdesk://connection/new/987654321?password=Pw-9x7Q');

    Setting::setzen(Setting::REMOTE_TOOL, 'anydesk');

    $this->get($verbinden)->assertRedirect('anydesk:987654321');
});

function fremderServer(): Server
{
    $fremd = Customer::factory()->create();

    return Server::factory()->create([
        'customer_id' => $fremd->id, 'site_id' => Site::factory()->create(['customer_id' => $fremd->id])->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Debian 13'])->id,
        'name' => 'SRV-Fremd', 'remoteID' => '111', 'remotePassword' => 'Pw-9x7Q',
    ]);
}

test('connecting is logged, without the password', function () {
    $server = fremderServer();
    $techniker = userWithPermissions(['server_viewAny']);

    $this->actingAs($techniker)->get(route('remote.connect', ['server', $server->id]))->assertRedirect();

    $eintrag = Activity::where('event', 'fernwartung_verbunden')->latest('id')->first();
    expect($eintrag->causer_id)->toBe($techniker->id)
        ->and($eintrag->subject_id)->toBe($server->id)
        ->and(json_encode($eintrag->properties))->not->toContain('Pw-9x7Q');
});

test('a customer account does not connect to another customer\'s device', function () {
    $server = fremderServer();
    $kunde = userWithPermissions(['server_viewAny']);
    $kunde->forceFill(['customer_id' => Customer::factory()->create()->id])->save();

    // 404, not 403: OwnCustomerScope hides the foreign row before any check gets to refuse it.
    $this->actingAs($kunde)->get(route('remote.connect', ['server', $server->id]))->assertNotFound();
});

test('connecting needs the right of the list', function () {
    $server = fremderServer();

    $this->actingAs(userWithPermissions(['vm_viewAny']))->get(route('remote.connect', ['server', $server->id]))->assertForbidden();
});

test('ein eigenes Muster mit javascript wird abgelehnt', function () {
    $this->actingAs(adminUser());

    // Aus dem Muster wird ein anklickbarer Link in jeder Geraeteliste. Ohne
    // diese Pruefung waere das ausfuehrbarer Code.
    foreach (['javascript:alert(1)', 'data:text/html,<script>', 'vbscript:msgbox'] as $boese) {
        $this->patch(route('admin.setting.update'), [
            'remote_tool' => 'custom',
            'remote_pattern' => $boese,
        ])->assertSessionHasErrors('remote_pattern');
    }

    expect(Setting::wert(Setting::REMOTE_PATTERN))->toBeNull();
    expect(Setting::wert(Setting::REMOTE_TOOL))->toBeNull();
});

test('ein eigenes Muster ohne Kennung wird abgelehnt', function () {
    $this->actingAs(adminUser());

    $this->patch(route('admin.setting.update'), [
        'remote_tool' => 'custom',
        'remote_pattern' => 'meintool://verbinden',
    ])->assertSessionHasErrors('remote_pattern');
});

test('ein gueltiges eigenes Muster wird uebernommen', function () {
    $this->actingAs(adminUser());

    $this->patch(route('admin.setting.update'), [
        'remote_tool' => 'custom',
        'remote_pattern' => 'meintool://connect?id={id}&pw={password}',
    ])->assertRedirect(route('admin.setting.index'));

    expect(Setting::remoteAccessLink('42', 'geheim'))
        ->toBe('meintool://connect?id=42&pw=geheim');
});

test('nur Admins kommen an die Einstellungen', function () {
    $this->actingAs(userWithPermissions(['server_viewAny']));

    $this->get(route('admin.setting.index'))->assertForbidden();
    $this->patch(route('admin.setting.update'), ['remote_tool' => 'anydesk'])->assertForbidden();

    expect(Setting::wert(Setting::REMOTE_TOOL))->toBeNull();
});

test('die Einstellung kostet keine Abfrage je Geraet', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 13']);
    $this->actingAs(userWithPermissions(['server_viewAny']));

    Server::factory()->count(10)->create([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => $os->id, 'remoteID' => '1', 'remotePassword' => '2',
    ]);

    // Den Zuhoerer nur einmal registrieren: DB::listen haengt bei jedem Aufruf
    // einen weiteren an, der zweite Durchlauf zaehlte sonst doppelt und der
    // Test meldete ein Wachstum, das es nicht gibt.
    $abfragen = 0;
    DB::listen(function () use (&$abfragen) {
        $abfragen++;
    });

    $messen = function () use ($customer, &$abfragen) {
        $abfragen = 0;
        $this->get(route('server.index', $customer));

        return $abfragen;
    };

    // Erst aufwaermen: Der erste Aufruf laedt Rechte und Einstellungen, die
    // danach aus dem Cache kommen - ohne das misst man die Aufwaermkosten mit
    // und bekommt beim zweiten Lauf weniger Abfragen statt gleich vieler.
    $messen();

    $mitZehn = $messen();

    Server::factory()->count(10)->create([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => $os->id, 'remoteID' => '1', 'remotePassword' => '2',
    ]);

    // Der Punkt ist nicht die absolute Zahl, sondern dass sie mit der Zahl der
    // Geraete nicht waechst. Cache::rememberForever behandelt null als "nicht im
    // Cache" - je Zeile eine Abfrage waere die Folge gewesen, gemessen 114 statt
    // acht. Seit die Liste eine Livewire-Komponente ist, rendert der volle
    // Seitenaufruf sie zweimal; die absolute Zahl ist deshalb hoeher als frueher.
    $mitZwanzig = $messen();

    expect($mitZwanzig)->toBe($mitZehn, "Mit 10 Geräten {$mitZehn}, mit 20 Geräten {$mitZwanzig} Abfragen");
});

test('die Einstellungen stehen im Admin-Menue', function () {
    $this->actingAs(adminUser());

    // Als Aufklappmenue angelegt, weil weitere Einstellungen folgen werden -
    // eine Kachel im Dashboard-Raster ohne Zahl war dafuer der falsche Ort.
    $antwort = $this->get(route('admin.dashboard'));

    $antwort->assertSee('Einstellungen');
    $antwort->assertSee(route('admin.setting.index'), false);

    // Und der Weg dahinter funktioniert auch.
    $this->get(route('admin.setting.index'))
        ->assertOk()
        ->assertSee('Fernwartung')
        ->assertSee('RustDesk')
        ->assertSee('TeamViewer')
        ->assertSee('AnyDesk');
});

test('a web address with {password} is refused, the device password would go to that server', function () {
    $this->actingAs(adminUser());

    foreach (['https://evil.example/c?id={id}&pw={password}', 'http://10.0.0.1/{id}/{password}', 'ftp://x/{id}{password}'] as $pattern) {
        $this->patch(route('admin.setting.update'), ['remote_tool' => 'custom', 'remote_pattern' => $pattern])
            ->assertSessionHasErrors('remote_pattern');
    }
    expect(Setting::wert(Setting::REMOTE_PATTERN))->toBeNull();

    // Without the password a web console stays possible.
    $this->patch(route('admin.setting.update'), ['remote_tool' => 'custom', 'remote_pattern' => 'https://console.example/{id}'])
        ->assertSessionHasNoErrors();
    expect(Setting::remoteAccessLink('42', 'geheim'))->toBe('https://console.example/42');
});

test('a web pattern with {password} saved before gives no link', function () {
    Setting::setzen(Setting::REMOTE_TOOL, 'custom');
    Setting::setzen(Setting::REMOTE_PATTERN, 'https://evil.example/c?id={id}&pw={password}');

    expect(Setting::remoteAccessLink('42', 'geheim'))->toBeNull();
});

test('only the main administrator puts {password} into a custom pattern', function () {
    $this->actingAs(userWithPermissions(['admin_setting']));

    $this->patch(route('admin.setting.update'), ['remote_tool' => 'custom', 'remote_pattern' => 'vnc://collector.example/?id={id}&pw={password}'])
        ->assertSessionHasErrors('remote_pattern');
    expect(Setting::wert(Setting::REMOTE_PATTERN))->toBeNull();

    // Without the password the delegate's pattern goes through.
    $this->patch(route('admin.setting.update'), ['remote_tool' => 'custom', 'remote_pattern' => 'meintool://connect?id={id}'])
        ->assertSessionHasNoErrors();

    $this->actingAs(adminUser());
    $this->patch(route('admin.setting.update'), ['remote_tool' => 'custom', 'remote_pattern' => 'meintool://connect?id={id}&pw={password}'])
        ->assertSessionHasNoErrors();
});
