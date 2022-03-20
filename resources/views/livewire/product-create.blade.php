
<div>
    <div class="mt-5">
        <x-jet-button wire:click="openCreateProductModal" wire:loading.attr="disabled">
            {{ __('New Product') }}
        </x-jet-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-jet-dialog-modal wire:model="creatingProduct">
        <x-slot name="title">
            {{ __('Create Product') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-jet-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createProduct" />

                <x-jet-input-error for="name" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-jet-secondary-button wire:click="$toggle('creatingProduct')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-jet-secondary-button>

            <x-jet-button class="ml-3" wire:click="createProduct" wire:loading.attr="disabled">
                {{ __('Create Product') }}
            </x-jet-button>
        </x-slot>
    </x-jet-dialog-modal>
</div>
