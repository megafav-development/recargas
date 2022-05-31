<x-employee-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order') . ' ' . $order->id }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            @livewire('employee.order.edit', ['order' => $order])

        </div>
    </div>

</x-employee-layout>
