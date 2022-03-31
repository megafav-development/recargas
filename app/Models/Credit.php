<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'reference_code',
        'link',
        'description',
        'receipt_type_id',
        'merchant_id'
    ];

    public function receipt_type()
    {
        return $this->belongsTo(ReceiptType::class);
    }

}
