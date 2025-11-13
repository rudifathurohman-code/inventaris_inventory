<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowRequestController extends Controller
{
   public function create()
{
    // Ambil semua asset
    $allAssets = Asset::all();

    // Filter hanya asset yang tersedia
    $availableAssets = $allAssets->filter(function ($asset) {
        // Cek apakah ada permintaan aktif (Reserved/Borrowed) untuk asset ini
        $activeRequest = BorrowRequest::where('asset_id', $asset->asset_id)
            ->whereIn('approval_status', ['Approved', 'Pending']) // Pending = Reserved
            ->where('status', '!=', 'Rejected') // Abaikan yang ditolak
            ->whereDate('end_date', '>=', now()) // Masih berlaku sampai hari ini atau lebih
            ->exists();

        return !$activeRequest; // Jika tidak ada request aktif → tersedia
    });

    return view('pegawai.borrow.create', compact('availableAssets'));
}

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,asset_id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_days' => 'required|integer|min:1|max:30',
        ]);

        // Hitung end_date
        $startDate = Carbon::parse($request->start_date);
        $endDate = $startDate->copy()->addDays($request->duration_days);

        // Cek apakah asset tersedia
        $asset = Asset::findOrFail($request->asset_id);
        if ($asset->status !== 'Available') {
            return redirect()->back()->with('error', 'Barang ini sedang tidak tersedia.');
        }

        // Simpan permintaan
        $borrow = BorrowRequest::create([
            'employee_id' => auth()->user()->employee_id, // asumsi user punya relasi ke employee
            'asset_id' => $request->asset_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'approval_status' => 'Pending',
            'status' => 'Reserved', // sementara
        ]);

        // Update status asset
        $asset->update(['status' => 'Reserved']);

        return redirect()->route('pegawai.borrow.index')->with('success', 'Permohonan peminjaman berhasil diajukan!');
    }

    public function index()
    {
        $requests = BorrowRequest::where('employee_id', auth()->user()->employee_id)
                                ->orderBy('created_at', 'desc')
                                ->get();

        return view('pegawai.borrow.index', compact('requests'));
    }

    public function show($req_id)
    {
        $request = BorrowRequest::with(['employee', 'asset', 'approvedBy'])->findOrFail($req_id);
        return view('pegawai.borrow.show', compact('request'));
    }
}