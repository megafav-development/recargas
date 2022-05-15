<?php

namespace App\Http\Controllers\Employee;

use App\Models\Order;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    /**
     * Show the user profile screen.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (Auth::user()->cannot('viewAny', Order::class))
            abort(401);

        return view('employee.orders');
    }

    public function show(Order $order) {

        if (Auth::user()->cannot('view', $order))
            abort(401);

        return view('employee.order-show', ['order' => $order]);
    }
}
