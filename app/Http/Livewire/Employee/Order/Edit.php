<?php

namespace App\Http\Livewire\Employee\Order;

use App\Http\Helpers\OrdersManager;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{

    use AuthorizesRequests;

    public $order;
    public $receipt;
    public $error_description;
    public $product_costs;
    public $default_currency;
    public $product_cost;
    public $error_to_client;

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

        if (OrdersManager::setOrderError($this->order, $this->error_description, $this->error_to_client) !=
            OrdersManager::RETURN_CODES['SUCCESS']) {

            $this->dispatchBrowserEvent('toastr:error', [
                'message' => trans('An error ocurred')
            ]);
            return;
        }

        return redirect()->route('employee.orders.show', $this->order->id);
    }

    public function setOrderReceipt() {

        $this->authorize('update', $this->order);

        $this->validate([
            'receipt' => 'required|string',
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

        return redirect()->route('employee.orders.show', $this->order->id);

    }


    public function render()
    {
        return view('livewire.employee.orders.edit');
    }
}
