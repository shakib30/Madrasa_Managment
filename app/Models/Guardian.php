<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Guardian extends Authenticatable
{
    use \App\Traits\Auditable;

    protected $fillable = ['name', 'phone', 'email', 'password', 'relation', 'occupation', 'address', 'photo'];
    protected $hidden = ['password', 'remember_token'];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
