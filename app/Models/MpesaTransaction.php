<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpesaTransaction extends Model
{
    protected $fillable = [

        'phone',

        'amount',

        'transaction_code',

        'status',

        'package_id',

        'voucher_id',

        'customer_id',
    ];
}
