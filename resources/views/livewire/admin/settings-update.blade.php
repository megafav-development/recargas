<x-form-section submit="updateSettings">
    <x-loading-spinner></x-loading-spinner>
    <x-slot name="title">
        {{ __('Ordenes por empleado a asignar') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Cantidad de ordenes asignadas en cada ejecución del proceso de asignación de órdenes') }}
    </x-slot>

    <x-slot name="form">

        <div class="col-span-6 sm:col-span-4">
            <x-label for="orders_per_employee" value="{{ __('Ordenes por empleado a asignar') }}" />
            <x-input id="orders_per_employee" type="text" class="mt-1 block w-full" wire:model.defer="orders_per_employee" />
            <x-input-error for="orders_per_employee" class="mt-2" />
        </div>

    </x-slot>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Updated.') }}
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="photo">
            {{ __('Update') }}
        </x-button>
    </x-slot>

</x-form-section>
