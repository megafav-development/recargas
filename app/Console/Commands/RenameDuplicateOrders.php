<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RenameDuplicateOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:rename-duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rename duplicate external ids before applying uniqueness migration';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $duplicate_orders = DB::table('orders')
            ->selectRaw('external_id, count(external_id)')
            ->groupBy('external_id')
            ->having('count(external_id)', '>', 1)
            ->get();

        foreach ($duplicate_orders as $order) {
            $update_orders = Order::select(['id', 'external_id'])
                ->where('external_id', '=', $order->external_id)
                ->limit(1000)
                ->offset(1)
                ->get();

            $i = 0;
            foreach ($update_orders as $update_order) {
                $new_external_id = $update_order->external_id . "_duplicate_" . $i;
                $update_order->external_id = $new_external_id;
                $this->info("Updating order $update_order->id external id to " . $new_external_id);
                $update_order->save();
                $i++;
            }
        }
    }
}
