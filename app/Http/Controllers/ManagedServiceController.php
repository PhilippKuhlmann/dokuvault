<?php

namespace App\Http\Controllers;

use App\Http\Requests\ManagedServiceRequest;
use App\Models\BookedService;
use App\Models\Customer;
use App\Models\ManagedService;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** The catalog of services the company offers its customers. */
class ManagedServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.managedservice.index', [
            // whereHas: only customers the user may see, none from the trash.
            'services' => ManagedService::withCount(['bookings' => fn ($query) => $query->whereHas('customer')])
                ->orderBy('name')->paginate(Setting::adminPageSize()),
            'total' => ManagedService::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.managedservice.create');
    }

    public function store(ManagedServiceRequest $request): RedirectResponse
    {
        ManagedService::create($request->validated());

        return redirect(route('admin.managedservice.index'));
    }

    public function edit(ManagedService $managedService): View
    {
        $booked = BookedService::where('managed_service_id', $managedService->id)->pluck('customer_id');
        [$with, $without] = Customer::orderBy('name')->get(['id', 'name', 'slug'])
            ->partition(fn (Customer $customer) => $booked->contains($customer->id));

        return view('admin.managedservice.edit', [
            'service' => $managedService,
            'with' => $with,
            'without' => $without,
            'deletable' => $booked->isEmpty(),
        ]);
    }

    public function update(ManagedService $managedService, ManagedServiceRequest $request): RedirectResponse
    {
        $managedService->update($request->validated());

        return redirect(route('admin.managedservice.index'));
    }

    /**
     * Only while nobody has booked it - that counts customers in the trash
     * and those hidden by teams as well.
     */
    public function destroy(ManagedService $managedService): RedirectResponse
    {
        abort_if($managedService->bookings()->exists(), 409, __('Diese Leistung ist noch bei Kunden angehakt.'));

        $managedService->delete();

        return redirect(route('admin.managedservice.index'));
    }
}
