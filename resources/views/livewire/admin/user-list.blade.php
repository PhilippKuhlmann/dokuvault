@use('App\Support\LocalTime')
<div>
    <div class="flex w-full flex-wrap gap-3 pl-3 pt-3">
        <x-adminkachel :label="__('Benutzer Gesamt')">{{ $total }}</x-adminkachel>
        <x-adminkachel :label="__('Zuletzt hinzugefügt')" art="name">{{ $lastAdded?->name }}</x-adminkachel>
    </div>

    {{-- The title stated explicitly: derived from the route name it would be
         empty on a Livewire re-render (the route is then "livewire.update"). --}}
    <x-sitetopmenu :neu="false" :titel="__('Benutzer')">
        <label class="relative">
            <span class="sr-only">{{ __('Benutzer durchsuchen') }}</span>
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
            </svg>
            <x-input.field wire:model.live.debounce.300ms="search" type="search" :placeholder="__('Name, Anmeldename oder E-Mail')" class="w-64 py-2 pl-9 pr-3 text-sm" />
        </label>

        <a href="{{ route('admin.user.create') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-cerulean-600 px-4 py-2 text-sm font-DINPro-bold text-white shadow-xs transition-colors hover:bg-cerulean-700 focus:outline-hidden focus:ring-2 focus:ring-cerulean-500 focus:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('Neu') }}
        </a>
    </x-sitetopmenu>

    <div class="m-3">
        {{-- Who is meant: staff, customer logins, directory accounts, locked ones. --}}
        <div class="mb-3 flex flex-wrap gap-2" role="group" aria-label="{{ __('Filter') }}">
            @foreach (['' => __('Alle'), 'staff' => __('Mitarbeiter'), 'customer' => __('Kundenzugänge'), 'directory' => __('Aus dem AD'), 'locked' => __('Gesperrt')] as $key => $label)
                <button type="button" wire:click="$set('filter', '{{ $key }}')" aria-pressed="{{ $filter === $key ? 'true' : 'false' }}"
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 transition-colors hover:bg-gray-50 aria-pressed:border-cerulean-500 aria-pressed:bg-cerulean-50 aria-pressed:text-cerulean-800 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700 dark:aria-pressed:bg-cerulean-900/30 dark:aria-pressed:text-cerulean-200">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @error('delete')
            <p class="mb-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/25 dark:text-red-300">{{ $message }}</p>
        @enderror

        @if ($users->isEmpty())
            <x-emptystate :message="$search !== '' || $filter !== '' ? __('Kein Benutzer passt dazu.') : null" />
        @else
            <x-table.main>
                <x-table.head :labels="['Name', 'Benutzername', 'Rolle', 'Kunde', 'Zugang', 'Zweite Stufe', 'Einladung', 'Zuletzt angemeldet', '']" />
                <x-table.body>
                    @foreach ($users as $user)
                        {{-- A locked account stays readable but steps back: documented, yet not what one looks for. --}}
                        <tr wire:key="user-{{ $user->id }}" @class([
                            'border-b border-gray-100 bg-white transition-colors last:border-0 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700/50',
                            'opacity-60' => $user->isDisabled(),
                        ])>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ $user->name }}</td>
                            <td class="px-4 py-2.5 font-mono text-gray-900 dark:text-gray-100">{{ $user->username }}</td>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ $user->role?->name ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ $user->customer?->name }}</td>
                            <td class="px-4 py-2.5"><x-statusicon :value="! $user->isDisabled()" /></td>
                            {{-- Three states, not two: "required" and "set up" differ, and the user who has done nothing yet sits in between. --}}
                            <td class="px-4 py-2.5"><x-zweitestufe :zustand="$user->hasTwoFactor() || $user->hasPasskey() ? 'eingerichtet' : ($user->two_factor_required ? 'offen' : null)" /></td>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100"><x-einladung :user="$user" /></td>
                            <td class="px-4 py-2.5 text-gray-900 dark:text-gray-100">{{ LocalTime::display($user->last_login_at, 'd.m.Y H:i', __('noch nie')) }}</td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($admin->mayOpen($user))
                                        <x-input.symbolknopf :href="route('admin.user.edit', $user)" :titel="__('Bearbeiten')">
                                            <x-svg.edit class="h-5 w-5" />
                                        </x-input.symbolknopf>
                                    @endif
                                    {{-- Nobody removes themselves: they would stand at a sign-in without an account. --}}
                                    @if ($admin->mayDelete($user) && ! $user->isDemoProtected())
                                        <x-loeschdialog :aktion="'delete('.$user->id.')'"
                                            :frage="__('Endgültig löschen?')"
                                            :hinweis="__('Der Eintrag wird endgültig gelöscht und lässt sich nicht wiederherstellen.')">
                                            <x-slot:ausloeser>
                                                <x-input.symbolknopf x-on:click="offen = true" :titel="__('Löschen')" ton="rot">
                                                    <x-svg.trash class="h-5 w-5" />
                                                </x-input.symbolknopf>
                                            </x-slot:ausloeser>
                                        </x-loeschdialog>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table.body>
            </x-table.main>

            <div class="mb-10 mt-5">{{ $users->links() }}</div>
        @endif
    </div>
</div>
