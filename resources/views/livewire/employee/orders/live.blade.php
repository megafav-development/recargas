<div>
    <x-loading-spinner loading_target='openOrder,completeOrder,setOrderError' ></x-loading-spinner>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400" >
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3" >{{ __('Id') }}</th>
                    <th scope="col" class="px-6 py-3" >{{ __('Merchant') }}</th>
                    <th scope="col" class="px-6 py-3" >{{ __('Product') }}</th>
                    <th scope="col" class="px-6 py-3" >{{ __('Created at') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr wire:key="order-{{ $order->id }}" style="cursor: pointer" wire:click="openOrder({{ $order->id }})" class="border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-4" >{{ $order->id }}</td>
                        <td class="px-6 py-4" >{{ $order->merchant->name }}</td>
                        <td class="px-6 py-4" >{{ $order->product->name }}</td>
                        <td class="px-6 py-4" >{{ $order->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <x-dialog-modal wire:model.live="showingOrder">
        <x-slot name="title">
            {{ __('Order') }} {{$order_id}}
        </x-slot>

        <x-slot name="content">

            <div class="mt-4" x-data="{}">
                    <div class="font-bold" >{{ __('Merchant') }}</div>
                    <div>{{$merchant_name}}</div>
                    <hr class="my-2" >

                    <div class="font-bold" >{{ __('External Id') }}</div>
                    <div>{{$external_id}}</div>
                    <hr class="my-2" >

                    <div class="font-bold" >{{ __('Product') }}</div>
                    <div>{{$product_name}}</div>
                    <hr class="my-2" >

                    <div class="font-bold" >{{ __('Client Email') }}</div>
                    <div>{{$client_email}}</div>
                    <hr class="my-2" >

                    <div class="font-bold" >{{ __('Client Name') }}</div>
                    <div>{{$client_name}}</div>
                    <hr class="my-2" >

                    <div class="font-bold" >{{ __('Service user Id') }}</div>
                    <div>{{$service_user_id}}</div>
                    <hr class="my-2" >

                    {{-- <div class="font-bold" >{{ __('Status') }}</div>
                    <div>{{$status}}</div> --}}

                    <div class="mt-4">
                        <x-input type="text" class="mt-1 block w-full"
                                    placeholder="{{ __('Receipt') }}"
                                    x-ref="receipt"
                                    wire:model="receipt" />

                        <x-input-error for="receipt" class="mt-2" />

                        <x-select wire:model="product_cost" id="product_cost" name="product_cost" class="mt-1 block w-full" >
                            @if (!$default_currency)
                                <option></option>
                            @endif
                            @foreach ($product_costs as $product_cost)
                                <option value="{{$product_cost->currency_code}}">
                                    {{$product_cost->currency->name}}
                                    ({{number_format($product_cost->amount, 2)}}
                                    {{$product_cost->currency->code}}/{{$product_cost->currency->symbol}})
                                    {{$product_cost->is_default ? ' - ' . trans('Default') : ''}}
                                </option>
                            @endforeach
                        </x-select>
                        <x-input-error for="product_cost" class="mt-2" />

                        <x-button class="mt-2 bg-green-500 hover:bg-green-400" wire:click="completeOrder" wire:loading.attr="disabled">
                            {{ __('Send receipt') }}
                        </x-button>
                    </div>

                    <hr class="my-4">

                    <div class="mt-4" x-data="{}">
                        <x-input type="text" class="mt-1 block w-full"
                                    placeholder="{{ __('Error description') }}"
                                    x-ref="error_description"
                                    wire:model="error_description" />

                        <x-input-error for="error_description" class="mt-2" />

                        <div>
                            <x-label class="inline-block" for="error_to_client" value="{{ __('Error for client') }}" />
                            <x-checkbox type="text" class="mt-1"
                                        id="error_to_client" name="error_to_client"
                                        wire:model="error_to_client" />
                            <x-input-error for="error_to_client" class="mt-2" />
                        </div>

                        <x-button class="mt-2 bg-rose-600 hover:bg-rose-500" wire:click="setOrderError" wire:loading.attr="disabled">
                            {{ __('Send error') }}
                        </x-button>
                    </div>
            </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showingOrder')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>


    <script>

        const interval = setInterval(function() {
            console.log('10 seconds');
            Livewire.dispatch('refreshLiveOrders')
        }, 10000);

        // function chooseCost() {
        //     var x = document.getElementById("product_cost");
        //     if (x.disabled == true) {
        //         x.disabled = false;
        //     } else {
        //         x.disabled = true;
        //     }
        // }

    </script>

</div>
