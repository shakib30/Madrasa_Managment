<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'audience',
        'published_at',
        'file_path',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
