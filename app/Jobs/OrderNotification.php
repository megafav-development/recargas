<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderNotification implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 10;

    protected $order;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function retryUntil()
    {
        return now()->addMinutes(5);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            if ($this->order->notify == true) {

                $status = $this->order->responseStatus();
                $payload = [
                    'id' => $this->order->id,
                    'order_id' => $this->order->external_id,
                    'status' => $status
                ];

                if ($status == 'COMPLETE') {
                    $payload['receipt'] = $this->order->receipt;
                } else if ($status == 'ERROR') {
                    $payload['error_description'] = $this->order->error_description;
                }

                $response = Http::post($this->order->notification_url, $payload);

                if ($response->status() == 200) {
                    $this->order->notify = false;
                    $this->order->save();
                } else {
                    $this->fail();
                }
            }
        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            $this->fail($ex->getMessage());
        }
    }
}
