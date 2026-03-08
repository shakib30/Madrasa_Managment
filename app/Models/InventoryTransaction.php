<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;

    protected $fillable = [
        'item_id', 'type', 'quantity', 'date', 'remarks', 'user_id'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
