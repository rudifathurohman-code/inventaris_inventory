<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'role_id';
    public $timestamps = true;

    protected $fillable = ['role_name'];

    // Relasi: satu role punya banyak user
    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}