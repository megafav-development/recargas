<?php

namespace App\Http\Livewire;

use App\Models\ReceiptType;
use Livewire\Component;

class ReceiptTypeCreate extends Component
{

    public $creatingReceiptType = false;
    public $name = '';
    public $label = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'label' => 'required|string|max:255',
    ];

    public function openCreateReceiptTypeModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->creatingReceiptType = true;
    }

    public function createReceiptType()
    {

        $this->validate();

        ReceiptType::create([
            'name' => $this->name,
            'label' => $this->label
        ]);

        $this->creatingReceiptType = false;
        $this->emit('newReceiptType');

    }

    public function render()
    {
        return view('livewire.receipt-type-create');
    }
}
