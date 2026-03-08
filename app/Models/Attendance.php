<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    
    protected $fillable = [
        'student_id',
        'academic_class_id',
        'subject_id',
        'section_id',
        'attendance_date',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
    public function academicClass()
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    
}