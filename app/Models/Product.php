<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'price',
        'cost',
        'product_group_id'
    ];

    public function merchants()
    {
        return $this->belongsToMany(Merchant::class, 'product_merchant')->withPivot('price_proportion');
    }

    public function productGroup()
    {
        return $this->belongsTo(ProductGroup::class, 'product_groups');
    }

    public function costs() {
        return $this->hasMany(ProductCost::class, 'product_id');
    }

    public function makeDefaultCost($currency_code) {
        $cost = $this->costs()
            ->where('currency_code', '=', $currency_code)
            ->first();

        if (empty($cost)) {
            return false;
        }

        $default_costs = $this->costs()
            ->where('is_default', '=', true)
            ->get();

        foreach ($default_costs as $default_cost) {
            $default_cost->is_default = false;
            $default_cost->save();
        }

        $cost->is_default = true;
        $cost->is_active = true;
        return $cost->save();
    }

}
