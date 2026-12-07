<?php

use App\Livewire\Admin\CustomerList;
use App\Models\AgentToken;
use App\Models\Customer;
use App\Models\Server;
use App\Models\Site;
use App\Models\Team;
use App\Models\User;
use App\Support\CustomerPurge;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/** A customer with one site and one server - enough to see it in lists. */
function kundeMitServer(string $name): array
{
    $customer = Customer::factory()->create(['name' => $name]);
    $site = Site::factory()->create(['customer_id' => $customer->id]);
    $server = rackTestServer($customer, $site, $name.'-SRV');

    return [$customer, $server];
}

test('ein archivierter Kunde verschwindet aus den Listen, seine Seite bleibt lesbar', function () {
    [$aktiv] = kundeMitServer('Aktiv GmbH');
    [$alt, $altServer] = kundeMitServer('Alt GmbH');
    $this->actingAs(adminUser());

    Livewire::test(CustomerList::class)->call('archive', $alt->id);
    expect($alt->fresh()->isArchived())->toBeTrue();

    // Listen: weder der Kunde noch seine Geraete.
    expect(Customer::pluck('name')->all())->toBe(['Aktiv GmbH'])
        ->and(Server::pluck('name')->all())->toBe(['Aktiv GmbH-SRV']);

    // Seine Seite: erreichbar, mit Hinweis, und der Server ist da.
    $this->get("/{$alt->slug}/server")
        ->assertOk()
        ->assertSee('Archiviert am')
        ->assertSee('Alt GmbH-SRV');
});

test('ein archivierter Kunde laesst sich nur lesen, auch fuer Admins', function () {
    [$alt, $server] = kundeMitServer('Alt GmbH');
    $alt->update(['archived_at' => now()]);
    $this->actingAs(adminUser());

    $this->get("/{$alt->slug}/server")->assertOk();

    // Gates: Anlegen, Bearbeiten, Loeschen sind weg.
    expect(auth()->user()->can('server_create'))->toBeFalse()
        ->and(auth()->user()->can('server_update'))->toBeFalse();

    // Und das Modell weist das Schreiben ab, egal ueber welchen Weg.
    expect(fn () => $server->update(['name' => 'neu']))->toThrow(AuthorizationException::class);
});

test('wieder aktivieren macht ihn sichtbar und beschreibbar', function () {
    [$alt, $server] = kundeMitServer('Alt GmbH');
    $alt->update(['archived_at' => now()]);
    $this->actingAs(adminUser());

    Livewire::test(CustomerList::class, ['status' => 'archiv'])
        ->assertSee('Alt GmbH')
        ->call('unarchive', $alt->id);

    expect($alt->fresh()->isArchived())->toBeFalse()
        ->and(Customer::pluck('name')->all())->toBe(['Alt GmbH']);
    $server->update(['name' => 'neu']);
    expect($server->fresh()->name)->toBe('neu');
});

test('geloescht heisst wiederherstellbar, die Seite antwortet 404', function () {
    [$weg, $server] = kundeMitServer('Weg GmbH');
    $this->actingAs(adminUser());

    Livewire::test(CustomerList::class)->call('delete', $weg->id);

    expect(Customer::count())->toBe(0)
        ->and(Server::count())->toBe(0)
        ->and(Customer::withTrashed()->find($weg->id))->not->toBeNull();
    $this->get("/{$weg->slug}/server")->assertNotFound();

    Livewire::test(CustomerList::class, ['status' => 'geloescht'])
        ->assertSee('Weg GmbH')
        ->call('restore', $weg->id);

    expect(Customer::pluck('name')->all())->toBe(['Weg GmbH'])
        ->and(Server::count())->toBe(1);
});

test('endgueltig loeschen nur fuer Admins und nur mit dem Namen', function () {
    [$weg] = kundeMitServer('Weg GmbH');
    $weg->delete();

    $this->actingAs(userWithPermissions(['admin_customer']));
    Livewire::test(CustomerList::class, ['status' => 'geloescht'])->call('askPurge', $weg->id)->assertForbidden();

    $this->actingAs(adminUser());
    Livewire::test(CustomerList::class, ['status' => 'geloescht'])
        ->call('askPurge', $weg->id)
        ->set('bestaetigung', 'Weg')
        ->call('purge')
        ->assertHasErrors('bestaetigung');

    expect(Customer::withTrashed()->find($weg->id))->not->toBeNull();
});

test('endgueltig loeschen nimmt jede Zeile und jede Datei des Kunden mit, sonst nichts', function () {
    Storage::fake('local');
    $kunde = demoKunde();
    [$anderer, $andererServer] = kundeMitServer('Bleibt GmbH');
    Storage::disk('local')->put('branding/logo.png', 'x');
    Storage::disk('local')->put($anderer->slug.'/files/bleibt.pdf', 'x');

    $tabellen = collect(Schema::getTableListing())
        ->map(fn ($t) => str_contains($t, '.') ? substr($t, strrpos($t, '.') + 1) : $t)
        ->filter(fn ($t) => Schema::hasColumn($t, 'customer_id') && $t !== 'statistik_werte');
    // Der Demo-Kunde fuellt die Tabellen wirklich - sonst bewiese der Test nichts.
    $gefuellt = $tabellen->filter(fn ($t) => DB::table($t)->where('customer_id', $kunde->id)->exists());
    expect($gefuellt->count())->toBeGreaterThan(30)
        ->and(Storage::disk('local')->allFiles($kunde->slug))->not->toBeEmpty();

    $this->actingAs(adminUser());
    $kunde->delete();
    Livewire::test(CustomerList::class, ['status' => 'geloescht'])
        ->call('askPurge', $kunde->id)
        ->set('bestaetigung', 'Mustermann')
        ->call('purge')
        ->assertHasNoErrors();

    foreach ($tabellen as $tabelle) {
        expect(DB::table($tabelle)->where('customer_id', $kunde->id)->count())->toBe(0, "Reste in $tabelle");
    }
    expect(DB::table('customers')->where('id', $kunde->id)->exists())->toBeFalse()
        ->and(DB::table('rack_items')->count())->toBe(0)
        ->and(Storage::disk('local')->allFiles($kunde->slug))->toBe([])
        // Der andere Kunde und die Logos der Installation bleiben.
        ->and(Storage::disk('local')->exists('branding/logo.png'))->toBeTrue()
        ->and(Storage::disk('local')->exists($anderer->slug.'/files/bleibt.pdf'))->toBeTrue()
        ->and(DB::table('servers')->where('id', $andererServer->id)->exists())->toBeTrue();
});

test('ein Kunde namens Branding nimmt beim Loeschen die Logos nicht mit', function () {
    Storage::fake('local');
    $kunde = Customer::factory()->create(['name' => 'Branding']);
    expect($kunde->slug)->toBe('branding');
    Storage::disk('local')->put('branding/logo.png', 'x');
    Storage::disk('local')->put('branding/files/vertrag.pdf', 'x');

    $this->actingAs(adminUser());
    app(CustomerPurge::class)->run($kunde->fresh());

    expect(Storage::disk('local')->exists('branding/files/vertrag.pdf'))->toBeFalse()
        ->and(Storage::disk('local')->exists('branding/logo.png'))->toBeTrue();
});

test('Kunden-Logins eines archivierten Kunden kommen nicht hinein', function () {
    [$alt] = kundeMitServer('Alt GmbH');
    $login = User::factory()->create(['username' => 'kunde-alt', 'password' => bcrypt('geheim-123'), 'customer_id' => $alt->id]);

    $alt->update(['archived_at' => now()]);
    $this->post('/login', ['username' => 'kunde-alt', 'password' => 'geheim-123'])->assertSessionHasErrors('username');
    $this->assertGuest();

    // Eine laufende Sitzung endet beim naechsten Klick.
    $this->actingAs($login)->get("/{$alt->slug}")->assertRedirect();

    // Zurueckgeholt: der Login geht wieder, ohne dass jemand ihn neu freischalten muss.
    $alt->update(['archived_at' => null]);
    expect($login->fresh()->isBlocked())->toBeFalse()
        ->and($login->fresh()->deactivated_at)->toBeNull();
});

test('ein Agent eines archivierten Kunden wird abgewiesen', function () {
    [$alt] = kundeMitServer('Alt GmbH');
    $site = Site::where('customer_id', $alt->id)->first();
    [, $plain] = AgentToken::generateFor($alt, $site, 'Dienst', now()->addDays(60));

    $alt->update(['archived_at' => now()]);

    $this->withToken($plain)->postJson('/api/agent/checkin', ['machine_id' => 'pc'])->assertForbidden();
});

test('wer beim Kunden nur lesen darf, archiviert und loescht ihn nicht', function () {
    [$kunde] = kundeMitServer('Team GmbH');
    $team = Team::create(['name' => 'Nord']);
    $kunde->teams()->attach($team->id, ['level' => 'read']);
    $nutzer = userWithPermissions(['admin_customer']);
    $team->members()->attach($nutzer->id);

    $this->actingAs($nutzer);
    Livewire::test(CustomerList::class)->call('archive', $kunde->id)->assertForbidden();
    Livewire::test(CustomerList::class)->call('delete', $kunde->id)->assertForbidden();

    expect($kunde->fresh()->isArchived())->toBeFalse()
        ->and($kunde->fresh()->trashed())->toBeFalse();
});
