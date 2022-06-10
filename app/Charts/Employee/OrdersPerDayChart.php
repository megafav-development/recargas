<?php

declare(strict_types = 1);

namespace App\Charts\Employee;

use App\Models\Order;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrdersPerDayChart extends BaseChart
{

    public ?string $name = 'employee_orders_per_day_chart';
    public ?array $middlewares = ['auth', 'role:employee'];

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {

        $from = $request->input('from');
        $to = $request->input('to');

        if (empty($from) || empty($to)) {
            $from = Carbon::now()->subDays(30);
            $to = Carbon::now();
        }

        $orders = Order::select(DB::raw('DATE(orders.completed_at) as date_completed_at'), DB::raw('count(orders.id) as count'))
            ->whereDate('orders.completed_at', '>=', $from)
            ->whereDate('orders.completed_at', '<=', $to)
            ->where('completed_by', '=', Auth::user()->id)
            ->groupBy('date_completed_at')
            ->get();

        $days = CarbonPeriod::create($from, $to);
        $data = [];

        foreach($days as $day) {
            $data[$day->toDateString()] = 0;
        }

        foreach($orders as $order) {
            $data[$order->date_completed_at] = $order->count;
        }

        $formattedDays = [];
        foreach($days as $day) {
            $formattedDays[] = $day->toDateString();
        }

        $data1 = [];
        foreach($data as $key => $d) {
            $data1[] = $d;
        }

        return Chartisan::build()
            ->labels($formattedDays)
            ->dataset('Total', $data1);
    }
}
