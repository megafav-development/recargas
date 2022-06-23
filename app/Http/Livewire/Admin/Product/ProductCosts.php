<?php

namespace App\Http\Livewire\Admin\Product;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ProductCosts extends Component
{
    use AuthorizesRequests;

    public $product;

    public $currencies;
    public $costs;

    protected $listeners = ['refreshCosts' => 'refreshProductCosts'];

    public function refreshProductCosts() {
        $this->costs = $this->product->costs;
    }

    public function mount($product) {
        $this->product = $product;
        $this->costs = $this->product->costs()
            ->with('currency')
            ->get();
    }

    public function makeNonDefault($currency_code) {
        $cost = $this->product->costs()
            ->where('currency_code', '=', $currency_code)
            ->first();

        if (empty($cost)) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Error making non default cost')
            ]);
        }

        $cost->is_default = false;
        $cost->save();

        return redirect()->route('admin.products.show', $this->product->id);

    }

    public function makeDefault($currency_code) {
        $cost = $this->product->costs()
            ->where('currency_code', '=', $currency_code)
            ->first();

        if (empty($cost)) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Error making default cost')
            ]);
        }

        $default_costs = $this->product->costs()
            ->where('is_default', '=', true)
            ->get();

        foreach ($default_costs as $default_cost) {
            $default_cost->is_default = false;
            $default_cost->save();
        }

        $cost->is_default = true;
        $cost->is_active = true;
        $cost->save();

        return redirect()->route('admin.products.show', $this->product->id);

    }

    public function delete($currency_code) {
        $cost = $this->product->costs()
            ->where('currency_code', '=', $currency_code)
            ->first();

        if (empty($cost)) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Error deleting cost')
            ]);
        }

        $cost->delete();

        return redirect()->route('admin.products.show', $this->product->id);

    }

    public function render()
    {
        return view('livewire.admin.product.product-costs');
    }
}
