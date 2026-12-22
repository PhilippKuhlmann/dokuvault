<?php

namespace App\Support;

use App\Models\Setting;
use App\Notifications\UpdateNotice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Throwable;

/**
 * New versions of DokuVault itself (ADR-0020), configured under
 * Admin -> Einstellungen -> Aktualisierung.
 *
 * The web application never changes its own code. It looks for a newer
 * release, notes down that one is wanted and shows how it went. Installing
 * is the job of update.sh, a cron job of root: it asks here what is due
 * (update:runner) and checks the answer again itself.
 */
class Updates
{
    public const MODES = [
        'off' => 'Aus',
        'notify' => 'Nur Bescheid geben',
        'auto' => 'Automatisch installieren',
    ];

    /** How an installation ended, as update.sh reports it. */
    public const RESULTS = [
        'ok' => 'Installiert.',
        'fetch' => 'Die Version ließ sich nicht von GitHub holen. Es wurde nichts geändert.',
        'diverged' => 'Auf dem Server liegen Änderungen, die in der neuen Version fehlen. Es wurde nichts geändert.',
        'backup' => 'Die Sicherung vor dem Update ist fehlgeschlagen. Es wurde nichts geändert.',
        'build' => 'Der Einbau ist fehlgeschlagen. Die vorherige Version läuft weiter.',
        'broken' => 'Der Einbau ist fehlgeschlagen und ließ sich nicht zurücknehmen. Bitte auf dem Server nachsehen.',
    ];

    public const MODE = 'update_mode';

    public const TIME = 'update_time';

    public const MAIL = 'update_mail';

    /** JSON: version, url, checked_at, error - what GitHub answered last. */
    private const LATEST = 'update_latest';

    /** "Jetzt aktualisieren" was pressed. */
    private const REQUESTED = 'update_requested';

    /**
     * Results that say nothing about the version: GitHub or the backup
     * failed. Tried again the next night - not in the same one.
     */
    private const TEMPORARY = ['fetch', 'backup'];

    /** The version that failed: not tried again every night. */
    private const FAILED = 'update_failed';

    /** The version already announced by mail. */
    private const NOTIFIED = 'update_notified';

    /** JSON: version, from, at, result, log - the last installation. */
    private const LAST = 'update_last';

    private const RUNNER = 'updates.runner_seen';

    /** Minutes after the chosen time in which the installation may start. */
    private const WINDOW = 60;

    public static function mode(): string
    {
        $mode = Setting::read(self::MODE, 'notify');

        return isset(self::MODES[$mode]) ? $mode : 'notify';
    }

    public static function time(): string
    {
        return (string) Setting::read(self::TIME, '03:00');
    }

    public static function mail(): string
    {
        return (string) Setting::read(self::MAIL, '');
    }

    /**
     * Whether this installation can be updated by update.sh at all: it needs
     * the Git clone. A Docker image has none - a container cannot replace
     * itself.
     */
    public static function canInstall(): bool
    {
        return (bool) (config('app.self_update') ?? is_dir(base_path('.git')));
    }

    /**
     * A version as released since 1.0.0. Up to December 2026 they were dates
     * (26.12.20) - as a number every one of those is higher than 1.0.0.
     */
    public static function isRelease(?string $version): bool
    {
        return preg_match('/^\d+\.\d+\.\d+$/', (string) $version) === 1
            && preg_match('/^2\d\.\d{2}\.\d{2}$/', (string) $version) !== 1;
    }

    /** @return array{version: ?string, url: ?string, checked_at: ?Carbon, error: ?string} */
    public static function latest(): array
    {
        $stored = self::json(self::LATEST);

        return [
            'version' => $stored['version'] ?? null,
            'url' => $stored['url'] ?? null,
            'checked_at' => isset($stored['checked_at']) ? Carbon::parse($stored['checked_at']) : null,
            'error' => $stored['error'] ?? null,
        ];
    }

    /** The newer version, or null when this one is current. */
    public static function available(): ?string
    {
        $latest = self::latest()['version'];
        $current = Changelog::version();

        if (! self::isRelease($latest)) {
            return null;
        }

        return ! self::isRelease($current) || version_compare($latest, $current, '>') ? $latest : null;
    }

    /** Asks GitHub for the latest release. Sends nothing about this installation. */
    public static function check(): void
    {
        $known = self::json(self::LATEST);

        try {
            $release = Http::timeout(10)->acceptJson()->withUserAgent('DokuVault')
                ->get('https://api.github.com/repos/'.config('app.update_repository').'/releases/latest')
                ->throw()->json();

            $url = (string) ($release['html_url'] ?? '');
            $known = [
                'version' => ltrim((string) ($release['tag_name'] ?? ''), 'v'),
                'url' => str_starts_with($url, 'https://github.com/') ? $url : null,
                'error' => null,
            ];
        } catch (Throwable $e) {
            // Offline is no fault of the installation: shown, not reported.
            $known['error'] = mb_substr($e->getMessage(), 0, 300);
        }

        Setting::write(self::LATEST, json_encode(['checked_at' => now()->toIso8601String()] + $known));
    }

    /** Mail about a new version, once per version and only in that mode. */
    public static function announce(): void
    {
        $version = self::available();

        if (self::mode() !== 'notify' || ! $version || Setting::read(self::NOTIFIED) === $version) {
            return;
        }

        if (self::send(new UpdateNotice($version))) {
            Setting::write(self::NOTIFIED, $version);
        }
    }

    public static function request(): void
    {
        Setting::write(self::REQUESTED, '1');
    }

    public static function requested(): bool
    {
        return Setting::read(self::REQUESTED) === '1';
    }

    /** The version update.sh should install now, if any. */
    public static function due(): ?string
    {
        $version = self::available();

        if (! $version || ! self::canInstall() || config('app.demo')) {
            return null;
        }

        if (self::requested()) {
            return $version;
        }

        return self::mode() === 'auto' && self::inWindow()
            && Setting::read(self::FAILED) !== $version && ! self::triedTonight($version)
            ? $version
            : null;
    }

    /** The window is an hour and the cron job runs every minute: one attempt is enough. */
    private static function triedTonight(string $version): bool
    {
        $last = self::last();

        return $last !== null && $last['version'] === $version
            && $last['at']->gt(now()->subMinutes(self::WINDOW * 2));
    }

    private static function inWindow(): bool
    {
        $now = now(LocalTime::zone());
        $start = $now->copy()->setTimeFromTimeString(self::time());

        // 23:30 plus an hour reaches into the next day.
        if ($start->gt($now)) {
            $start->subDay();
        }

        return $start->diffInMinutes($now) < self::WINDOW;
    }

    /** update.sh was here - so the page can say when its cron job is missing. */
    public static function markRunner(): void
    {
        Cache::put(self::RUNNER, true, now()->addMinutes(10));
    }

    public static function runnerSeen(): bool
    {
        return Cache::has(self::RUNNER);
    }

    public static function started(string $version): void
    {
        Setting::write(self::REQUESTED, '0');
        Setting::write(self::LAST, json_encode([
            'version' => $version, 'from' => Changelog::version(), 'at' => now()->toIso8601String(), 'result' => null,
        ]));
    }

    public static function finished(string $version, string $result, string $log = ''): void
    {
        $last = self::json(self::LAST);

        Setting::write(self::FAILED, $result === 'ok' || in_array($result, self::TEMPORARY, true) ? '' : $version);
        Setting::write(self::LAST, json_encode([
            'version' => $version,
            'from' => $last['from'] ?? null,
            'at' => now()->toIso8601String(),
            'result' => $result,
            'log' => $result === 'ok' ? '' : mb_substr(mb_scrub($log), -3000),
        ]));

        if ($result !== 'ok') {
            self::send(new UpdateNotice($version, $result));
        }
    }

    /** @return array{version: string, from: ?string, at: Carbon, result: ?string, log: string}|null */
    public static function last(): ?array
    {
        $last = self::json(self::LAST);

        return isset($last['version'], $last['at']) ? [
            'version' => $last['version'],
            'from' => $last['from'] ?? null,
            'at' => Carbon::parse($last['at']),
            'result' => $last['result'] ?? null,
            'log' => $last['log'] ?? '',
        ] : null;
    }

    private static function send(UpdateNotice $notice): bool
    {
        if (self::mail() === '') {
            return false;
        }

        try {
            Notification::route('mail', self::mail())->notify($notice->locale(Setting::locale()));

            return true;
        } catch (Throwable $e) {
            // A silent mail server must not turn a finished update into a failed one.
            report($e);

            return false;
        }
    }

    /** @return array<string, mixed> */
    private static function json(string $key): array
    {
        return json_decode((string) Setting::read($key, ''), true) ?: [];
    }
}
