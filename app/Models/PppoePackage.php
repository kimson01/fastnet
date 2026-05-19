<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PppoePackage extends Model
{
    protected $fillable = [

        'name',
        'price',
        'bandwidth_rule_id',
        'mikrotik_profile',
        'validity_days',
        'is_active'

    ];

    public function bandwidthRule()
    {
        return $this->belongsTo(
            BandwidthRule::class
        );
    }
}