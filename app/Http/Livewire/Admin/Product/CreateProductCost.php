<?php

namespace App\Http\Livewire\Admin\Product;

use App\Models\Currency;
use App\Models\ProductCost;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class CreateProductCost extends Component
{
    use AuthorizesRequests;

    public $product;

    public $showModal = false;
    public $amount;
    public $currency_code;
    public $currencies;

    protected $rules = [
        'amount' => 'required|numeric|min:0',
        'currency_code' => 'required|exists:currencies,code'
    ];

    public function mount($product) {
        $this->product = $product;
        $this->currencies = Currency::all();
    }

    public function openCostModal() {
        $this->showModal = true;
    }

    public function createCost() {

        $this->validate();

        if ($this->product->costs()
            ->where('currency_code', '=', $this->currency_code)
            ->exists()) {

           $this->addError('currency_code', trans('Cost for selected currency exists'));
           return;

        }

        $product_cost = new ProductCost();
        $product_cost->amount = $this->amount;
        $product_cost->currency_code = $this->currency_code;
        $product_cost->product_id = $this->product->id;

        $product_cost->save();

        $this->showModal = false;

        $this->amount = null;
        $this->currency_code = null;

        return redirect()->route('admin.products.show', $this->product->id);
    }

    public function render()
    {
        return view('livewire.admin.product.create-product-cost');
    }
}
