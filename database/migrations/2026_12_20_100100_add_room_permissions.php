<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The four permissions for rooms, for existing installations. Fresh ones get
 * them from the PermissionRoleSeeder (config custom.permissions), which reuses
 * names that exist.
 *
 * Who may do something with sites may do the same with rooms: a room is a
 * part of the site, and no role should have to be edited first.
 */
return new class extends Migration
{
    private const ABILITIES = [
        'viewAny' => 'sehen',
        'create' => 'erstellen',
        'update' => 'bearbeiten',
        'delete' => 'löschen',
    ];

    public function up(): void
    {
        foreach (self::ABILITIES as $ability => $description) {
            $this->addPermission($ability, $description);
        }
    }

    private function addPermission(string $ability, string $description): void
    {
        $id = DB::table('permissions')->where('name', "room_{$ability}")->value('id')
            ?? DB::table('permissions')->insertGetId([
                'name' => "room_{$ability}",
                'description' => "Room {$description}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        $model = DB::table('permissions')->where('name', "site_{$ability}")->value('id');

        if (! $model) {
            return;
        }

        $roles = DB::table('permission_role')->where('permission_id', $model)->pluck('role_id');
        $present = DB::table('permission_role')->where('permission_id', $id)->pluck('role_id');

        DB::table('permission_role')->insert(
            $roles->diff($present)
                ->map(fn ($role) => ['permission_id' => $id, 'role_id' => $role])
                ->values()->all()
        );
    }

    public function down(): void
    {
        $ids = DB::table('permissions')->where('name', 'like', 'room\_%')->pluck('id');

        DB::table('permission_role')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }
};
