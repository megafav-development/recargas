<?php

namespace App\Http\Livewire\Admin\Merchant;

use App\Http\Helpers\ApiKey;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ResetApiKey extends Component
{

    use AuthorizesRequests;

    public $merchant;

    protected $listeners = ['resetApiKey'];

    public function resetApiKey() {

        $this->authorize('update', $this->merchant);

        $api_key = ApiKey::generate_api_key(config('app.api_key_length'));
        $api_secret = ApiKey::generate_api_secret(config('app.api_secret_length'));

        $this->merchant->api_key = $api_key;
        $this->merchant->api_secret = $api_secret;

        $this->merchant->save();

        return redirect()->route('admin.merchants.show', $this->merchant->id);

    }

    public function resetConfirm() {
        $this->dispatchBrowserEvent('swal:confirm', [
            'type' => 'warning',
            'title' => trans('Are you sure?'),
            'text' => ''
        ]);
    }

    public function render()
    {
        return view('livewire.admin.merchant.reset-api-key');
    }
}
