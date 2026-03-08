<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'title',
        'start_point',
        'end_point',
        'status',
    ];

    public function stops()
    {
        return $this->hasMany(TransportStop::class);
    }

    public function vehicles()
    {
        return $this->belongsToMany(Vehicle::class, 'route_vehicle', 'transport_route_id', 'vehicle_id');
    }
}
