<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Folders under Dateien - order in the database only, see
 * docs/adr/0010-dateiordner-nur-in-der-datenbank.md. The files on disk stay
 * where they are, in {customer}/files/.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('file_folders')->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();

            $table->index(['customer_id', 'parent_id']);
        });

        // A file whose folder is gone falls back to the top level instead of
        // pointing at nothing - a file in the trash keeps its folder only as
        // long as the folder exists.
        Schema::table('files', function (Blueprint $table) {
            $table->foreignId('file_folder_id')->nullable()->after('customer_id')
                ->constrained('file_folders')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropConstrainedForeignId('file_folder_id');
        });

        Schema::dropIfExists('file_folders');
    }
};
