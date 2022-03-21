
<div>
    <div class="mt-5">
        <x-button wire:click="openCreateReceiptTypeModal" wire:loading.attr="disabled">
            {{ __('New Receipt Type') }}
        </x-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-dialog-modal style="top:auto" wire:model="creatingReceiptType">
        <x-slot name="title">
            {{ __('Create Receipt Type') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createReceiptType" />

                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Label') }}"
                            x-ref="label"
                            wire:model.defer="label"
                            wire:keydown.enter="createReceiptType" />

                <x-input-error for="label" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('creatingReceiptType')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createReceiptType" wire:loading.attr="disabled">
                {{ __('Create Receipt Type') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
