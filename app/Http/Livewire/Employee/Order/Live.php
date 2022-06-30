<?php

namespace App\Http\Livewire\Employee\Order;

use App\Http\Helpers\OrdersManager;
use App\Models\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Live extends Component
{

    use AuthorizesRequests;

    public $orders;
    public $order;
    public $error_description;
    public $receipt;
    public $showingOrder = false;

    public $product_costs = [];
    public $default_currency;
    public $product_cost;

    // Order properties
    public $merchant_name;
    public $product_name;
    public $client_email;
    public $client_name;
    public $external_id;
    public $service_user_id;
    public $status;
    public $order_id;
    public $error_to_client;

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
                'message' => $orders->count() . ' ' . trans('Orders added')
            ]);
            $this->dispatchBrowserEvent('notification_sound');
        }
    }

    public function mount() {

        $user_id = auth()->user()->id;
        $this->orders = Order::where('employee_id' , '=', $user_id)
            ->with('product')
            ->with('merchant')
            ->where('status', '=', Order::STATUS['ASSIGNED'])
            ->orderBy('id', 'asc')
            ->get()
            ->keyBy('id');

    }

    public function setOrderError() {

        $this->authorize('update', $this->order);

        $this->validate([
            'error_description' => 'required|string'
        ]);

        if (OrdersManager::setOrderError($this->order, $this->error_description, $this->error_to_client) !=
            OrdersManager::RETURN_CODES['SUCCESS']) {

            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('An error ocurred')
            ]);
            return;
        }

        $this->showingOrder = false;

        foreach ($this->orders as $key => $value) {
            if ($value->id == $this->order->id) {
                unset($this->orders[$key]);
            }
        }

    }

    public function completeOrder() {

        $this->authorize('update', $this->order);

        $this->validate([
            'receipt' => 'required|string'
        ]);

        $return_code = OrdersManager::completeOrder($this->order->merchant, $this->order, $this->product_cost, $this->receipt);

        switch ($return_code) {
            case OrdersManager::RETURN_CODES['ERROR']:
                $this->dispatchBrowserEvent('toastr:error', [
                    'message' => trans('Error completing order')
                ]);
                return;
            case OrdersManager::RETURN_CODES['ORDER_ALREADY_COMPLETE']:
                $this->dispatchBrowserEvent('toastr:error', [
                    'message' => trans('Order already complete')
                ]);
                return;
            case OrdersManager::RETURN_CODES['COST_NOT_FOUND']:
                $this->dispatchBrowserEvent('toastr:error', [
                    'message' => trans('Cost not assigned or not default cost set')
                ]);
                return;
            default:
                break;
        }

        $this->showingOrder = false;

        foreach ($this->orders as $key => $value) {
            if ($value->id == $this->order->id) {
                unset($this->orders[$key]);
            }
        }

    }

    public function openOrder($id) {

        $order = Order::find($id);

        $this->authorize('view', $order);

        $this->order = $order;
        $this->showingOrder = true;
        $this->receipt = "";
        $this->error_description = "";
        $this->error_to_client = true;

        $this->merchant_name = $order->merchant->name;
        $this->product_name = $order->product->name;
        $this->client_email = $order->client_email;
        $this->client_name = $order->client_name;
        $this->external_id = $order->external_id;
        $this->service_user_id = $order->service_user_id;
        $this->status = $order->status;
        $this->order_id = $order->id;

        $this->product_costs = $order->product->costs()
            ->with('currency')
            ->where('is_active', '=', true)
            ->orderBy('is_default', 'desc')
            ->get();

        $this->default_currency = $order->product->costs()
            ->with('currency')
            ->where('is_active', '=', true)
            ->where('is_default', '=', true)
            ->first();

        // if (!empty($this->default_currency)) {
        //     $this->product_cost = $this->default_currency->code;
        // } else {
        //     $this->product_cost = $this->product_costs->first->code;
        // }

        $this->resetErrorBag();

    }

    public function render()
    {
        return view('livewire.employee.orders.live');
    }
}
