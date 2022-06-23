<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }} {{$product->name}}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">


            @livewire('admin.product.edit', ['product' => $product])

            <x-section-border></x-section-border>

            @livewire('admin.product.product-costs', ['product' => $product])

            <div class="mt-5" >
                @livewire('admin.product.create-product-cost', ['product' => $product])
            </div>

        </div>
    </div>
</x-admin-layout>
