
<div>
    <div class="mt-5">
        <x-jet-button wire:click="openCreateEmployeeModal" wire:loading.attr="disabled">
            {{ __('New Employee') }}
        </x-jet-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-jet-dialog-modal wire:model="creatingEmployee">
        <x-slot name="title">
            {{ __('Create Employee') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-jet-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createEmployee" />

                <x-jet-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-jet-input type="email" class="mt-1 block w-3/4"
                            placeholder="{{ __('Email') }}"
                            x-ref="email"
                            wire:model.defer="email"
                            wire:keydown.enter="createEmployee" />

                <x-jet-input-error for="email" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-jet-secondary-button wire:click="$toggle('creatingEmployee')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-jet-secondary-button>

            <x-jet-button class="ml-3" wire:click="createEmployee" wire:loading.attr="disabled">
                {{ __('Create Employee') }}
            </x-jet-button>
        </x-slot>
    </x-jet-dialog-modal>
</div>
