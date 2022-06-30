<?php

namespace App\Http\Helpers;

use App\Jobs\OrderNotification;
use App\Models\Order;
use App\Models\Merchant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class OrdersManager {

    public const RETURN_CODES = [
        'ORDER_ALREADY_COMPLETE' => 0,
        'COST_NOT_FOUND' => 1,
        'SUCCESS' => 2,
        'ERROR' => 3
    ];

    public static function setOrderError(Order $order, $error_description, $error_to_client) {

        try {
            $order->error_description = $error_description;
            $order->status = Order::STATUS['ERROR'];
            $order->notify = true;
            $order->completed_by = Auth::user()->id;
            $order->completed_at = Carbon::now();
            $order->error_to_client = $error_to_client == true;

            $order->save();

            OrderNotification::dispatch($order)->onQueue('default');

            return self::RETURN_CODES['SUCCESS'];

        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();

            return self::RETURN_CODES['ERROR'];
        }

    }

    public static function completeOrder(Merchant $merchant, Order $order, $currency_code, $receipt) {

        $product = $order->product;

        if ($order->status == Order::STATUS['COMPLETE']) {
            return self::RETURN_CODES['ORDER_ALREADY_COMPLETE'];
        }

        if (!empty($currency_code)) {
            $cost = $product->costs()
                ->where('currency_code', '=', $currency_code)
                ->where('is_active', '=', true)
                ->first();
        } else {
            $cost = $product->costs()
                ->where('is_active', '=', true)
                ->where('is_default', '=', true)
                ->first();
        }

        if (empty($cost)) {
            return self::RETURN_CODES['COST_NOT_FOUND'];
        }

        $now = now();

        try {
            DB::beginTransaction();

            DB::table('orders')
                ->where('id', '=', $order->id)
                ->update([
                    'status' => Order::STATUS['COMPLETE'],
                    'receipt' => $receipt,
                    'notify' => true,
                    'updated_at' => $now,
                    'completed_by' => Auth::user()->id,
                    'completed_at' => $now,
                    'price' => $product->price,
                    'cost' => $cost->amount,
                    'currency_code' => $cost->currency_code
                ]);

            if (!$merchant->is_free) {
                DB::table('merchants')
                    ->where('id', '=', $order->merchant_id)
                    ->update([
                        'credit' => $merchant->credit - $product->price
                    ]);
            }

            DB::commit();

            OrderNotification::dispatch($order)->onQueue('default');

            return self::RETURN_CODES['SUCCESS'];

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            DB::rollBack();

            return self::RETURN_CODES['ERROR'];
        }

    }

}
