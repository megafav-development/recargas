<?php

namespace App\Http\Livewire\Admin\Merchant;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Update extends Component
{

    use AuthorizesRequests;

    public $merchant;
    public $name;
    public $ip;
    public $email;
    public $credit;
    public $api_key;
    public $api_secret;
    public $is_active;
    public $is_free;

    protected $rules = [
        'name' => 'required|string|max:255',
        'ip' => 'nullable|ip',
        'email' => 'required|email|max:255'
    ];

    protected $listeners = ['refreshMerchant' => 'refreshModel'];

    public function refreshModel() {
        $this->merchant->refresh();
        $this->mount($this->merchant);
    }

    public function mount($merchant) {
        $this->merchant = $merchant;
        $this->name = $merchant->name;
        $this->ip = $merchant->ip;
        $this->email = $merchant->email;
        $this->credit = $merchant->credit;
        $this->api_key = $merchant->api_key;
        $this->api_secret = $merchant->api_secret;
        $this->is_active = $merchant->is_active;
        $this->is_free = $merchant->is_free;
    }

    public function updateMerchant() {

        $this->authorize('update', $this->merchant);

        $this->validate();

        $this->merchant->name = $this->name;
        $this->merchant->ip = $this->ip;
        $this->merchant->email = $this->email;
        $this->merchant->is_active = $this->is_active;
        $this->merchant->is_free = $this->is_free;
        $this->merchant->save();

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('Merchant updated')
        ]);
    }

    public function render()
    {
        return view('livewire.admin.merchant.update');
    }
}








