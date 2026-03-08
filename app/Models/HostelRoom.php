<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostelRoom extends Model {
    use \App\Traits\Auditable;

    protected $fillable = ['hostel_id', 'room_number', 'capacity', 'cost_per_seat'];

    public function hostel() {
        return $this->belongsTo(Hostel::class);
    }

    // বর্তমান মেম্বারদের সম্পর্ক
    public function members() {
        return $this->hasMany(HostelMember::class, 'hostel_room_id')->where('is_active', 1);
    }
}