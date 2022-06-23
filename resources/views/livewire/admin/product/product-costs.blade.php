<div class="flex flex-col">
    <x-loading-spinner></x-loading-spinner>
    <h1 class="text-xl" > {{ __('Costs per Currency') }} </h1>
    <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
            <div class="overflow-hidden">
                <table class="min-w-full">
                    <thead class="border-b">
                        <tr>
                            <th scope="col" class="text-gray-900 px-6 py-4 text-left">
                                {{__('Currency')}}
                            </th>
                            <th scope="col" class="text-gray-900 px-6 py-4 text-left">
                                {{__('Amount')}}
                            </th>
                            <th scope="col" class="text-gray-900 px-6 py-4 text-left">
                                {{__('Active')}}
                            </th>
                            <th scope="col" class="text-gray-900 px-6 py-4 text-left">
                                {{__('Default')}}
                            </th>
                            <th scope="col" class="text-gray-900 px-6 py-4 text-left">
                                {{__('Actions')}}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($costs as $cost)
                            <tr class="border-b">
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                    {{$cost->currency->name}}
                                </td>
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                    {{number_format($cost->amount, 2)}}
                                </td>
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                    {{ ($cost->is_active ? __('Yes') : __('No') )}}
                                </td>
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                    {{ ($cost->is_default ? __('Yes') : __('No') )}}
                                </td>
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                    @if(!$cost->is_default)
                                        <x-button wire:click="makeDefault('{{$cost->currency_code}}')">{{__('Make default')}}</x-button>
                                    @else
                                        <x-secondary-button wire:click="makeNonDefault('{{$cost->currency_code}}')">{{__('Make non default')}}</x-secondary-button>
                                    @endif
                                    @livewire('admin.product.edit-product-cost', ['cost' => $cost])
                                    <x-danger-button wire:click="delete('{{$cost->currency_code}}')">{{__('Delete')}}</x-danger-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

