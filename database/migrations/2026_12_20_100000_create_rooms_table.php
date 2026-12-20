<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rooms below a site, and an optional room on everything that stands
 * somewhere (ADR-0018). A VM, a Wi-Fi or a VLAN stands nowhere and gets none.
 */
return new class extends Migration
{
    private const TABLES = [
        'accesspoints', 'cameras', 'computers', 'dect', 'firewalls', 'iot_devices', 'machines', 'nas',
        'network_switches', 'other_clients', 'patch_panels', 'phone_systems', 'phones', 'printers',
        'racks', 'recorders', 'routers', 'scanners', 'servers', 'ups',
    ];

    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('site_id')->constrained('sites')->onDelete('cascade');
            $table->string('name');
            $table->string('floor')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('room_id');
            });
        }

        Schema::dropIfExists('rooms');
    }
};
