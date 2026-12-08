<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Passkeys of a user (spatie/laravel-passkeys, see docs/adr/0016).
 *
 * Like the package's own migration, with the user table spelled out: the
 * package derives it from a config value at migration time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passkeys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('authenticatable_id')
                ->constrained('users', indexName: 'passkeys_authenticatable_fk')
                ->cascadeOnDelete();
            // What the user calls it - "MacBook", "iPhone" - to tell them apart.
            $table->text('name');
            // Hex of the raw credential id (App\Models\Passkey).
            $table->text('credential_id');
            $table->json('data');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passkeys');
    }
};
