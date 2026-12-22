<?php

use App\Livewire\AdminUpdates;
use App\Models\Setting;
use App\Notifications\UpdateNotice;
use App\Support\Changelog;
use App\Support\Updates;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

/*
 * New versions of DokuVault itself (ADR-0020). What update.sh does with the
 * answers is in UpdateScriptTest.
 */

/** GitHub names this version as the latest release. */
function releaseOnGitHub(string $tag): void
{
    Http::fake(['api.github.com/*' => Http::response(['tag_name' => $tag, 'html_url' => 'https://github.com/x/y/releases/tag/'.$tag])]);
    Updates::check();
}

beforeEach(function () {
    Http::preventStrayRequests();
    config(['app.self_update' => true]);
});

/* -------------------------------------------------------------- Versions */

test('the changelog leads with a version or with unreleased work', function () {
    preg_match_all('/^## (.+)$/m', Changelog::roh(), $headings);

    expect($headings[1][0])->toMatch('/^(In Arbeit|\d+\.\d+\.\d+ \(\d{2}\.\d{2}\.\d{4}\))$/')
        ->and(Updates::isRelease(Changelog::version()))->toBeTrue();

    $versions = collect($headings[1])->filter(fn ($h) => str_contains($h, ' ('))->map(fn ($h) => strtok($h, ' '))->values();
    expect($versions->all())->toBe($versions->sort(fn ($a, $b) => version_compare($b, $a))->unique()->values()->all());
});

test('only a higher version is an update, and the old dates are none', function (string $tag, bool $newer) {
    releaseOnGitHub($tag);

    expect(Updates::available())->toBe($newer ? ltrim($tag, 'v') : null);
})->with([
    'higher' => ['v999.0.0', true],
    'the first one' => ['v0.0.1', false],
    'a date of the old scheme' => ['v26.12.04', false],
    'nonsense' => ['v1.0; rm -rf /', false],
]);

test('GitHub being unreachable keeps what was known', function () {
    releaseOnGitHub('v999.0.0');
    Http::swap(new Factory);
    Http::fake(fn () => throw new ConnectionException('timeout'));
    Updates::check();

    expect(Updates::available())->toBe('999.0.0')->and(Updates::latest()['error'])->toContain('timeout');
});

test('the hourly check asks nobody when switched off or in the demo', function () {
    Http::fake();
    Setting::write(Updates::MODE, 'off');
    $this->artisan('update:check')->assertSuccessful();

    Setting::write(Updates::MODE, 'auto');
    config(['app.demo' => true]);
    $this->artisan('update:check')->assertSuccessful();

    Http::assertNothingSent();
});

test('a new version is announced once, and only when nobody installs it', function () {
    Notification::fake();
    Setting::write(Updates::MAIL, 'it@example.com');
    Http::fake(['api.github.com/*' => Http::response(['tag_name' => 'v999.0.0'])]);

    Setting::write(Updates::MODE, 'auto');
    $this->artisan('update:check');
    Notification::assertNothingSent();

    Setting::write(Updates::MODE, 'notify');
    $this->artisan('update:check');
    $this->artisan('update:check');
    Notification::assertSentOnDemandTimes(UpdateNotice::class, 1);
});

/* ------------------------------------------------------------------- Due */

test('it is due in the hour after the chosen time, in the time zone of the installation', function (string $utc, string $time, bool $due) {
    releaseOnGitHub('v999.0.0');
    Setting::write(Setting::APP_TIMEZONE, 'Europe/Berlin');
    Setting::write(Updates::MODE, 'auto');
    Setting::write(Updates::TIME, $time);
    $this->travelTo($utc);

    expect(Updates::due())->toBe($due ? '999.0.0' : null);
})->with([
    'before' => ['2026-12-20 01:59:00', '03:00', false],
    'at the minute' => ['2026-12-20 02:00:00', '03:00', true],
    'within' => ['2026-12-20 02:59:00', '03:00', true],
    'after' => ['2026-12-20 03:00:00', '03:00', false],
    'over midnight' => ['2026-12-20 23:15:00', '23:30', true],
]);

test('without "auto" it is due only at the press of the button', function () {
    releaseOnGitHub('v999.0.0');
    Setting::write(Updates::TIME, now()->format('H:i'));

    foreach (['off', 'notify'] as $mode) {
        Setting::write(Updates::MODE, $mode);
        expect(Updates::due())->toBeNull();
    }

    Updates::request();
    $this->artisan('update:runner due')->expectsOutput('999.0.0')->assertSuccessful();

    Updates::started('999.0.0');
    expect(Updates::due())->toBeNull();
});

test('nothing is due in the demo and where it cannot be installed', function (array $config) {
    releaseOnGitHub('v999.0.0');
    Updates::request();
    config($config);

    expect(Updates::due())->toBeNull();
})->with([[['app.demo' => true]], [['app.self_update' => false]]]);

test('a failed version waits for the button, is mailed and shows its log', function () {
    Notification::fake();
    Setting::write(Updates::MAIL, 'it@example.com');
    Setting::write(Updates::MODE, 'auto');
    Setting::write(Updates::TIME, now()->format('H:i'));
    releaseOnGitHub('v999.0.0');
    $log = tempnam(sys_get_temp_dir(), 'update');
    file_put_contents($log, 'npm ERR! <b>network</b>');

    $this->artisan('update:runner start 999.0.0')->assertSuccessful();
    expect(Updates::last()['result'])->toBeNull();
    $this->artisan("update:runner finish 999.0.0 --result=build --log={$log}")->assertSuccessful();
    unlink($log);

    expect(Updates::due())->toBeNull();
    Notification::assertSentOnDemand(UpdateNotice::class, fn ($notice) => $notice->result === 'build'
        && str_contains((string) $notice->toMail(new stdClass)->render(), 'Die vorherige Version läuft weiter'));

    $this->actingAs(adminUser());
    Livewire::test(AdminUpdates::class)->assertSee('Die vorherige Version läuft weiter')->assertSee('npm ERR! <b>network</b>');

    Updates::request();
    expect(Updates::due())->toBe('999.0.0');
});

test('the runner takes no unknown result and no odd version', function () {
    $this->artisan('update:runner finish 999.0.0 --result=super')->assertFailed();
    $this->artisan('update:runner', ['step' => 'start', 'version' => '1.0.0; id'])->assertFailed();
});

/* ------------------------------------------------------------------ Page */

test('only the admin role opens the page', function () {
    $this->actingAs(userWithPermissions(['admin_setting']));
    $this->get(route('admin.updates'))->assertForbidden();

    $this->flushSession();
    $this->actingAs(adminUser());
    $this->get(route('admin.updates'))->assertOk()->assertSee('Aktualisierung')->assertSee(Changelog::version());
});

test('the settings are checked and stored', function () {
    $this->actingAs(adminUser());

    Livewire::test(AdminUpdates::class)
        ->assertSet('mode', 'notify')->assertSet('time', '03:00')
        ->set('mode', 'sofort')->set('time', '25:00')->set('mail', 'keine')->call('save')
        ->assertHasErrors(['mode', 'time', 'mail'])
        ->set('mode', 'auto')->set('time', '04:15')->set('mail', '')->call('save')->assertHasNoErrors();

    expect(Updates::mode())->toBe('auto')->and(Updates::time())->toBe('04:15');
});

test('the page shows how to set up the cron job until it has been seen', function () {
    releaseOnGitHub('v999.0.0');
    $this->actingAs(adminUser());

    Livewire::test(AdminUpdates::class)->assertSee('/etc/cron.d/dokuvault-update')->call('install')->assertStatus(409);

    $this->artisan('update:runner due')->assertSuccessful();
    Livewire::test(AdminUpdates::class)->assertDontSee('/etc/cron.d/dokuvault-update')->call('install')->assertOk();
    expect(Updates::requested())->toBeTrue();
});

test('in Docker the page offers no installation', function () {
    config(['app.self_update' => false]);
    releaseOnGitHub('v999.0.0');
    $this->actingAs(adminUser());

    Livewire::test(AdminUpdates::class)->assertSee('docker compose')->assertDontSee('Jetzt aktualisieren')
        ->assertDontSee('Automatisch installieren');
});

test('the dashboard tells the admin about a new version, unless switched off', function () {
    releaseOnGitHub('v999.0.0');
    $this->actingAs(adminUser());

    $this->get(route('admin.dashboard'))->assertOk()->assertSee('DokuVault 999.0.0 ist verfügbar');
    Setting::write(Updates::MODE, 'off');
    $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('DokuVault 999.0.0 ist verfügbar');
});

test('the demo shows the page and changes nothing', function () {
    config(['app.demo' => true]);
    $this->actingAs(adminUser());

    Livewire::test(AdminUpdates::class)->assertSee('<fieldset disabled', false)->call('check')->assertForbidden();
});

test('a failed download or backup is tried again the next night, not all night', function (string $result) {
    Notification::fake();
    Setting::write(Updates::MODE, 'auto');
    Setting::write(Setting::APP_TIMEZONE, 'UTC');
    Setting::write(Updates::TIME, '03:00');
    releaseOnGitHub('v999.0.0');

    $this->travelTo('2026-12-20 03:00:00');
    $this->artisan('update:runner start 999.0.0');
    $this->artisan("update:runner finish 999.0.0 --result={$result}")->assertSuccessful();

    $this->travelTo('2026-12-20 03:30:00');
    expect(Updates::due())->toBeNull();

    $this->travelTo('2026-12-21 03:00:00');
    expect(Updates::due())->toBe('999.0.0');
})->with(['fetch', 'backup']);
