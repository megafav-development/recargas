<?php

namespace App\Http\Livewire\Admin\Product;

use App\Models\Product;
use Livewire\Component;
use App\Rules\UppercaseAndNumbers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\ProductCost;

class Edit extends Component
{

    use AuthorizesRequests;

    public $product;
    public $name;
    public $is_active;
    public $code;
    public $default_cost;


    protected function rules() {
        return  [
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:10', new UppercaseAndNumbers],
        ];
    }

    public function mount($product)
    {
        $this->product = $product;

        $this->name = $this->product->name;
        $this->is_active = $this->product->is_active;
        $this->code = $this->product->code;
        $default_cost = ProductCost::where('product_id', '=', $product->id)
        ->where('is_default', '=', true)

        ->first();
        if (isset($default_cost)) {
            $this->default_cost = $default_cost->amount . ' ' . $default_cost->currency->code . ' (' . $default_cost->currency->name . ')';
        }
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
