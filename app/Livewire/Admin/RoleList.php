<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Role;
use App\Models\Setting;
use App\Support\Admin\RoleAdministration;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Admin -> Rollen: the list, searchable while typing. Editing: RoleForm. */
class RoleList extends Component
{
    use AdminArea;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    protected function adminPermission(): string
    {
        return 'admin_role';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Role::with('permissions')->withCount('permissions')->orderBy('name');

        if ($this->search !== '') {
            $query->whereContains(['name', 'description'], $this->search);
        }

        return view('livewire.admin.role-list', [
            'roles' => $query->paginate(Setting::adminPageSize()),
            'total' => Role::count(),
            'lastAdded' => Role::latest('created_at')->latest('id')->first(),
            'admin' => new RoleAdministration(auth()->user()),
        ])->layout('layouts.admin.app');
    }
}
