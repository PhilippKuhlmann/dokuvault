<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Setting;
use App\Models\User;
use App\Support\Admin\UserAdministration;
use App\Support\CustomerAccess;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin -> Benutzer: the list, searchable and filtered while typing.
 * Creating and editing: UserForm. The rules: UserAdministration.
 */
class UserList extends Component
{
    use AdminArea;
    use WithPagination;

    /** The filters the list knows; their labels stand in the view. */
    public const FILTERS = ['', 'staff', 'customer', 'directory', 'locked'];

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $filter = '';

    protected function adminPermission(): string
    {
        return 'admin_user';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->filter = in_array($this->filter, self::FILTERS, true) ? $this->filter : '';
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        // Through the same query as the list: a login of a hidden customer is not there.
        $user = $this->users()->findOrFail($id);

        try {
            (new UserAdministration(auth()->user()))->delete($user);
        } catch (ValidationException $error) {
            $this->addError('delete', collect($error->errors())->flatten()->first());

            return;
        }

        $this->dispatch('notice', text: __('Benutzer gelöscht.'));
    }

    /** Logins of customers hidden by teams are not listed (CustomerAccess). */
    private function users()
    {
        return CustomerAccess::exceptHidden(User::query());
    }

    public function render()
    {
        // role.permissions: the ceiling of a delegate compares the rights of
        // every row's role (User::mayAssign).
        $query = $this->users()->with(['role.permissions', 'customer'])->withCount('passkeys')->orderBy('name');

        if ($this->search !== '') {
            $query->whereContains(['name', 'username', 'email'], $this->search);
        }

        match ($this->filter) {
            'staff' => $query->whereNull('customer_id'),
            'customer' => $query->whereNotNull('customer_id'),
            'directory' => $query->where('auth_source', '!=', 'local'),
            'locked' => $query->whereNotNull('deactivated_at'),
            default => null,
        };

        $users = $query->paginate(Setting::adminPageSize());
        $admin = new UserAdministration(auth()->user());
        $admin->prime($users->getCollection());

        return view('livewire.admin.user-list', [
            'users' => $users,
            'total' => $this->users()->count(),
            'lastAdded' => $this->users()->latest('created_at')->latest('id')->first(),
            'admin' => $admin,
        ])->layout('layouts.admin.app');
    }
}
