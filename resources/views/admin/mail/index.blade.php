<x-admin-layout>
    <div class="p-3 sm:p-5 space-y-6">
        <x-page.title>{{ __('Mail') }}</x-page.title>

<x-demo-locked class="space-y-6">
        @if (session('success'))
            <x-banner tone="success" class="max-w-3xl">
                {{ session('success') }}
            </x-banner>
        @endif

        <x-input.fehlerliste class="max-w-3xl" />

        <x-panel class="max-w-3xl">
        <form method="POST" action="{{ route('admin.mail.update') }}">
            @csrf
            @method('PATCH')

            <div class="text-xl font-CoconPro text-gray-900 dark:text-gray-100 mb-1">{{ __('Mailversand') }}</div>
            <p class="mb-5 text-sm text-gray-500 dark:text-gray-400">
                {{ __('Über diesen Server gehen Einladungen und Links zum Zurücksetzen von Kennwörtern hinaus. Bleibt der Server leer, gelten die Werte aus der Umgebung.') }}
            </p>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <x-input.label for="mail_host" :value="__('Server')" />
                    <x-input.field id="mail_host" name="mail_host" class="mt-1 w-full"
                        value="{{ old('mail_host', $host) }}" placeholder="smtp.example.com" />
                    <x-input.fehler feld="mail_host" class="mt-1" />
                    @unless ($host)
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('Zurzeit aus der Umgebung:') }} {{ $ausUmgebung['host'] ?: '—' }}:{{ $ausUmgebung['port'] ?: '—' }}
                        </p>
                    @endunless
                </div>

                <div>
                    <x-input.label for="mail_port" :value="__('Port')" />
                    <x-input.field id="mail_port" name="mail_port" type="number" class="mt-1 w-full"
                        value="{{ old('mail_port', $port) }}" placeholder="587" />
                    <x-input.fehler feld="mail_port" class="mt-1" />
                </div>

                <div>
                    <x-input.label for="mail_encryption" :value="__('Verschlüsselung')" />
                    <x-input.select id="mail_encryption" name="mail_encryption" class="mt-1 w-full">
                        {{-- Die üblichen zwei plus "ohne". Mehr kennt der
                             Mailer nicht, und eine freie Eingabe hier wäre nur
                             eine Fehlerquelle. --}}
                        @foreach (['tls' => 'STARTTLS (587)', 'ssl' => 'SSL/TLS (465)', '' => __('Ohne')] as $wert => $beschriftung)
                            <option value="{{ $wert }}" @selected(old('mail_encryption', $encryption) === $wert)>{{ $beschriftung }}</option>
                        @endforeach
                    </x-input.select>
                    <x-input.fehler feld="mail_encryption" class="mt-1" />
                </div>

                <div class="sm:col-span-2">
                    <x-input.label for="mail_username" :value="__('Benutzername')" />
                    <x-input.field id="mail_username" name="mail_username" class="mt-1 w-full"
                        value="{{ old('mail_username', $username) }}" autocomplete="off" />
                    <x-input.fehler feld="mail_username" class="mt-1" />
                </div>

                <div class="sm:col-span-3">
                    <x-input.label for="mail_password" :value="__('Kennwort')" />
                    <x-input.field id="mail_password" name="mail_password" type="password" class="mt-1 w-full"
                        autocomplete="new-password"
                        placeholder="{{ $hatKennwort ? __('unverändert lassen') : '' }}" />
                    <x-input.fehler feld="mail_password" class="mt-1" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        @if ($hatKennwort)
                            {{-- Es geht nie wieder hinaus - nur die Auskunft, dass eines da ist. --}}
                            {{ __('Ein Kennwort ist hinterlegt. Leer lassen heißt: unverändert.') }}
                        @else
                            {{ __('Wird verschlüsselt abgelegt.') }}
                        @endif
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <x-input.label for="mail_from_address" :value="__('Absenderadresse')" />
                    <x-input.field id="mail_from_address" name="mail_from_address" type="email" class="mt-1 w-full"
                        value="{{ old('mail_from_address', $from_address) }}" placeholder="{{ $ausUmgebung['from'] }}" />
                    <x-input.fehler feld="mail_from_address" class="mt-1" />
                </div>

                <div>
                    <x-input.label for="mail_from_name" :value="__('Absendername')" />
                    <x-input.field id="mail_from_name" name="mail_from_name" class="mt-1 w-full"
                        value="{{ old('mail_from_name', $from_name) }}" placeholder="{{ \App\Models\Setting::appName() }}" />
                    <x-input.fehler feld="mail_from_name" class="mt-1" />
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <x-input.button :label="__('Speichern')" />
            </div>
        </form>
        </x-panel>

        @if ($hatKennwort)
            <form method="POST" action="{{ route('admin.mail.password') }}" class="max-w-3xl">
                @csrf
                @method('delete')
                <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700 dark:hover:text-gray-300">
                    {{ __('Hinterlegtes Kennwort entfernen') }}
                </button>
            </form>
        @endif

        {{-- Ohne diese Probe erfährt ein Administrator erst dann, dass die
             Zugangsdaten nicht stimmen, wenn ein Benutzer auf seine Einladung
             wartet. --}}
        <x-panel class="max-w-3xl">
        <form method="POST" action="{{ route('admin.mail.test') }}">
            @csrf

            <div class="text-xl font-CoconPro text-gray-900 dark:text-gray-100 mb-1">{{ __('Probe') }}</div>
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                {{ __('Verschickt eine Nachricht mit den gespeicherten Einstellungen. Meldet der Server einen Fehler, steht er hier.') }}
            </p>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="grow">
                    <x-input.label for="test_an" :value="__('Empfänger')" />
                    <x-input.field id="test_an" name="test_an" type="email" class="mt-1 w-full"
                        value="{{ old('test_an', auth()->user()->email) }}" />
                </div>
                <x-input.button size="feld" color="gray" :label="__('Testmail senden')" />
            </div>

            <x-input.fehler feld="test_an" class="mt-2" />
        </form>
        </x-panel>
</x-demo-locked>
    </div>
</x-admin-layout>
