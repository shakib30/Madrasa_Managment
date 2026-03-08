<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DailyActivity extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['student_id', 'date', 'type', 'detail', 'rating', 'teacher_comment', 'recorded_by'];
    protected $casts = ['date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function recorder()
    {
        return $this->belongsTo(\App\Models\User::class, 'recorded_by');
    }
}
