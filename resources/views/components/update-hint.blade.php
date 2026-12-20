{{-- Admin dashboard: a newer version is there. Same line as x-backup-zustand,
     only shown while there is something to do. --}}
@php
    $version = \App\Support\Updates::mode() === 'off' ? null : \App\Support\Updates::available();
@endphp
@if ($version)
    <div {{ $attributes->class(['flex h-14 items-center gap-3 rounded-xl border border-cerulean-300 bg-white px-4 shadow-xs dark:border-cerulean-700 dark:bg-gray-800']) }}>
        <span class="h-3 w-3 shrink-0 rounded-full bg-cerulean-500"></span>
        <div class="min-w-0 flex-1 truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('DokuVault :version ist verfügbar', ['version' => $version]) }}</div>
        <a href="{{ route('admin.updates') }}" class="shrink-0 text-sm text-cerulean-600 hover:underline dark:text-cerulean-400">{{ __('Aktualisierung') }}</a>
    </div>
@endif
