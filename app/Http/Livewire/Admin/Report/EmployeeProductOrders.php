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

    public $completed_data;
    public $error_data;
    public $products = [];
    public $users = [];
    public $product_totals_completed = [];
    public $product_totals_error = [];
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
        $orders_query_clone = clone $orders_query;
        $orders_completed = $orders_query->where('status', '=', Order::STATUS['COMPLETE']);
        $orders_error = $orders_query_clone->where('status', '=', Order::STATUS['ERROR']);

        $product_totals = [];
        $orders = $orders_completed->get()
            ->keyBy('product_id');
        foreach ($products as $product) {
            if (isset($orders[$product->id])) {
                $product_totals[] = $orders[$product->id]->count;
            } else {
                $product_totals[] = 0;
            }
        }
        $this->product_totals_completed = $product_totals;

        $product_totals = [];
        $orders = $orders_error->get()
            ->keyBy('product_id');
        foreach ($products as $product) {
            if (isset($orders[$product->id])) {
                $product_totals[] = $orders[$product->id]->count;
            } else {
                $product_totals[] = 0;
            }
        }
        $this->product_totals_error = $product_totals;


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

        $orders_query = Order::select('orders.completed_by as order_completed_by', 'orders.product_id as order_product_id', DB::raw('count(*) as count'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->groupBy(['order_completed_by', 'order_product_id']);

        if (!empty($merchant_id)) {
            $orders_query->where('merchant_id', '=', $merchant_id);
        }
        if (!empty($user_id)) {
            $orders_query->where('orders.completed_by', '=', $user_id);
        }

        $orders_query_clone = clone $orders_query;
        $completed_orders = $orders_query->where('orders.status', '=', Order::STATUS['COMPLETE'])->get();
        $error_orders = $orders_query_clone->where('orders.status', '=', Order::STATUS['ERROR'])->get();

        $orders_by_products = [];
        foreach ($products as $product) {
            $orders_by_products[$product->id] = [];
        }
        foreach ($completed_orders as $order) {
            $orders_by_products[$order->order_product_id][$order->order_completed_by] = $order->count;
        }
        $this->completed_data = $orders_by_products;

        $orders_by_products = [];
        foreach ($products as $product) {
            $orders_by_products[$product->id] = [];
        }
        foreach ($error_orders as $order) {
            $orders_by_products[$order->order_product_id][$order->order_completed_by] = $order->count;
        }
        $this->error_data = $orders_by_products;
    }

    public function render()
    {
        return view('livewire.admin.report.employee-product-orders');
    }
}
