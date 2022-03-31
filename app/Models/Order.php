<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $attributes =[
        'status' => self::STATUS['UNASSIGNED']
    ];

    protected $fillable = [
    ];

    const STATUS = [
        'UNASSIGNED' => 0,
        'ASSIGNED' => 1,
        'COMPLETE' => 2,
        'ERROR' => 3,
        'PENDING_NOTIFICATION' => 4,
    ];

    const STATUS_LABELS = [
        0 => 'UNASSIGNED',
        1 => 'ASSIGNED',
        2 => 'COMPLETE',
        3 => 'ERROR',
        4 => 'PENDING_NOTIFICATION',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

}
