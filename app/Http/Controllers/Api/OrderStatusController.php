<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiErrorResponse;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderStatusController extends Controller {

    public function __invoke(Request $request, $order_id) {

        try {

            $merchant = $request->attributes->get('api_merchant');

            if (empty($merchant)) {
                return response('Merchant not available from controller', 500);
            }

            $order = Order::where('merchant_id', '=', $merchant->id)
                ->where('external_id', '=', $order_id)
                ->first();

            if (empty($order)) {
                return ApiErrorResponse::getResponse(3);
            }

            $status = $order->responseStatus();

            $payload  = [
                'id' => $order->id,
                'order_id' => $order->external_id,
                'status' => $status,
                'code' => 0
            ];

            if ($status == 'COMPLETE') {
                $payload['receipt'] = $order->receipt;
            } else if ($status == 'ERROR') {
                $payload['error_description'] = $order->error_description;
            }

            return response()->json($payload);

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            return response('', 500);
        }
    }

}
