@extends('layouts.app') {{-- ganti dengan layout Anda jika berbeda --}}

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Pengajuan Peminjaman Barang</h3>
        <a href="{{ route('employee.borrow-requests.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajukan Peminjaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Barang</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $req->asset?->asset_name ?? '–' }}</td>
                                <td>{{ \Carbon\Carbon::parse($req->start_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($req->end_date)->format('d/m/Y') }}</td>
                                <td>
                                    @switch($req->status)
                                        @case('pending')
                                            <span class="badge bg-warning">Pending</span>
                                            @break
                                        @case('verified')
                                            <span class="badge bg-success">Verified</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $req->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $req->req_id }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Modal Detail -->
                            <div class="modal fade" id="detailModal{{ $req->req_id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Pengajuan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Barang:</strong> {{ $req->asset?->asset_name }}</p>
                                            <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($req->start_date)->format('d/m/Y') }}</p>
                                            <p><strong>Tanggal Selesai:</strong> {{ \Carbon\Carbon::parse($req->end_date)->format('d/m/Y') }}</p>
                                            <p><strong>Status:</strong> 
                                                @switch($req->status)
                                                    @case('pending') <span class="badge bg-warning">Pending</span> @break
                                                    @case('verified') <span class="badge bg-success">Verified</span> @break
                                                    @case('rejected') <span class="badge bg-danger">Rejected</span> @break
                                                    @default <span class="badge bg-secondary">{{ $req->status }}</span>
                                                @endswitch
                                            </p>
                                            @if($req->reason_reject)
                                                <p><strong>Alasan Penolakan:</strong> {{ $req->reason_reject }}</p>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-box-open me-2"></i> Belum ada pengajuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection