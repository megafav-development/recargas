<span>
    <x-loading-spinner></x-loading-spinner>
    <x-button wire:click="openModal">
        {{ __('Manage Employees') }}
    </x-button>

    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{ __('Manage Employees') }}
        </x-slot>

        <x-slot name="content">
            <form method="POST" action="{{ route('admin.update-merchant-employees', $merchant->id) }}" >
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div>{{ __('Name') }}</div>
                    <div>{{ __('Assigned') }}</div>
                    <div>{{ __('Enabled') }}</div>
                    @foreach ($employees as $employee)
                        <div>{{ $employee['name'] }}</div>
                        <div class="justify-center" >
                            <input type="checkbox" name="employee_{{$employee['id']}}_is_active" id="employee_{{$employee['id']}}_is_active" @if (isset($allowed_employees[$employee['id']])) checked @endif />
                        </div>
                        <div>
                            <input disabled type="checkbox" @if (isset($employee['is_active'])) checked @endif />
                        </div>
                    @endforeach
                </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button onclick="selectAllEmployees()" >
                {{ __('Select All') }}
            </x-secondary-button>
            <x-secondary-button onclick="selectNoneEmployees()"  class="ml-3">
                {{ __('Select None') }}
            </x-secondary-button>
            <x-secondary-button class="ml-3" wire:click="$toggle('showModal')">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" type="submit" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
            </form>
        </x-slot>

    </x-dialog-modal>

    <script>
        function selectAllEmployees() {
            $('input[name^="employee_"]').each(function() {
                this.checked = true;
            });
        }
        function selectNoneEmployees() {
            $('input[name^="employee_"]').each(function() {
                this.checked = false;
            });
        }
    </script>
</span>
