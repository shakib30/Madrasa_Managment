<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['title', 'author', 'isbn', 'category', 'rack_no', 'quantity', 'available_qty'];

    public function issues()
    {
        return $this->hasMany(BookIssue::class);
    }
}
