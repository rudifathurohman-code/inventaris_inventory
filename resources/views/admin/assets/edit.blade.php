@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Edit Barang</h3>
    <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">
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

<form action="{{ route('admin.assets.update', $asset) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Kode Barang <span class="text-danger">*</span></label>
                <input type="text" name="asset_code" class="form-control" value="{{ old('asset_code', $asset->asset_code) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" name="asset_name" class="form-control" value="{{ old('asset_name', $asset->asset_name) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $asset->purchase_date) }}" required>
            </div>
        </div>
        <div class="col-12">
            <div class="mb-3">
                <label class="form-label">Spesifikasi</label>
                <textarea name="specs" class="form-control" rows="3">{{ old('specs', $asset->specs) }}</textarea>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.assets.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection