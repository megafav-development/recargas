<span>

    <x-loading-spinner></x-loading-spinner>

    <div class="w-full">
        <x-button class="right-0" wire:click="openCostModal" >
            {{ __('Create Cost') }}
        </x-button>
    </div>


    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ __('New product cost') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Amount') }}"
                            x-ref="amount"
                            wire:model.defer="amount"
                            wire:keydown.enter="createCost" />

                <x-input-error for="amount" class="mt-2" />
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

            <x-button class="ml-3" wire:click="createCost" wire:loading.attr="disabled">
                {{ __('Create cost') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

</span>
