{{-- A card of the profile (x-profile.card) with the switch on the right: nothing to open, one click. --}}
<x-profile.card name="benachrichtigungen" :title="__('Ablauf-Mails')">
    <x-slot:summary>
        @if (! auth()->user()->email)
            {{ __('Dafür braucht Ihr Zugang eine Mailadresse.') }}
        @elseif (auth()->user()->customer)
            {{ __('Eine Mail am Morgen, wenn bei :kunde Zertifikate, Domains, Lizenzen oder Garantien bald ablaufen oder abgelaufen sind.', ['kunde' => auth()->user()->customer->name]) }}
        @else
            {{ __('Eine Mail am Morgen, wenn Zertifikate, Domains, Lizenzen oder Garantien bald ablaufen oder abgelaufen sind – über alle Kunden.') }}
        @endif
    </x-slot:summary>

    <label class="relative inline-flex cursor-pointer items-center">
        <input type="checkbox" wire:model.live="enabled" @disabled(! auth()->user()->email) class="peer sr-only">
        <span class="sr-only">{{ __('Ablaufende Einträge per Mail') }}</span>
        <span aria-hidden="true"
            class="h-6 w-11 rounded-full bg-gray-300 transition-colors
                   after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform
                   peer-checked:bg-cerulean-600 peer-checked:after:translate-x-5
                   peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-cerulean-500
                   peer-disabled:cursor-not-allowed peer-disabled:opacity-50
                   dark:bg-gray-600"></span>
    </label>
</x-profile.card>
