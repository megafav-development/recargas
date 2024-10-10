<?php

namespace App\Http\Livewire\Admin\User;

use Livewire\Component;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Update extends Component
{

    use AuthorizesRequests;

    public $user;
    public $name;
    public $email;
    public $is_active;
    public $updated_at;
    public $created_at;
    public $logged_in;
    public $role;
    public $roles;
    public $has_2fa;

    public function rules() {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLE_INDEX))
        ];
    }

    protected $listeners = ['refreshUser' => 'refreshModel', 'confirmDisable2FA' => 'confirmDisable2FA'];

    public function refreshModel() {
        $this->user->refresh();
        $this->mount($this->user);
    }

    public function mount($user) {
        $this->roles = User::ROLE_LABELS;
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->is_active = $user->is_active;
        $this->has_2fa = !empty($user->two_factor_secret);
        if (!empty($user->created_at)) {
            $this->created_at = $user->created_at->format('d/m/Y H:i');
        }
        if (!empty($user->updated_at)) {
            $this->updated_at = $user->updated_at->format('d/m/Y H:i');
        }
        $this->role = $user->role;
        $this->logged_in = $user->logged_in;
    }

    public function confirmDisable2FA()
    {
        $this->dispatchBrowserEvent('confirm-disable-2fa');
    }

    public function updateUser() {

        $this->authorize('update', $this->user);

        if (auth()->user()->id == $this->user->id) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Cant update user')
            ]);
            return;
        }

        $this->validate();

        $this->user->name = $this->name;
        $this->user->email = $this->email;
        $this->user->is_active = $this->is_active;
        $this->user->role = $this->role;
        $this->user->save();

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('User updated')
        ]);
    }

    public function disable2FA() {
        $this->authorize('update', $this->user);

        if (auth()->user()->id == $this->user->id) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Cant update user')
            ]);
            return;
        }

        $this->user->two_factor_secret = null;
        $this->user->save();

        $this->refreshModel();
        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('2FA deactivated for user')
        ]);
    }

    public function render()
    {
        return view('livewire.admin.user.update');
    }
}








