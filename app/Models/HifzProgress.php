<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HifzProgress extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $table = 'hifz_progresses';

    protected $fillable = [
        'student_id',
        'date',
        'para_number',    // কোন পারা
        'page_number',    // কোন পৃষ্ঠা/আয়াত
        'sabaq',          // সবক (নতুন পড়া)
        'sabaq_para',     // সবক পারা (পিছনের পড়া)
        'amukhuta',       // আমুখতা (রিভিশন)
        'teacher_comment' // মন্তব্য
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}