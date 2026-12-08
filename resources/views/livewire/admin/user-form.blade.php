@use('App\Support\LocalTime')
{{-- Admin -> Benutzer: create or edit one (App\Livewire\Admin\UserForm). --}}
<div class="mx-auto max-w-3xl px-3 py-3">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-CoconPro text-gray-900 dark:text-gray-100">{{ $user ? __('Benutzer bearbeiten') : __('Neuer Benutzer') }}</h1>
        <a href="{{ route('admin.user.index') }}" class="text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Zurück zur Liste') }}</a>
    </div>

    @if (session('invitation'))
        <p class="mb-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/25 dark:text-red-300">{{ session('invitation') }}</p>
    @endif
    @foreach (['demo', 'invitation'] as $key)
        @error($key)
            <p class="mb-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/25 dark:text-red-300">{{ $message }}</p>
        @enderror
    @endforeach

    {{-- Protected demo accounts get no form at all: a field one can fill in
         whose content is never saved would be the worse answer. --}}
    @if ($user?->isDemoProtected())
        <div class="rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300" role="status">
            <span class="font-semibold">{{ __('Demo-Zugang – gesperrt.') }}</span>
            {{ __('Dieser Benutzer lässt sich weder ändern noch löschen. Die Zugangsdaten stehen im Hinweis-Banner; könnte man sie hier überschreiben, käme kein anderer Besucher mehr herein. Selbst angelegte Benutzer lassen sich uneingeschränkt bearbeiten.') }}
        </div>
        <dl class="mt-4 divide-y divide-gray-200 rounded-lg border border-gray-200 bg-white dark:divide-gray-700 dark:border-gray-700 dark:bg-gray-800">
            @foreach (['Name' => $user->name, 'Benutzername' => $user->username, 'E-Mail' => $user->email, 'Rolle' => $user->role?->name, 'Kunde' => $user->customer?->name ?? '—'] as $label => $value)
                <div class="flex flex-col gap-1 px-4 py-3 sm:flex-row sm:gap-4">
                    <dt class="text-sm text-gray-500 dark:text-gray-400 sm:w-40 sm:shrink-0">{{ __($label) }}</dt>
                    <dd class="text-sm text-gray-900 dark:text-gray-100">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    @else
        <x-panel>
            <form wire:submit="save" class="space-y-4">
                @if ($user && $user->auth_source !== 'local')
                    {{-- A directory account: what the directory owns is shown, not edited - it is set on every sign-in. --}}
                    <div class="rounded-lg border border-sky-200 bg-sky-50 p-3 text-sm text-sky-800 dark:border-sky-800 dark:bg-sky-900/20 dark:text-sky-200">
                        {{ __('Dieses Konto kommt aus dem Active Directory. Name, Benutzername, Kennwort und Rolle verwaltet das AD – die Rolle über „Gruppe → Rolle“ unter Administration › Anmeldung (AD). Die zweite Stufe und das Sperren stellst du hier ein.') }}
                    </div>
                    <dl class="grid grid-cols-1 gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('Name') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $user->name }}</dd></div>
                        <div><dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('Benutzername') }}</dt><dd class="font-mono text-gray-900 dark:text-gray-100">{{ $user->username }}</dd></div>
                        <div><dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('E-Mail') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $user->email ?: '—' }}</dd></div>
                        <div><dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('Rolle') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $user->role?->name }}</dd></div>
                    </dl>
                @else
                    <div>
                        <x-input.label for="name" :value="__('Name')" />
                        <x-input.field id="name" wire:model="name" class="mt-1 w-full" />
                        <x-input.fehler feld="name" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input.label for="username" :value="__('Benutzername')" />
                            <x-input.field id="username" wire:model="username" class="mt-1 w-full" autocomplete="off" />
                            <x-input.fehler feld="username" />
                        </div>
                        {{-- Either the administrator sets a password or the user does, never both: a typed password that never counts. --}}
                        @unless (! $user && $invite)
                            <div>
                                <x-input.label for="password" :value="__('Passwort')" />
                                <x-input.field id="password" type="password" wire:model="password" class="mt-1 w-full" autocomplete="new-password" />
                                <x-input.fehler feld="password" />
                                {{-- When editing, empty means unchanged - the rule applies only to one that is typed. --}}
                                <x-kennwortregel />
                            </div>
                        @endunless
                    </div>

                    <div>
                        <x-input.label for="email" :value="__('E-Mail')" />
                        <x-input.field id="email" type="email" wire:model="email" class="mt-1 w-full" />
                        <x-input.fehler feld="email" />
                    </div>

                    @unless ($user)
                        <label class="flex cursor-pointer select-none items-start gap-3">
                            <input type="checkbox" wire:model.live="invite" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                            <span class="text-sm">
                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ __('Per E-Mail einladen') }}</span>
                                <span class="mt-0.5 block text-gray-600 dark:text-gray-400">{{ __('Der Benutzer bekommt einen Link und vergibt sich sein Kennwort selbst. Kein Kennwort, das per Zuruf weitergegeben wird.') }}</span>
                            </span>
                        </label>
                    @endunless

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input.label for="role_id" :value="__('Rolle')" />
                            {{-- Only roles the current admin may hand out (User::mayAssign). --}}
                            <x-input.select name="role_id" id="role_id" wire:model="role_id" class="mt-1 w-full">
                                <option value="">— {{ __('bitte wählen') }} —</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </x-input.select>
                            <x-input.fehler feld="role_id" />
                        </div>
                        <div>
                            <x-input.label for="customer_id" :value="__('Kunde')" />
                            <x-input.select name="customer_id" id="customer_id" wire:model="customer_id" class="mt-1 w-full">
                                <option value="">{{ __('Kein Kunde – sieht alle Kunden') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </x-input.select>
                            <x-input.fehler feld="customer_id" />
                        </div>
                    </div>
                @endif

                {{-- The box requires the second factor but does not set it up: only the user can connect a secret to their app. --}}
                <label class="flex cursor-pointer select-none items-start gap-3">
                    <input type="checkbox" name="two_factor_required" wire:model="two_factor_required" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-cerulean-600 focus:ring-cerulean-500 dark:border-gray-600 dark:bg-gray-700">
                    <span class="text-sm">
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ __('Zweite Stufe der Anmeldung verlangen') }}</span>
                        <span class="mt-0.5 block text-gray-600 dark:text-gray-400">{{ __('Der Benutzer kommt nach der Anmeldung nur bis zu seinem Profil, bis er eine Authentifizierungs-App verbunden hat.') }}</span>
                    </span>
                </label>

                {{-- Editing only: an account created locked would make no sense. Locked, not deleted: the log keeps its name. --}}
                @if ($user)
                    <label class="flex cursor-pointer select-none items-start gap-3">
                        <input type="checkbox" wire:model="deactivated" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="text-sm">
                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ __('Zugang sperren') }}</span>
                            <span class="mt-0.5 block text-gray-600 dark:text-gray-400">
                                {{ __('Keine Anmeldung mehr. Eine laufende Sitzung endet beim nächsten Aufruf, API-Token werden abgewiesen. Der Benutzer bleibt mit allem, was er dokumentiert hat, erhalten.') }}
                                @if ($user->deactivated_at)
                                    <span class="mt-1 block font-mono text-xs">{{ __('gesperrt seit') }} {{ LocalTime::display($user->deactivated_at, 'd.m.Y H:i') }}</span>
                                @endif
                            </span>
                        </span>
                    </label>
                    <x-input.fehler feld="deactivated" />

                    {{-- Shown, not edited: team members are changed in the team, by its members. --}}
                    @unless ($user->customer_id)
                        <div class="text-sm">
                            <span class="text-gray-500 dark:text-gray-400">{{ __('Teams') }}:</span>
                            <span class="text-gray-900 dark:text-gray-100">{{ $user->teams->pluck('name')->join(', ') ?: '—' }}</span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('Mitglieder ändert man im Team unter Admin › Teams.') }}</span>
                        </div>
                    @endunless
                @endif

                <div class="flex justify-end gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                    <a href="{{ route('admin.user.index') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-DINPro-bold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">{{ __('Abbrechen') }}</a>
                    <x-input.button :label="$user ? __('Speichern') : __('Hinzufügen')" wire:loading.attr="disabled" />
                </div>
            </form>
        </x-panel>

        @if ($user)
            {{-- In spam, link expired, deleted by mistake: everyday life. Not for a directory account - it signs in with the directory's password. --}}
            @if ($user->auth_source === 'local')
                <x-panel class="mt-4">
                    <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ __('Einladung') }}</p>
                            <p class="mt-1 text-gray-600 dark:text-gray-400">
                                {{ $user->email ? __('Schickt einen Link an :adresse, hinter dem sich der Benutzer ein neues Kennwort vergibt.', ['adresse' => $user->email]) : __('Ohne E-Mail-Adresse lässt sich keine Einladung verschicken.') }}
                            </p>
                            @if ($user->invitationExpired())
                                <p class="mt-2 text-amber-700 dark:text-amber-400">{{ __('Die Einladung vom :datum ist abgelaufen und wurde nicht eingelöst.', ['datum' => LocalTime::display($user->invited_at, 'd.m.Y')]) }}</p>
                            @elseif ($user->invitationPending())
                                <p class="mt-2 text-gray-500 dark:text-gray-400">{{ __('Verschickt am :datum, noch nicht eingelöst.', ['datum' => LocalTime::display($user->invited_at, 'd.m.Y H:i')]) }}</p>
                            @endif
                        </div>
                        @if ($user->email)
                            <x-input.button type="button" color="gray" wire:click="sendInvitation" wire:loading.attr="disabled" :label="__('Einladung senden')" class="shrink-0" />
                        @endif
                    </div>
                </x-panel>
            @endif

            {{-- A lost phone: otherwise only reaching into the database would be left. --}}
            @if ($user->hasTwoFactor())
                <x-panel class="mt-4">
                    <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ __('Zweite Stufe der Anmeldung') }}</p>
                            <p class="mt-1 text-gray-600 dark:text-gray-400">
                                {{ __('Eingeschaltet seit') }} {{ $user->two_factor_confirmed_at->translatedFormat('d.m.Y') }}.
                                {{ __('Zurücksetzen, wenn das Telefon weg ist – der Benutzer meldet sich danach wieder nur mit Kennwort an.') }}
                            </p>
                        </div>
                        <x-input.button type="button" color="gray" wire:click="resetTwoFactor" :label="__('Zurücksetzen')" class="shrink-0" />
                    </div>
                </x-panel>
            @endif

            {{-- A lost or replaced device. Removing comes without a dialog: it takes ways in away, it adds none. --}}
            @if (($passkeyCount = $user->passkeys()->count()) > 0)
                <x-panel class="mt-4">
                    <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ __('Passkeys') }}</p>
                            <p class="mt-1 text-gray-600 dark:text-gray-400">
                                {{ trans_choice('{1} Ein Passkey eingerichtet.|[2,*] :count Passkeys eingerichtet.', $passkeyCount) }}
                                {{ __('Entfernen, wenn ein Gerät weg ist – der Benutzer meldet sich danach wieder mit Kennwort an.') }}
                            </p>
                        </div>
                        <x-input.button type="button" color="gray" wire:click="removePasskeys" :label="__('Alle entfernen')" class="shrink-0" />
                    </div>
                </x-panel>
            @endif

            {{-- Users have no trash: deleted is gone. --}}
            @unless ($user->is(auth()->user()))
                <x-panel class="mt-4">
                    <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-gray-600 dark:text-gray-400">{{ __('Der Eintrag wird endgültig gelöscht und lässt sich nicht wiederherstellen.') }}</p>
                        <x-loeschdialog aktion="delete" :frage="__('Endgültig löschen?')" :hinweis="__('Der Eintrag wird endgültig gelöscht und lässt sich nicht wiederherstellen.')">
                            <x-slot:ausloeser>
                                <x-input.button type="button" color="red" x-on:click="offen = true" :label="__('Löschen')" class="shrink-0" />
                            </x-slot:ausloeser>
                        </x-loeschdialog>
                    </div>
                </x-panel>
            @endunless
        @endif
    @endif
</div>
