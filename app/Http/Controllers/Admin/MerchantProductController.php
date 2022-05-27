<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Product;
use Illuminate\Support\Carbon;
use App\Models\ProductMerchant;

class MerchantProductController extends Controller {

    public function update(Merchant $merchant) {

        $deleteAllowedProducts = [];
        $insertAllowedProducts = [];
        $now = Carbon::now();

        $products = Product::select('products.id as id', 'products.name as name')
            ->get();

        $allowed_products = $merchant->products;

        foreach($products as $product) {
            // If activated
            $product_id = $product->id;
            if ( request('product_' . $product_id . '_is_active') && !$allowed_products->contains($product_id) ) {
                $insertAllowedProducts[] = [
                    'product_id' => $product_id,
                    'merchant_id' => $merchant->id,
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            // If deactivated
            } elseif ( empty(request('product_' . $product_id . '_is_active')) && $allowed_products->contains($product_id) ) {
                $deleteAllowedProducts[] = $product_id;
            }
        }

        if (count($insertAllowedProducts) > 0) {
            ProductMerchant::insert($insertAllowedProducts);
        }

        if (count($deleteAllowedProducts) > 0) {
            ProductMerchant::where('merchant_id', '=', $merchant->id)
                ->whereIn('product_id', $deleteAllowedProducts)
                ->delete();
        }

        return redirect()->route('admin.merchants.show', $merchant->id);
    }

}
