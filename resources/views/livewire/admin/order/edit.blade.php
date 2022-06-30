<div>
    <x-loading-spinner></x-loading-spinner>
    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="id" value="{{ __('Id') }}" />
        <x-input readonly value="{{$order->id}}" id="id" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="external_id" value="{{ __('External Id') }}" />
        <x-input readonly value="{{$order->external_id}}" id="external_id" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="merchant" value="{{ __('Merchant') }}" />
        <x-input value="{{$order->merchant->name}}" id="merchant" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="status" value="{{ __('Status') }}" />
        <x-input value="{{__(\App\Models\Order::STATUS_LABELS[$order->status])}}" id="status" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="product" value="{{ __('Product') }}" />
        <x-input value="{{$order->product->name}}" id="product" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    @if (isset($order->employee))
        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="employee" value="{{ __('Assigned employee') }}" />
            <x-input readonly value="{{$order->employee->name}}" id="employee" type="text" class="bg-slate-200 mt-1 block w-full" />
        </div>

        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="assigned_at" value="{{ __('Assigned at') }}" />
            <x-input value="{{$order->assigned_at}}" id="merchant" type="text" class="bg-slate-200 mt-1 block w-full" />
        </div>
    @endif

    <x-section-border />
    @if ($order->isFinished())
        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="receipt" value="{{ __('Receipt') }}" />
            <x-input readonly type="text" class="bg-slate-200 mt-1 block w-full"
                        id="receipt" name="receipt"
                        value="{{$order->receipt}}" />
        </div>


        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="cost" value="{{ __('Cost') }}" />
            @if ($order->currency)
                <x-input readonly type="text" class="bg-slate-200 mt-1 block w-full"
                        id="cost" name="cost"
                        value="{{number_format($order->cost, 2)}} {{$order->currency->code}} ({{$order->currency->name}})" />
            @else
                <x-input readonly type="text" class="bg-slate-200 mt-1 block w-full"
                    id="cost" name="cost"
                    value="" />
            @endif
        </div>

        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="error_description" value="{{ __('Error description') }}" />
            <x-input readonly type="text" class="bg-slate-200 mt-1 block w-full"
                    id="error_description" name="error_description"
                    value="{{$order->error_description}}" />
        </div>
        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="completed_by" value="{{ __('Completed by') }}" />
            <x-input value="{{isset($order->completed_by) ? $order->completedBy->name : ''}}" id="completed_by" type="text" class="bg-slate-200 mt-1 block w-full" />
        </div>
    @else
        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="receipt" value="{{ __('Receipt') }}" />
            <x-input type="text" class="mt-1 block w-full"
                        id="receipt" name="receipt"
                        wire:model.defer="receipt" />
            <x-input-error for="receipt" class="mt-2" />
        </div>

        <div class="mt-2 col-span-6 sm:col-span-4">
            <x-label for="cost" value="{{ __('Cost') }}" />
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
        </div>

        <x-button class="mt-2 bg-green-500 hover:bg-green-400" wire:click="setOrderReceipt" wire:loading.attr="disabled">
                {{ __('Send receipt') }}
        </x-button>

        <x-section-border />

        <div class="mt-3 col-span-6 sm:col-span-4">

            <x-label for="error_description" value="{{ __('Error description') }}" />
            <x-input type="text" class="mt-1 block w-full"
                        id="error_description" name="error_description"
                        wire:model.defer="error_description" placeholder="({{ $order->error_description }})" />
            <x-input-error for="error_description" class="mt-2" />

            <div>
                <x-label class="inline-block" for="error_to_client" value="{{ __('Error for client') }}" />
                <x-checkbox type="text" class="mt-1"
                            id="error_to_client" name="error_to_client"
                            wire:model.defer="error_to_client" />
                <x-input-error for="error_to_client" class="mt-2" />
            </div>

            <x-button class="mt-2 bg-rose-600 hover:bg-rose-500" wire:click="setOrderError" wire:loading.attr="disabled">
                {{ __('Send error') }}
            </x-button>
        </div>
    @endif

    <x-section-border />

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="client_name" value="{{ __('Client Name') }}" />
        <x-input readonly value="{{$order->client_name}}" id="client_name" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="client_email" value="{{ __('Client Email') }}" />
        <x-input readonly value="{{$order->client_email}}" id="client_email" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="service_user_id" value="{{ __('Client user id') }}" />
        <x-input readonly value="{{$order->service_user_id}}" id="service_user_id" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <x-section-border />

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="created_at" value="{{ __('Created at') }}" />
        <x-input value="{{$order->created_at}}" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <div class="mt-2 col-span-6 sm:col-span-4">
        <x-label for="updated_at" value="{{ __('Updated at') }}" />
        <x-input value="{{$order->updated_at}}" type="text" class="bg-slate-200 mt-1 block w-full" />
    </div>

    <x-slot name="actions">
        <x-action-message class="mr-3" on="saved">
            {{ __('Updated.') }}
        </x-action-message>

        <x-button>
            {{ __('Update') }}
        </x-button>
    </x-slot>

</div>
