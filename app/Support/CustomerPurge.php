<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Delete a customer for good: every row, its files on disk, its log.
 *
 * The database does most of it: every table with a customer_id points at
 * customers with ON DELETE CASCADE, and the child tables without one
 * (rack items, AD domain hosts, backup runs, checklist items, pivots) hang
 * on such a table the same way. What no foreign key reaches is removed here
 * by hand:
 *
 * - activity_log and users carry a customer_id without a constraint - the
 *   log of the customer and its customer logins;
 * - expiry_notices point at their object polymorphically;
 * - the files lie outside the database: {slug}/files, licence files.
 *
 * Only the customer's own folders are removed, never {slug}/ as a whole - a
 * customer named "Branding" has the slug "branding", and that folder also
 * holds the logos of the installation.
 */
class CustomerPurge
{
    /** Folders under {slug}/ that hold nothing but this customer's files. */
    public const FOLDERS = ['files', 'licenseaccess', 'licensesoftware', 'licensewindows'];

    public function run(Customer $customer): void
    {
        $slug = $customer->slug;
        $id = $customer->id;

        DB::transaction(function () use ($customer, $id) {
            // Customer logins: an account for a customer that no longer
            // exists signs in to nothing.
            User::where('customer_id', $id)->get()->each->delete();

            $customer->forceDelete();

            // Last: deleting the logins and the customer writes entries of
            // its own, and those carry the customer too.
            DB::table('activity_log')->where('customer_id', $id)->delete();
            DB::table('activity_log')->where('subject_type', Customer::class)->where('subject_id', $id)->delete();

            $this->dropOrphanedNotices();
        });

        // After the commit: a rolled-back delete must not have taken the
        // files with it.
        foreach (self::FOLDERS as $ordner) {
            Storage::disk('local')->deleteDirectory($slug.'/'.$ordner);
        }
        if (Storage::disk('local')->exists($slug)
            && Storage::disk('local')->allFiles($slug) === []
            && Storage::disk('local')->allDirectories($slug) === []) {
            Storage::disk('local')->deleteDirectory($slug);
        }
    }

    /** Expiry mails remembered for objects that are gone now. */
    private function dropOrphanedNotices(): void
    {
        if (! Schema::hasTable('expiry_notices')) {
            return;
        }

        foreach (DB::table('expiry_notices')->distinct()->pluck('subject_type') as $klasse) {
            if (! class_exists($klasse)) {
                continue;
            }
            $tabelle = (new $klasse)->getTable();
            DB::table('expiry_notices')->where('subject_type', $klasse)
                ->whereNotIn('subject_id', DB::table($tabelle)->select('id'))
                ->delete();
        }
    }
}
