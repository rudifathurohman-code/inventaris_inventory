<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;
    protected $primaryKey = 'user_id';
    public $incrementing = true;
  
     public $timestamps = true;
    protected $fillable = [
        'employee_id',
        'role_id',
        'username',
        'password',
        'status',
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }

    // Role constants
     public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
    

}