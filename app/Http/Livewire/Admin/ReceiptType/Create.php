<?php

namespace App\Http\Livewire\Admin\ReceiptType;

use App\Models\ReceiptType;
use Illuminate\Contracts\Support\MessageBag;
use Illuminate\Support\Str;
use Livewire\Component;

class Create extends Component
{

    public $creatingReceiptType = false;
    public $label = '';

    protected $rules = [
        'label' => 'required|string|max:255',
    ];

    public function openCreateReceiptTypeModal()
    {
        $this->resetErrorBag();
        $this->creatingReceiptType = true;
    }

    public function createReceiptType()
    {

        $this->validate();

        $name = Str::slug($this->label, '-');

        if (ReceiptType::where('name', '=', $name)->exists()) {
            $this->addError('label', 'Nombre no disponible');
            return;
        }

        ReceiptType::create([
            'name' => $name,
            'label' => $this->label
        ]);

        $this->creatingReceiptType = false;
        $this->emit('newReceiptType');

    }

    public function render()
    {
        return view('livewire.admin.receipt-type.create');
    }
}
