<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Discipline extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['student_id', 'date', 'type', 'title', 'description', 'action_taken', 'recorded_by'];
    protected $casts = ['date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
