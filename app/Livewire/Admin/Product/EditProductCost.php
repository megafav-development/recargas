<?php

namespace App\Livewire\Admin\Product;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class EditProductCost extends Component
{
    use AuthorizesRequests;

    public $showModal = false;
    public $amount;
    public $is_active;
    public $cost;

    protected $rules = [
        'amount' => 'required|numeric|min:0'
    ];

    public function mount($cost) {
        $this->cost = $cost;
    }

    public function openModal() {
        $this->amount = $this->cost->amount;
        $this->is_active = $this->cost->is_active == true;
        $this->showModal = true;
    }

    public function editCost() {

        $this->validate();

        $this->cost->amount = $this->amount;
        $this->cost->is_active = $this->is_active;
        if ($this->is_active == false) {
            $this->cost->is_default = false;
        }

        $this->cost->save();

        return redirect()->route('admin.products.show', $this->cost->product->id);
    }

    public function render()
    {
        return view('livewire.admin.product.edit-product-cost');
    }
}
