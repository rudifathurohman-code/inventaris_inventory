@extends('admin.layouts.master')

@section('content')
<h2>Edit Pegawai</h2>

<a href="{{ route('admin.employees.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('admin.employees.update', $employee) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nip" class="form-label">NIP</label>
        <input type="text" name="nip" id="nip" class="form-control" value="{{ old('nip', $employee->nip) }}" required>
        @error('nip')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $employee->nama) }}" required>
        @error('nama')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="divisi" class="form-label">Divisi</label>
        <input type="text" name="divisi" id="divisi" class="form-control" value="{{ old('divisi', $employee->divisi) }}" required>
        @error('divisi')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="jabatan" class="form-label">Jabatan</label>
        <input type="text" name="jabatan" id="jabatan" class="form-control" value="{{ old('jabatan', $employee->jabatan) }}" required>
        @error('jabatan')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
</form>
@endsection