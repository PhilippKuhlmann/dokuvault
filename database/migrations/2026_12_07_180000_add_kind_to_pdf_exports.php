<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A job in pdf_exports is either the customer PDF or a customer export, the
 * encrypted ZIP with the PDF inside (ADR-0013). Same life: made in the
 * background, collected by whoever ordered it, gone after the retention time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdf_exports', function (Blueprint $table) {
            $table->string('kind', 20)->default('pdf')->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('pdf_exports', function (Blueprint $table) {
            $table->dropColumn('kind');
        });
    }
};
