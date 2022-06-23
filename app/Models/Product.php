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

}
