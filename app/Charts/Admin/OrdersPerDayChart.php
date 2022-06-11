<?php

declare(strict_types = 1);

namespace App\Charts\Admin;

use App\Models\Order;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class OrdersPerDayChart extends BaseChart
{
    public ?string $name = 'admin_orders_per_day_chart';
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

        if (empty($from) || empty($to)) {
            $from = Carbon::now()->subDays(30);
            $to = Carbon::now();
        }

        $orders_query = Order::select(DB::raw('DATE(orders.completed_at) as date_completed_at'), DB::raw('count(orders.id) as count'), 'orders.status as order_status')
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->whereIn('orders.status', [Order::STATUS['COMPLETE'], Order::STATUS['ERROR']])
            ->groupBy('date_completed_at', 'order_status');

        if (!empty($merchant)) {
            $orders_query->where('merchant_id', '=', $merchant);
        }
        if (!empty($user)) {
            $orders_query->where('completed_by', '=', $user);
        }

        $orders = $orders_query->get();

        $days = CarbonPeriod::create($from, $to);
        $data_complete1 = [];
        $data_error1 = [];

        foreach($days as $day) {
            $data_complete1[$day->toDateString()] = 0;
            $data_error1[$day->toDateString()] = 0;
        }

        foreach($orders as $order) {
            if ($order->order_status == Order::STATUS['COMPLETE']) {
                $data_complete1[$order->date_completed_at] = $order->count;
            } else {
                $data_error1[$order->date_completed_at] = $order->count;
            }
        }

        $formattedDays = [];
        foreach($days as $day) {
            $formattedDays[] = $day->toDateString();
        }

        $data_complete2 = [];
        foreach($data_complete1 as $key => $d) {
            $data_complete2[] = $d;
        }

        $data_error2 = [];
        foreach($data_error1 as $key => $d) {
            $data_error2[] = $d;
        }

        return Chartisan::build()
            ->labels($formattedDays)
            ->dataset(trans('Complete'), $data_complete2)
            ->dataset(trans('Error'), $data_error2);
    }
}
