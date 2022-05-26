<?php

namespace App\Http\Livewire\Admin\Merchant;

use Livewire\Component;

class Credits extends Component
{

    public $showModal = false;

    public $merchant;

    public function render()
    {
        return view('livewire.admin.merchant.credits');
    }

    public function openModal() {
        $this->showModal = true;
    }

}
