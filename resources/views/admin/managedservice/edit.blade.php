<x-admin-layout>
    <x-create.main :header="__('Leistung bearbeiten')" :labelsubmit="__('Speichern')" action="{{ route('admin.managedservice.update', $service) }}">
        @method('PATCH')

        <x-create.singlerow :label="__('Name')" name="name" :default="$service->name" />
        <x-create.singlerow :label="__('Beschreibung')" name="description" :default="$service->description" />

    </x-create.main>

    {{-- Both sides: who has it, and whom one could offer it to. --}}
    <div class="mx-auto max-w-3xl px-3">
    <x-panel>
        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ([[__('Gebucht von'), $with], [__('Nicht gebucht'), $without]] as [$title, $customers])
                <div>
                    <h2 class="mb-2 text-sm font-DINPro-bold text-gray-900 dark:text-gray-100">{{ $title }} ({{ $customers->count() }})</h2>
                    <ul class="space-y-1 text-sm">
                        @forelse ($customers as $customer)
                            <li>
                                @can('bookedservice_view')
                                    <a href="{{ route('bookedservice.index', $customer) }}" class="text-cerulean-600 hover:underline dark:text-cerulean-400">{{ $customer->name }}</a>
                                @else
                                    <span class="text-gray-700 dark:text-gray-300">{{ $customer->name }}</span>
                                @endcan
                            </li>
                        @empty
                            <li class="text-gray-500 dark:text-gray-400">—</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    </x-panel>
    </div>

    @if ($deletable)
        <x-deletecard action="{{ route('admin.managedservice.destroy', $service) }}"
            :hinweis="__('Der Eintrag wird endgültig gelöscht und lässt sich nicht wiederherstellen.')"
            :frage="__('Endgültig löschen?')" />
    @else
        <p class="mx-auto mt-3 max-w-3xl px-4 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Löschen geht erst, wenn die Leistung bei keinem Kunden mehr angehakt ist.') }}
        </p>
    @endif
</x-admin-layout>
