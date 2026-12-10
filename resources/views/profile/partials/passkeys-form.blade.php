{{--
    Adding a passkey (docs/adr/0016), inside the passkeys card of the
    profile. Runs through passkeys.js: the device creates the key, the server
    keeps its public half. The list is passkeys-list.
--}}
@php
    $needsCode = $user->addingPasskeyNeedsMailCode();
    $passkeyUrls = ['options' => route('passkeys.options'), 'store' => route('passkeys.store')];
    $passkeyTexts = [
        'cancelled' => __('Abgebrochen – es wurde kein Passkey angelegt.'),
        'exists' => __('Dieses Gerät hat schon einen Passkey für Ihren Zugang.'),
        'failed' => __('Der Passkey ließ sich nicht anlegen.'),
    ];
@endphp

<div>
    @if ($user->isDemoProtected())
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Dieser Demo-Zugang ist gesperrt und lässt sich nicht ändern.') }}</p>
    @else
        <x-input.fehler feld="mail_code" bag="passkeys" class="mb-4" />

        {{-- The device's own check (passkeys.js); without WebAuthn only the note shows. --}}
        <div x-data="passkeyRegister(@alpineJson($passkeyUrls), @alpineJson($passkeyTexts))">
            <p x-show="insecure" class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('Passkeys gehen nur über eine verschlüsselte Verbindung (https://). Diese Seite ist über http:// geöffnet.') }}
            </p>
            <p x-show="! supported && ! insecure" class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('Dieser Browser kann keine Passkeys anlegen.') }}
            </p>

            <div x-show="supported" x-cloak class="grid max-w-xl gap-4">
                <div>
                    <x-input.feldname for="passkey_name" :value="__('Name des Passkeys')" />
                    <x-input.text id="passkey_name" type="text" maxlength="60" class="mt-1.5 block w-full"
                        x-model="name" placeholder="{{ __('z. B. MacBook oder iPhone') }}" autocomplete="off" />
                </div>

                <div>
                    <x-input.feldname for="passkey_password" :value="__('Aktuelles Kennwort')" />
                    <x-input.text id="passkey_password" type="password" class="mt-1.5 block w-full"
                        x-model="password" autocomplete="current-password" />
                </div>

                @if ($needsCode)
                    <div>
                        <x-input.feldname for="passkey_mail_code" :value="__('Code aus der Mail')" />
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ session('passkey-code-sent')
                                ? __('Wir haben ihn an Ihre hinterlegte E-Mail-Adresse geschickt. Er gilt 15 Minuten.')
                                : __('Der Passkey wird Ihre zweite Stufe. Bestätigen Sie das mit einem Code, den wir Ihnen schicken.') }}
                        </p>
                        <x-input.text id="passkey_mail_code" feld="mail_code" bag="passkeys" type="text" inputmode="numeric" autocomplete="off"
                            class="mt-1.5 block w-full font-mono tracking-widest" x-model="mailCode" />
                    </div>
                @endif

                <p x-show="error" x-text="error" role="alert" class="text-sm text-red-600 dark:text-red-400"></p>

                <div class="flex flex-wrap items-center gap-3">
                    <x-input.button type="button" :label="__('Passkey hinzufügen')" x-on:click="add" x-bind:disabled="busy" />
                </div>
            </div>
        </div>

        @if ($needsCode)
            <form method="post" action="{{ route('passkeys.code') }}" class="mt-3">
                @csrf
                <button type="submit" class="text-sm text-cerulean-600 underline hover:text-cerulean-700 dark:text-cerulean-400">
                    {{ session('passkey-code-sent') ? __('Neuen Code schicken') : __('Code per Mail schicken') }}
                </button>
            </form>
        @endif
    @endif
</div>
