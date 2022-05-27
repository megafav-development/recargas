<?php

namespace App\Http\Livewire\Admin\Product;

use App\Models\Product;
use Livewire\Component;
use App\Rules\UppercaseAndNumbers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{

    use AuthorizesRequests;

    public $product;
    public $name;
    public $cost;
    public $price;
    public $is_active;
    public $code;


    protected function rules() {
        return  [
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', new UppercaseAndNumbers],
            'cost' => 'required|numeric',
            'price' => 'required|numeric'
        ];
    }

    public function mount($product)
    {
        $this->product = $product;

        $this->name = $this->product->name;
        $this->cost = $this->product->cost;
        $this->price = $this->product->price;
        $this->is_active = $this->product->is_active;
        $this->code = $this->product->code;
    }

    public function updateProduct() {

        $this->authorize('update', $this->product);

        $this->validate();

        if (Product::where('code', '=', $this->code)
            ->where('id', '!=', $this->product->id)
            ->exists())
        {
            $this->addError('code', 'Product code must be unique');
            return;
        }

        $this->product->name = $this->name;
        $this->product->cost = $this->cost;
        $this->product->price = $this->price;
        $this->product->is_active = $this->is_active;
        $this->product->code = $this->code;

        $this->product->save();

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('Product updated')
        ]);
    }

    public function render()
    {
        return view('livewire.admin.product.edit');
    }
}
