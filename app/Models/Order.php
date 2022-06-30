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
        'ERROR' => 3
    ];

    const STATUS_INDEX = [
        0 => 'UNASSIGNED',
        1 => 'ASSIGNED',
        2 => 'COMPLETE',
        3 => 'ERROR'
    ];

    const STATUS_LABELS = [
        0 => 'Unassigned',
        1 => 'Assigned',
        2 => 'Complete',
        3 => 'Error'
    ];

    public function responseStatus() {
        switch ($this->status) {
            case 0:
            case 1:
                return 'PENDING';
                break;
            case 3:
                return 'ERROR';
            case 2:
                return 'COMPLETE';
            default:
                return 'PENDING';
                break;
        }
    }

    public function isFinished() {
        return $this->status == self::STATUS['COMPLETE'];
    }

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

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function currency() {
        return $this->belongsTo(Currency::class, 'currency_code');
    }

    public function getApiData() {

        $status = $this->responseStatus();

        $payload = [
            'id' => $this->id,
            'order_id' => $this->external_id,
            'status' => $status,
            'code' => 0
        ];

        if ($status == 'COMPLETE') {
            $payload['receipt'] = $this->receipt;
        } else if ($status == 'ERROR') {
            $payload['error_description'] = $this->error_description;
            $payload['error_to_client'] = $this->error_to_client;
        }

        return $payload;

    }

}
