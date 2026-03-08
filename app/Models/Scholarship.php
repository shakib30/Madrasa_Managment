<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['name', 'discount_percent', 'discount_amount', 'criteria', 'status', 'fund_id', 'type'];
    protected $casts = ['status' => 'boolean'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function fund()
    {
        return $this->belongsTo(ScholarshipFund::class, 'fund_id');
    }
}
