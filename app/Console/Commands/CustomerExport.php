<?php

namespace App\Console\Commands;

use App\Http\Controllers\CustomerTransferController;
use App\Models\Customer;
use App\Support\CustomerTransfer\CustomerExport as Export;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * The export from the console - for a customer too large for a download in
 * the browser, or for a script. Same archive as Admin -> Kunden (ADR-0012).
 */
class CustomerExport extends Command
{
    protected $signature = 'customer:export {customer : Slug, name or id} {file? : Target file (default: <slug>-<date>.dokuvault.zip)}';

    protected $description = 'Exports one customer into an encrypted ZIP';

    public function handle(): int
    {
        $search = $this->argument('customer');
        $customer = Customer::withoutGlobalScopes()
            ->where(fn ($q) => $q->where('slug', $search)->orWhere('name', $search)->orWhere('id', is_numeric($search) ? (int) $search : 0))
            ->first();

        if (! $customer) {
            $this->error('Customer not found.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password for the archive');
        if (mb_strlen($password) < CustomerTransferController::MIN_PASSWORD) {
            $this->error('At least '.CustomerTransferController::MIN_PASSWORD.' characters.');

            return self::FAILURE;
        }
        if ($this->secret('Repeat the password') !== $password) {
            $this->error('The passwords differ.');

            return self::FAILURE;
        }

        $file = $this->argument('file') ?: Str::slug($customer->name).'-'.now()->format('Y-m-d').'.dokuvault.zip';
        $counts = (new Export)->run($customer, $password, $file);

        activity()
            ->event('kunde_exportiert')
            ->performedOn($customer)
            ->withProperties(['objekt' => $customer->name, 'attributes' => ['Weg' => 'Konsole']])
            ->log('Kunde exportiert');

        $this->info(sprintf('%s: %d rows in %d tables -> %s', $customer->name, array_sum($counts), count(array_filter($counts)), $file));

        return self::SUCCESS;
    }
}
