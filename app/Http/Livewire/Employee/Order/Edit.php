<?php

namespace App\Http\Livewire\Employee\Order;

use App\Jobs\OrderNotification;
use App\Models\Order;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{

    use AuthorizesRequests;

    public $order;
    public $receipt;
    public $error_description;
    public $product_costs;
    public $default_currency;
    public $product_cost;

    public function mount($order)
    {
        $this->order = $order;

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

        if (!empty($this->default_currency)) {
            $this->product_cost = $this->default_currency->code;
        } elseif (!empty($this->product_costs->first)) {
            $this->product_cost = $this->product_costs->first;
        }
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

        OrderNotification::dispatch($this->order)->onQueue('default');
        return redirect()->route('employee.orders.show', $this->order->id);
    }

    public function setOrderReceipt() {

        $this->authorize('update', $this->order);

        $this->validate([
            'receipt' => 'required|string',
        ]);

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

        $now = Carbon::now();

        if ($this->order->status == Order::STATUS['COMPLETE']) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Order already complete')
            ]);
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
            return redirect()->route('employee.orders.show', $this->order->id);

        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Error completing order')
            ]);
        }

    }


    public function render()
    {
        return view('livewire.employee.orders.edit');
    }
}
