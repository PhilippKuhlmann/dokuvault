@props([
    'title' => ''
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title : \App\Models\Setting::appName() }}</title>
    <x-favicon />

    <script nonce="{{ $cspNonce ?? '' }}">
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="antialiased font-DINPro bg-gray-100 dark:bg-gray-900"
    x-data="seitenlayout">

    @include('layouts.navigation')
    @include('layouts.aside')

    {{-- lg:ml-64 ist der Standard (ausgeklappt) - so steht schon vor Alpine
         das Richtige da, kein Flackern. Eingeklappt überschreibt es lg:ml-0!. --}}
    <div class="mt-16 lg:ml-64" x-bind:class="{ 'lg:ml-0!': menuEin }">
        <x-demobanner />

        {{-- Archiviert: lesbar, aber nicht mehr bearbeitbar - ohne den Satz
             suchte man den verschwundenen Stift. --}}
        @if ($customer instanceof \App\Models\Customer && $customer->isArchived())
            <div class="mx-3 mt-3 flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200" role="status">
                <x-svg.archive class="h-4 w-4 shrink-0" />
                <span>{{ __('Archiviert am :datum – nur lesen. Wieder aktivieren unter Admin › Kunden › Archiv.', ['datum' => $customer->archived_at->format('d.m.Y')]) }}</span>
            </div>
        @endif
    </div>

    <main class="lg:ml-64" x-bind:class="{ 'lg:ml-0!': menuEin }">
        {{ $slot }}
    </main>

    @include('layouts._skeletons')
    @include('layouts.success')
    @include('layouts.warnung')
    @include('layouts.errors')

    <x-befehlspalette :customer="$customer ?? null" />
    <x-keyboard />

    @livewireScriptConfig
</body>

</html>
