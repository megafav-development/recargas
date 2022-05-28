<?php

namespace App\Console\Commands;

use App\Models\Merchant;
use App\Models\Order;
use App\Models\Settings;
use Illuminate\Console\Command;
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

            $orders_per_employee = Settings::where('name', '=', 'orders_per_employee')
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

            $merchants = Merchant::where('is_active', '=', true)
                ->get();

            foreach ($merchants as $merchant) {

                $employees = $merchant->employees()
                    ->where('logged_in', '=', true)
                    ->where('is_active', '=', true)
                    ->get(['id'])
                    ->shuffle();

                $employee_order_groups = Order::where('status', '=', Order::STATUS['UNASSIGNED'])
                    ->where('merchant_id', '=', $merchant->id)
                    ->orderBy('id', 'asc')
                    ->limit($orders_per_employee * $employees->count())
                    ->get(['id', 'assigned_at', 'employee_id', 'status'])
                    ->split($employees->count());

                for ($i = 0; $i < $employee_order_groups->count(); $i++) {
                    foreach ($employee_order_groups[$i] as $order) {
                        $order->assigned_at = $now;
                        $order->employee_id = $employees[$i]->id;
                        $order->status = Order::STATUS['ASSIGNED'];
                        $order->save();
                        Log::info("Order $order->id assigned to employee $order->employee_id");
                    }
                }

            }

            return 0;

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            $this->error($ex->getMessage());
            return 1;
        }
    }
}
