
<div>
    <div class="mt-5">
        <x-button wire:click="openCreateProductModal" wire:loading.attr="disabled">
            {{ __('New Product') }}
        </x-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-dialog-modal wire:model="creatingProduct">
        <x-slot name="title">
            {{ __('Create Product') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createProduct" />

                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Code') }}"
                            x-ref="code"
                            wire:model.defer="code"
                            wire:keydown.enter="createProduct" />

                <x-input-error for="code" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Price') }}"
                            x-ref="price"
                            wire:model.defer="price"
                            wire:keydown.enter="createProduct" />

                <x-input-error for="price" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Cost') }}"
                            x-ref="cost"
                            wire:model.defer="cost"
                            wire:keydown.enter="createProduct" />

                <x-input-error for="cost" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('creatingProduct')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createProduct" wire:loading.attr="disabled">
                {{ __('Create Product') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
