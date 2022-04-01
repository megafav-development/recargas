<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Merchant;

class MerchantCreate extends Component
{

    public $creatingMerchant = false;
    public $name = '';

    protected $rules = [
        'name' => 'required|string|max:255'
    ];

    public function openCreateMerchantModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->creatingMerchant = true;
    }

    public function createMerchant()
    {

        $this->validate();

        Merchant::create([
            'name' => $this->name
        ]);

        $this->creatingMerchant = false;
        $this->emit('newMerchant');

    }

    public function render()
    {
        return view('livewire.admin.merchant-create');
    }
}
