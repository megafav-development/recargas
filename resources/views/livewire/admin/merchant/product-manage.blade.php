<span>
    <x-loading-spinner></x-loading-spinner>
    <x-button wire:click="openModal">
        {{ __('Manage Products') }}
    </x-button>

    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ __('Manage Products') }}
        </x-slot>

        <x-slot name="content">
            <form method="POST" action="{{ route('admin.update-merchant-product', $merchant->id) }}" >
                @csrf
                <div class="grid grid-cols-4 gap-4">
                    <div>{{ __('Product Group') }}</div>
                    <div>{{ __('Product') }}</div>
                    <div>{{ __('Assigned') }}</div>
                    <div>{{ __('Price proportion') }}</div>
                    @foreach ($products as $product)
                            <div>{{ $product['groupName'] }}</div>
                            <div>{{ $product['name'] }}</div>
                            <div class="justify-center" >
                                <input type="checkbox" name="product_{{$product['id']}}_is_active" id="product_{{$product['id']}}_is_active" @if (isset($allowed_products[$product['id']])) checked @endif />
                            </div>
                            <div>
                                <x-input readonly value="1.000" class="w-full bg-slate-200" type="text" name="{{$product['id']}}_proportion" id="{{$product['id']}}_proportion" />
                                {{-- @if (isset($allowed_products[$product['id']]))
                                    <x-input value="{{$allowed_products[$product['id']]['price_proportion']}}" style="width: 100%" type="text" name="{{$product['id']}}_proportion" id="{{$product['id']}}_proportion" />
                                @else
                                    <x-input value="1.000" style="width: 100%" type="text" name="{{$product['id']}}_proportion" id="{{$product['id']}}_proportion" />
                                @endif --}}
                            </div>
                    @endforeach
                </div>

        </x-slot>

        <x-slot name="footer">
            <x-secondary-button onclick="selectAllProducts()" >
                {{ __('Select All') }}
            </x-secondary-button>
            <x-secondary-button onclick="selectNoneProducts()"  class="ml-3">
                {{ __('Select None') }}
            </x-secondary-button>
            <x-secondary-button class="ml-3" wire:click="$toggle('showModal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" type="submit" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
            </form>
        </x-slot>
    </x-dialog-modal>

    <script>
        function selectAllProducts() {
            $('input[name^="product_"]').each(function() {
                this.checked = true;
            });
        }
        function selectNoneProducts() {
            $('input[name^="product_"]').each(function() {
                this.checked = false;
            });
        }
    </script>

</span>
