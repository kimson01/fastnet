<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'customer_id',
        'package_id',
        'code',
        'phone',
        'status',
        'used_at',
        'expires_at',
        'mikrotik_synced',
        'sync_status',
        'sync_error',
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'expires_at' => 'datetime',
        'mikrotik_synced' => 'boolean',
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
