<?php

namespace App\Console\Commands;

use App\Support\CustomerTransfer\CustomerImport as Import;
use App\Support\CustomerTransfer\TransferFailed;
use Illuminate\Console\Command;

/**
 * The import from the console - for an archive larger than the upload limit
 * of the web server. Same as Admin -> Kunden -> Importieren (ADR-0012).
 */
class CustomerImport extends Command
{
    protected $signature = 'customer:import {file : The exported ZIP} {--name= : Name of the new customer (default: as exported)}';

    protected $description = 'Imports an exported customer as a new customer';

    public function handle(): int
    {
        if (! is_file($this->argument('file'))) {
            $this->error('File not found.');

            return self::FAILURE;
        }

        $import = new Import;

        try {
            $customer = $import->run($this->argument('file'), (string) $this->secret('Password of the archive'), $this->option('name'));
        } catch (TransferFailed $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        foreach ($import->notes() as $note) {
            $this->warn($note);
        }
        $this->info("Imported as \"{$customer->name}\" (/{$customer->slug}).");

        return self::SUCCESS;
    }
}
