<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'employee_id';
    public $incrementing = true;
    protected $fillable = [
        'nip',
        'nama',
        'divisi',
        'jabatan',
        'email',
        'status',
    ];

    // app/Models/Employee.php
public function user()
{
    return $this->hasOne(User::class, 'employee_id', 'employee_id');
}
}
