<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;
use App\Models\Asset;
use App\Models\User;


class BorrowRequest extends Model
{
    use HasFactory;

    protected $table = 'borrows_request';
    protected $primaryKey = 'req_id';

    protected $fillable = [
        'employee_id',
        'asset_id',
        'start_date',
        'end_date',
        'approval_status',
        'reason_reject',
        'approved_by',
        'status',
    ];

    // Relasi ke Employee (pemohon)
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }

    // Relasi ke Asset
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'asset_id');
    }

    // Relasi ke User (yang approve/reject)
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }
}
