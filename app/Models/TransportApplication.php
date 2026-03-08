<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportApplication extends Model
{
    use \App\Traits\Auditable;

    use HasFactory, \App\Traits\Auditable;

    protected $fillable = [
        'student_id',
        'transport_route_id',
        'transport_stop_id',
        'vehicle_id',
        'application_date',
        'start_month',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function route()
    {
        return $this->belongsTo(TransportRoute::class, 'transport_route_id');
    }

    public function stop()
    {
        return $this->belongsTo(TransportStop::class, 'transport_stop_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
