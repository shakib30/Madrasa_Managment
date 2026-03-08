<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OnlineAdmission extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'tracking_no',
        'name',
        'father_name',
        'mother_name',
        'phone',
        'email',
        'dob',
        'date_of_birth',
        'address',
        'desired_class',
        'previous_school',
        'photo',
        'birth_certificate',
        'status',
        'admin_note',
        'exam_roll',
        'exam_marks',
        'exam_status',
        'admit_card_generated_at',
        'is_admitted',
        'payment_method',
        'transaction_id',
        'payment_amount',
        'custom_values',
        'student_signature',
        'guardian_signature'
    ];
    protected $casts = [
        'dob' => 'date',
        'custom_values' => 'array'
    ];
}
