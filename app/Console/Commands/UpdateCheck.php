<?php

namespace App\Console\Commands;

use App\Support\Changelog;
use App\Support\Updates;
use Illuminate\Console\Command;

class UpdateCheck extends Command
{
    protected $signature = 'update:check';

    protected $description = 'Looks for a newer release of DokuVault on GitHub';

    public function handle(): int
    {
        if (Updates::mode() === 'off' || config('app.demo')) {
            $this->info('Switched off.');

            return self::SUCCESS;
        }

        Updates::check();
        Updates::announce();

        $this->info('Installed: '.Changelog::version().', available: '.(Updates::available() ?? '-'));

        return self::SUCCESS;
    }
}
