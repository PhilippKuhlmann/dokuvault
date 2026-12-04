<div>
    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Rollen Gesamt')">{{ $total }}</x-adminkachel>
        <x-adminkachel :label="__('Zuletzt hinzugefügt')" art="name">{{ $lastAdded?->name }}</x-adminkachel>
    </div>

    <x-sitetopmenu :neu="false" :titel="__('Rollen')">
        <label class="relative">
            <span class="sr-only">{{ __('Rollen durchsuchen') }}</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <x-input.field wire:model.live.debounce.300ms="search" type="search" :placeholder="__('Name oder Beschreibung')" class="w-64 py-2 pl-9 pr-3 text-sm" />
        </label>

        <a href="{{ route('admin.role.create') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-cerulean-600 px-4 py-2 text-sm font-DINPro-bold text-white shadow-xs transition-colors hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('Neu') }}
        </a>
    </x-sitetopmenu>

    <div class="m-3">
        @if ($roles->isEmpty())
            <x-emptystate :message="$search !== '' ? __('Keine Rolle passt dazu.') : null" />
        @else
            <x-table.main>
                <x-table.head :labels="['Name', 'Beschreibung', 'Rechte', '']" />
                <x-table.body>
                    @foreach ($roles as $role)
                        <tr wire:key="role-{{ $role->id }}" class="border-b border-gray-100 bg-white transition-colors last:border-0 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700/50">
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ $role->name }}</td>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ $role->description }}</td>
                            {{-- Role 1 holds everything through Gate::before, not through ticked rights. --}}
                            <td class="px-4 py-2.5 tabular-nums text-gray-500 dark:text-gray-400">{{ (int) $role->id === \App\Models\Role::IS_ADMIN ? __('alle') : $role->permissions_count }}</td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- A delegate edits no role above their own rights. --}}
                                    @if ($admin->mayEdit($role))
                                        <x-input.symbolknopf :href="route('admin.role.edit', $role)" :titel="__('Bearbeiten')">
                                            <x-svg.edit class="h-5 w-5" />
                                        </x-input.symbolknopf>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table.body>
            </x-table.main>

            <div class="mb-10 mt-5">{{ $roles->links() }}</div>
        @endif
    </div>
</div>
