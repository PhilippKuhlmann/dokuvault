<section class="flex flex-col items-end">

    {{-- Errors of an earlier attempt stand here and not only in the dialog:
         after sending, the dialog is closed again, and a message nobody sees
         is none. --}}
    <x-input.fehler feld="password" bag="userDeletion" class="mb-2" />

    {{-- The same confirmation as everywhere else (x-loeschdialog). --}}
    <x-loeschdialog :url="route('profile.destroy')"
        :frage="__('Konto wirklich löschen?')"
        :hinweis="__('Der Zugang wird endgültig entfernt. Zur Sicherheit bitte das eigene Kennwort eingeben.')"
        :bestaetigen="__('Konto löschen')">

        <x-slot:ausloeser>
            <button type="button" x-on:click="offen = true"
                class="inline-flex items-center gap-1.5 rounded-md border border-red-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50
                       focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500
                       dark:border-red-800 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-red-950/40">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" /></svg>
                {{ __('Löschen …') }}
            </button>
        </x-slot:ausloeser>

        <x-slot:felder>
            <x-input.feldname for="konto_loeschen_kennwort" :value="__('Kennwort')" />
            <x-input.text id="konto_loeschen_kennwort" feld="password" bag="userDeletion" name="password" type="password"
                autocomplete="current-password" class="mt-1.5 block w-full" />
        </x-slot:felder>
    </x-loeschdialog>
</section>
