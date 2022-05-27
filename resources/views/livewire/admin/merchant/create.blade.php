
<div>
    <x-loading-spinner></x-loading-spinner>
    <div class="mt-5">
        <x-button wire:click="openCreateMerchantModal" wire:loading.attr="disabled">
            {{ __('New Merchant') }}
        </x-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-dialog-modal wire:model="creatingMerchant">
        <x-slot name="title">
            {{ __('Create Merchant') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createMerchant" />

                <x-input-error for="name" class="mt-2" />
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('creatingMerchant')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createMerchant" wire:loading.attr="disabled">
                {{ __('Create Merchant') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
