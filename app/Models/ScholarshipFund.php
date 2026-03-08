<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipFund extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['name', 'description', 'current_balance', 'target_amount', 'status'];
    protected $casts = ['status' => 'boolean'];

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class, 'fund_id');

    }
}
