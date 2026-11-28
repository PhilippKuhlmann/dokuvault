<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Role;
use App\Support\Admin\RoleAdministration;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Admin -> Rollen: create one or change its name and rights.
 * The rules live in RoleAdministration.
 */
class RoleForm extends Component
{
    use AdminArea;

    #[Locked]
    public ?int $roleId = null;

    public string $name = '';

    public string $description = '';

    /** @var list<string> ticked permission ids */
    public array $permissions = [];

    protected function adminPermission(): string
    {
        return 'admin_role';
    }

    public function mount(?Role $role = null): void
    {
        if (! $role?->exists) {
            return;
        }

        $this->admin()->authorizeEdit($role);

        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->description = (string) $role->description;
        $this->permissions = $role->permissions->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function save()
    {
        $data = $this->validate(RoleAdministration::rules(), [], ['name' => __('Name'), 'description' => __('Beschreibung')]);
        $ids = array_values(array_unique(array_map('intval', $data['permissions'] ?? [])));
        $description = ($data['description'] ?? '') ?: null;

        if ($this->roleId) {
            $this->admin()->update(Role::findOrFail($this->roleId), $data['name'], $description, $ids);
            session()->flash('success', __('Rolle gespeichert.'));
        } else {
            $this->admin()->create($data['name'], $description, $ids);
            session()->flash('success', __('Rolle angelegt.'));
        }

        return $this->redirectRoute('admin.role.index');
    }

    private function admin(): RoleAdministration
    {
        return new RoleAdministration(auth()->user());
    }

    public function render()
    {
        [$matrix, $others, $actions, $adminRights] = RoleAdministration::matrix();

        return view('livewire.admin.role-form', compact('matrix', 'others', 'actions', 'adminRights'))
            ->layout('layouts.admin.app');
    }
}
