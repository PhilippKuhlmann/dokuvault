<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Customer;
use App\Models\Setting;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin -> Kunden: the list, searchable while typing. Customers hidden by
 * teams are not there (VisibleCustomerScope); no pencil where the user's
 * team only reads.
 */
class CustomerList extends Component
{
    use AdminArea;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    protected function adminPermission(): string
    {
        return 'admin_customer';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Customer::with('teams:id,name')->orderBy('name');

        if ($this->search !== '') {
            $query->whereEnthaelt(['name', 'customer_number', 'slug'], $this->search);
        }

        return view('livewire.admin.customer-list', [
            'customers' => $query->paginate(Setting::seiteAdmin()),
            'total' => Customer::count(),
        ])->layout('layouts.admin.app');
    }
}
