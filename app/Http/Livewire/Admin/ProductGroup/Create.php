<?php

namespace App\Http\Livewire\Admin\ProductGroup;

use Livewire\Component;
use App\Models\ProductGroup;

class Create extends Component
{

    public $creatingProductGroup = false;
    public $name = '';
    public $description = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ];

    public function openCreateProductGroupModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->description = '';
        $this->creatingProductGroup = true;
    }

    public function createProductGroup()
    {

        $this->validate();

        ProductGroup::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->creatingProductGroup = false;
        $this->emit('newProductGroup');

    }

    public function render()
    {
        return view('livewire.admin.product-group.create');
    }
}
