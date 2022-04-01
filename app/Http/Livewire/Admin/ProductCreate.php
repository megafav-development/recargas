<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Rules\UppercaseAndNumbers;
use Illuminate\Support\Facades\Validator;

class ProductCreate extends Component
{

    public $product_group_id;
    public $creatingProduct = false;
    public $name = '';
    public $code = '';
    public $cost = '';
    public $price = '';

    protected function rules() {
        return  [
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', 'unique:products,code' , new UppercaseAndNumbers],
            'cost' => 'nullable|string',
            'price' => 'nullable|string'
        ];
    }

    public function openCreateProductModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->creatingProduct = true;
    }

    public function createProduct()
    {
        $this->validate();

        $product = new Product([
            'name' => $this->name,
            'code' => $this->code,
            'cost' => $this->cost,
            'price' => $this->price,
            'product_group_id' => $this->product_group_id,
        ]);

        $product->save();

        $this->creatingProduct = false;
        $this->emit('newProduct');

    }

    public function render()
    {
        return view('livewire.admin.product-create');
    }
}
