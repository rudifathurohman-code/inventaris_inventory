@extends('pegawai.layouts.master')

@section('content')
<h2>Ajukan Peminjaman Barang</h2>

<a href="{{ route('pegawai.borrow.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('pegawai.borrow.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="asset_id" class="form-label">Pilih Barang</label>
       <select name="asset_id" id="asset_id" class="form-select" required>
    <option value="">-- Pilih Barang --</option>
    @foreach($availableAssets as $asset)
        <option value="{{ $asset->asset_id }}">
            {{ $asset->asset_name }} ({{ $asset->asset_code }})
        </option>
    @endforeach
</select>
        @error('asset_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="start_date" class="form-label">Tanggal Mulai Peminjaman</label>
        <input type="date" name="start_date" id="start_date" class="form-control" min="{{ now()->format('Y-m-d') }}" required>
        @error('start_date')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="duration_days" class="form-label">Durasi Peminjaman (Hari)</label>
        <input type="number" name="duration_days" id="duration_days" class="form-control" min="1" max="30" value="1" required>
        @error('duration_days')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
</form>
@endsection