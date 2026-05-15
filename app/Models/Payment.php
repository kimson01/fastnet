<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'customer_id',

        'package_id',
        
         'phone',

        'voucher_id',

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
}