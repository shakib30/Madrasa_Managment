<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeatPlan extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['exam_id', 'academic_class_id', 'room_number', 'start_roll', 'end_roll'];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function class()
    {
        return $this->belongsTo(AcademicClass::class, 'academic_class_id');
    }
}
