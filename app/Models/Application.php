<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'student_id',
        'type',
        'subject',
        'description',
        'start_date',
        'end_date',
        'status',
        'admin_note',
    ];

    protected $dates = ['start_date', 'end_date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
