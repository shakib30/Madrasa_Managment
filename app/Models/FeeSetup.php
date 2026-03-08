<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeSetup extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $fillable = ['academic_class_id', 'fee_category_id', 'student_category','amount'];

    public function academicClass()
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function feeCategory()
    {
        return $this->belongsTo(FeeCategory::class);
    }
}