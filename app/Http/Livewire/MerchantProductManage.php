<?php

namespace App\Http\Livewire;

use App\Models\Product;
use Livewire\Component;

class MerchantProductManage extends Component
{
    public $merchant;
    public $products;
    public $allowed_products;
    public $showModal = false;
    public $actives = [];

    public function mount() {
        $this->products = Product::select('products.id as id', 'products.name as name', 'product_groups.name as groupName')
            ->join('product_groups', 'products.product_group_id', '=', 'product_groups.id')
            ->get()
            ->sortBy('name', SORT_STRING)
            ->toArray();

        $this->allowed_products = $this->merchant->products()
            ->withPivot('price_proportion')
            ->select('id', 'price_proportion')
            ->get()
            ->keyBy('id');

        foreach ($this->products as $product) {
            if (isset($this->allowed_products[$product['id']])) {
                $this->actives[$product['id']] = true;
            } else {
                $this->actives[$product['id']] = false;
            }
        }
    }

    public function openModal() {
        $this->showModal = true;
    }

    public function render()
    {
        return view('livewire.merchant-product-manage');
    }
}
