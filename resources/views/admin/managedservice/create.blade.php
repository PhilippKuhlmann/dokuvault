<x-admin-layout>
    <x-create.main :header="__('Neue Leistung')" action="{{ route('admin.managedservice.store') }}">

        <x-create.singlerow :label="__('Name')" name="name" />
        <x-create.singlerow :label="__('Beschreibung')" name="description" />

    </x-create.main>
</x-admin-layout>
