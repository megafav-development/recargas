
<div>
    <div class="mt-5">
        <x-jet-button wire:click="openCreateMerchantModal" wire:loading.attr="disabled">
            {{ __('New Merchant') }}
        </x-jet-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-jet-dialog-modal wire:model="creatingMerchant">
        <x-slot name="title">
            {{ __('Create Merchant') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-jet-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createMerchant" />

                <x-jet-input-error for="name" class="mt-2" />
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-jet-secondary-button wire:click="$toggle('creatingMerchant')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-jet-secondary-button>

            <x-jet-button class="ml-3" wire:click="createMerchant" wire:loading.attr="disabled">
                {{ __('Create Merchant') }}
            </x-jet-button>
        </x-slot>
    </x-jet-dialog-modal>
</div>
