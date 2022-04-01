<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;

class ReceiptTypeController extends Controller {

    public function index() {
        return view('admin.receipt-types.index');
    }

}
