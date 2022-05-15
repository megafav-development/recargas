<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiErrorResponse;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewOrderController extends Controller {

    public function __invoke(Request $request) {

        try {

            $merchant = $request->attributes->get('api_merchant');
            if (empty($merchant)) {
                return response('Merchant not available from controller', 500);
            }

            $request->validate([
                'client_name' => 'required|string|max:255',
                'client_email' => 'required|string|max:255',
                'client_user_id' => 'required|string|max:255',
                'order_id' => 'required|string|max:255',
                'product_code' => 'required|exists:products,code',
            ]);

            $external_id = $request->input('order_id');
            $client_name = $request->input('client_name');
            $client_email = $request->input('client_email');
            $client_user_id = $request->input('client_user_id');
            $product_code = $request->input('product_code');

            $product = Product::where([
                'code' => $product_code
            ])->first();

            if (empty($product)) {
                return ApiErrorResponse::getResponse(1);
            }

            $repeated_order_id = Order::where('merchant_id', '=', $merchant->id)
                ->where('external_id', '=', $external_id)
                ->exists();

            if ($repeated_order_id) {
                return ApiErrorResponse::getResponse(1);
            }

            $order = new Order();
            $order->external_id = $external_id;
            $order->client_name = $client_name;
            $order->client_email = $client_email;
            $order->product_id = $product->id;
            $order->service_user_id = $client_user_id;
            $order->merchant_id = $merchant->id;
            $order->status = Order::STATUS['UNASSIGNED'];

            $order->save();

            return response()->json([
                'id' => $order->id,
                'code' => 0
            ]);

        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return response('', 500);
        }
    }

}
