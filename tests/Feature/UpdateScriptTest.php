<?php

use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

/*
 * update.sh and deploy.sh against a real Git repository, with php, composer
 * and npm replaced by stand-ins that write down how they were called.
 */

/** Runs a command and returns it; a failing Git call ends the test. */
function shell(string $command, string $dir, array $env = [], bool $must = true): Process
{
    $process = Process::fromShellCommandline($command, $dir, $env, null, 60);
    $process->run();

    if ($must && ! $process->isSuccessful()) {
        throw new RuntimeException($command.': '.$process->getErrorOutput());
    }

    return $process;
}

beforeEach(function () {
    $this->root = sys_get_temp_dir().'/update-script-'.bin2hex(random_bytes(6));
    $this->app_dir = $this->root.'/app';
    File::makeDirectory($this->root.'/bin', 0755, true);
    File::makeDirectory($this->root.'/source/scripts', 0755, true);

    // "due" answers with the file due; a file fail-<word> makes the call with that word fail.
    $stub = <<<'SH'
        #!/usr/bin/env bash
        echo "$(basename "$0") $*" >> "$STUB/calls"
        if [ "$*" = "artisan update:runner due" ]; then cat "$STUB/due" 2>/dev/null; exit 0; fi
        for f in "$STUB"/fail-*; do
            [ -e "$f" ] || continue
            word="${f##*/fail-}"
            case "$(basename "$0") $*" in *"$word"*) [ ! -s "$f" ] || rm "$f"; echo "stub failed: $word" >&2; exit 1;; esac
        done
        exit 0
        SH;
    foreach (['php', 'composer', 'npm'] as $tool) {
        File::put("{$this->root}/bin/{$tool}", $stub);
        chmod("{$this->root}/bin/{$tool}", 0755);
    }

    $source = $this->root.'/source';
    foreach (['update.sh', 'deploy.sh'] as $script) {
        File::copy(base_path($script), "{$source}/{$script}");
        chmod("{$source}/{$script}", 0755);
    }
    File::put("{$source}/scripts/build-windows-agent.sh", "#!/usr/bin/env bash\nexit 0\n");
    chmod("{$source}/scripts/build-windows-agent.sh", 0755);
    foreach (['storage', 'bootstrap/cache'] as $dir) {
        File::makeDirectory("{$source}/{$dir}", 0755, true);
        File::put("{$source}/{$dir}/.gitignore", "*\n!.gitignore\n");
    }

    $this->git = 'git -c user.name=t -c user.email=t@example.com -c commit.gpgsign=false -c tag.gpgsign=false';
    $this->release = function (string $version) use ($source) {
        File::put("{$source}/version", $version);
        shell("{$this->git} add -A && {$this->git} commit -qm {$version} && {$this->git} tag v{$version}", $source);
    };

    shell('git init -q -b main', $source);
    ($this->release)('1.0.0');
    shell("git clone -q {$source} {$this->app_dir}", $this->root);

    $this->due = fn (string $answer) => File::put($this->root.'/due', $answer."\n");
    $this->update = fn () => shell('./update.sh', $this->app_dir, ['PATH' => $this->root.'/bin:'.getenv('PATH'), 'STUB' => $this->root], false);
    $this->calls = fn () => File::exists($this->root.'/calls') ? File::get($this->root.'/calls') : '';
    $this->installed = fn () => trim(File::get($this->app_dir.'/version'));
});

afterEach(fn () => File::deleteDirectory($this->root));

test('nothing due: it ends without a word', function () {
    $run = ($this->update)();

    expect($run->getExitCode())->toBe(0)->and($run->getOutput().$run->getErrorOutput())->toBe('')
        ->and(($this->calls)())->toBe("php artisan update:runner due\n");
});

test('it installs the release: backup first, then migrations, then the report', function () {
    ($this->release)('1.1.0');
    ($this->release)('1.2.0');
    ($this->due)('1.1.0');
    $run = ($this->update)();

    expect($run->getExitCode())->toBe(0, $run->getOutput().$run->getErrorOutput())
        ->and(($this->installed)())->toBe('1.1.0');

    $order = array_map(fn ($call) => strpos(($this->calls)(), $call), [
        'update:runner start 1.1.0', 'backup:run', 'composer install', 'artisan down', 'artisan migrate', "artisan up\n", 'finish 1.1.0 --result=ok',
    ]);
    expect($order)->not->toContain(false)->and($order)->toBe(collect($order)->sort()->values()->all());
});

test('it takes nothing but a version', function (string $answer) {
    ($this->due)($answer);

    expect(($this->update)()->getExitCode())->toBe(1)
        ->and(($this->calls)())->not->toContain('start')
        ->and(($this->installed)())->toBe('1.0.0');
})->with(['1.1.0; touch x', '--upload-pack=x', "1.1.0\n1.2.0", 'main']);

test('an older version, an unknown one and a server with own commits are refused', function () {
    ($this->release)('1.1.0');
    ($this->due)('1.1.0');
    ($this->update)();

    ($this->due)('1.0.0');
    expect(($this->update)()->getExitCode())->toBe(1)->and(($this->calls)())->toContain('finish 1.0.0 --result=diverged');

    ($this->due)('7.0.0');
    ($this->update)();
    expect(($this->calls)())->toContain('finish 7.0.0 --result=fetch');

    ($this->release)('1.2.0');
    shell("{$this->git} commit -q --allow-empty -m eigenes", $this->app_dir);
    ($this->due)('1.2.0');
    ($this->update)();
    expect(($this->calls)())->toContain('finish 1.2.0 --result=diverged')
        ->and(substr_count(($this->calls)(), 'backup:run'))->toBe(1)
        ->and(($this->installed)())->toBe('1.1.0');
});

test('without a backup there is no update', function () {
    ($this->release)('1.1.0');
    ($this->due)('1.1.0');
    File::put($this->root.'/fail-backup:run', '');
    ($this->update)();

    expect(($this->calls)())->toContain('finish 1.1.0 --result=backup')->not->toContain('composer')
        ->and(($this->installed)())->toBe('1.0.0');
});

test('a failed build brings the previous version back', function () {
    ($this->release)('1.1.0');
    ($this->due)('1.1.0');
    File::put($this->root.'/fail-npm run build', 'once');
    ($this->update)();

    expect(($this->calls)())->toContain('finish 1.1.0 --result=build')
        ->and(($this->installed)())->toBe('1.0.0');
});

test('after a failed migration nothing is put back, but the page comes up again', function () {
    ($this->release)('1.1.0');
    ($this->due)('1.1.0');
    File::put($this->root.'/fail-migrate', '');
    ($this->update)();

    expect(($this->calls)())->toContain('finish 1.1.0 --result=broken')->toContain("artisan up\n")
        ->and(($this->installed)())->toBe('1.1.0');
});

test('neither script runs Laravel as root', function () {
    foreach (['update.sh', 'deploy.sh'] as $script) {
        $bare = collect(explode("\n", File::get(base_path($script))))
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => preg_match('/(^|\s)php artisan/', $line) && ! str_starts_with($line, '#'))
            ->reject(fn ($line) => preg_match('/^(runuser |as_web |php artisan "\$@"$)/', $line));

        expect($bare->all())->toBe([], $script);
    }
});
