<?php

namespace App\Http\Livewire\Admin;

use App\Models\Settings;
use Livewire\Component;

class SettingsUpdate extends Component
{
    public $orders_per_employee;

    protected $rules = [
        'orders_per_employee' => 'required|numeric|min:1',
    ];

    public function mount() {
        $orders_per_employee = Settings::where('name', '=', 'orders_per_employee')->first();
        if (!empty($orders_per_employee)) {
            $this->orders_per_employee = $orders_per_employee->value;
        }
    }

    public function updateSettings() {

        $this->validate();

        Settings::updateOrCreate(
            ['name' => 'orders_per_employee'],
            ['value' => $this->orders_per_employee]
        );

        $this->dispatchBrowserEvent('toastr:success', [
            'message' => trans('Settings updated')
        ]);
    }

    public function render()
    {
        return view('livewire.admin.settings-update');
    }
}








