<?php

namespace App\Http\Livewire;

use Livewire\Component;

class MerchantOrders extends Component
{

    public $showModal = false;

    public $merchant;

    public function render()
    {
        return view('livewire.merchant-orders');
    }

    public function openModal() {
        $this->showModal = true;
    }

}
