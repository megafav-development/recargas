<?php

declare(strict_types = 1);

namespace App\Charts\Admin;

use App\Models\Order;
use App\Models\User;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeOrdersCount extends BaseChart
{
    public ?string $name = 'admin_employee_orders_count';
    public ?array $middlewares = ['auth', 'role:super_admin'];

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {

        $from = $request->input('from');
        $to = $request->input('to');
        $merchant = $request->input('merchant');
        $user = $request->input('user');
        $labels = [];

        if (empty($from) || empty($to)) {
            $from = Carbon::now()->subDays(30);
            $to = Carbon::now();
        }

        $orders_query = Order::select(DB::raw('count(orders.id) as count'), 'orders.completed_by as orders_completed_by')
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->groupBy('orders.completed_by')
            ->orderBy('count', 'desc');

        if (!empty($merchant)) {
            $orders_query->where('merchant_id', '=', $merchant);
        }
        if (!empty($user)) {
            $orders_query->where('completed_by', '=', $user);
        }

        $orders = $orders_query->get();

        $users = User::all(['id', 'name'])->keyBy('id');;

        foreach($orders as $order) {
            $labels[] = $users[$order->orders_completed_by]->name;
        }

        $data = [];
        foreach($orders as $order) {
            $data[] = $order->count;
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total', $data);
    }
}
