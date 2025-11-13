@extends('admin.layouts.master')

@section('content')
<h2>Edit Role</h2>

<a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('admin.roles.update', $role) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="role_name" class="form-label">Nama Role</label>
        <input type="text" name="role_name" id="role_name" class="form-control" value="{{ old('role_name', $role->role_name) }}" required>
        @error('role_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="desc" class="form-label">Deskripsi (Opsional)</label>
        <textarea name="desc" id="desc" class="form-control" rows="3">{{ old('desc', $role->desc) }}</textarea>
        @error('desc')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
</form>
@endsection