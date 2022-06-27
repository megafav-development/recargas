<?php

namespace App\Http\Livewire\Admin\Report;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Currency;

class Costs extends Component
{

    use AuthorizesRequests;

    public $products = [];
    public $users = [];
    public $currencies = [];

    public $data = [];
    public $total_data = [];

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
        $currencies = Currency::select(['code'])->orderBy('code', 'desc')->get();

        if (!empty($user_id)) {
            $users_query = $users_query->where('id', '=', $user_id);
        }
        $users = $users_query->get();

        $this->users = $users;
        $this->products = $products;
        $this->currencies = $currencies;
        $this->products = $products;

        $orders_query = Order::select('orders.product_id', 'currency_code', DB::raw('sum(orders.cost) as orders_sum'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->where('orders.currency_code', '!=', null)
            ->where('orders.cost', '!=', null)
            ->where('status', '=', Order::STATUS['COMPLETE'])
            ->groupBy(['product_id', 'currency_code']);

        if (!empty($merchant_id)) {
            $orders_query->where('orders.merchant_id', '=', $merchant_id);
        }
        if (!empty($user_id)) {
            $orders_query->where('orders.completed_by', '=', $user_id);
        }

        $orders = $orders_query->get()->groupBy('product_id');

        $data = [];
        foreach ($products as $product) {
            if ($orders->has($product->id)) {
                $data[$product->id] = [];
                $product_orders_by_code = $orders->get($product->id)->keyBy('currency_code');
                foreach ($currencies as $currency) {
                    $amount = 0;
                    if ($product_orders_by_code->has($currency->code)) {
                        $amount = $product_orders_by_code->get($currency->code)->orders_sum;
                    }
                    $data[$product->id][$currency->code] = $amount;
                }
            }
        }
        $this->data = $data;

        $orders_total_query = Order::select('orders.currency_code', DB::raw('sum(orders.cost) as orders_sum'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->where('orders.currency_code', '!=', null)
            ->where('orders.cost', '!=', null)
            ->where('status', '=', Order::STATUS['COMPLETE'])
            ->groupBy('currency_code');

        if (!empty($merchant_id)) {
            $orders_total_query->where('orders.merchant_id', '=', $merchant_id);
        }
        if (!empty($user_id)) {
            $orders_total_query->where('orders.completed_by', '=', $user_id);
        }

        $orders_total = $orders_total_query->get()->keyBy('currency_code');

        $total_data = [];
        foreach ($currencies as $currency) {
            $amount = 0;
            if ($orders_total->has($currency->code)) {
                $amount = $orders_total->get($currency->code)->orders_sum;
            }
            $total_data[$currency->code] = $amount;
        }

        $this->total_data = $total_data;

    }

    public function render()
    {
        return view('livewire.admin.report.costs');
    }
}
