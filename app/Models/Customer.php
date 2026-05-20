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
        'pppoe_package_id',

        'username',
        'password',

        'router_name',

        'status',
        'pppoe_active',
        'mikrotik_synced',
        'sync_status',
        'sync_error',

        'account_type',

        'expires_at'

    ];

    protected $casts = [

        'expires_at' => 'datetime',

        'pppoe_active' => 'boolean',

        'mikrotik_synced' => 'boolean'

    ];

    /*
    |--------------------------------------------------------------------------
    | HOTSPOT PACKAGE
    |--------------------------------------------------------------------------
    */

    public function package()
    {
        return $this->belongsTo(
            Package::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PPPoE PACKAGE
    |--------------------------------------------------------------------------
    */

    public function pppoePackage()
    {
        return $this->belongsTo(
            PppoePackage::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VOUCHERS
    |--------------------------------------------------------------------------
    */
    public function vouchers()
    {
        return $this->hasMany(
            Voucher::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICES (PPPoE only)
    |--------------------------------------------------------------------------
    */
    public function invoices()
    {
        return $this->hasMany(
            Invoice::class,
            'pppoe_customer_id'
        );
    }

    public function pppoeInvoices()
    {
        return $this->invoices();
    }
}
