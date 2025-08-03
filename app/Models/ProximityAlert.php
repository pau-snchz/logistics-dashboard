<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProximityAlert extends Model
{
    protected $fillable = [
        'warehouse_lat', 'warehouse_lng', 'delivery_lat', 'delivery_lng',
        'radius', 'distance', 'within_range'
    ];
}