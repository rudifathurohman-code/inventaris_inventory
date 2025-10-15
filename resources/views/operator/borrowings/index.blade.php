@extends('operator.layouts.master')

@section('title', 'Verifikasi Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Verifikasi Peminjaman Barang</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($requests->isEmpty())
        <div class="alert alert-info text-center">
            Tidak ada permintaan peminjaman yang menunggu verifikasi.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Pemohon</th>
                        <th>Barang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td>
                            <strong>{{ $req->employee->nama ?? '-' }}</strong><br>
                            <small>{{ $req->employee->nip ?? '-' }}</small>
                        </td>
                        <td>
                            <strong>{{ $req->asset->asset_name ?? '-' }}</strong><br>
                            <small>{{ $req->asset->asset_code ?? '-' }}</small>
                        </td>
                        <td>{{ $req->start_date->format('d M Y') }}</td>
                        <td>{{ $req->end_date->format('d M Y') }}</td>
                        <td>
                            <!-- Form Setujui -->
                            <form action="{{ route('operator.borrowings.approve', $req) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui permintaan ini?')">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            </form>

                            <!-- Button Tolak (Modal) -->
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->req_id }}">
                                <i class="fas fa-times"></i> Tolak
                            </button>

                            <!-- Modal Tolak -->
                            <div class="modal fade" id="rejectModal{{ $req->req_id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tolak Permintaan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('operator.borrowings.reject', $req) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="reason_reject" class="form-control" rows="3" required></textarea>
                                                    @error('reason_reject')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Permintaan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection