<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportStop extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'transport_route_id',
        'stop_name',
        'pickup_time',
        'drop_time',
        'monthly_fee',
    ];

    public function route()
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }
}
