<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [

        'full_name',

        'phone',

        'email',

        'location',

        'package_id',

        'account_type',

        'status',

        'expires_at',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
    public function payments()
{
    return $this->hasMany(Payment::class);
}

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }
}