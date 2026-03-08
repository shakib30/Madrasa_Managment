<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffApplication extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'custom_values' => 'array',
    ];
}
