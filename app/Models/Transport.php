<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['route_name', 'vehicle_no', 'driver_name', 'driver_phone', 'monthly_fee', 'stops', 'status'];
    protected $casts = ['status' => 'boolean'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
