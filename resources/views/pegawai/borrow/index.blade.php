@extends('pegawai.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Riwayat Peminjaman</h2>
    <a href="{{ route('pegawai.borrow.create') }}" class="btn btn-primary">Ajukan Baru</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Akhir</th>
            <th>Status Approval</th>
            <th>Status Barang</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($requests as $req)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $req->asset?->nama_barang ?? '-' }}</td>
            <td>{{ $req->start_date->format('d/m/Y') }}</td>
            <td>{{ $req->end_date->format('d/m/Y') }}</td>
            <td>
                @if($req->approval_status == 'Approved')
                    <span class="badge bg-success">Disetujui</span>
                @elseif($req->approval_status == 'Rejected')
                    <span class="badge bg-danger">Ditolak</span>
                @else
                    <span class="badge bg-warning">Pending</span>
                @endif
            </td>
            <td>
                <span class="badge bg-info">{{ $req->status }}</span>
            </td>
            <td>
                <a href="{{ route('pegawai.borrow.show', $req) }}" class="btn btn-sm btn-info">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada riwayat peminjaman.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection