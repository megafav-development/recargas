<?php

namespace App\Http\Livewire\Admin\Merchant;

use App\Models\User;
use Livewire\Component;

class EmployeeManage extends Component
{
    public $merchant;
    public $employees;
    public $allowed_employees;
    public $showModal = false;

    public function mount() {
        $this->employees = User::select('id','name', 'is_active')
            ->whereIn('role', [User::ROLES['EMPLOYEE'], User::ROLES['MANAGER']])
            ->get()
            ->sortBy('name', SORT_STRING)
            ->toArray();

        $this->allowed_employees = $this->merchant->employees()
            ->get()
            ->keyBy('id')
            ->toArray();
    }

    public function openModal() {
        $this->showModal = true;
    }

    public function render()
    {
        return view('livewire.admin.merchant.employee-manage');
    }
}
