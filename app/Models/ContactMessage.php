<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $fillable = ['guardian_id', 'subject', 'message', 'status', 'sender_type'];

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }
}
