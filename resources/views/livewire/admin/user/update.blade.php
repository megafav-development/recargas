<div>
    <x-loading-spinner></x-loading-spinner>
    <x-form-section2 submit="updateUser">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input wire:model.defer="name" id="name" type="text" class="mt-1 block w-full" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input wire:model.defer="email" id="email" type="email" class="mt-1 block w-full"/>
                <x-input-error for="email" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="is_active" value="{{ __('Active') }}" />
                <x-checkbox wire:model.defer="is_active" name="is_active" id="is_active" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="has_2fa" value="{{ __('2FA') }}" />
                @if ($has_2fa)
                    {{ __('Yes') }}
                    <div>
                        <x-danger-button
                            wire:click="$emit('confirmDisable2FA')">
                            {{ __('Disable 2FA') }}
                        </x-danger-button>
                    </div>
                @else
                    <div>{{ __('No') }}</div>
                @endif
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="logged_in" value="{{ __('Logged in') }}" />
                @if ($logged_in)
                    {{ __('Yes') }}
                @else
                    {{ __('No') }}
                @endif
            </div>

            <div class="mt-4">
                <x-label for="role" value="{{ __('Role') }}" />
                <x-select wire:model.defer="role" id="role" name="role" class="mt-1 block w-3/4" >
                    @foreach ($roles as $key => $role)
                        <option value="{{$key}}"> {{ __($role) }} </option>
                    @endforeach
                </x-select>
                <x-input-error for="role" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="created_at" value="{{ __('Created at') }}" />
                <x-input readonly wire:model.defer="created_at" id="created_at" type="text" class="mt-1 block w-full bg-slate-200"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="updated_at" value="{{ __('Updated at') }}" />
                <x-input readonly wire:model.defer="updated_at" id="updated_at" type="text" class="mt-1 block w-full bg-slate-200"/>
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
<script>
    window.addEventListener('confirm-disable-2fa', event => {
        if (confirm("Está seguro que queire desactivar 2FA para este usuario?")) {
            @this.disable2FA();
        }
    });
</script>
