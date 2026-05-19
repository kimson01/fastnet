<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BandwidthRule extends Model
{
    protected $fillable = [
        'name',
        'upload_speed',
        'download_speed',
        'mikrotik_rate',
        'priority',
        'is_active',
        'notes',
    ];
    public function packages()
{
    return $this->hasMany(Package::class);
}
}
