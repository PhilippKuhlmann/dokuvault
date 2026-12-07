<?php

use App\Livewire\Admin\CustomerForm;
use App\Livewire\Admin\RoleForm;
use App\Livewire\Admin\TeamForm;
use App\Livewire\Admin\UserForm;
use App\Livewire\ObjectModal;
use App\Models\ADGroup;
use App\Models\ChecklistOption;
use App\Models\Computer;
use App\Models\Customer;
use App\Models\Domain;
use App\Models\File;
use App\Models\FileFolder;
use App\Models\Firewall;
use App\Models\InternetConnection;
use App\Models\Network;
use App\Models\NetworkShare;
use App\Models\OperatingSystem;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Scopes\OwnCustomerScope;
use App\Models\Server;
use App\Models\Site;
use App\Models\Team;
use App\Models\User;
use Database\Seeders\DemoCompanySeeder;
use Database\Seeders\MailboxProvidorsSeeder;
use Database\Seeders\OperatingSystemsSeeder;
use Database\Seeders\PermissionRoleSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use PragmaRX\Google2FA\Google2FA;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

// Every test runs on its own fresh database (SQLite in memory, see docs/adr/0008).
uses(
    TestCase::class,
    RefreshDatabase::class,
)->in('Feature');

/*
 * Helpers shared by several test files. Here and not in one test file: a
 * function defined in another file only exists if that file loads first.
 */

/**
 * A system role - the administrator (Role::IS_ADMIN) or the technician
 * (Role::IS_TECHNIKER) - created once per test, found afterwards.
 *
 * One scheme for role ids in tests: system roles only through here, every
 * other role through Role::factory() without an id - the factory counts
 * from 100 upward. Hand-picked ids (500, max + 100) could meet the counter
 * of the factory depending on how many roles the run had created before;
 * an id left to the database could become 1, the administrator, who may do
 * everything. RoleIdSchemeTest watches over it.
 */
function systemRole(int $id, array $attributes = []): Role
{
    return Role::find($id) ?? Role::factory()->create(['id' => $id, ...$attributes]);
}

/** A role-1 administrator. */
function adminUser(): User
{
    // The role must exist: the isAdmin middleware reads $user->role->id.
    $role = systemRole(Role::IS_ADMIN);

    return User::factory()->create(['role_id' => $role->id]);
}

/** Server ohne Factory: die wuerfelt eine operating_system_id, die es im Test nicht gibt. */
function rackTestServer(Customer $customer, Site $site, string $name = 'SRV-01'): Server
{
    $os = OperatingSystem::factory()->create(['name' => 'Windows Server 2025 Standard']);

    return Server::create([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'name' => $name, 'operating_system_id' => $os->id,
    ]);
}

/** Ein gültiger Code zum gegebenen Geheimnis - so, wie ihn die App zeigen würde. */
function gueltigerCode(string $geheimnis): string
{
    return (new Google2FA)->getCurrentOtp($geheimnis);
}

/**
 * Legt einen authentifizierbaren Nutzer mit den angegebenen Permissions an
 * (ohne customer_id => Zugriff auf alle Kunden, wie ein Techniker).
 */
function userWithPermissions(array $names): User
{
    // An id from the factory, never 1 or 10 (see systemRole).
    $role = Role::factory()->create();

    foreach ($names as $name) {
        // Vorhandene wiederverwenden: Seit die Rechte des Admin-Bereichs per
        // Migration entstehen, gibt es sie schon - ein zweites Anlegen bricht
        // am UNIQUE-Index auf permissions.name.
        $permission = Permission::where('name', $name)->first()
            ?? Permission::factory()->create(['name' => $name]);

        $role->permissions()->attach($permission->id);
    }

    return User::factory()->create(['role_id' => $role->id]);
}

/**
 * Einen Eintrag ueber das Modal anlegen oder bearbeiten.
 *
 * Seit Listen und Formulare als Livewire laufen, gibt es keine /create- und
 * /edit-Seiten mehr. Die Regeln kommen weiterhin aus demselben FormRequest -
 * geprueft wird also dieselbe Fachlichkeit, nur ueber den Weg, den es noch gibt.
 *
 * @param  array<string, mixed>  $werte
 */
function imModal(string $typ, Customer $customer, array $werte, ?int $id = null): Testable
{
    $formular = Livewire\Livewire::test(ObjectModal::class, ['typ' => $typ, 'customer' => $customer]);

    $id === null
        ? $formular->call('neu')
        : $formular->call('bearbeiten', $typ, $id);

    foreach ($werte as $feld => $wert) {
        $formular->set("form.$feld", $wert);
    }

    return $formular->call('save');
}

/**
 * Einen vorhandenen Eintrag ueber das Modal bearbeiten.
 *
 * Anders als beim frueheren PATCH sind die uebrigen Felder dabei schon
 * gefuellt - das Modal laedt den Eintrag. Uebergeben wird also nur, was sich
 * aendert, so wie es auch ein Mensch taete.
 *
 * @param  array<string, mixed>  $werte
 */
function imModalBearbeiten(string $typ, Customer $customer, $objekt, array $werte): Testable
{
    return imModal($typ, $customer, $werte, $objekt->id);
}

/**
 * Das gerenderte Modal als HTML - fuer Zusicherungen, die frueher an der
 * /create- oder /edit-Seite hingen.
 */
function modalHtml(string $typ, Customer $customer, ?int $id = null): string
{
    $formular = Livewire\Livewire::test(ObjectModal::class, ['typ' => $typ, 'customer' => $customer]);

    $id === null
        ? $formular->call('neu')
        : $formular->call('bearbeiten', $typ, $id);

    return $formular->html();
}

/**
 * Einen Eintrag ueber das Modal loeschen - der Weg, den es seit der
 * Umstellung auf Livewire noch gibt.
 */
function imModalLoeschen(string $typ, Customer $customer, $objekt): Testable
{
    return Livewire\Livewire::test(ObjectModal::class, ['typ' => $typ, 'customer' => $customer])
        ->call('bearbeiten', $typ, $objekt->id)
        ->call('delete');
}

/**
 * Mitten in einem Test den angemeldeten Nutzer wechseln.
 *
 * actingAs() tauscht nur den Nutzer aus, nicht die Sitzung. Seit
 * AuthenticateSession in der Middleware-Gruppe "web" haengt (siehe
 * App\Http\Kernel), traegt die Sitzung aber den Kennwort-Hash des vorigen
 * Nutzers - der naechste Aufruf wuerde deshalb abgemeldet statt beantwortet.
 * Im Browser gibt es diesen Fall nicht: dort fuehrt jeder Nutzerwechsel ueber
 * Abmelden und Anmelden, und beides raeumt die Sitzung auf.
 */
function nutzerWechseln(User $nutzer): void
{
    test()->flushSession();
    test()->actingAs($nutzer);
}

/**
 * A query that looks past the tenant safety net (OwnCustomerScope).
 *
 * For the checks at the end of a test: once a test has signed in a customer
 * login, that login sees its own customer only - also when the test itself
 * asks whether the other customer's row is still there.
 */
function acrossCustomers(string $model): Builder
{
    return $model::withoutGlobalScope(OwnCustomerScope::class);
}

/*
 * Shared by several test files. A helper defined in one file only exists if
 * that file happens to load first - in parallel runs it often did not.
 */

function checklistCustomer(): Customer
{
    $customer = Customer::factory()->create();
    Domain::factory()->create(['customer_id' => $customer->id, 'name' => 'kunde.de']);

    return $customer;
}

function checklistOption(Customer $customer, array $values): ChecklistOption
{
    return ChecklistOption::create(array_merge(['customer_id' => $customer->id, 'kind' => 'app', 'name' => 'Nextcloud'], $values));
}

/** A documented network drive, offered in the onboarding form, with groups for read and write. */
function onboardingShare(Customer $customer, array $values = []): NetworkShare
{
    $name = $values['name'] ?? 'Gemeinsam';
    $read = ADGroup::factory()->create(['customer_id' => $customer->id, 'name' => "DL_{$name}_R"]);
    $write = ADGroup::factory()->create(['customer_id' => $customer->id, 'name' => "DL_{$name}_RW"]);

    return NetworkShare::factory()->create(array_merge([
        'customer_id' => $customer->id, 'name' => $name, 'drive_letter' => 'S',
        'ad_group_read_id' => $read->id, 'ad_group_write_id' => $write->id, 'in_onboarding_form' => true,
    ], $values));
}

function letzterEintrag($objekt, ?string $ereignis = null): ?Activity
{
    return Activity::where('subject_type', $objekt::class)
        ->where('subject_id', $objekt->id)
        ->when($ereignis, fn ($abfrage) => $abfrage->where('event', $ereignis))
        ->latest('id')
        ->first();
}

function networkMapFixture(): array
{
    $customer = Customer::factory()->create();
    $site = Site::factory()->create(['customer_id' => $customer->id, 'name' => 'Zentrale']);

    $firewall = Firewall::factory()->create([
        'customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'FW-Zentrale',
    ]);
    $firewall->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '10.0.10.1']);

    $network = Network::factory()->create([
        'customer_id' => $customer->id, 'site_id' => $site->id,
        'description' => 'Clients', 'vlanId' => 10,
        'network' => '10.0.10.0', 'cidr' => '24', 'subnetmask' => '255.255.255.0',
        'gateway' => '10.0.10.1',
    ]);

    $computer = Computer::create([
        'customer_id' => $customer->id, 'site_id' => $site->id, 'name' => 'PC-Empfang',
        'operating_system_id' => OperatingSystem::factory()->create(['name' => 'Windows 11'])->id,
    ]);
    $computer->ipAddresses()->create(['customer_id' => $customer->id, 'address' => '10.0.10.50']);

    InternetConnection::factory()->create([
        'customer_id' => $customer->id, 'site_id' => $site->id, 'provider' => 'Telekom',
    ]);

    return [$customer, $site, $firewall, $network, $computer];
}

/*
 * Admin -> Benutzer is a Livewire form (App\Livewire\Admin\UserForm). These
 * drive it the way the old POST/PATCH requests did: the same field names,
 * "einladen" for the invitation box, '1'/'0' for the boxes.
 */
function benutzerFormular(?User $user = null): Testable
{
    return Livewire\Livewire::test(UserForm::class, $user ? ['user' => $user] : []);
}

/** @param  array<string, mixed>  $daten */
function benutzerFormularFuellen(Testable $formular, array $daten): Testable
{
    $felder = ['name', 'username', 'email', 'password', 'role_id', 'customer_id', 'two_factor_required', 'deactivated', 'invite'];
    foreach (['einladen' => 'invite'] as $alt => $neu) {
        if (array_key_exists($alt, $daten)) {
            $daten[$neu] = $daten[$alt];
        }
    }
    foreach (array_intersect_key($daten, array_flip($felder)) as $feld => $wert) {
        $formular->set($feld, in_array($feld, ['two_factor_required', 'deactivated', 'invite'], true) ? (bool) $wert : (string) $wert);
    }

    return $formular;
}

/** @param  array<string, mixed>  $daten */
function benutzerAnlegen(array $daten): Testable
{
    return benutzerFormularFuellen(benutzerFormular(), $daten)->call('save');
}

/** @param  array<string, mixed>  $daten */
function benutzerSpeichern(User $user, array $daten): Testable
{
    return benutzerFormularFuellen(benutzerFormular($user), $daten)->call('save');
}

/** Admin -> Rollen as a Livewire form (App\Livewire\Admin\RoleForm): name, description, permission ids. */
function rolleFormular(?Role $role = null): Testable
{
    return Livewire\Livewire::test(RoleForm::class, $role ? ['role' => $role] : []);
}

/** @param  array{name?: string, description?: string, permissions?: array}  $daten */
function rolleSpeichern(?Role $role, array $daten): Testable
{
    $formular = rolleFormular($role);
    foreach (['name', 'description'] as $feld) {
        if (array_key_exists($feld, $daten)) {
            $formular->set($feld, (string) $daten[$feld]);
        }
    }
    if (array_key_exists('permissions', $daten)) {
        $formular->set('permissions', array_map('strval', $daten['permissions']));
    }

    return $formular->call('save');
}

/** Admin -> Teams as a Livewire form (App\Livewire\Admin\TeamForm): name, description, member ids. */
function teamFormular(?Team $team = null): Testable
{
    return Livewire\Livewire::test(TeamForm::class, $team ? ['team' => $team] : []);
}

/** @param  array{name?: string, description?: string, members?: array}  $daten */
function teamSpeichern(?Team $team, array $daten): Testable
{
    $formular = teamFormular($team);
    foreach (['name', 'description'] as $feld) {
        if (array_key_exists($feld, $daten)) {
            $formular->set($feld, (string) $daten[$feld]);
        }
    }
    if (array_key_exists('members', $daten)) {
        $formular->set('members', array_map('strval', $daten['members']));
    }

    return $formular->call('save');
}

/**
 * Admin -> Kunden as a Livewire form (App\Livewire\Admin\CustomerForm). Takes
 * the API's "teams" + "levels" as well as the form's "access" per team.
 *
 * @param  array<string, mixed>  $daten
 */
function kundeSpeichern(?Customer $customer, array $daten): Testable
{
    $formular = Livewire\Livewire::test(CustomerForm::class, $customer ? ['customer' => $customer->id] : []);

    foreach (['name', 'customer_number'] as $feld) {
        if (array_key_exists($feld, $daten)) {
            $formular->set($feld, (string) $daten[$feld]);
        }
    }

    if (array_key_exists('teams', $daten)) {
        $daten['access'] = Team::pluck('id')
            ->mapWithKeys(fn ($id) => [$id => in_array($id, $daten['teams']) ? ($daten['levels'][$id] ?? 'full') : 'none'])
            ->all();
    }
    if (array_key_exists('access', $daten)) {
        $formular->set('access', $daten['access']);
    }

    return $formular->call('save');
}

/**
 * The tile "Zuletzt hinzugefügt" above the list names the newest entry
 * whatever the search - one that matches none keeps it out of the way.
 */
function newestRecordMatchingNothing(Closure $create): void
{
    test()->travel(1)->minutes();
    $create();
}

/**
 * The demo customer Mustermann with everything there is - servers, VMs,
 * racks, AD, checklists, licences, files. The fixture for "every table".
 */
function demoKunde(): Customer
{
    test()->seed([
        PermissionRoleSeeder::class,
        OperatingSystemsSeeder::class,
        MailboxProvidorsSeeder::class,
        ServiceSeeder::class,
        DemoCompanySeeder::class,
    ]);

    return Customer::where('name', 'Mustermann')->sole();
}

/** Mustermann plus what the demo lacks: a folder in a folder with a file. */
function exportKunde(): Customer
{
    Storage::fake('local');
    $kunde = demoKunde();

    $vpn = FileFolder::create(['customer_id' => $kunde->id, 'name' => 'Test-Mitte']);
    $otp = FileFolder::create(['customer_id' => $kunde->id, 'name' => 'Test-Unten', 'parent_id' => $vpn->id]);
    // The parent comes after the child: on import the column has to wait.
    $vpn->update(['parent_id' => FileFolder::create(['customer_id' => $kunde->id, 'name' => 'Test-Oben'])->id]);

    Storage::disk('local')->put($kunde->slug.'/files/otp-mueller.png', 'PNG-Inhalt');
    File::create([
        'customer_id' => $kunde->id, 'file_folder_id' => $otp->id,
        'name' => 'otp-mueller', 'extension' => 'png', 'file_path' => $kunde->slug.'/files/otp-mueller.png',
    ]);

    return $kunde;
}

function exportDatei(): string
{
    return tempnam(sys_get_temp_dir(), 'dv-export-');
}
