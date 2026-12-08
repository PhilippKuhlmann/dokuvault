@props(['name', 'title', 'action' => null, 'primary' => false, 'open' => false])

{{--
    A card in the right column of the profile: title, current state in a
    line, and one button. The form behind the button opens inside the card
    (profileSections in resources/js/alpine/komponenten.js), one card at a
    time.

    body: shown always, under the head (the list of passkeys).
    Without an action the default slot sits on the right of the head (a switch).
--}}
<div data-row="{{ $name }}" id="{{ $name }}" class="scroll-mt-24 rounded-lg border border-chathams-blue-200 bg-white shadow-xs dark:border-gray-700 dark:bg-gray-800">
    <div class="flex items-center justify-between gap-4 px-5 py-4">
        <div class="min-w-0">
            <h2 class="text-[15px] font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h2>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $summary }}</p>
        </div>

        @if ($action)
            <button type="button" aria-controls="panel-{{ $name }}"
                aria-expanded="{{ $open ? 'true' : 'false' }}"
                x-bind:aria-expanded="is('{{ $name }}')"
                x-on:click="toggle('{{ $name }}')"
                @class([
                    'inline-flex shrink-0 items-center gap-1 rounded-md px-2.5 py-1.5 text-xs font-semibold transition-colors',
                    'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cerulean-500',
                    'bg-cerulean-600 text-white hover:bg-cerulean-700' => $primary,
                    'border border-chathams-blue-200 bg-white text-gray-700 hover:bg-chathams-blue-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600' => ! $primary,
                ])>
                <span x-show="! is('{{ $name }}')" @if ($open) x-cloak @endif class="inline-flex items-center gap-1">
                    @if ($primary)
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
                    @endif
                    {{ $action }}
                </span>
                <span x-show="is('{{ $name }}')" @unless ($open) x-cloak @endunless>{{ __('Schließen') }}</span>
            </button>
        @else
            <div class="shrink-0">{{ $slot }}</div>
        @endif
    </div>

    @isset($body)
        <div class="px-5 pb-4">{{ $body }}</div>
    @endisset

    @if ($action)
        <div id="panel-{{ $name }}" x-show="is('{{ $name }}')" @unless ($open) x-cloak @endunless
            class="border-t border-chathams-blue-100 px-5 py-5 dark:border-gray-700">
            <div class="max-w-xl">{{ $slot }}</div>
        </div>
    @endif
</div>
