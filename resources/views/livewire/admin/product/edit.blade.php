<div>
    <x-loading-spinner></x-loading-spinner>
    <x-form-section2 submit="updateProduct">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input wire:model.defer="name" id="name" type="text" class="mt-1 block w-full" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="code" value="{{ __('Code') }}" />
                <x-input wire:model.defer="code" id="code" type="text" class="mt-1 block w-full"/>
                <x-input-error for="code" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="is_active" value="{{ __('Active') }}" />
                <x-checkbox wire:model.defer="is_active" name="is_active" id="is_active" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="default_cost" value="{{ __('Default cost') }}" />
                <x-input readonly wire:model.defer="default_cost" id="default_cost" type="text" class="mt-1 block w-full bg-gray-300"/>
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
