<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Files and checklists go to the trash like every other object instead of
 * being gone at once - see docs/adr/0009-loeschen-heisst-papierkorb.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['files', 'checklists'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->softDeletes());
        }
    }

    public function down(): void
    {
        foreach (['files', 'checklists'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropSoftDeletes());
        }
    }
};
