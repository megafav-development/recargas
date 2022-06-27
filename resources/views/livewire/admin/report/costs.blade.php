<div class="flex flex-col">
    <x-loading-spinner></x-loading-spinner>
    <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
        <div class="overflow-hidden">
            <table class="min-w-full" >
                <thead class="border-black border-b" >
                    <tr>
                        <th class="border border-black bg-gray-200" ></th>
                        @foreach ($currencies as $currency)
                            <th scope="col" class="text-sm px-6 py-4 text-left border border-black bg-gray-200">
                                {{$currency->code}}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="border border-black">
                    @foreach ($products as $product)
                        <tr class="border-inherit">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-black bg-gray-200">
                                {{$product->name}}
                            </td>
                            @foreach ($currencies as $currency)
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-inherit">
                                    @if (isset($data[$product->id][$currency->code]))
                                        {{number_format($data[$product->id][$currency->code], 2)}}
                                    @else
                                        {{number_format(0, 2)}}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr class="border border-black">
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-inherit uppercase bg-gray-300">
                            {{__('Total')}}
                        </td>
                        @foreach ($currencies as $currency)
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black bg-gray-300">
                                @if(isset($total_data[$currency->code]))
                                    {{number_format($total_data[$currency->code], 2) }}
                                @else
                                    {{number_format(0, 2)}}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
      </div>
    </div>
</div>
