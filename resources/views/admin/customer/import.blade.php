{{--
    Admin › Kunden › Importieren: eine Exportdatei als neuer Kunde (ADR-0012).
    Ein gewoehnliches Formular, kein Livewire - Livewire nimmt temporaere
    Dateien nur bis 12 MB an, ein Kunde mit Dateien ist schnell groesser.
--}}
@php
    // "32M" from php.ini reads as "32 MB".
    $grenze = preg_replace(['/^(\d+)K$/i', '/^(\d+)M$/i', '/^(\d+)G$/i'], ['$1 KB', '$1 MB', '$1 GB'], (string) ini_get('upload_max_filesize'));
@endphp

<x-admin-layout>
    <x-create.main :header="__('Kunde importieren')" :labelsubmit="__('Importieren')" action="{{ route('admin.customer.import.store') }}">

        <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
            {{ __('Die Exportdatei kommt als neuer Kunde herein – mit Geräten, Zugangsdaten, Dateien und Checklisten. Ein vorhandener Kunde wird nicht überschrieben. Kunden-Logins, Agents und das Protokoll reisen nicht mit.') }}
        </p>

        <div class="mt-4 flex flex-col">
            <x-input.label for="archive" :value="__('Exportdatei')" />
            <x-input.file id="archive" name="archive" accept=".zip,application/zip" required class="mt-1 w-full" />
            <span class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Höchstens :groesse. Größere Exporte über die Konsole: php artisan customer:import', ['groesse' => $grenze]) }}</span>
        </div>

        <x-create.singlerow :label="__('Passwort des Exports')" name="password" type="password" class="mt-4" />

        <x-create.singlerow :label="__('Name (leer: wie im Export)')" name="name" class="mt-4" />

    </x-create.main>
</x-admin-layout>
