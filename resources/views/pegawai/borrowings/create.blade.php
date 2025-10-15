@extends('pegawai.layouts.master')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Ajukan Peminjaman</h3>
        <a href="{{ route('pegawai.borrowings.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Barang</h5>
        </div>
        <div class="card-body">
            <p><strong>Nama Barang:</strong> {{ $asset->asset_name }}</p>
            <p><strong>Kode:</strong> {{ $asset->asset_code }}</p>
            <p><strong>Spesifikasi:</strong> {{ $asset->specs ?? '-' }}</p>
        </div>
    </div>

    <form action="{{ route('pegawai.borrowings.store') }}" method="POST" class="mt-4">
        @csrf
        <input type="hidden" name="asset_id" value="{{ $asset->asset_id }}">

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-paper-plane me-1"></i> Ajukan Permintaan
        </button>
        <a href="{{ route('pegawai.borrowings.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection