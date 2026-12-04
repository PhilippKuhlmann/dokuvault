<x-admin-layout>

    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Gerätemodelle Gesamt')">
            {{ $deviceModelsCount }}
        </x-adminkachel>
    </div>

    <x-sitetopmenu />

    <div class="m-3">
        <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
            {{ __('Ein Gerätemodell gilt für alle Kunden. Jedes Gerät, dessen Hersteller und Modell mit einem Eintrag übereinstimmen, zeigt dessen Bild und Darstellung – in Listen und im Serverschrank, auch bei längst dokumentierten Geräten. Groß- und Kleinschreibung sowie zusätzliche Leerzeichen spielen keine Rolle.') }}
        </p>

        <x-table.main>
            <x-table.head :labels="['Vorschau', 'Gerätetyp', 'Hersteller', 'Modell', 'Höheneinheiten', 'Darstellung', '']" />

            <x-table.body>
                @foreach ($deviceModels as $deviceModel)
                    <x-table.datarow
                        :values="[
                            'rackface' => $deviceModel,
                            __($deviceModel->typeLabel()),
                            $deviceModel->manufacturer,
                            $deviceModel->model ?: '—',
                            $deviceModel->height_units . ' HE',
                            $deviceModel->image_path
                                ? __('Foto')
                                : ($deviceModel->drawing
                                    ? config('custom.rack_model_drawings')[$deviceModel->drawing] ?? $deviceModel->drawing
                                    : __('Gezeichnet')),
                        ]"
                        editUrl="{{ route('admin.devicemodel.edit', $deviceModel) }}"
                        can="admin_catalog"
                    />
                @endforeach
            </x-table.body>
        </x-table.main>

        <div class="mt-5 mb-10">
            {{ $deviceModels->links() }}
        </div>
    </div>

</x-admin-layout>
