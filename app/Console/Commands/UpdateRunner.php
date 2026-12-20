<?php

namespace App\Console\Commands;

use App\Support\Updates;
use Illuminate\Console\Command;

/**
 * The side of update.sh inside the application: what is due, and how it went.
 *
 *   update:runner due                                   prints the version, or nothing
 *   update:runner start 1.2.0
 *   update:runner finish 1.2.0 --result=ok --log=FILE
 */
class UpdateRunner extends Command
{
    protected $signature = 'update:runner {step : due, start or finish} {version?} {--result=} {--log=}';

    protected $description = 'Used by update.sh: what to install, and how it went';

    public function handle(): int
    {
        $version = (string) $this->argument('version');

        if ($this->argument('step') === 'due') {
            Updates::markRunner();

            if ($due = Updates::due()) {
                $this->line($due);
            }

            return self::SUCCESS;
        }

        if (! Updates::isRelease($version)) {
            $this->error('Not a version: '.$version);

            return self::FAILURE;
        }

        if ($this->argument('step') === 'start') {
            Updates::started($version);

            return self::SUCCESS;
        }

        $result = (string) $this->option('result');

        if ($this->argument('step') !== 'finish' || ! isset(Updates::RESULTS[$result])) {
            $this->error('Unknown step or result.');

            return self::FAILURE;
        }

        $log = (string) $this->option('log');
        Updates::finished($version, $result, is_readable($log) ? (string) file_get_contents($log) : '');

        return self::SUCCESS;
    }
}
