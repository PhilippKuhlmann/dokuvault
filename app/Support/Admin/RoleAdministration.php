<?php

namespace App\Support\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Admin -> Rollen: who may create or change which role, and the rights
 * matrix of the form.
 *
 * The ceiling: a delegate with admin_role edits no role above their own
 * (User::mayAssign - role 1 included) and ticks no right they do not hold
 * themselves (User::mayGrant). Otherwise they could tick everything on their
 * own role.
 */
class RoleAdministration
{
    public function __construct(private readonly User $actor) {}

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['integer'],
        ];
    }

    public function authorizeEdit(Role $role): void
    {
        abort_unless($this->actor->mayAssign($role), 403);
    }

    public function mayEdit(Role $role): bool
    {
        return $this->actor->mayAssign($role);
    }

    /** @param  list<int>  $permissionIds */
    public function create(string $name, ?string $description, array $permissionIds): Role
    {
        $this->authorizePermissions($permissionIds);

        $role = Role::create(['name' => $name, 'description' => $description]);
        $role->permissions()->attach($permissionIds);

        return $role;
    }

    /** @param  list<int>  $permissionIds */
    public function update(Role $role, string $name, ?string $description, array $permissionIds): void
    {
        $this->authorizeEdit($role);
        $this->notDemo($role);
        $this->authorizePermissions($permissionIds);

        $role->update(['name' => $name, 'description' => $description]);
        $role->permissions()->sync($permissionIds);
    }

    /**
     * The demo: a role one of the documented accounts carries stays as it is.
     * Emptied by one visitor, techniker or kunde-rw would see nothing for
     * every other visitor until the hourly reset. Roles a visitor creates
     * are theirs to change.
     */
    private function notDemo(Role $role): void
    {
        $carriesDemoAccount = config('app.demo') && User::where('role_id', $role->id)
            ->whereIn('username', config('custom.demo_protected_users', []))
            ->exists();

        if ($carriesDemoAccount) {
            throw ValidationException::withMessages(['demo' => __('Diese Rolle gehört zu einem Demo-Zugang und lässt sich nicht ändern. Selbst angelegte Rollen schon.')]);
        }
    }

    /** @param  list<int>  $permissionIds */
    private function authorizePermissions(array $permissionIds): void
    {
        abort_unless($this->actor->mayGrant(Permission::whereIn('id', $permissionIds)->pluck('name')), 403);
    }

    /**
     * The permissions grouped for the form: a matrix (row = area, columns =
     * see/create/edit/delete), the admin rights as a block of their own - they
     * reach into the installation, not into a customer's data - and the rest.
     *
     * @return array{0: array, 1: list<Permission>, 2: array<string, string>, 3: list<Permission>}
     */
    public static function matrix(): array
    {
        $actions = ['viewAny' => 'Sehen', 'create' => 'Erstellen', 'update' => 'Bearbeiten', 'delete' => 'Löschen'];
        $matrix = [];
        $others = [];
        $adminRights = [];
        $adminNames = array_keys(config('custom.admin_permissions'));

        // The name the user knows from the menu and the trash ("Windows-Lizenz"),
        // not the class name stored in the description ("LicenseWindows sehen").
        $displayNames = collect(config('custom.trashables'))
            ->mapWithKeys(fn ($entry, $slug) => [$slug => $entry[1]])
            ->put('file', 'Datei')
            ->put('bookedservice', __('Gebuchte Leistungen'))
            ->all();

        foreach (Permission::orderBy('description')->get() as $p) {
            $pos = strrpos($p->name, '_');
            $resource = $pos !== false ? substr($p->name, 0, $pos) : $p->name;
            $action = $pos !== false ? substr($p->name, $pos + 1) : '';
            // Ticks only: seen or changed, there is nothing to create or delete.
            if ($resource === 'bookedservice') {
                $action = ['view' => 'viewAny', 'manage' => 'update'][$action] ?? $action;
            }

            if (in_array($p->name, $adminNames, true)) {
                $adminRights[] = $p;
            } elseif (array_key_exists($action, $actions)) {
                if (! isset($matrix[$resource])) {
                    $label = $displayNames[$resource]
                        ?? trim(preg_replace('/\s+(sehen|erstellen|bearbeiten|löschen)$/ui', '', $p->description));
                    $matrix[$resource] = ['label' => $label !== '' ? $label : ucfirst($resource), 'perms' => []];
                }
                $matrix[$resource]['perms'][$action] = $p;
            } else {
                $others[] = $p;
            }
        }

        // As in the customer sidebar: section by section, in menu order.
        $position = [];
        foreach (config('custom.rechte_menue') as $group => $areas) {
            foreach ($areas as $area) {
                $position[$area] = [count($position), $group];
            }
        }
        foreach ($matrix as $resource => &$row) {
            [$row['position'], $row['gruppe']] = $position[$resource] ?? [PHP_INT_MAX, __('Weitere')];
        }
        unset($row);
        uasort($matrix, fn ($a, $b) => [$a['position'], $a['label']] <=> [$b['position'], $b['label']]);

        return [$matrix, $others, $actions, $adminRights];
    }
}
