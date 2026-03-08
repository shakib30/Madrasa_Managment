<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'type', 'color', 'is_holiday'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_holiday' => 'boolean'];
}
