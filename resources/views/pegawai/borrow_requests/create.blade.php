@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Ajukan Peminjaman Barang</h3>
        <a href="{{ route('employee.borrow-requests.index') }}" class="btn btn-secondary">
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

    <div class="card">
        <div class="card-body">
            <form action="{{ route('employee.borrow-requests.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Barang <span class="text-danger">*</span></label>
                    <select name="asset_id" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->asset_id }}">{{ $asset->asset_name }} ({{ $asset->asset_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required min="{{ now()->format('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Ajukan
                    </button>
                    <a href="{{ route('employee.borrow-requests.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('input[name="start_date"]').addEventListener('change', function() {
    const endDate = document.querySelector('input[name="end_date"]');
    endDate.min = this.value;
    if (endDate.value && endDate.value < this.value) {
        endDate.value = '';
    }
});
</script>
@endpush