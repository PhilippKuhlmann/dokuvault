<x-app-layout :$customer>
    <div class="p-3 sm:p-5 space-y-5">
        <x-page.head :back="route('checklist.index', $customer)" :back-label="__('Checklisten')" :title="__('Neuen Mitarbeiter melden')" />

        <livewire:onboarding-form :customer="$customer" />
    </div>
</x-app-layout>
