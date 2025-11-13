@extends('pegawai.layouts.master')

@section('content')
<h2>Detail Pengajuan Peminjaman</h2>

<a href="{{ route('pegawai.borrow.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Barang:</strong> {{ $request->asset?->nama_barang ?? '-' }}</p>
                <p><strong>Kode Barang:</strong> {{ $request->asset?->kode_asset ?? '-' }}</p>
                <p><strong>Tanggal Mulai:</strong> {{ $request->start_date->format('d/m/Y') }}</p>
                <p><strong>Tanggal Akhir:</strong> {{ $request->end_date->format('d/m/Y') }}</p>
                <p><strong>Durasi:</strong> {{ $request->end_date->diffInDays($request->start_date) }} hari</p>
            </div>
            <div class="col-md-6">
                <p><strong>Status Approval:</strong> 
                    @if($request->approval_status == 'Approved')
                        <span class="badge bg-success">Disetujui</span>
                    @elseif($request->approval_status == 'Rejected')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </p>
                <p><strong>Status Barang:</strong> <span class="badge bg-info">{{ $request->status }}</span></p>
                @if($request->approval_status == 'Rejected')
                    <p><strong>Alasan Penolakan:</strong> {{ $request->reason_reject }}</p>
                @endif
                @if($request->approvedBy)
                    <p><strong>Disetujui Oleh:</strong> {{ $request->approvedBy->name }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection