<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowRequestController extends Controller
{
    public function index()
    {
        // Ambil employee_id dari user login
        $employee = Auth::user()->employee;

       

        return view('pegawai.borrow_requests.index', compact('requests'));
    }

    public function create()
    {
        $assets = Asset::all();
        return view('pegawai.borrow_requests.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,asset_id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        $employee = Auth::user()->employee;

        BorrowRequest::create([
            'employee_id' => $employee->employee_id,
            'asset_id' => $request->asset_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'approval_status' => 'pending', // default
            'status' => 'pending', // default
        ]);

        return redirect()->route('pegawai.borrow-requests.index')
            ->with('success', 'Pengajuan peminjaman berhasil diajukan.');
    }
}