{{-- Admin -> Rollen: create or edit one (App\Livewire\Admin\RoleForm). --}}
<div class="px-3 py-3">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-CoconPro text-gray-900 dark:text-gray-100">{{ $roleId ? __('Rolle bearbeiten') : __('Neue Rolle') }}</h1>
        <a href="{{ route('admin.role.index') }}" class="text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Zurück zur Liste') }}</a>
    </div>

    @error('demo')
        <p class="mb-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/25 dark:text-red-300" role="alert">{{ $message }}</p>
    @enderror

    <form wire:submit="save" class="grid gap-4 lg:grid-cols-3">
        <x-panel class="space-y-4 self-start">
            <div>
                <x-input.label for="name" :value="__('Name')" />
                <x-input.field id="name" wire:model="name" class="mt-1 w-full" />
                <x-input.fehler feld="name" />
            </div>
            <div>
                <x-input.label for="description" :value="__('Beschreibung')" />
                <x-input.field id="description" wire:model="description" class="mt-1 w-full" />
                <x-input.fehler feld="description" />
            </div>
            <div class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                <a href="{{ route('admin.role.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-DINPro-bold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">{{ __('Abbrechen') }}</a>
                <x-input.button :label="$roleId ? __('Speichern') : __('Hinzufügen')" wire:loading.attr="disabled" />
            </div>
        </x-panel>

        {{-- A delegate can save only rights they hold themselves (User::mayGrant). --}}
        <x-panel class="lg:col-span-2">
            <x-role.permissions :matrix="$matrix" :others="$others" :actions="$actions" :admin-rechte="$adminRights" />
        </x-panel>
    </form>
</div>
