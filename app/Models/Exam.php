<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $fillable = [
        'name',
        'academic_year',
        'start_date',
        'end_date',
        'is_active',
    ];

    // We can add a cast for date fields
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}