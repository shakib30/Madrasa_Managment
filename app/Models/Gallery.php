<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['title', 'album', 'image', 'description', 'is_public'];
    protected $casts = ['is_public' => 'boolean'];
}
