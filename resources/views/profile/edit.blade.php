<x-empty-layout>

    {{--
        The profile as an access pass: on the left who you are and how the
        account is protected, on the right one card per thing you can change.
        Cards show their state; the form behind a card opens inside it, one at
        a time (x-profile.card, profileSections).
    --}}
    @php
        $passkeys = $user->passkeys()->orderBy('created_at')->get();
        $hasCode = $user->hasTwoFactor();
        $hasPasskey = $passkeys->isNotEmpty();
        $mustEnroll = $user->mustEnrollTwoFactor();
        $directory = $user->auth_source !== 'local';

        // The card the last request left off in: its error, its message, its setup.
        $open = match (true) {
            $errors->updatePassword->any(), session('status') === 'password-updated' => 'kennwort',
            $errors->zweiteStufe->any(), $errors->disableTwoFactor->any(),
            session()->has('zweite-stufe-codes'), (bool) $zweiteStufeGeheimnis => 'einmalcode',
            $errors->passkeys->any(), (bool) session('passkey-code-sent') => 'passkeys',
            $errors->hasAny(['name', 'email', 'current_password', 'locale']), session('status') === 'profile-updated' => 'angaben',
            default => '',
        };

        $initials = collect(preg_split('/\s+/', trim((string) $user->name)))
            ->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->join('');

        $language = config('custom.locales')[$user->locale] ?? __('automatisch');

        $signedIn = $user->last_login_at
            ? ($user->last_login_at->isToday()
                ? __('heute, :uhrzeit', ['uhrzeit' => $user->last_login_at->format('H:i')])
                : $user->last_login_at->translatedFormat('d.m.Y, H:i'))
            : null;

        $protection = match (true) {
            $hasCode && $hasPasskey => trans_choice('{1} Geschützt mit Einmalcode und einem Passkey|[2,*] Geschützt mit Einmalcode und :count Passkeys', $passkeys->count()),
            $hasCode => __('Geschützt mit Einmalcode'),
            $hasPasskey => trans_choice('{1} Geschützt mit einem Passkey|[2,*] Geschützt mit :count Passkeys', $passkeys->count()),
            $mustEnroll => __('Zweite Stufe verlangt – Einmalcode oder Passkey einrichten'),
            default => __('Nur durch das Kennwort geschützt'),
        };
    @endphp

    <div class="relative min-h-[calc(100vh-4rem)] overflow-hidden px-4 py-10
                bg-linear-to-b from-chathams-blue-50 to-chathams-blue-100
                dark:from-gray-900 dark:to-cerulean-950">

        <div class="netzplan-raster pointer-events-none absolute inset-0 opacity-60
                    text-chathams-blue-100 dark:text-cerulean-950"></div>

        <div x-data="profileSections(@alpineJson($open))"
            class="relative z-10 mx-auto grid w-full max-w-5xl items-start gap-6 md:grid-cols-[18.5rem_minmax(0,1fr)]">

            {{-- The pass --}}
            <aside class="overflow-hidden rounded-lg border border-chathams-blue-200 bg-white shadow-xl
                          dark:border-gray-700 dark:bg-gray-800">
                <div class="relative h-24 bg-linear-to-br from-chathams-blue-700 to-cerulean-600 dark:from-cerulean-950 dark:to-cerulean-700">
                    <div class="netzplan-raster absolute inset-0 text-white/10"></div>
                </div>

                <div class="relative mx-auto -mt-10 grid h-20 w-20 place-items-center rounded-full border-4 border-white bg-cerulean-600
                            text-2xl font-bold text-white dark:border-gray-800" aria-hidden="true">{{ $initials }}</div>

                <div class="px-5 pb-5 pt-3 text-center">
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-gray-50">{{ $user->name }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ $user->customer ? __('Kunden-Login für :kunde', ['kunde' => $user->customer->name]) : ($user->role?->name ?? __('ohne Rolle')) }}
                    </p>
                </div>

                <dl class="grid grid-cols-[auto_minmax(0,1fr)] gap-x-4 gap-y-2 border-t border-chathams-blue-100 px-5 py-4 text-sm dark:border-gray-700">
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Benutzername') }}</dt>
                    <dd class="truncate text-right text-gray-900 dark:text-gray-100">{{ $user->username }}</dd>

                    <dt class="text-gray-500 dark:text-gray-400">{{ __('E-Mail') }}</dt>
                    <dd class="truncate text-right text-gray-900 dark:text-gray-100" title="{{ $user->email }}">{{ $user->email ?: '—' }}</dd>

                    <dt class="text-gray-500 dark:text-gray-400">{{ __('Sprache') }}</dt>
                    <dd class="text-right text-gray-900 dark:text-gray-100">{{ $language }}</dd>

                    @if ($directory)
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('Anmeldung') }}</dt>
                        <dd class="text-right text-gray-900 dark:text-gray-100">{{ __('Active Directory') }}</dd>
                    @endif

                    @if ($signedIn)
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('Angemeldet') }}</dt>
                        <dd class="text-right text-gray-900 dark:text-gray-100">{{ $signedIn }}</dd>
                    @endif

                    @if ($user->last_login_ip)
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('von') }}</dt>
                        <dd class="truncate text-right font-mono text-xs leading-5 text-gray-900 dark:text-gray-100">{{ $user->last_login_ip }}</dd>
                    @endif
                </dl>

                <div @class([
                    'mx-5 mb-5 flex items-center gap-2.5 rounded-md px-3.5 py-3 text-sm font-semibold',
                    'bg-green-50 text-green-800 dark:bg-green-900/25 dark:text-green-300' => $hasCode || $hasPasskey,
                    'bg-amber-50 text-amber-900 dark:bg-amber-900/25 dark:text-amber-200' => $mustEnroll,
                    'bg-gray-100 text-gray-700 dark:bg-gray-700/60 dark:text-gray-300' => ! $hasCode && ! $hasPasskey && ! $mustEnroll,
                ]) role="status">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z" />
                        @if ($hasCode || $hasPasskey)
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        @endif
                    </svg>
                    {{ $protection }}
                </div>
            </aside>

            {{-- What you can change --}}
            <div class="flex flex-col gap-3.5">
                <x-profile.card name="angaben" :title="__('Angaben')" :action="__('Bearbeiten')" :open="$open === 'angaben'">
                    <x-slot:summary>{{ __('Name, E-Mail und Sprache') }}</x-slot:summary>
                    @include('profile.partials.update-profile-information-form')
                </x-profile.card>

                <x-profile.card name="kennwort" :title="__('Kennwort')" :action="__('Ändern')" :open="$open === 'kennwort'">
                    <x-slot:summary>{{ $directory ? __('Wird im Active Directory geändert') : __('Kennwort für die Anmeldung ändern') }}</x-slot:summary>
                    @include('profile.partials.update-password-form')
                </x-profile.card>

                <x-profile.card name="passkeys" :title="__('Passkeys')" :action="__('Hinzufügen')" primary :open="$open === 'passkeys'">
                    <x-slot:summary>{{ __('Anmelden ohne Kennwort, mit Fingerabdruck, Gesicht oder PIN') }}</x-slot:summary>
                    @if ($hasPasskey)
                        <x-slot:body>@include('profile.partials.passkeys-list')</x-slot:body>
                    @endif
                    @include('profile.partials.passkeys-form')
                </x-profile.card>

                <x-profile.card name="einmalcode" :title="__('Einmalcode')" :action="$hasCode ? __('Verwalten') : __('Einrichten')" :open="$open === 'einmalcode'">
                    <x-slot:summary>
                        @if ($hasCode)
                            {{ __('Eingerichtet am :datum', ['datum' => $user->two_factor_confirmed_at->translatedFormat('d.m.Y')]) }}
                        @elseif ($mustEnroll)
                            <span class="text-amber-700 dark:text-amber-300">{{ __('Verlangt – oder stattdessen einen Passkey hinzufügen') }}</span>
                        @else
                            {{ __('Zusätzlicher Code aus einer Authenticator-App') }}
                        @endif
                    </x-slot:summary>
                    @include('profile.partials.two-factor-form')
                </x-profile.card>

                <livewire:notification-profile />

                <x-profile.card name="konto-loeschen" :title="__('Konto löschen')">
                    <x-slot:summary>{{ __('Entfernt diesen Zugang endgültig') }}</x-slot:summary>
                    @include('profile.partials.delete-user-form')
                </x-profile.card>
            </div>
        </div>
    </div>

</x-empty-layout>
