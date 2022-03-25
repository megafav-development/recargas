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

        $products = Product::select('products.id as id', 'products.name as name', 'product_groups.name as groupName')
            ->join('product_groups', 'products.product_group_id', '=', 'product_groups.id')
            ->get()
            ->sortBy('name', SORT_STRING)
            ->toArray();

        $allowed_products = $merchant->products()
            ->select('id')
            ->orderBy('name')
            ->pluck('id');

        foreach($products as $product) {
            // If activated
            if ( request($product['id'].'_is_active') && !$allowed_products->contains($product['id']) ) {
                $price_proportion = 1;
                if (request($product['id'].'_proportion')) {
                    $price_proportion = request($product['id'].'_proportion');
                }
                $insertAllowedProducts[] = [
                    'product_id' => $product['id'],
                    'merchant_id' => $merchant->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'price_proportion' => $price_proportion
                ];
            // If deactivated
            } elseif ( empty($product['id'].'_is_active') && $allowed_products->contains($product['id']) ) {
                $deleteAllowedProducts[] = $product['id'];
            }
        }

        if (count($insertAllowedProducts) > 0) {
            ProductMerchant::insert($insertAllowedProducts);
            //$message[] = count($insertAllowedProducts) . ' productos habilitados';
        }

        if (count($deleteAllowedProducts) > 0) {
            $merchant->products()
                ->whereIn('products.id', $deleteAllowedProducts)
                ->delete();
            // $message[] = count($deleteAllowedProducts) . ' productos deshabilitados';
        }

        return redirect()->route('merchants.show', $merchant->id);
    }

}
