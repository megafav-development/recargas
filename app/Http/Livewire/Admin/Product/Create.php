<?php

namespace App\Http\Livewire\Admin\Product;

use Livewire\Component;
use App\Models\Product;
use App\Rules\UppercaseAndNumbers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Create extends Component
{

    use AuthorizesRequests;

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
            'cost' => 'required|numeric',
            'price' => 'required|numeric'
        ];
    }

    public function openCreateProductModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->code = '';
        $this->price = '';
        $this->cost = '';

        $this->creatingProduct = true;
    }

    public function createProduct()
    {

        $this->authorize('create', Product::class);

        $this->validate();

        $product = new Product([
            'name' => $this->name,
            'code' => $this->code,
            'price' => $this->price,
            'cost' => $this->cost,
            'product_group_id' => $this->product_group_id,
        ]);

        $product->save();

        $this->creatingProduct = false;
        $this->emit('newProduct');

    }

    public function render()
    {
        return view('livewire.admin.product.create');
    }
}
