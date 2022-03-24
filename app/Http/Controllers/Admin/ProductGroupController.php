<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductGroup;

class ProductGroupController extends Controller {

    public function index() {
        return view('product-groups.index');
    }

    public function show(ProductGroup $product_group) {
        return view('product-groups.show', ['product_group' => $product_group]);
    }


}
