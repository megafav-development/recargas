<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            @livewire('admin.user-create')

            <x-section-border />

            @livewire('admin.tables.user-table')

        </div>
    </div>


</x-admin-layout>
