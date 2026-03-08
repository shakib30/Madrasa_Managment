<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hostel extends Model {
    use \App\Traits\Auditable;

    protected $fillable = ['name', 'type', 'address'];

    public function rooms() {
        return $this->hasMany(HostelRoom::class);
    }
}