<?php

namespace App\Http\Livewire\Employee\Report;

use App\Models\Order;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeProductOrders extends Component
{

    use AuthorizesRequests;

    public $data_complete;
    public $data_error;
    public $products = [];
    public $product_totals = [];

    protected $listeners = ['getData'];

    public function mount() {
        $this->getData();
    }

    public function getData($from = null, $to = null) {

        if (empty($from) || empty($to)) {
            $from = Carbon::now()->subDays(30);
            $to = Carbon::now();
        }

        $user_id = Auth::user()->id;

        $products = Product::select(['id', 'name'])->orderBy('name', 'asc')->get();
        $this->products = $products;

        $orders = Order::select('orders.product_id as order_product_id', DB::raw('count(*) as count'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->where('orders.completed_by', '=', $user_id)
            ->groupBy('order_product_id');

        $orders_completed = clone $orders;
        $orders_completed = $orders_completed->where('status', '=', Order::STATUS['COMPLETE'])
            ->get()
            ->keyBy('order_product_id');

        $orders_error = $orders->where('status', '=', Order::STATUS['ERROR'])
            ->get()
            ->keyBy('order_product_id');

        $data = [];
        foreach ($products as $product) {
            if ($orders_completed->has($product->id)) {
                $data[] = $orders_completed->get($product->id)->count;
            } else {
                $data[] = 0;
            }
        }
        $this->data_complete = $data;

        $data = [];
        foreach ($products as $product) {
            if ($orders_error->has($product->id)) {
                $data[] = $orders_error->get($product->id)->count;
            } else {
                $data[] = 0;
            }
        }
        $this->data_error = $data;
    }

    public function render()
    {
        return view('livewire.employee.report.employee-product-orders');
    }
}
