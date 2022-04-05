<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller {

    public function show(Product $product) {
        return view('admin.products.show', ['product' => $product]);
    }


}
