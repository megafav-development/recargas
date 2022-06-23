<span >
    <x-loading-spinner></x-loading-spinner>

    <x-secondary-button wire:click="openModal" >{{__('Edit')}}</x-secondary-button>

    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ __('Edit product cost') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Amount') }}"
                            x-ref="amount"
                            wire:model.defer="amount"
                            wire:keydown.enter="editCost" />

                <x-input-error for="amount" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="is_active" value="{{ __('Is active') }}" />
                <x-checkbox wire:model.defer="is_active" name="is_active" id="is_active" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showModal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="editCost" wire:loading.attr="disabled">
                {{ __('Update') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

</span>

