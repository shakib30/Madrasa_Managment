<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostelMember extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    // এই অংশটি যোগ করুন
    protected $fillable = [
        'student_id',
        'hostel_room_id', // Added this
        'building_name',
        'room_number',
        'seat_number',
        'join_date',
        'leave_date',
        'is_active'
    ];

    // রিলেশন (অপশনাল, যদি লাগে)
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function room()
    {
        return $this->belongsTo(HostelRoom::class, 'hostel_room_id');
    }




}