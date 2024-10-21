<span>
    <x-loading-spinner></x-loading-spinner>
    <x-button wire:click="openModal">
        {{ __('Credits') }}
    </x-button>

    <x-dialog-modal maxWidth="80" wire:model.live="showModal">

        <x-slot name="title">
            {{ __('Credits') }}
        </x-slot>

        <x-slot name="content">
            @livewire('admin.tables.merchant-credit-table', ['merchant_id' => $merchant->id])
        </x-slot>

        <x-slot name="footer">

        </x-slot>

    </x-dialog-modal>
</span>
