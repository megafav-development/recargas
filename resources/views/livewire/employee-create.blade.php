
<div>
    <div class="mt-5">
        <x-button wire:click="openCreateEmployeeModal" wire:loading.attr="disabled">
            {{ __('New Employee') }}
        </x-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-dialog-modal style="top:auto" wire:model="creatingEmployee">
        <x-slot name="title">
            {{ __('Create Employee') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createEmployee" />

                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="email" class="mt-1 block w-3/4"
                            placeholder="{{ __('Email') }}"
                            x-ref="email"
                            wire:model.defer="email"
                            wire:keydown.enter="createEmployee" />

                <x-input-error for="email" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('creatingEmployee')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createEmployee" wire:loading.attr="disabled">
                {{ __('Create Employee') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
