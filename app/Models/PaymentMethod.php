<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'method_name',
        'account_number',
        'account_type',
        'assign_to',
        'instruction',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
