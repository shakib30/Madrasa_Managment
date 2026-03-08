<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipApplication extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'student_id',
        'scholarship_id',
        'reason',
        'amount_requested',
        'status',
        'admin_remark',
        'documents'
    ];

    protected $casts = [
        'documents' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}

