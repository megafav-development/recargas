<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AssignOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:assign';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign unnasigned orders to logged employees';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {

            $now = now();

            $orders_per_employee = Setting::where('name', '=', 'orders_per_employee')
                ->first();

            if (empty($orders_per_employee)) {
                $this->error('orders_per_employee not defined');
                Log::error('orders_per_employee not defined');
                return 0;
            }

            $orders_per_employee = $orders_per_employee->value;

            if (empty($orders_per_employee) || !is_numeric($orders_per_employee)) {
                $this->error('orders_per_employee empty or non numeric');
                Log::error('orders_per_employee empty or non numeric');
                return 0;
            }

            if ($orders_per_employee < 1) {
                $this->error('orders_per_employee must be grater than 0');
                Log::error('orders_per_employee must be grater than 0');
                return 0;
            }

            $employees = User::where('role', '=', USER::ROLES['EMPLOYEE'])
                ->where('logged_in', '=', true)
                ->where('is_active', '=', true)
                ->get()
                ->shuffle();

            $employee_order_groups = Order::where('status', '=', Order::STATUS['UNASSIGNED'])
                ->orderBy('id', 'asc')
                ->limit($orders_per_employee * $employees->count())
                ->get()
                ->split($employees->count());

            for ($i = 0; $i < $employee_order_groups->count(); $i++) {
                foreach ($employee_order_groups[$i] as $order) {
                    $order->assigned_at = $now;
                    $order->employee_id = $employees[$i];
                    $order->status = Order::STATUS['ASSIGNED'];
                    $modified_orders[] = $order;
                    $order->save();
                }
            }

            return 0;

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . '\n' . $ex->getTraceAsString());
            $this->error($ex->getMessage());
            return 1;
        }
    }
}
