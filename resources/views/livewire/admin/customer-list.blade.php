<div>
    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Kunden Gesamt')">{{ $total }}</x-adminkachel>
    </div>

    <x-sitetopmenu :neu="false" :titel="__('Kunden')">
        <label class="relative">
            <span class="sr-only">{{ __('Kunden durchsuchen') }}</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <x-input.field wire:model.live.debounce.300ms="search" type="search" :placeholder="__('Name oder Kundennummer')" class="w-64 py-2 pl-9 pr-3 text-sm" />
        </label>

        <a href="{{ route('admin.customer.create') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-cerulean-600 px-4 py-2 text-sm font-DINPro-bold text-white shadow-xs transition-colors hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('Neu') }}
        </a>
    </x-sitetopmenu>

    <div class="m-3">
        @if ($customers->isEmpty())
            <x-emptystate :message="$search !== '' ? __('Kein Kunde passt dazu.') : null" />
        @else
            <x-table.main>
                <x-table.head :labels="['Name', 'Kundennummer', 'Adresse', 'Zugriff', '']" />
                <x-table.body>
                    @foreach ($customers as $customer)
                        {{-- No pencil where the user's team only reads (CustomerAccess). --}}
                        <x-table.datarow
                            :values="[
                                $customer->name,
                                $customer->customer_number,
                                'pfad' => '/'.$customer->slug,
                                $customer->teams->isEmpty() ? __('alle Benutzer') : __('nur :teams', ['teams' => $customer->teams->pluck('name')->join(', ')]),
                            ]"
                            :editUrl="\App\Support\CustomerAccess::canWrite(auth()->user(), $customer->id) ? route('admin.customer.edit', $customer->id) : null"
                            can="admin_customer"
                        />
                    @endforeach
                </x-table.body>
            </x-table.main>

            <div class="mb-10 mt-5">{{ $customers->links() }}</div>
        @endif
    </div>
</div>
