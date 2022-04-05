<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product_group->name }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            <div class="mb-2" >
                @livewire('admin.edit-product-group', ['product_group' => $product_group])

                @livewire('admin.product-create', ['product_group_id' => $product_group->id ])
            </div>

            <x-section-border />

            @livewire('admin.tables.product-table', ['product_group_id' => $product_group->id ])

        </div>
    </div>


</x-admin-layout>
