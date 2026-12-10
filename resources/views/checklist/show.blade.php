<x-app-layout :$customer>
    <div class="p-3 sm:p-5 space-y-5">
        <x-page.head :back="route('checklist.index', $customer)" :back-label="__('Checklisten')">
            <x-slot:title>
                <span class="flex items-center gap-3">
                    @include('checklist._type', ['type' => $checklist->type])
                    {{ $checklist->fullName() }}
                </span>
            </x-slot>
            @can('checklist_manage')
                <x-loeschdialog :url="route('checklist.destroy', [$customer, $checklist])"
                    :frage="__('Checkliste in den Papierkorb verschieben?')"
                    :hinweis="__('Es landet im Papierkorb und lässt sich von dort wiederherstellen.')">
                    <x-slot:ausloeser>
                        <x-input.button type="button" color="gray" x-on:click="offen = true" :label="__('Löschen')" />
                    </x-slot:ausloeser>
                </x-loeschdialog>
            @endcan
        </x-page.head>

        <livewire:checklist-progress :customer="$customer" :checklist="$checklist" />
    </div>
</x-app-layout>
