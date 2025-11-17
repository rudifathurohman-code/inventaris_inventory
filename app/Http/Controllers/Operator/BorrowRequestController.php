<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowRequestController extends Controller
{
    public function index()
    {
        $requests = BorrowRequest::with(['employee', 'asset', 'approvedBy'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('operator.borrow_requests.index', compact('requests'));
    }

    public function verify($id)
    {
        $request = BorrowRequest::findOrFail($id);
        $request->update([
            'approval_status' => 'verified',
            'status' => 'verified',
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('operator.borrow-requests.index')
            ->with('success', 'Pengajuan berhasil diverifikasi.');
    }

    public function reject(Request $request, $id)
    {
        $requestModel = BorrowRequest::findOrFail($id);

        $request->validate([
            'reason_reject' => 'required|string|max:500',
        ]);

        $requestModel->update([
            'approval_status' => 'rejected',
            'status' => 'rejected',
            'reason_reject' => $request->reason_reject,
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('operator.borrow-requests.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}