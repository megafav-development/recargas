<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class NewOrderController extends Controller {

    public function __invoke(Request $request) {

        $order_id = $request->input('order_id');
        $client_name = $request->input('client_name');
        $client_email = $request->input('client_email');
        $service_user_id = $request->input('user_id');
        $product_code = $request->input('product_code');

        $product = Product::where([
            'code' => $product_code
        ])->first();

        if (empty($product)) {
            throw new \Exception("product $product_code not found");
        }

        $order = new Order();
        $order->external_id = $order_id;
        $order->client_name = $client_name;
        $order->client_email = $client_email;
        $order->product_id = $product->id;
        $order->service_user_id = $service_user_id;
        $order->merchant_id = 1;
        $order->employee_id = 2;
        $order->status = Order::STATUS['ASSIGNED'];

        $order->save();

        // OrderCreated::dispatch($order);

        return response()->json([
            'id' => $order->id,
            'code' => 0
        ]);
    }

}
