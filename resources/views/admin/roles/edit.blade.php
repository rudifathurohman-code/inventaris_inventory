@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Pengguna: {{ $user->username }}</h2>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.roles.update-user', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control"
                           value="{{ old('username', $user->username) }}" required>
                    @error('username')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="role_select" class="form-label">Role</label>
                    <select name="role_select" id="role_select" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="1" {{ old('role_select', $user->role_id) == 1 ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ old('role_select', $user->role_id) == 2 ? 'selected' : '' }}>Operator</option>
                        <option value="3" {{ old('role_select', $user->role_id) == 3 ? 'selected' : '' }}>Pegawai</option>
                    </select>
                    @error('role_select')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="desc" class="form-label">Deskripsi (Opsional)</label>
                    <textarea name="desc" id="desc" class="form-control" rows="3">{{ old('desc', $user->desc) }}</textarea>
                    @error('desc')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info">
                    <strong>Catatan:</strong> Password tidak diubah di sini. Untuk reset password, buat fitur khusus.
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection