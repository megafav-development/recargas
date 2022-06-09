<?php

namespace App\Http\Livewire\Admin\Report;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeProductOrders extends Component
{

    use AuthorizesRequests;

    public $data;
    public $products = [];
    public $users = [];
    public $product_totals = [];
    public $users_totals = [];

    protected $listeners = ['getData'];

    public function mount() {
        $this->getData();
    }

    public function getData($from = null, $to = null, $merchant_id = null, $user_id = null) {

        if (empty($from) || empty($to)) {
            $from = Carbon::now()->subDays(30);
            $to = Carbon::now();
        }

        $products = Product::select(['id', 'name'])->orderBy('name', 'asc')->get();
        $users_query = User::select(['id', 'name'])->orderBy('name', 'asc');
        if (!empty($user_id)) {
            $users_query = $users_query->where('id', '=', $user_id);
        }
        $users = $users_query->get();

        $this->products = $products;
        $this->users = $users;

        $product_totals = [];
        $orders_query = Order::select('orders.product_id as product_id', DB::raw('count(orders.id) as count'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->groupBy('orders.product_id');
        if (!empty($merchant_id)) {
            $orders_query->where('orders.merchant_id', '=', $merchant_id);
        }
        if (!empty($user_id)) {
            $orders_query->where('orders.completed_by', '=', $user_id);
        }
        $orders = $orders_query->get()
            ->keyBy('product_id');
        foreach ($products as $product) {
            if (isset($orders[$product->id])) {
                $product_totals[] = $orders[$product->id]->count;
            } else {
                $product_totals[] = 0;
            }
        }
        $this->product_totals = $product_totals;

        $users_totals = [];
        $orders_query = Order::select('orders.completed_by as order_completed_by', DB::raw('count(orders.id) as count'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->groupBy('order_completed_by');
        if (!empty($merchant_id)) {
            $orders_query->where('orders.merchant_id', '=', $merchant_id);
        }
        if (!empty($user_id)) {
            $orders_query->where('orders.completed_by', '=', $user_id);
        }
        $orders = $orders_query->get()
            ->keyBy('order_completed_by');
        foreach ($users as $user) {
            if (isset($orders[$user->id])) {
                $users_totals[] = $orders[$user->id]->count;
            } else {
                $users_totals[] = 0;
            }
        }
        $this->users_totals = $users_totals;

        $all_data = [];
        foreach ($products as $product) {
            $product_data = [];
            $orders_query = Order::select('orders.completed_by as order_completed_by', DB::raw('count(orders.id) as count'))
                ->whereDate('orders.completed_at', '>=', $from)
                ->whereDate('orders.completed_at', '<=', $to)
                ->where('orders.product_id', '=', $product->id)
                ->groupBy('order_completed_by');

            if (!empty($merchant_id)) {
                $orders_query->where('merchant_id', '=', $merchant_id);
            }
            if (!empty($user_id)) {
                $orders_query->where('orders.completed_by', '=', $user_id);
            }
            $orders = $orders_query->get()
                ->keyBy('order_completed_by');
            foreach ($users as $user) {
                if (isset($orders[$user->id])) {
                    $product_data[$user->id] = $orders[$user->id]->count;
                } else {
                    $product_data[$user->id] = 0;
                }
            }

            $all_data[$product->id] = $product_data;
        }
        $this->data = $all_data;
    }

    public function render()
    {
        return view('livewire.admin.report.employee-product-orders');
    }
}
