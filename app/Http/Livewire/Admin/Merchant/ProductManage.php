<?php

namespace App\Http\Livewire\Admin\Merchant;

use App\Models\Product;
use Livewire\Component;

class ProductManage extends Component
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
            // ->select('id', 'price_proportion')
            ->get()
            // ->pluck('id', 'price_proportion')
            ->keyBy('id')
            ->toArray();
    }

    public function openModal() {
        $this->showModal = true;
    }

    public function render()
    {
        return view('livewire.admin.merchant.product-manage');
    }
}
