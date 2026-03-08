<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipFundTransaction extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'scholarship_fund_id',
        'amount',
        'type',
        'source',
        'description',
        'reference_id',
        'reference_type'
    ];

    public function fund()
    {
        return $this->belongsTo(ScholarshipFund::class, 'scholarship_fund_id');
    }

    public function reference()
    {
        return $this->morphTo();
    }
}
