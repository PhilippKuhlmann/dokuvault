<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Customer;
use App\Models\PdfExport;
use App\Models\Setting;
use App\Support\CustomerAccess;
use App\Support\CustomerPurge;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin -> Kunden: the list, searchable while typing, in three tabs -
 * active, archived, deleted. Customers hidden by teams are not there
 * (VisibleCustomerScope); no pencil where the user's team only reads.
 *
 * Archive: hidden from every list, read only, restorable. Delete: into the
 * deleted tab, restorable. Delete for good: only there, only admins, and
 * only after typing the name - docs/adr/0011.
 */
class CustomerList extends Component
{
    use AdminArea;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    /** aktiv, archiv, geloescht */
    #[Url(except: 'aktiv')]
    public string $status = 'aktiv';

    /** The customer about to be deleted for good, and the name typed to confirm. */
    public ?int $endgueltigId = null;

    public string $bestaetigung = '';

    protected function adminPermission(): string
    {
        return 'admin_customer';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        if (! in_array($this->status, ['aktiv', 'archiv', 'geloescht'], true)) {
            $this->status = 'aktiv';
        }
        $this->resetPage();
        $this->cancelPurge();
    }

    public function archive(int $id): void
    {
        $customer = $this->managed($id);
        $customer->update(['archived_at' => now()]);

        $this->dispatch('notice', text: __(':name archiviert.', ['name' => $customer->name]));
    }

    public function unarchive(int $id): void
    {
        $customer = $this->managed($id);
        $customer->update(['archived_at' => null]);

        $this->dispatch('notice', text: __(':name ist wieder aktiv.', ['name' => $customer->name]));
    }

    /** Into the deleted tab - everything stays until it is deleted for good. */
    public function delete(int $id): void
    {
        $customer = $this->managed($id);
        $customer->delete();

        $this->dispatch('notice', text: __(':name gelöscht. Unter „Gelöscht“ lässt er sich wiederherstellen.', ['name' => $customer->name]));
    }

    public function restore(int $id): void
    {
        $customer = $this->managed($id, trashed: true);
        $customer->restore();

        $this->dispatch('notice', text: __(':name wiederhergestellt.', ['name' => $customer->name]));
    }

    public function askPurge(int $id): void
    {
        Gate::authorize('isAdmin');
        $this->endgueltigId = $this->managed($id, trashed: true)->id;
        $this->bestaetigung = '';
        $this->resetValidation();
    }

    public function cancelPurge(): void
    {
        $this->reset(['endgueltigId', 'bestaetigung']);
        $this->resetValidation();
    }

    /**
     * Gone for good: every row of the customer, its files on disk, its
     * activity log. Only from the deleted tab, only for admins, only with the
     * name typed - this cannot be undone.
     */
    public function purge(CustomerPurge $purge): void
    {
        Gate::authorize('isAdmin');
        abort_unless($this->endgueltigId !== null, 404);

        $customer = $this->managed($this->endgueltigId, trashed: true);

        if (trim($this->bestaetigung) !== $customer->name) {
            $this->addError('bestaetigung', __('Der Name stimmt nicht.'));

            return;
        }

        $name = $customer->name;
        $purge->run($customer);
        $this->cancelPurge();

        $this->dispatch('notice', text: __(':name endgültig gelöscht.', ['name' => $name]));
    }

    public function render()
    {
        $basis = fn () => match ($this->status) {
            'geloescht' => Customer::includingArchived()->onlyTrashed(),
            'archiv' => Customer::includingArchived()->whereNotNull('archived_at'),
            default => Customer::query(),
        };

        $query = $basis()->with('teams:id,name')->orderBy('name');

        if ($this->search !== '') {
            $query->whereContains(['name', 'customer_number', 'slug'], $this->search);
        }

        return view('livewire.admin.customer-list', [
            'customers' => $query->paginate(Setting::adminPageSize()),
            'total' => Customer::count(),
            'anzahl' => [
                'aktiv' => Customer::count(),
                'archiv' => Customer::includingArchived()->whereNotNull('archived_at')->count(),
                'geloescht' => Customer::includingArchived()->onlyTrashed()->count(),
            ],
            'endgueltig' => $this->endgueltigId ? Customer::includingArchived()->onlyTrashed()->find($this->endgueltigId) : null,
            'exporte' => $exporte = $this->exports(),
            // Ask again only while one is made - and not forever when no
            // worker runs (PdfExport::haengt).
            'nachfragen' => $exporte->contains(fn (PdfExport $e) => $e->laeuftNoch() && ! $e->haengt()),
        ])->layout('layouts.admin.app');
    }

    /**
     * The user's own customer exports still on the server (ADR-0013) - for
     * the archived and deleted customers too, hence past the scopes.
     *
     * @return Collection<int, PdfExport>
     */
    private function exports(): Collection
    {
        if (! Gate::allows('isAdmin')) {
            return collect();
        }

        $exporte = PdfExport::withoutGlobalScopes()->archives()->current()
            ->where('user_id', auth()->id())
            ->latest('id')->limit(5)->get();

        $namen = Customer::withoutGlobalScopes()->withTrashed()
            ->whereIn('id', $exporte->pluck('customer_id'))->pluck('name', 'id');

        return $exporte->each(fn (PdfExport $e) => $e->setAttribute('kundenname', $namen[$e->customer_id] ?? '—'));
    }

    /**
     * A customer the user may manage: visible to them and with full access
     * through their teams - archived or not (CustomerAccess::teamLevelFor).
     */
    private function managed(int $id, bool $trashed = false): Customer
    {
        $query = Customer::includingArchived();
        $customer = ($trashed ? $query->onlyTrashed() : $query)->find($id);

        abort_unless($customer !== null, 404);
        abort_unless(CustomerAccess::canManageCustomer(auth()->user(), $customer->id), 403);

        return $customer;
    }
}
