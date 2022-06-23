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

    protected function rules() {
        return  [
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', 'unique:products,code' , new UppercaseAndNumbers]
        ];
    }

    public function openCreateProductModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->code = '';

        $this->creatingProduct = true;
    }

    public function createProduct()
    {

        $this->authorize('create', Product::class);

        $this->validate();

        $product = new Product([
            'name' => $this->name,
            'code' => $this->code,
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
