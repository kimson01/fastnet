<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'package_id',
        'code',
        'phone',
        'status',
        'used_at',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
    public function customer()
{
    return $this->belongsTo(
        Customer::class
    );
}
public function payment()
{
    return $this->hasOne(
        Payment::class
    );
}
}