<?php

namespace App\Console\Commands;

use App\Http\Controllers\CustomerTransferController;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use App\Support\CustomerPdf;
use App\Support\CustomerTransfer\CustomerExport as Export;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * The export from the console - for a customer too large for a download in
 * the browser, or for a script. Same archive as Admin -> Kunden (ADR-0012).
 */
class CustomerExport extends Command
{
    protected $signature = 'customer:export {customer : Slug, name or id} {file? : Target file (default: <slug>-<date>.dokuvault.zip)}
        {--without-pdf : Leave the PDF documentation out}
        {--user= : Whose rights decide what the PDF shows (default: the first admin)}';

    protected $description = 'Exports one customer into an encrypted ZIP';

    public function handle(): int
    {
        $search = $this->argument('customer');
        $customer = Customer::withoutGlobalScopes()->withTrashed()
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

        $pdf = null;
        if (! $this->option('without-pdf')) {
            // The PDF shows what its owner may see - on the console there is
            // nobody signed in, so somebody has to be named.
            $owner = $this->option('user')
                ? User::where('username', $this->option('user'))->first()
                : User::where('role_id', Role::IS_ADMIN)->whereNull('customer_id')->orderBy('id')->first();
            if (! $owner) {
                $this->error('No user for the PDF - name one with --user, or use --without-pdf.');

                return self::FAILURE;
            }

            ini_set('memory_limit', '1G');
            $this->line('Rendering the PDF as '.$owner->username.' ...');
            $pdf = (new CustomerPdf)->render($customer, $owner);
        }

        $file = $this->argument('file') ?: Str::slug($customer->name).'-'.now()->format('Y-m-d').'.dokuvault.zip';
        $counts = (new Export)->run($customer, $password, $file, $pdf);

        activity()
            ->event('kunde_exportiert')
            ->performedOn($customer)
            ->withProperties(['objekt' => $customer->name, 'attributes' => ['Weg' => 'Konsole']])
            ->log('Kunde exportiert');

        $this->info(sprintf('%s: %d rows in %d tables -> %s', $customer->name, array_sum($counts), count(array_filter($counts)), $file));

        return self::SUCCESS;
    }
}
