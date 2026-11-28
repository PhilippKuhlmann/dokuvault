{{-- Admin -> Kunden: create or edit one (App\Livewire\Admin\CustomerForm). --}}
<div class="mx-auto max-w-3xl px-3 py-3">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-CoconPro text-gray-900 dark:text-gray-100">{{ $customerId ? __('Kunde bearbeiten') : __('Neuer Kunde') }}</h1>
        <a href="{{ route('admin.customer.index') }}" class="text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Zurück zur Liste') }}</a>
    </div>

    <x-panel>
        <form wire:submit="save" class="space-y-4">
            <div>
                <x-input.label for="name" :value="__('Name')" />
                <x-input.field id="name" wire:model="name" class="mt-1 w-full" />
                <x-input.fehler feld="name" />
            </div>
            <div>
                <x-input.label for="customer_number" :value="__('Kundennummer')" />
                <x-input.field id="customer_number" wire:model="customer_number" class="mt-1 w-full" />
                <x-input.fehler feld="customer_number" />
            </div>

            @include('livewire.admin._customer-access')
            <x-input.fehler feld="teams" />

            <div class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                <a href="{{ route('admin.customer.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-DINPro-bold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">{{ __('Abbrechen') }}</a>
                <x-input.button :label="$customerId ? __('Speichern') : __('Hinzufügen')" wire:loading.attr="disabled" />
            </div>
        </form>
    </x-panel>
</div>
