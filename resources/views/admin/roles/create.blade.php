@extends('admin.layouts.master')

@section('content')
<h2>Tambah Role Baru</h2>

<a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('admin.roles.store') }}" method="POST">
    @csrf

    {{-- Input 1: Nama Role --}}
   

    {{-- Input 2: Username --}}
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" required>
        @error('username')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Input 3: Password --}}
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" value="{{ old('password') }}" required>
        @error('password')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Input 4: Role --}}
    <div class="mb-3">
    <select name="role_select" id="role_select" class="form-control" required>
    <option value="">-- Pilih Role --</option>
    <option value="1" {{ old('role_select') == 1 ? 'selected' : '' }}>Admin</option>
    <option value="2" {{ old('role_select') == 2 ? 'selected' : '' }}>Operator</option>
    <option value="3" {{ old('role_select') == 3 ? 'selected' : '' }}>Pegawai</option>
</select>
        @error('role_select')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Input 5: Deskripsi --}}
    <div class="mb-3">
        <label for="desc" class="form-label">Deskripsi (Opsional)</label>
        <textarea name="desc" id="desc" class="form-control" rows="3">{{ old('desc') }}</textarea>
        @error('desc')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
