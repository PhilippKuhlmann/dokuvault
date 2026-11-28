{{-- Admin -> Teams: create or edit one (App\Livewire\Admin\TeamForm). --}}
<div class="mx-auto max-w-3xl px-3 py-3">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-CoconPro text-gray-900 dark:text-gray-100">{{ $team ? __('Team bearbeiten') : __('Neues Team') }}</h1>
        <a href="{{ route('admin.team.index') }}" class="text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Zurück zur Liste') }}</a>
    </div>

    @error('team')
        <p class="mb-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/25 dark:text-red-300">{{ $message }}</p>
    @enderror

    <x-panel>
        <form wire:submit="save" class="space-y-4">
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

            {{-- The members as cards like the section "Zugriff" on a customer: a
                 click anywhere on the card ticks it, a ticked one stands out
                 (has-checked). Staff only - a customer login sees its customer anyway. --}}
            @php
                $withSearch = $staff->count() > 8;
            @endphp
            <fieldset class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <legend class="flex items-center gap-1.5 px-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                    <x-svg.group class="h-4 w-4" />
                    {{ __('Mitglieder') }}
                </legend>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Nur Benutzer ohne eigenen Kunden – Kundenzugänge sehen ohnehin nur ihren Kunden.') }}</p>
                <div x-data="pickList" x-on:change="count()">
                    {{-- From a handful on, a search: with dozens of users the cards alone would be a long scroll. --}}
                    @if ($withSearch)
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <label class="relative min-w-0 flex-1 basis-56">
                                <span class="sr-only">{{ __('Benutzer suchen') }}</span>
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                                </svg>
                                <x-input.field type="search" x-model="search" :placeholder="__('Name, Anmeldename oder Rolle')" class="w-full py-2 pl-9 pr-3 text-sm" />
                            </label>
                            <button type="button" x-on:click="toggleOnlySelected()" x-bind:aria-pressed="onlySelected ? 'true' : 'false'"
                                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-50 aria-pressed:border-cerulean-500 aria-pressed:bg-cerulean-50 aria-pressed:text-cerulean-800 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700 dark:aria-pressed:bg-cerulean-900/30 dark:aria-pressed:text-cerulean-200">
                                {{ __('Nur ausgewählte') }}
                            </button>
                            <span class="text-sm text-gray-500 dark:text-gray-400"><span x-text="selected"></span> {{ __('ausgewählt') }}</span>
                        </div>
                    @endif
                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($staff as $user)
                            <label wire:key="member-{{ $user->id }}" @if ($withSearch) x-show="shows($el)" @endif data-search="{{ mb_strtolower($user->name.' '.$user->username.' '.$user->role?->name) }}" class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2.5 transition-colors hover:border-cerulean-300 has-checked:border-cerulean-500 has-checked:bg-cerulean-50 dark:border-gray-700 dark:bg-gray-800/60 dark:hover:border-cerulean-700 dark:has-checked:border-cerulean-500 dark:has-checked:bg-cerulean-900/30">
                                {{-- @checked as well: the counter reads the boxes before wire:model has set them. --}}
                                <input type="checkbox" wire:model="members" value="{{ $user->id }}" @checked(in_array((string) $user->id, $members, true))
                                    class="shrink-0 rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-200" aria-hidden="true">
                                    {{ collect(preg_split('/\s+/', trim($user->name)))->filter()->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->take(2)->join('') }}
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</span>
                                    <span class="block truncate text-xs text-gray-500 dark:text-gray-400">
                                        <span class="font-mono">{{ $user->username }}</span>@if ($user->role) · {{ $user->role->name }}@endif
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <x-input.fehler feld="members" />
            </fieldset>

            @unless ($team)
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Du bist automatisch Mitglied – ein Team, das niemand ändern darf, wäre verloren.') }}</p>
            @endunless

            <div class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                <a href="{{ route('admin.team.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-DINPro-bold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">{{ __('Abbrechen') }}</a>
                <x-input.button :label="$team ? __('Speichern') : __('Hinzufügen')" wire:loading.attr="disabled" />
            </div>
        </form>
    </x-panel>

    @if ($team)
        {{-- Members may see which customers their team keeps apart, grouped by
             level. Each chip leads to the customer's section "Zugriff". --}}
        @php
            $byLevel = $team->customers->groupBy(fn ($customer) => $customer->pivot->level);
            $dots = ['full' => 'bg-cerulean-500', 'read' => 'bg-amber-500', 'read_no_secrets' => 'bg-amber-700'];
        @endphp
        <x-panel class="mt-4">
            <h2 class="mb-3 flex items-center gap-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                <x-svg.office class="h-4 w-4" />
                {{ __('Kunden des Teams') }}
                @if ($team->customers->isNotEmpty())
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ $team->customers->count() }}</span>
                @endif
            </h2>
            @if ($team->customers->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Noch keinem Kunden zugewiesen. Das geschieht beim Kunden unter Admin › Kunden.') }}</p>
            @else
                <div class="space-y-4">
                    @foreach (\App\Support\CustomerAccess::LEVELS as $level)
                        @continue(! $byLevel->has($level))
                        <div>
                            <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                <span class="h-2 w-2 rounded-full {{ $dots[$level] }}" aria-hidden="true"></span>
                                {{ \App\Support\CustomerAccess::label($level) }}
                                <span class="font-normal normal-case tracking-normal text-gray-400 dark:text-gray-500">· {{ $byLevel[$level]->count() }}</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($byLevel[$level] as $customer)
                                    @if (auth()->user()->can('admin_customer') && \App\Support\CustomerAccess::canWrite(auth()->user(), $customer->id))
                                        <a href="{{ route('admin.customer.edit', $customer->id) }}" title="{{ __('Zugriff bei :kunde ändern', ['kunde' => $customer->name]) }}"
                                            class="rounded-md border border-gray-200 bg-white px-2.5 py-1 text-sm text-gray-800 transition-colors hover:border-cerulean-300 hover:text-cerulean-700 dark:border-gray-700 dark:bg-gray-800/60 dark:text-gray-100 dark:hover:border-cerulean-700 dark:hover:text-cerulean-300">{{ $customer->name }}</a>
                                    @else
                                        <span class="rounded-md border border-gray-200 bg-white px-2.5 py-1 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800/60 dark:text-gray-100">{{ $customer->name }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-panel>

        {{-- Only without customers: theirs would be open to everyone the moment it is gone. --}}
        <x-panel class="mt-4">
            <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-gray-600 dark:text-gray-400">{{ __('Nur ohne zugewiesene Kunden.') }}</p>
                <x-loeschdialog aktion="delete" :frage="__('Team „:name“ löschen?', ['name' => $team->name])">
                    <x-slot:ausloeser>
                        <x-input.button type="button" color="red" x-on:click="offen = true" :label="__('Team löschen')" class="shrink-0" />
                    </x-slot:ausloeser>
                </x-loeschdialog>
            </div>
        </x-panel>
    @endif
</div>
