<section id="two-factor">
    <header>

        <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">
            {{ __('Zusätzlich zum Kennwort ein Einmalcode aus einer Authentifizierungs-App. Wer nur das Kennwort kennt, kommt damit nicht mehr herein.') }}
        </p>
    </header>

    @if ($user->mustEnrollTwoFactor())
        <div class="mt-4 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-700/60 dark:bg-amber-900/20 dark:text-amber-200" role="status">
            <span class="font-semibold">{{ __('Ihr Administrator verlangt die zweite Stufe.') }}</span>
            {{ __('Bis sie eingerichtet ist, kommen Sie nur bis zu dieser Seite. Ein Passkey (weiter unten) erfüllt sie ebenso.') }}
        </div>
    @endif

    <x-input.fehler feld="demo" bag="zweiteStufe" class="mt-4" />
    <x-input.fehler feld="einrichtung" bag="zweiteStufe" class="mt-4" />

    {{-- Frisch erzeugte Wiederherstellungscodes. Sie stehen genau einmal hier
         und danach nie wieder - sie liegen verschlüsselt, und sie noch einmal
         herzuzeigen hieße, sie noch einmal preiszugeben. --}}
    @if (session('zweite-stufe-codes'))
        <div class="mt-6 rounded-lg border border-amber-300 bg-amber-50 p-4 dark:border-amber-700/60 dark:bg-amber-900/20">
            <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                {{ __('Wiederherstellungscodes – jetzt sichern') }}
            </p>
            <p class="mt-1 text-sm text-amber-900/80 dark:text-amber-200/80">
                {{ __('Jeder Code ersetzt einmal den Einmalcode. Ohne sie ist ein verlorenes Telefon ein verlorener Zugang. Sie werden hier zum letzten Mal angezeigt.') }}
            </p>

            <ul class="mt-3 grid gap-1 font-mono text-sm text-amber-950 dark:text-amber-100 sm:grid-cols-2">
                @foreach (session('zweite-stufe-codes') as $code)
                    <li><x-copy :value="$code" /></li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($user->hasTwoFactor())
        {{-- Eingeschaltet --}}
        <p class="mt-6 inline-flex items-center gap-2 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-800 dark:bg-green-900/25 dark:text-green-300">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            {{ __('Eingeschaltet seit') }} {{ $user->two_factor_confirmed_at->translatedFormat('d.m.Y') }}
        </p>

        <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <form method="post" action="{{ route('two-factor.codes') }}" class="space-y-3">
                @csrf
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ __('Neue Wiederherstellungscodes') }}</p>
                <x-input.feldname for="codes_password" :value="__('Kennwort')" />
                <x-input.text id="codes_password" feld="password" bag="zweiteStufe" name="password" type="password" class="mt-1.5 block w-full" autocomplete="current-password" />
                <x-input.fehler feld="password" bag="zweiteStufe" />
                <x-input.button color="gray" :label="__('Neu erzeugen')" />
            </form>

            @if ($user->two_factor_required)
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <p class="font-medium text-gray-700 dark:text-gray-300">{{ __('Zweite Stufe abschalten') }}</p>
                    <p class="mt-1">{{ __('Ihr Administrator verlangt sie für diesen Zugang – abschalten geht nicht.') }}</p>
                </div>
            @else
                <form method="post" action="{{ route('two-factor.destroy') }}" class="space-y-3">
                    @csrf
                    @method('delete')
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ __('Zweite Stufe abschalten') }}</p>
                    <x-input.feldname for="aus_password" :value="__('Kennwort')" />
                    <x-input.text id="aus_password" feld="password" bag="disableTwoFactor" name="password" type="password" class="mt-1.5 block w-full" autocomplete="current-password" />
                    <x-input.fehler feld="password" bag="disableTwoFactor" />
                    <x-input.button color="red" :label="__('Abschalten')" />
                </form>
            @endif
        </div>

    @elseif ($zweiteStufeGeheimnis)
        {{-- Einrichtung läuft: erst wenn ein Code stimmt, wird sie scharf. --}}
        <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-start">
            <div class="shrink-0 rounded-lg bg-white p-3 ring-1 ring-gray-200 dark:ring-gray-600">
                {!! $zweiteStufeQr !!}
            </div>

            <div class="min-w-0 flex-1 space-y-4">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    {{ __('Den Code in der Authentifizierungs-App scannen – oder das Geheimnis von Hand eintragen:') }}
                </p>

                <p class="break-all font-mono text-sm text-gray-900 dark:text-gray-100">
                    <x-copy :value="$zweiteStufeGeheimnis" />
                </p>

                <form method="post" action="{{ route('two-factor.confirm') }}" class="space-y-3">
                    @csrf
                    <x-input.feldname for="code" :value="__('Code aus der App')" />
                    <x-input.text id="code" feld="code" bag="zweiteStufe" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                        autofocus class="mt-1.5 block w-full font-mono tracking-widest" />
                    <x-input.fehler feld="code" bag="zweiteStufe" />

                    @if ($user->email)
                        <x-input.feldname for="mail_code" :value="__('Code aus der Mail')" />
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Wir haben ihn an Ihre hinterlegte E-Mail-Adresse geschickt. Er gilt 15 Minuten.') }}</p>
                        <x-input.text id="mail_code" feld="mail_code" bag="zweiteStufe" name="mail_code" type="text" inputmode="numeric" autocomplete="off"
                            class="mt-1.5 block w-full font-mono tracking-widest" />
                        <x-input.fehler feld="mail_code" bag="zweiteStufe" />
                    @endif

                    <div class="flex items-center gap-3">
                        <x-input.button :label="__('Bestätigen und einschalten')" />
                    </div>
                </form>

                <form method="post" action="{{ route('two-factor.discard') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700 dark:hover:text-gray-300">
                        {{ __('Abbrechen') }}
                    </button>
                </form>
            </div>
        </div>

    @else
        {{-- Aus --}}
        <form method="post" action="{{ route('two-factor.begin') }}" class="mt-6 space-y-3">
            @csrf
            {{-- Without an address there is no code by mail: the password instead. --}}
            @unless ($user->email)
                <x-input.feldname for="begin_password" :value="__('Kennwort')" />
                <x-input.text id="begin_password" feld="password" bag="zweiteStufe" name="password" type="password" class="mt-1.5 block w-full" autocomplete="current-password" />
                <x-input.fehler feld="password" bag="zweiteStufe" />
            @endunless
            <x-input.button :label="__('Einrichten')" />
        </form>
    @endif
</section>
