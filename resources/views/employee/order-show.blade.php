<x-employee-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order') . ' ' . $order->id }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

            <div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="id" value="{{ __('Id') }}" />
                    <x-input readonly value="{{$order->id}}" id="id" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="external_id" value="{{ __('External Id') }}" />
                    <x-input readonly value="{{$order->external_id}}" id="external_id" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="status" value="{{ __('Status') }}" />
                    <x-input readonly value="{{__(\App\Models\Order::STATUS_LABELS[$order->status])}}" id="status" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="error_description" value="{{ __('Error') }}" />
                    <x-input readonly value="{{$order->error_description}}" id="error_description" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="receipt" value="{{ __('Receipt') }}" />
                    <x-input readonly value="{{$order->receipt}}" id="receipt" type="text" class="bg-slate-200 mt-1 block w-full" />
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

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="merchant" value="{{ __('Merchant') }}" />
                    <x-input value="{{$order->merchant->name}}" id="merchant" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <br>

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

                <br>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="created_at" value="{{ __('Created at') }}" />
                    <x-input value="{{$order->created_at}}" id="merchant" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>

                <div class="mt-2 col-span-6 sm:col-span-4">
                    <x-label for="updated_at" value="{{ __('Updated at') }}" />
                    <x-input value="{{$order->updated_at}}" id="merchant" type="text" class="bg-slate-200 mt-1 block w-full" />
                </div>


            </div>


        </div>
    </div>

</x-employee-layout>
