{{-- The head of the three Auto-Doku pages: title, the https warning and
     the message of the last action. Moving between the pages is the
     sidebar's job - tabs here only repeated it. --}}
@php
    $titel = [
        'agenten' => __('Agenten'),
        'funde' => __('Neu gefunden'),
        'tokens' => __('Token & Installation'),
    ][$seite];
@endphp

<x-page.title>
        {{ __('Auto-Doku') }} <span class="text-gray-400 dark:text-gray-500">·</span> {{ $titel }}
</x-page.title>

{{-- Agents refuse a plain-http address (except localhost): they run as
     SYSTEM/root and apply updates from it. Say so before anyone
     installs one and wonders why it will not start. --}}
@unless (str_starts_with((string) config('app.url'), 'https://') || preg_match('#^http://(localhost|127\.0\.0\.1)([:/]|$)#', (string) config('app.url')))
    <x-banner>
        {{ __('DokuVault ist unter :url ohne https erreichbar. Agenten laufen mit Administratorrechten und holen Updates von dieser Adresse – sie verweigern deshalb eine http-Adresse. Richten Sie https ein und tragen Sie die Adresse als APP_URL ein.', ['url' => config('app.url')]) }}
    </x-banner>
@endunless

@if (session('success'))
    <x-banner tone="success">{{ session('success') }}</x-banner>
@endif
