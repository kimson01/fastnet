<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
    'name',
    'price',
    'speed',
    'duration_hours',
    'mikrotik_profile',
    'bandwidth_rule_id',
];
public function payments()
{
    return $this->hasMany(
        Payment::class
    );
}
public function bandwidthRule()
{
    return $this->belongsTo(BandwidthRule::class);
}
}
