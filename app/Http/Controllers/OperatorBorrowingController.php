<?php

namespace App\Http\Controllers;

use App\Models\BorrowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OperatorBorrowingController extends Controller
{
    // Daftar permintaan peminjaman (status pending)
    public function index()
    {
        $requests = BorrowRequest::with(['employee', 'asset'])
            ->where('approval_status', 'pending')
            ->latest()
            ->get();

        return view('operator.borrowings.index', compact('requests'));
    }

    // Setujui permintaan
    public function approve(BorrowRequest $borrowRequest)
    {
        $borrowRequest->update([
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil disetujui.');
    }

    // Tolak permintaan
    public function reject(BorrowRequest $borrowRequest, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reason_reject' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $borrowRequest->update([
            'approval_status' => 'rejected',
            'reason_reject' => $request->reason_reject,
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman berhasil ditolak.');
    }
}