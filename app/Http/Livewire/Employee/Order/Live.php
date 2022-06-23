<?php

namespace App\Http\Livewire\Employee\Order;

use App\Jobs\OrderNotification;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        $this->order->error_description = $this->error_description;
        $this->order->status = Order::STATUS['ERROR'];
        $this->order->notify = true;
        $this->order->completed_by = Auth::user()->id;
        $this->order->completed_at = Carbon::now();
        $this->order->save();

        $this->showingOrder = false;

        foreach ($this->orders as $key => $value) {
            if ($value->id == $this->order->id) {
                unset($this->orders[$key]);
            }
        }

        OrderNotification::dispatch($this->order)->onQueue('default');
    }

    public function completeOrder() {

        $this->authorize('update', $this->order);

        $this->validate([
            'receipt' => 'required|string'
        ]);

        $now = Carbon::now();

        if ($this->order->status == Order::STATUS['COMPLETE']) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Order already complete')
            ]);
            return;
        }

        $product = $this->order->product;

        if (!empty($this->product_cost)) {
            $cost = $product->costs()
                ->where('currency_code', '=', $this->product_cost)
                ->where('is_active', '=', true)
                ->first();
        } else {
            $cost = $product->costs()
                ->where('is_active', '=', true)
                ->where('is_default', '=', true)
                ->first();
        }

        if (empty($cost)) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Cost not found and or default cost not set')
            ]);
            return;
        }

        try {
            DB::beginTransaction();

            $merchant = $this->order->merchant;

            DB::table('orders')
                ->where('id', '=', $this->order->id)
                ->update([
                    'status' => Order::STATUS['COMPLETE'],
                    'receipt' => $this->receipt,
                    'notify' => true,
                    'updated_at' => $now,
                    'completed_by' => Auth::user()->id,
                    'completed_at' => $now,
                    'price' => $product->price,
                    'cost' => $cost->amount,
                    'currency_code' => $cost->currency_code
                ]);

            if (!$merchant->is_free) {
                DB::table('merchants')
                    ->where('id', '=', $this->order->merchant_id)
                    ->update([
                        'credit' => $merchant->credit - $product->price
                    ]);
            }

            DB::commit();

            OrderNotification::dispatch($this->order)->onQueue('default');
            $this->showingOrder = false;

            foreach ($this->orders as $key => $value) {
                if ($value->id == $this->order->id) {
                    unset($this->orders[$key]);
                }
            }

        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Error completing order')
            ]);
        }

    }

    public function openOrder($id) {

        $order = Order::find($id);

        $this->authorize('view', $order);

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
