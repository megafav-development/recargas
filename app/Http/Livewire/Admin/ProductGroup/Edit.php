<?php

namespace App\Http\Livewire\Admin\ProductGroup;

use App\Models\Currency;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $name;
    public $showModal = false;
    public $product_group;
    public $currency_code;

    function mount() {
        $this->name = $this->product_group->name;
        $this->currencies = Currency::all();
    }

    protected $rules = [
        'name' => 'required|string|max:255'
    ];

    public function openModal() {
        $this->showModal = true;
    }

    public function updateProductGroup() {

        $this->authorize('update', $this->product_group);

        $this->validate();

        $this->product_group->name = $this->name;
        $this->product_group->save();
        $this->showModal = false;

        if (!empty($this->currency_code)) {
            if (!Currency::where('code', '=', $this->currency_code)->exists()) {
                $this->dispatchBrowserEvent('toastr:error', [
                    'message' => trans('Currency not found')
                ]);
                return;
            }
            $products = Product::where('product_group_id', '=', $this->product_group->id)
                ->get();
            foreach ($products as $product) {
                if ($product->makeDefaultCost($this->currency_code)) {
                    $this->dispatchBrowserEvent('toastr:success', [
                        'message' => trans('Cost of') . ' ' . $product->name . ' ' . trans('updated to') . ' ' . $this->currency_code
                    ]);
                }
            }
        }

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('Product Group updated')
        ]);

    }

    public function render()
    {
        return view('livewire.admin.product-group.edit');
    }
}
