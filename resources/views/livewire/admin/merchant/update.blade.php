<div>
    <x-loading-spinner></x-loading-spinner>
    <x-form-section-no-title submit="updateMerchant">

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input wire:model="name" id="name" type="text" class="mt-1 block w-full" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input wire:model="email" id="email" type="email" class="mt-1 block w-full"/>
                <x-input-error for="email" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="ip" value="{{ __('IP') }}" />
                <x-input wire:model="ip" id="ip" type="text" class="mt-1 block w-full" />
                <x-input-error for="ip" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="credit" value="{{ __('Credit') }}" />
                <x-input wire:model="credit" readonly id="credit" type="text" class="mt-1 block w-full bg-slate-200" />
                <x-input-error for="credit" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="is_active" value="{{ __('Active') }}" />
                <x-checkbox wire:model="is_active" name="is_active" id="is_active" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="is_free" value="{{ __('Is free') }}" />
                <x-checkbox wire:model="is_free" name="is_free" id="is_free" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api_key" value="{{ __('Api Key') }}" />
                <x-input wire:model="api_key" readonly id="api_key" type="text" class="mt-1 block w-full bg-slate-200" />
                <x-input-error for="api_key" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api_secret" value="{{ __('Api Secret') }}" />
                <x-input wire:model="api_secret" readonly id="api_secret" type="password" autocomplete="new-password" class="mt-1 block w-full bg-slate-200" />
                <x-input-error for="api_secret" class="mt-2" />
                <x-label for="api_key" value="{{ __('Show') }}" />
                <x-checkbox onclick="showPassword()"/>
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

    </x-form-section-no-title>

    <script>
        function showPassword() {
            var x = document.getElementById("api_secret");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
</div>
