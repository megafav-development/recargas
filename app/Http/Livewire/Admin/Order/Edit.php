<?php

namespace App\Http\Livewire\Admin\Order;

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

    public function mount($order)
    {
        $this->order = $order;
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

        OrderNotification::dispatch($this->order)->onQueue('default');
        return redirect()->route('admin.orders.show', $this->order->id);
    }

    public function setOrderReceipt() {

        $this->authorize('update', $this->order);

        $this->validate([
            'receipt' => 'required|string'
        ]);

        $now = Carbon::now();


        if ($this->order->status == Order::STATUS['COMPLETE']) {
            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('Order already complete')
            ]);
        }

        try {
            DB::beginTransaction();

            $merchant = $this->order->merchant;
            $product = $this->order->product;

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
                    'cost' => $product->cost
                ]);
            DB::table('merchants')
                ->where('id', '=', $this->order->merchant_id)
                ->update([
                    'credit' => $merchant->credit - $product->price
                ]);

            DB::commit();
        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();
        }

        OrderNotification::dispatch($this->order)->onQueue('default');
        return redirect()->route('admin.orders.show', $this->order->id);

    }


    public function render()
    {
        return view('livewire.admin.order.edit');
    }
}
