<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model {
    use \App\Traits\Auditable;

    protected $fillable = ['category', 'source_name', 'amount', 'date', 'description'];
}