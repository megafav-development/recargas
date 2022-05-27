<span>

    <x-loading-spinner></x-loading-spinner>

    <x-button wire:click="openCreditModal" >
        {{ __('Add Credit') }}
    </x-button>

    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ __('Add Credit') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Amount') }}"
                            x-ref="amount"
                            wire:model.defer="amount"
                            wire:keydown.enter="addCredit" />

                <x-input-error for="amount" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Link') }}"
                            x-ref="link"
                            wire:model.defer="link"
                            wire:keydown.enter="addCredit" />

                <x-input-error for="link" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Description') }}"
                            x-ref="description"
                            wire:model.defer="description"
                            wire:keydown.enter="addCredit" />

                <x-input-error for="description" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Reference code') }}"
                            x-ref="reference_code"
                            wire:model.defer="reference_code"
                            wire:keydown.enter="addCredit" />

                <x-input-error for="reference_code" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-select  wire:model.defer="receipt_type" id="receipt_type" name="receipt_type" class="mt-1 block w-3/4" >
                    <option></option>
                    @foreach ($receipt_types as $receipt_type)
                        <option value="{{$receipt_type->id}}">{{$receipt_type->label}}</option>
                    @endforeach
                </x-select>
                <x-input-error for="receipt_type" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showModal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="addCredit" wire:loading.attr="disabled">
                {{ __('Add credit') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

</span>
