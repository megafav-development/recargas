
<div>
    <x-loading-spinner></x-loading-spinner>
    <div class="mt-5">
        <x-button wire:click="openCreateUserModal" wire:loading.attr="disabled">
            {{ __('New User') }}
        </x-button>
    </div>

    <!-- Delete User Confirmation Modal -->
    <x-dialog-modal wire:model="creatingUser">
        <x-slot name="title">
            {{ __('Create User') }}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                <x-input type="text" class="mt-1 block w-3/4"
                            placeholder="{{ __('Name') }}"
                            x-ref="name"
                            wire:model.defer="name"
                            wire:keydown.enter="createUser" />

                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="mt-4" x-data="{}">
                <x-input type="email" class="mt-1 block w-3/4"
                            placeholder="{{ __('Email') }}"
                            x-ref="email"
                            wire:model.defer="email"
                            wire:keydown.enter="createUser" />

                <x-input-error for="email" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-select wire:model.defer="role" id="role" name="role" class="mt-1 block w-3/4" >
                    <option></option>
                    @foreach ($roles as $key => $role)
                        <option value="{{$key}}"> {{ __($role) }} </option>
                    @endforeach
                </x-select>
                <x-input-error for="role" class="mt-2" />
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('creatingUser')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createUser" wire:loading.attr="disabled">
                {{ __('Create User') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
