<div class="flex flex-col">
    <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
        <div class="overflow-hidden">
            <table class="min-w-full" >
                <thead class="border-black border-b" >
                    <tr>
                        <th class="border border-black bg-gray-200" ></th>
                        @foreach ($users as $user)
                            <th scope="col" class="text-sm px-6 py-4 text-left border border-black bg-gray-200">
                                {{$user->name}}
                            </th>
                        @endforeach
                        <th cope="col" class="text-sm px-6 py-4 text-left border border-black uppercase bg-gray-300">
                            {{__('Total')}}
                        </th>
                    </tr>
                </thead>
                <tbody class="border border-black">
                    @foreach ($products as $product)
                        <tr class="border-y-gray-300 border-inherit">
                            <td rowspan="2" class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-black bg-gray-200">
                                {{$product->name}}
                            </td>
                            @foreach ($users as $user)
                                <td class="text-sm text-gray-900 bg-green-100 font-light px-6 py-4 whitespace-nowrap border border-inherit">
                                    @if (isset($completed_data[$product->id][$user->id]))
                                    {{$completed_data[$product->id][$user->id]}}
                                    @else
                                    0
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-inherit bg-green-200">
                                {{$product_totals_completed[$loop->index]}}
                            </td>
                        </tr>
                        <tr class="border border border-black">
                            @foreach ($users as $user)
                                <td class="text-sm text-gray-900 font-light bg-rose-100 px-6 py-4 whitespace-nowrap border border-inherit">
                                    @if (isset($error_data[$product->id][$user->id]))
                                    {{$error_data[$product->id][$user->id]}}
                                    @else
                                    0
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-inherit bg-rose-200">
                                {{$product_totals_error[$loop->index]}}
                            </td>
                        </tr>
                    @endforeach
                    <tr class="border border-black">
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-inherit uppercase bg-gray-300">
                            {{__('Total')}}
                        </td>
                        @foreach ($users_totals as $users_total)
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black bg-gray-300">
                                {{$users_total}}
                            </td>
                        @endforeach
                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black bg-gray-400">
                            <span>{{array_sum($users_totals)}}</span> \ <span class="text-green-700" >{{array_sum($product_totals_completed)}}</span> + <span class="text-red-700">{{array_sum($product_totals_error)}}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
      </div>
    </div>
</div>
