<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeCreate extends Component
{

    public $creatingEmployee = false;
    public $name = '';
    public $email = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255'
    ];

    public function openCreateEmployeeModal()
    {
        $this->resetErrorBag();
        $this->name = '';
        $this->email = '';
        $this->creatingEmployee = true;
    }

    public function createEmployee()
    {

        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make(Str::random(15)),
            'role' => User::ROLES['EMPLOYEE']
        ]);

        $this->creatingEmployee = false;
        $this->emit('newEmployee');

    }

    public function render()
    {
        return view('livewire.admin.employee-create');
    }
}
