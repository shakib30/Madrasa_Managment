<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Authenticatable
{
    use \App\Traits\Auditable;

    use HasFactory, \App\Traits\Auditable;
    protected $fillable = [
        'name',
        'registration_id',
        'roll_no',
        'password', // Added
        'academic_class_id', // New
        'section_id',        // New
        'session_year',
        'admission_date',
        'father_name',
        'mother_name',
        'phone',
        'address',
        'photo',
        'blood_group',
        'category',
        'status',
        'emergency_contact',
        'date_of_birth',
        'gender',
        'religion',
        'guardian_id', // Added
        'custom_values', // New Custom Fields
        'birth_certificate',
        'student_signature',
        'guardian_signature',
    ];

    protected $casts = [
        'custom_values' => 'array',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function academicClass()
    {
        return $this->belongsTo(AcademicClass::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get all of the invoices for the Student.
     * A Student has many Invoices.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class)->latest(); // Show latest invoices first
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // ১. বর্তমান অ্যাক্টিভ সিট জানার জন্য
    public function activeHostel()
    {
        return $this->hasOne(HostelMember::class)->where('is_active', 1)->latest();
    }

    // ২. হোস্টেল হিস্ট্রি জানার জন্য
    public function hostelHistory()
    {
        return $this->hasMany(HostelMember::class)->orderBy('join_date', 'desc');
    }

    public function disciplineRecords()
    {
        return $this->hasMany(Discipline::class);
    }

    public function transportApplications()
    {
        return $this->hasMany(TransportApplication::class);
    }
}