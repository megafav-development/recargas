<x-employee-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            @livewire('employee.update-profile-information-form')

            <x-section-border />

            <div class="mt-10 sm:mt-0">
                @livewire('employee.update-password-form')
            </div>

            <x-section-border />

            <div class="mt-10 sm:mt-0">
                @livewire('employee.two-factor-authentication-form')
            </div>

            <x-section-border />

        </div>
    </div>
</x-employee-layout>
