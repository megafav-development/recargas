<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cost report') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            <div>
                <div class="columns-2" >
                    <div class="w-full" >
                        <x-label for="fromDate">{{ __('From') }}</x-label>
                        <x-input class="w-full" type="date" id="fromDate"> </x-input>
                    </div>
                    <div class="w-full">
                        <x-label for="toDate">{{ __('To') }}</x-label>
                        <x-input class="w-full" type="date" id="toDate"></x-input>
                    </div>
                </div>

                <div class="columns-2 mt-2" >
                    <div class="w-full" >
                        <x-label for="merchant">{{ __('Merchant') }}</x-label>
                        <x-select class="w-full" name="merchant" id="merchant" >
                            <option value="" >{{ __('All') }}</option>
                            @foreach ($merchants as $merchant)
                                <option value="{{$merchant->id}}" >{{$merchant->name}}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="w-full">
                        <x-label for="user">{{ __('User') }}</x-label>
                        <x-select class="w-full" name="user" id="user" >
                            <option value="" >{{ __('All') }}</option>
                            @foreach ($users as $user)
                                <option value="{{$user->id}}" >{{$user->name}}</option>
                            @endforeach
                        </x-select>
                    </div>
                </div>

                <x-button type="submit" class="mt-2" onclick="reloadTable()" wire:loading.attr="disabled">
                    {{ __('Submit') }}
                </x-button>

            </div>

            <x-section-border></x-section-border>

            @livewire('admin.report.costs')


        </div>
    </div>

    <script>
        function reloadTable() {
            let date1 = $('#fromDate').val();
            var date2= $('#toDate').val();
            var merchant= $('#merchant').val();
            var user= $('#user').val();

            Livewire.dispatch('getData', {
                'from': date1,
                'to': date2,
                'merchant_id': merchant,
                'user_id': user
            });
        }
    </script>

</x-admin-layout>
