<x-admin-layout>

    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Leistungen Gesamt')">
            {{ $total }}
        </x-adminkachel>
    </div>

    <x-sitetopmenu />

    <div class="m-3">
        <x-table.main>
            <x-table.head :labels="['Name', 'Beschreibung', 'Kunden', '']" />

            <x-table.body>
                @foreach ($services as $service)
                    <tr class="bg-white border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700/50">
                        <td class="py-2.5 px-4 text-gray-900 dark:text-gray-100">{{ $service->name }}</td>
                        <td class="py-2.5 px-4 text-gray-600 dark:text-gray-300">{{ $service->description ?: '—' }}</td>
                        <td class="py-2.5 px-4 text-gray-600 dark:text-gray-300">{{ $service->bookings_count }}</td>
                        <td class="py-2.5 px-4">
                            <div class="flex flex-row gap-2">
                                <x-input.symbolknopf :titel="__('Bearbeiten')" :href="route('admin.managedservice.edit', $service)">
                                    <x-svg.edit class="h-5 w-5" />
                                </x-input.symbolknopf>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table.body>
        </x-table.main>

        <div class="mt-5 mb-10">
            {{ $services->links() }}
        </div>
    </div>

</x-admin-layout>
