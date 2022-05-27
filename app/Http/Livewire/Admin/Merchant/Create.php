<?php

namespace App\Http\Livewire\Admin\Merchant;

use App\Http\Helpers\ApiKey;
use Livewire\Component;
use App\Models\Merchant;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Create extends Component
{

    use AuthorizesRequests;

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
        $this->authorize('create', Merchant::class);

        $this->validate();

        Merchant::create([
            'name' => $this->name,
            'api_key' => ApiKey::generate_api_key(config('app.api_key_length')),
            'api_secret' => ApiKey::generate_api_secret(config('app.api_secret_length'))
        ]);

        $this->creatingMerchant = false;
        $this->emit('newMerchant');

    }

    public function render()
    {
        return view('livewire.admin.merchant.create');
    }
}
