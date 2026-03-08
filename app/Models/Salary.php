<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'staff_id',
        'month',
        'year',
        'amount',
        'payment_date',
        'status',
        'note',
        'payment_mode'
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
