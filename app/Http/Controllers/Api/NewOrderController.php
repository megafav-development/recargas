<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiErrorResponse;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductMerchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class NewOrderController extends Controller {

    public function __invoke(Request $request) {

        try {

            $merchant = $request->attributes->get('api_merchant');
            if (empty($merchant)) {
                return response('Merchant not available from controller', 500);
            }

            $validator = Validator::make($request->all(), [
                'client_name'       => 'required|string|max:255',
                'client_email'      => 'required|string|max:255',
                'client_user_id'    => 'required|string|max:255',
                'order_id'          => 'required|alpha_dash|max:255',
                'product_code'      => 'required|exists:products,code',
                'notification_url'  => 'required|url'
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return ApiErrorResponse::getResponse(13, $error);
            }

            $external_id = $request->input('order_id');
            $client_name = $request->input('client_name');
            $client_email = $request->input('client_email');
            $client_user_id = $request->input('client_user_id');
            $product_code = $request->input('product_code');
            $notification_url = $request->input('notification_url');

            $product = Product::where([
                'code' => $product_code,
                'is_active' => true
            ])->first();

            if (empty($product)) {
                return ApiErrorResponse::getResponse(2);
            }

            if (! ProductMerchant::where('merchant_id', '=', $merchant->id)
                ->where('product_id', '=', $product->id)
                ->exists() )
            {
                return ApiErrorResponse::getResponse(4);
            }

            if (!$merchant->is_free) {
                if ($product->price > $merchant->credit) {
                    return ApiErrorResponse::getResponse(5);
                }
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
            $order->notification_url = $notification_url;
            $order->status = Order::STATUS['UNASSIGNED'];
            // $order->price = $product->price;
            // $order->cost = $product->cost;

            $order->save();

            return response()->json([
                'id' => $order->id,
                'order_id' => $order->external_id,
                'code' => 0
            ]);

        } catch (\Exception $ex) {
            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            return response('', 500);
        }
    }

}
