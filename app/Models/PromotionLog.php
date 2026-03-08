<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionLog extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $guarded = ['id'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function prevClass()
    {
        return $this->belongsTo(AcademicClass::class, 'previous_class_id');
    }
    public function newClass()
    {
        return $this->belongsTo(AcademicClass::class, 'new_class_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'promoted_by');
    }
}