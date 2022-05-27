<?php

namespace App\Http\Livewire\Admin\User;

use Livewire\Component;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Create extends Component
{

    use AuthorizesRequests;

    public $creatingUser = false;
    public $name = '';
    public $email = '';
    public $role = '';
    public $roles;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLE_INDEX))
        ];
    }

    public function mount() {
        $this->roles = User::ROLE_LABELS;
    }

    public function openCreateUserModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->email = '';
        $this->role = '';
        $this->creatingUser = true;
    }

    public function createUser()
    {
        $this->authorize('create', User::class);

        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make(Str::random(15)),
            'role' => $this->role
        ]);

        $this->creatingUser = false;
        $this->emit('newUser');

    }

    public function render()
    {
        return view('livewire.admin.user.create');
    }
}
