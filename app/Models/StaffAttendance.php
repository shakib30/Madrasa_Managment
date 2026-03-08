<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'staff_id',
        'date',
        'status',
        'check_in_time',
        'check_out_time',
        'note',
        'leave_start_date',
        'leave_end_date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
