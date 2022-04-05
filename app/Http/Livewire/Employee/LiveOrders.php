<?php

namespace App\Http\Livewire\Employee;

use App\Models\Order;
use Livewire\Component;

class LiveOrders extends Component
{

    public $orders;
    public $order;
    public $error_description;
    public $receipt;
    public $showingOrder = false;

    // Order properties
    public $merchant_name;
    public $product_name;
    public $client_email;
    public $client_name;
    public $external_id;
    public $service_user_id;
    public $status;

    protected $listeners = ['refreshLiveOrders' => 'getNewOrders'];

    public function getNewOrders()
    {
        $user_id = auth()->user()->id;
        $last_order = $this->orders->last();
        if (!empty($last_order)) {
            $orders = Order::where('employee_id' , '=', $user_id)
                ->where('status', '=', Order::STATUS['ASSIGNED'])
                ->where('id', '>', $last_order->id)
                ->orderBy('id', 'asc')
                ->get();
        } else {
            $orders = Order::where('employee_id' , '=', $user_id)
                ->where('status', '=', Order::STATUS['ASSIGNED'])
                ->get();
        }

        foreach($orders as $order) {
            $this->orders->push($order);
        }

        if (! $orders->isEmpty()) {
            $this->dispatchBrowserEvent('toastr:success', [
                'message' => $orders->count() . ' Orders added'
            ]);
            $this->dispatchBrowserEvent('notification_sound');
        }
    }

    public function mount() {

        $user_id = auth()->user()->id;
        $this->orders = Order::where('employee_id' , '=', $user_id)
            ->where('status', '=', Order::STATUS['ASSIGNED'])
            ->orderBy('id', 'asc')
            ->get()
            ->keyBy('id');

    }

    public function setOrderError() {
        $this->validate([
            'error_description' => 'required|string'
        ]);
        $this->order->error_description = $this->error_description;
        $this->order->status = Order::STATUS['ERROR'];
        $this->order->save();
        $this->showingOrder = false;

        foreach ($this->orders as $key => $value) {
            if ($value->id == $this->order->id) {
                unset($this->orders[$key]);
            }
        }
    }

    public function completeOrder() {
        $this->validate([
            'receipt' => 'required|string'
        ]);
        $this->order->receipt = $this->receipt;
        $this->order->status = Order::STATUS['PENDING_NOTIFICATION'];
        $this->order->save();
        $this->showingOrder = false;

        foreach ($this->orders as $key => $value) {
            if ($value->id == $this->order->id) {
                unset($this->orders[$key]);
            }
        }

    }

    public function openOrder($id) {
        $order = Order::find($id);
        $this->order = $order;
        $this->showingOrder = true;
        $this->receipt = "";
        $this->error_description = "";

        $this->merchant_name = $order->merchant->name;
        $this->product_name = $order->product->name;
        $this->client_email = $order->client_email;
        $this->client_name = $order->client_name;
        $this->external_id = $order->external_id;
        $this->service_user_id = $order->service_user_id;
        $this->status = $order->status;
    }

    public function render()
    {
        return view('livewire.employee.live-orders');
    }
}
