<div>
    <x-form-section2 submit="updateSettings">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="orders_per_employee" value="{{ __('Orders Per Employee') }}" />
                <x-input wire:model.lazy="orders_per_employee" id="orders_per_employee" type="text" class="mt-1 block w-full" />
                <x-input-error for="orders_per_employee" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="actions">
            <x-action-message class="mr-3" on="saved">
                {{ __('Updated.') }}
            </x-action-message>

            <x-button>
                {{ __('Update') }}
            </x-button>
        </x-slot>

    </x-form-section2>

</div>
