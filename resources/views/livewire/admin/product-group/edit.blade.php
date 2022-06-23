<span>
    <x-loading-spinner></x-loading-spinner>
    <x-button wire:click="openModal" >
        {{ __('Edit') }}
    </x-button>

    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ __('Edit Product Group') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="updateProductGroup" />

                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-select  wire:model.defer="currency_code" id="currency_code" name="currency_code" class="mt-1 block w-3/4" >
                    <option></option>
                    @foreach ($currencies as $currency)
                        <option value="{{$currency->code}}">{{$currency->name}}</option>
                    @endforeach
                </x-select>
                <x-input-error for="currency_code" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showModal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="updateProductGroup" wire:loading.attr="disabled">
                {{ __('Update') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

</span>
