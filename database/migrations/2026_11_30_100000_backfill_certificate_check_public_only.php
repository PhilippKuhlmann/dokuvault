<?php

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * check_public_only came with a default of false: certificates a customer
 * account had set up before were still checked at night like staff ones -
 * internal addresses included. Every certificate a customer account ever
 * created or changed now checks public addresses only. Too strict for one
 * staff later corrected costs nothing: saving it again sets the flag anew.
 */
return new class extends Migration
{
    public function up(): void
    {
        $byCustomerAccount = DB::table('activity_log')
            ->join('users', 'users.id', '=', 'activity_log.causer_id')
            ->where('activity_log.causer_type', User::class)
            ->where('activity_log.subject_type', Certificate::class)
            ->whereNotNull('users.customer_id')
            ->select('activity_log.subject_id');

        DB::table('certificates')
            ->whereIn('id', $byCustomerAccount)
            ->update(['check_public_only' => true]);
    }

    public function down(): void
    {
        // Was too lax before - nothing to restore.
    }
};
