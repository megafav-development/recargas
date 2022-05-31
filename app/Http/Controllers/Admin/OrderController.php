<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller {

    public function index() {
        return view('admin.orders.index');
    }

    public function show(Order $order) {
        return view('admin.orders.show', ['order' => $order]);
    }

}
