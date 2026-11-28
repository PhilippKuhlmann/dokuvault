<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Customer;
use App\Models\Team;
use App\Support\CustomerAccess;
use App\Support\CustomerTeams;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Admin -> Kunden: create one or change its name, number and who may see
 * it (teams with their level). Changing the access takes "Teams verwalten";
 * CustomerTeams refuses a choice that would lock the editor out.
 *
 * The id comes in plain, not bound: a customer's route key is its slug.
 */
class CustomerForm extends Component
{
    use AdminArea;

    #[Locked]
    public ?int $customerId = null;

    public string $name = '';

    public string $customer_number = '';

    /** @var array<int|string, string> team id => none | full | read | read_no_secrets */
    public array $access = [];

    protected function adminPermission(): string
    {
        return 'admin_customer';
    }

    public function mount(?int $customer = null): void
    {
        if ($customer === null) {
            // Preset: the creator's own teams - a technician of team North
            // creates customers for team North, not by accident for everyone.
            // Only where it will be saved ("Teams verwalten").
            $this->access = auth()->user()->can('admin_team')
                ? auth()->user()->teams()->pluck('teams.id')->mapWithKeys(fn ($id) => [$id => CustomerAccess::FULL])->all()
                : [];

            return;
        }

        $model = $this->customer($customer);
        $this->customerId = $model->id;
        $this->name = $model->name;
        $this->customer_number = (string) $model->customer_number;
        $this->access = $this->storedAccess($model);
    }

    public function save()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'customer_number' => ['nullable', 'string', 'max:255'],
            'access' => ['array'],
            'access.*' => [Rule::in(['none', ...CustomerAccess::LEVELS])],
        ], [], ['name' => __('Name'), 'customer_number' => __('Kundennummer')]);

        $model = $this->customerId ? $this->customer($this->customerId) : null;
        $assigned = array_filter($data['access'] ?? [], fn ($level) => $level !== 'none');

        // The access is changed only with "Teams verwalten" - without it the
        // section is shown, not offered, and a changed one is refused.
        $mayChangeAccess = auth()->user()->can('admin_team');
        abort_if(! $mayChangeAccess && $assigned != ($model ? $this->storedAccess($model) : []), 403, __('Den Zugriff ändern darf nur, wer Teams verwalten darf.'));

        DB::transaction(function () use ($model, $data, $assigned, $mayChangeAccess) {
            $fields = ['name' => $data['name'], 'customer_number' => ($data['customer_number'] ?? '') ?: null];
            $customer = $model ? tap($model)->update($fields) : Customer::create($fields);

            if ($mayChangeAccess) {
                CustomerTeams::sync($customer, array_map('intval', array_keys($assigned)), auth()->user(), $assigned);
            }
        });

        session()->flash('success', $model ? __('Kunde gespeichert.') : __('Kunde angelegt.'));

        return $this->redirectRoute('admin.customer.index');
    }

    /**
     * Fetched anew on every request. Hidden by teams: not found. Only read:
     * no form that cannot be saved (Customer::updating refuses it anyway).
     */
    private function customer(int $id): Customer
    {
        $customer = Customer::findOrFail($id);
        abort_unless(CustomerAccess::canWrite(auth()->user(), $customer->id), 403, __('Bei diesem Kunden hast du nur Lesezugriff.'));

        return $customer;
    }

    /** @return array<int, string> */
    private function storedAccess(Customer $customer): array
    {
        return $customer->teams()->get()->mapWithKeys(fn ($team) => [$team->id => $team->pivot->level])->all();
    }

    public function render()
    {
        return view('livewire.admin.customer-form', [
            'teams' => Team::orderBy('name')->with('members:id,name')->get(['id', 'name']),
        ])->layout('layouts.admin.app');
    }
}
