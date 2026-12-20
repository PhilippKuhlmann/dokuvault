<?php

namespace App\Livewire;

use App\Livewire\Concerns\ScopedToCustomer;
use App\Models\BookedService;
use App\Models\Customer;
use App\Models\ManagedService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Which services of the catalog the customer has booked: one tick each. */
class CustomerServices extends Component
{
    use ScopedToCustomer;

    #[Locked]
    public int $customerId;

    /** @var array<int, bool> service id => booked */
    public array $booked = [];

    public bool $saved = false;

    public function mount(Customer $customer): void
    {
        $this->onlyOwnCustomer($customer->id);
        Gate::authorize('bookedservice_view');

        $this->customerId = $customer->id;
        $this->load();
    }

    /** The confirmation goes as soon as something is changed again. */
    public function updated(): void
    {
        $this->saved = false;
    }

    public function save(): void
    {
        $this->onlyOwnCustomer($this->customerId);
        Gate::authorize('bookedservice_manage');

        $this->validate(['booked.*' => 'boolean']);

        DB::transaction(function () {
            $present = $this->bookings();

            foreach ($this->catalog() as $service) {
                $ticked = (bool) ($this->booked[$service->id] ?? false);

                if ($ticked && ! $present->has($service->id)) {
                    BookedService::create(['customer_id' => $this->customerId, 'managed_service_id' => $service->id]);
                } elseif (! $ticked) {
                    $present->get($service->id)?->delete();
                }
            }
        });

        $this->load();
        $this->saved = true;
    }

    private function load(): void
    {
        $present = $this->bookings();

        $this->booked = $this->catalog()
            ->mapWithKeys(fn (ManagedService $service) => [$service->id => $present->has($service->id)])
            ->all();
    }

    /** @return Collection<int, ManagedService> */
    private function catalog(): Collection
    {
        return ManagedService::orderBy('name')->get();
    }

    /** @return Collection<int, BookedService> by service id */
    private function bookings(): Collection
    {
        return BookedService::where('customer_id', $this->customerId)->get()->keyBy('managed_service_id');
    }

    public function render(): View
    {
        return view('livewire.customer-services', [
            'services' => $this->catalog(),
            'editable' => Gate::allows('bookedservice_manage'),
        ]);
    }
}
