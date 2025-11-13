<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamageReport extends Model
{
    use HasFactory;

    protected $table = 'damage_reports';
    protected $primaryKey = 'report_id';

    protected $fillable = [
        'his_id',
        'desc',
        'image_url',
        'estimated_cost',
        'report_date',
        'report_by',
        'status',
    ];

    // Relasi ke History
    public function history()
    {
        return $this->belongsTo(BorrowHistory::class, 'his_id', 'his_id');
    }

    // Relasi ke User pelapor
    public function reporter()
    {
        return $this->belongsTo(User::class, 'report_by', 'user_id');
    }
}
