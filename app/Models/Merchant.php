<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;

class Merchant extends Model
{

    protected $fillable = ['name', 'api_key', 'api_secret'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_merchant')->withPivot('price_proportion');
    }

    public function employees() {
        return $this->belongsToMany(User::class, 'employee_merchant', 'merchant_id', 'employee_id');
    }

}
