<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $fillable = [
        'student_id',
        'exam_id',
        'academic_class_id',
        'subject_id',
        'written_mark',
        'practical_mark',
        'assignment_mark',
        'total_mark',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function exam() { return $this->belongsTo(Exam::class); }
    public function academicClass() { return $this->belongsTo(AcademicClass::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
}