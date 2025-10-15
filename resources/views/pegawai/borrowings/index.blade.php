@extends('pegawai.layouts.master')

@section('title', 'Daftar Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Barang Tersedia</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($assets as $asset)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $asset->asset_name }}</h5>
                    <p class="card-text">
                        <small class="text-muted">Kode: {{ $asset->asset_code }}</small><br>
                        {{ $asset->specs ?? '-' }}
                    </p>
                    <p class="card-text">
                        <span class="badge bg-info">Tersedia</span>
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('pegawai.borrowings.create', $asset) }}" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i> Ajukan Peminjaman
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                Belum ada barang yang tersedia untuk dipinjam.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection