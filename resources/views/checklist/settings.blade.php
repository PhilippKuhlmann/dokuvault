<x-app-layout :$customer>
    <div class="p-3 sm:p-5 space-y-5">
        <x-page.head :back="route('checklist.index', $customer)" :back-label="__('Checklisten')" :title="__('Checklisten einrichten')"
            :description="__('Was der Kunde im Formular auswählen kann und welche Schritte die Listen für diesen Kunden enthalten.')" />

        <livewire:checklist-settings :customer="$customer" />
    </div>
</x-app-layout>
