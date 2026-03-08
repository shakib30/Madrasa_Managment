<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'student_id',
        'invoice_id',
        'amount',
        'payment_method',
        'transaction_id',
        'proof_image',
        'status',
        'admin_note',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
