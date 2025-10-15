<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Employee;
use App\Models\BorrowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiBorrowingController extends Controller
{
    // Daftar barang yang bisa dipinjam
    public function index()
    {
        $assets = Asset::all();
        return view('pegawai.borrowings.index', compact('assets'));
    }

    // Form ajukan peminjaman
    public function create($assetId)
    {
        $asset = Asset::findOrFail($assetId);
        return view('pegawai.borrowings.create', compact('asset'));
    }

   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'asset_id' => 'required|exists:assets,asset_id',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after:start_date',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $user = auth()->user();

    // Pastikan user punya relasi ke employee
    if (!$user->employee) {
        return redirect()->back()->with('error', 'Akun Anda tidak terhubung ke data pegawai. Silakan hubungi admin.');
    }

    BorrowRequest::create([
        'employee_id' => $user->employee->employee_id, // ✅ ini yang benar!
        'asset_id' => $request->asset_id,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'approval_status' => 'pending',
        'status' => 'active',
    ]);

    return redirect()->route('pegawai.borrowings.index')->with('success', 'Permintaan peminjaman berhasil diajukan. Menunggu verifikasi operator.');
}
}