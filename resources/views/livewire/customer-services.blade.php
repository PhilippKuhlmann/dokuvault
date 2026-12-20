{{-- The services of the catalog, ticked where the customer has booked them.
     Whoever may not edit sees yes or no instead of the box. --}}
<div>
    <x-sitetopmenu :neu="false" :titel="__('Leistungen')" />

    <x-panel class="m-3">
        @if ($services->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('Es sind noch keine Leistungen angelegt. Das geht unter Admin › Auswahlmenüs › Leistungen.') }}
            </p>
        @else
            <form wire:submit="save">
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($services as $service)
                        @php ($has = $booked[$service->id] ?? false)
                        <label wire:key="service-{{ $service->id }}" for="service-{{ $service->id }}"
                            @class(['flex min-h-14 items-center gap-3 py-2.5', 'cursor-pointer select-none' => $editable])>
                            @if ($editable)
                                <input id="service-{{ $service->id }}" type="checkbox" wire:model.live="booked.{{ $service->id }}"
                                    class="h-4 w-4 shrink-0 rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                            @else
                                <output id="service-{{ $service->id }}" @class(['w-10 shrink-0 text-sm', 'font-DINPro-bold text-gray-900 dark:text-gray-100' => $has, 'text-gray-500 dark:text-gray-400' => ! $has])>{{ $has ? __('Ja') : __('Nein') }}</output>
                            @endif
                            <span class="min-w-0">
                                <span class="block text-sm text-gray-900 dark:text-gray-100">{{ $service->name }}</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $service->description }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                @if ($editable)
                    <div class="mt-4 flex items-center justify-end gap-3">
                        <span role="status" class="text-sm text-gray-500 dark:text-gray-400">{{ $saved ? __('Gespeichert.') : '' }}</span>
                        <x-input.button :label="__('Speichern')" wire:loading.attr="disabled" />
                    </div>
                @endif
            </form>
        @endif
    </x-panel>
</div>
