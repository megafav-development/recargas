<?php

namespace App\Http\Controllers\Employee;

use App\Models\Order;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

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

        return view('employee.orders.index');
    }

    public function show(Order $order) {

        if (Auth::user()->cannot('view', $order))
            abort(401);

        return view('employee.orders.show', ['order' => $order]);
    }
}
