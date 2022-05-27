<?php

namespace App\Http\Livewire\Admin\ProductGroup;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $name;
    public $showModal = false;
    public $product_group;

    function mount() {
        $this->name = $this->product_group->name;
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

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('Product Group updated')
        ]);

    }

    public function render()
    {
        return view('livewire.admin.product-group.edit');
    }
}
