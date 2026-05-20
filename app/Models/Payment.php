<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REVERSED = 'reversed';
    public const STATUS_REFUNDED = 'refunded';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_COMPLETED,
        self::STATUS_FAILED,
        self::STATUS_REVERSED,
        self::STATUS_REFUNDED,
    ];

    protected $fillable = [

        'customer_id',

        'package_id',

         'phone',

        'voucher_id',

        'invoice_id',

        'amount',

        'payment_method',

        'transaction_code',

        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function package()
    {
        return $this->belongsTo(
            Package::class
        );
    }

    public function voucher()
    {
        return $this->belongsTo(
            Voucher::class
        );
    }

    public function invoice()
    {
        return $this->belongsTo(
            Invoice::class
        );
    }
}
