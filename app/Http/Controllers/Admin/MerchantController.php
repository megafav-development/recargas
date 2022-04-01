<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;

class MerchantController extends Controller {

    public function index() {
        return view('admin.merchants.index');
    }

    public function show(Merchant $merchant) {
        return view('admin.merchants.show', ['merchant' => $merchant]);
    }

}
