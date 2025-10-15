<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowHistory extends Model
{
    use HasFactory;

    protected $table = 'borrows_history';
    protected $primaryKey = 'his_id';

    protected $fillable = [
        'req_id',
        'borrow_date',
        'return_date',
        'handover_by',
        'doc_url',
        'status',
    ];

    // Relasi ke Request
    public function request()
    {
        return $this->belongsTo(BorrowRequest::class, 'req_id', 'req_id');
    }

    // Relasi ke User yang menerima kembali barang
    public function handover()
    {
        return $this->belongsTo(User::class, 'handover_by', 'user_id');
    }
}
