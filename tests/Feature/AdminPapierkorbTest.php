<?php

use App\Livewire\AdminTrash;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\IpAddress;
use App\Models\OperatingSystem;
use App\Models\Server;
use App\Models\Site;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

/** Ein Objekt so alt machen, wie der Test es braucht - update() fasst deleted_at nicht an. */
function imPapierkorbSeit($objekt, int $tage): void
{
    $objekt->delete();
    DB::table($objekt->getTable())->where('id', $objekt->id)
        ->update(['deleted_at' => now()->subDays($tage)]);
}

test('der Filter zeigt nur Eintraege ueber der Altersgrenze', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['admin_trash']));

    imPapierkorbSeit(Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'uralt.de']), 400);
    imPapierkorbSeit(Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'neulich.de']), 10);

    Livewire::test(AdminTrash::class)
        ->assertSee('uralt.de')
        ->assertSee('neulich.de')
        // Frei eingebbar, nicht auf feste Stufen beschraenkt.
        ->set('aelterAls', 365)
        ->assertSee('uralt.de')
        ->assertDontSee('neulich.de');
});

test('ein einzelner Eintrag laesst sich endgueltig loeschen', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['admin_trash']));

    $domain = Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'weg.de']);
    imPapierkorbSeit($domain, 400);

    Livewire::test(AdminTrash::class)
        ->call('delete', 'domain', $domain->id);

    // Endgueltig heisst endgueltig - auch withTrashed findet nichts mehr.
    expect(Domain::withTrashed()->find($domain->id))->toBeNull();
});

test('das Sammelloeschen trifft nur, was der Filter zeigt', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['admin_trash']));

    $alt = Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'alt.de']);
    $jung = Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'jung.de']);
    imPapierkorbSeit($alt, 400);
    imPapierkorbSeit($jung, 10);

    Livewire::test(AdminTrash::class)
        ->set('aelterAls', 365)
        ->call('deleteAll');

    expect(Domain::withTrashed()->find($alt->id))->toBeNull();
    // Wer den Filter setzt, erwartet nicht, dass etwas ausserhalb davon
    // verschwindet.
    expect(Domain::withTrashed()->find($jung->id))->not->toBeNull();
});

test('haengende IP-Adressen verschwinden mit', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $os = OperatingSystem::factory()->create(['name' => 'Debian 13']);
    $this->actingAs(userWithPermissions(['admin_trash']));

    $server = Server::factory()->create([
        'customer_id' => $customer->id, 'site_id' => $site->id, 'operating_system_id' => $os->id,
    ]);
    $server->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '10.0.0.7']);
    imPapierkorbSeit($server, 400);

    Livewire::test(AdminTrash::class)->call('delete', 'server', $server->id);

    expect(IpAddress::where('ipable_id', $server->id)
        ->where('ipable_type', Server::class)->count())->toBe(0);
});

test('ohne admin_trash kommt niemand an die Seite', function () {
    $this->actingAs(userWithPermissions(['server_viewAny']));

    Livewire::test(AdminTrash::class)->assertForbidden();
});

test('die Rueckfrage bleibt stehen, bis man sie beantwortet', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['admin_trash']));

    imPapierkorbSeit(Domain::factory()->create(['customer_id' => $customer->id]), 400);

    // Der Hook auf Eigenschaftsaenderungen hat die Rueckfrage anfangs sofort
    // wieder geschlossen - der Knopf tat dann schlicht nichts.
    Livewire::test(AdminTrash::class)
        ->set('loeschenGefragt', true)
        ->assertSet('loeschenGefragt', true);
});

/** Like AdminTrash, but fetches only one entry per kind. */
class PapierkorbMitEngerGrenze extends AdminTrash
{
    protected const HOECHSTENS_JE_ART = 1;
}

test('die Seite sagt es, wenn sie nicht alles zeigt', function () {
    $customer = Customer::factory()->create();
    $this->actingAs(userWithPermissions(['admin_trash']));

    imPapierkorbSeit(Domain::factory()->create(['customer_id' => $customer->id]), 5);
    imPapierkorbSeit(Domain::factory()->create(['customer_id' => $customer->id]), 6);

    // Ohne den Hinweis haelt man die Zahl oben fuer den ganzen Bestand und
    // wundert sich, warum nach dem Loeschen noch etwas da ist.
    Livewire::test(PapierkorbMitEngerGrenze::class)->assertSee('(gekürzt)');

    Livewire::test(AdminTrash::class)->assertDontSee('(gekürzt)');
});

// The database cascades from a site to every device in it - deleting the site
// for good silently took live servers along.
test('a site something still hangs on is not deleted for good', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $server = Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Debian 13'])->id]);
    imPapierkorbSeit($site, 400);
    $this->actingAs(userWithPermissions(['admin_trash']));

    Livewire::test(AdminTrash::class)
        ->call('delete', 'site', $site->id)
        ->assertDispatched('notice', text: 'Nicht gelöscht: Daran hängt noch 1 Eintrag, er würde mit verschwinden.')
        ->call('deleteAll')
        ->assertDispatched('notice', text: '0 Einträge endgültig gelöscht. 1 Eintrag bleibt: Daran hängen noch andere, die mit verschwinden würden.');

    expect(Site::withTrashed()->find($site->id))->not->toBeNull()
        ->and(Server::find($server->id))->not->toBeNull();
});

test('deleting everything takes the devices first and then their site', function () {
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $server = Server::factory()->create(['customer_id' => $customer->id, 'site_id' => $site->id,
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Debian 13'])->id]);
    imPapierkorbSeit($server, 400);
    imPapierkorbSeit($site, 400);
    $this->actingAs(userWithPermissions(['admin_trash']));

    Livewire::test(AdminTrash::class)->call('deleteAll')
        ->assertDispatched('notice', text: '2 Einträge endgültig gelöscht.');

    expect(Site::withTrashed()->find($site->id))->toBeNull()
        ->and(Server::withTrashed()->find($server->id))->toBeNull();
});
