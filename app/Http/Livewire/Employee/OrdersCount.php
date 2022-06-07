<?php

namespace App\Http\Livewire\Employee;

use App\Models\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrdersCount extends Component
{

    use AuthorizesRequests;

    public $date;
    public $orders_count;

    public function mount() {
        $this->date = now()->format('Y-m-d');
        $this->loadDate();
    }

    public function loadDate() {
        $user = Auth::user();
        $this->orders_count = Order::where('completed_by', '=', $user->id)
            ->whereDate('completed_at', '=', $this->date)
            ->count();
    }

    /*
     * Render the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.employee.orders-count');
    }
}
