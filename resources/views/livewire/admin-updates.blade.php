@use('App\Support\LocalTime')
@use('App\Support\Updates')
<div class="p-3 sm:p-5 space-y-4">
    <x-page.head :title="__('Aktualisierung')"
        :description="__('Neue Versionen von DokuVault: Bescheid geben oder von selbst installieren.')" />

<x-demo-locked class="space-y-4">
    {{-- What runs, what is there, what happened last --}}
    <x-panel>
        <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-3">
            <div>
                <dt class="text-gray-500 dark:text-gray-400">{{ __('Installiert') }}</dt>
                <dd class="mt-0.5 text-lg text-gray-900 dark:text-gray-100">{{ $current }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">{{ __('Neueste Version') }}</dt>
                <dd class="mt-0.5 text-lg text-gray-900 dark:text-gray-100">{{ $available ?? ($latest['checked_at'] ? $current : '—') }}</dd>
                <dd class="text-xs text-gray-500 dark:text-gray-400">
                    @if ($available && $latest['url'])
                        <a href="{{ $latest['url'] }}" target="_blank" rel="noopener noreferrer" class="text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Was ist neu?') }}</a>
                    @elseif ($latest['checked_at'])
                        {{ __('zuletzt geprüft :wann', ['wann' => LocalTime::display($latest['checked_at'])]) }}
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">{{ __('Letztes Update') }}</dt>
                <dd class="mt-0.5 text-lg text-gray-900 dark:text-gray-100">{{ $last['version'] ?? '—' }}</dd>
                @if ($last)
                    <dd class="text-xs text-gray-500 dark:text-gray-400">{{ LocalTime::display($last['at']) }}</dd>
                @endif
            </div>
        </dl>

        @if ($latest['error'])
            <x-banner class="mt-4">{{ __('GitHub war nicht erreichbar: :fehler', ['fehler' => $latest['error']]) }}</x-banner>
        @endif

        @if ($last && $last['result'] === null)
            <p class="mt-4 text-sm text-gray-700 dark:text-gray-300">
                {{ $last['at']->lt(now()->subHours(2))
                    ? __('Das Update auf :version wurde begonnen, aber nicht abgeschlossen. Bitte auf dem Server nachsehen.', ['version' => $last['version']])
                    : __('Das Update auf :version läuft. Das dauert ein paar Minuten.', ['version' => $last['version']]) }}
            </p>
        @elseif ($last && $last['result'] !== 'ok')
            <x-banner class="mt-4">
                {{ __('Update auf :version', ['version' => $last['version']]) }}: {{ __(Updates::RESULTS[$last['result']] ?? Updates::RESULTS['broken']) }}
                @if ($last['log'] !== '')
                    <details class="mt-2">
                        <summary class="cursor-pointer">{{ __('Protokoll anzeigen') }}</summary>
                        <pre class="mt-2 max-h-64 overflow-auto whitespace-pre-wrap break-words font-mono text-xs">{{ $last['log'] }}</pre>
                    </details>
                @endif
            </x-banner>
        @endif

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <x-input.button type="button" color="gray" wire:click="check" wire:loading.attr="disabled" :label="__('Jetzt prüfen')" />
            @if ($available && $canInstall)
                <x-input.button type="button" wire:click="install" wire:loading.attr="disabled"
                    :disabled="! $runnerSeen || $requested" :label="__('Jetzt aktualisieren')" />
            @endif
            @if ($requested)
                <span role="status" class="text-sm text-gray-500 dark:text-gray-400">{{ __('Das Update startet innerhalb einer Minute.') }}</span>
            @elseif ($latest['checked_at'] && ! $available && ! $latest['error'])
                <span role="status" class="text-sm text-gray-500 dark:text-gray-400">{{ __('DokuVault ist aktuell.') }}</span>
            @endif
        </div>
    </x-panel>

    @if (! $canInstall)
        <x-panel>
            <p class="text-sm text-gray-700 dark:text-gray-300">
                {{ __('Diese Installation kann sich nicht selbst aktualisieren, zum Beispiel weil sie in Docker läuft. Bei einer neuen Version bekommst du Bescheid. Mit Docker holst du sie so:') }}
            </p>
            <code class="mt-2 block overflow-x-auto rounded bg-gray-100 px-3 py-2 font-mono text-xs text-gray-900 dark:bg-gray-900 dark:text-gray-100">git pull &amp;&amp; docker compose up -d --build</code>
        </x-panel>
    @elseif (! $runnerSeen)
        <x-panel>
            <h2 class="text-lg font-CoconPro text-gray-900 dark:text-gray-100">{{ __('Einmal auf dem Server einrichten') }}</h2>
            <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                {{ __('Die Webseite darf ihren eigenen Programmcode nicht ändern. Das Installieren übernimmt ein Cronjob, der noch fehlt. Diesen Befehl einmal als root ausführen:') }}
            </p>
            <code class="mt-2 block overflow-x-auto whitespace-pre rounded bg-gray-100 px-3 py-2 font-mono text-xs text-gray-900 dark:bg-gray-900 dark:text-gray-100">echo '* * * * * root cd {{ base_path() }} &amp;&amp; ./update.sh &gt;&gt; /var/log/dokuvault-update.log 2&gt;&amp;1' &gt; /etc/cron.d/dokuvault-update</code>
        </x-panel>
    @endif

    <form wire:submit="save">
        <x-panel>
            <div class="grid gap-4 sm:grid-cols-[3fr_2fr_3fr]">
                <div>
                    <x-input.label for="update-mode" :value="__('Neue Versionen')" />
                    <x-input.select id="update-mode" name="mode" wire:model.live="mode" class="mt-1 w-full">
                        @foreach (Updates::MODES as $value => $label)
                            @continue($value === 'auto' && ! $canInstall)
                            <option value="{{ $value }}">{{ __($label) }}</option>
                        @endforeach
                    </x-input.select>
                    <x-input.fehler feld="mode" />
                </div>
                <div>
                    <x-input.label for="update-time" :value="__('Uhrzeit').' ('.LocalTime::zone().')'" />
                    <x-input.field id="update-time" type="time" wire:model="time" :disabled="$mode !== 'auto'" class="mt-1 w-full disabled:opacity-50 dark:scheme-dark" />
                    <x-input.fehler feld="time" />
                </div>
                <div>
                    <x-input.label for="update-mail" :value="__('Benachrichtigung an')" />
                    <x-input.field id="update-mail" type="email" wire:model="mail" class="mt-1 w-full" placeholder="it@firma.de" />
                    <x-input.fehler feld="mail" />
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                {{ __('Vor jedem Update wird DokuVault gesichert, danach ist es kurz nicht erreichbar. Eine Mail kommt, wenn es nur Bescheid geben soll und eine neue Version da ist, und wenn ein Update fehlschlägt.') }}
            </p>
            <div class="mt-4 flex justify-end">
                <x-input.button :label="__('Speichern')" />
            </div>
        </x-panel>
    </form>
</x-demo-locked>
</div>
