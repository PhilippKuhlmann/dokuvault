<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The catalog of services the company offers, and which customer has booked
 * which of them (ADR-0019).
 *
 * Who sees the software licences of a customer sees its services as well.
 * Ticking them is for technicians (see_hidden): a customer login must not
 * book for itself.
 */
return new class extends Migration
{
    /** right => [description, right it is copied from] */
    private const RIGHTS = [
        'bookedservice_view' => ['Gebuchte Leistungen sehen', 'licensesoftware_viewAny'],
        'bookedservice_manage' => ['Gebuchte Leistungen ändern', 'see_hidden'],
    ];

    public function up(): void
    {
        Schema::create('managed_services', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('booked_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            // A service somebody has booked cannot be removed from the
            // catalog: the tick would disappear without a trace.
            $table->foreignId('managed_service_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->unique(['customer_id', 'managed_service_id']);
        });

        // A start for the catalog - to be renamed, extended or deleted.
        DB::table('managed_services')->insert(collect([
            'Patch-Management' => 'Updates für Betriebssysteme und Programme',
            'Monitoring' => 'Überwachung von Servern, Netzwerk und Diensten',
            'Backup-Prüfung' => 'Regelmäßige Kontrolle der Datensicherung',
        ])->map(fn ($description, $name) => [
            'name' => $name, 'description' => $description, 'created_at' => now(), 'updated_at' => now(),
        ])->values()->all());

        foreach (self::RIGHTS as $name => [$description, $model]) {
            $this->addPermission($name, $description, $model);
        }
    }

    private function addPermission(string $name, string $description, string $model): void
    {
        $id = DB::table('permissions')->where('name', $name)->value('id')
            ?? DB::table('permissions')->insertGetId([
                'name' => $name,
                'description' => $description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $roles = DB::table('permission_role')
            ->whereIn('permission_id', DB::table('permissions')->where('name', $model)->select('id'))
            ->pluck('role_id');
        $present = DB::table('permission_role')->where('permission_id', $id)->pluck('role_id');

        DB::table('permission_role')->insert(
            $roles->diff($present)
                ->map(fn ($role) => ['permission_id' => $id, 'role_id' => $role])
                ->values()->all()
        );
    }

    public function down(): void
    {
        $ids = DB::table('permissions')->whereIn('name', array_keys(self::RIGHTS))->pluck('id');

        DB::table('permission_role')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();

        Schema::dropIfExists('booked_services');
        Schema::dropIfExists('managed_services');
    }
};
