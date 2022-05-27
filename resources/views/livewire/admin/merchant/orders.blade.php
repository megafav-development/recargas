<span>
    <x-loading-spinner></x-loading-spinner>
    <x-button wire:click="openModal">
        {{ __('Orders') }}
    </x-button>

    <x-dialog-modal maxWidth="80" wire:model="showModal">

        <x-slot name="title">
            {{ __('Orders') }}
        </x-slot>

        <x-slot name="content">
            @livewire('admin.tables.merchant-orders-table', ['merchant_id' => $merchant->id])
        </x-slot>

        <x-slot name="footer">

        </x-slot>

    </x-dialog-modal>
</span>
