<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCost;

class ProductController extends Controller {

    public function show(Product $product) {

        $costs = ProductCost::where('product_id', '=', $product->id)
            ->get();

        return view('admin.products.show', ['product' => $product, 'costs' => $costs]);
    }

}
