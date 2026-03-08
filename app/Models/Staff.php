<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use \App\Traits\Auditable;

    use HasFactory, \App\Traits\Auditable;

    protected $fillable = [
        'user_id',
        'designation',
        'department',
        'phone',
        'nid',
        'blood_group',
        'education',
        'father_name',
        'mother_name',
        'gender',
        'date_of_birth',
        'join_date',
        'address',
        'basic_salary',
        'photo',
        'status',
        'join_date',
        'address',
        'basic_salary',
        'photo',
        'status',
        'bank_account_name',
        'bank_account_no',
        'bank_name',
        'bank_branch',
        'mobile_banking_provider',
        'mobile_banking_number',
        'custom_values'
    ];

    protected $casts = [
        'custom_values' => 'array',
    ];

    // স্যালারি হিস্ট্রির জন্য রিলেশন
    public function salaries()
    {
        return $this->hasMany(Salary::class)->latest();
    }
    // A staff profile belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Get staff name from user
    public function getNameAttribute()
    {
        return $this->user ? $this->user->name : 'N/A';
    }

    // Scope to filter teachers
    public function scopeTeachers($query)
    {
        return $query->where('designation', 'Teacher');
    }
}