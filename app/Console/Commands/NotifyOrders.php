<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class NotifyOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:notify-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify orders to merchants';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit_date = now()->subDays(7)->startOfDay();

        $orders = Order::where('notify', '=', true)
            ->where('created_at', '>=', $limit_date)
            ->get();

        $this->withProgressBar($orders, function ($order) {

            try {
                $payload = $order->getApiData();

                $response = Http::notification($order->merchant, $payload)
                    ->post($order->notification_url, $payload);

                if ($response->status() == 200) {
                    $this->info('Order ' . $order->id . ' notified successfully');
                    $order->notify = false;
                    $order->save();
                } else {
                    Log::error('Error notifying order ' . $order->id . ', status: ' . $response->status());
                    $this->error('Error notifying order ' . $order->id . ', status: ' . $response->status());
                }

            } catch (\Exception $ex) {
                Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
                $this->error($ex->getMessage());
            }

        });
    }
}
