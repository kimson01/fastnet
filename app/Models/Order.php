<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = [
    'package_id',
    'phone',
    'status',
    'hotspot_username',
    'hotspot_password',
];
}