<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use \App\Traits\Auditable;

    use HasFactory, \App\Traits\Auditable;

    protected $fillable = [
        'vehicle_number',
        'vehicle_model',
        'driver_name',
        'driver_phone',
        'seat_capacity',
        'note',
        'status',
    ];

    public function routes()
    {
        return $this->belongsToMany(TransportRoute::class, 'route_vehicle', 'vehicle_id', 'transport_route_id');
    }
}
