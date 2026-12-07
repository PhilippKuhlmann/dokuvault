<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * What a PDF was ordered with: without passwords, which chapters (ADR-0014).
 * Empty means everything, as before - also for every job already there.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdf_exports', function (Blueprint $table) {
            $table->json('options')->nullable()->after('kind');
        });
    }

    public function down(): void
    {
        Schema::table('pdf_exports', function (Blueprint $table) {
            $table->dropColumn('options');
        });
    }
};
