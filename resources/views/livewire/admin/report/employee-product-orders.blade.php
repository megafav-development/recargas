<div class="flex flex-col">
    <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
      <div class="py-2 inline-block min-w-full sm:px-6 lg:px-8">
        <div class="overflow-hidden">
            <table class="min-w-full" >
                <thead class="border-black border-b" >
                    <tr>
                        <th class="border border-black" ></th>
                        @foreach ($users as $user)
                            <th scope="col" class="text-sm px-6 py-4 text-left border border-black">
                                {{$user->name}}
                            </th>
                        @endforeach
                        <th cope="col" class="text-sm px-6 py-4 text-left border border-black uppercase">
                            {{__('Total')}}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b border border-black">
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-black">
                                {{$product->name}}
                            </td>
                            @foreach ($users as $user)
                                <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black">
                                    @if (isset($data[$product->id][$user->id]))
                                    {{$data[$product->id][$user->id]}}
                                    @else
                                    0
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black">
                                {{$product_totals[$loop->index]}}
                            </td>
                        </tr>
                    @endforeach
                    <tr class="border border-black-b">
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 font-bold border border-black uppercase">
                            {{__('Total')}}
                        </td>
                        @foreach ($users_totals as $users_total)
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black">
                                {{$users_total}}
                            </td>
                        @endforeach
                            <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap border border-black">
                                {{array_sum($users_totals)}} \ {{array_sum($product_totals)}}
                            </td>
                    </tr>
                </tbody>
            </table>
        </div>
      </div>
    </div>
</div>
