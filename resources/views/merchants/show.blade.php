<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $merchant->name }}
        </h2>
    </x-slot>

    <div>

        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            <div class="mb-2" >
                @livewire('merchant-orders', ['merchant' => $merchant])
                @livewire('merchant-credits', ['merchant' => $merchant])
                @livewire('merchant-reset-api-key', ['merchant' => $merchant])
                @livewire('merchant-product-manage', ['merchant' => $merchant])
                @livewire('merchant-add-credit', ['merchant' => $merchant])
                @livewire('merchant-employee-manage', ['merchant' => $merchant])
            </div>

            @livewire('merchant-update', ['merchant' => $merchant])
        </div>
    </div>
</x-app-layout>
