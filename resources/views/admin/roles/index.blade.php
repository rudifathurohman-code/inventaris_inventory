@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Role</h2>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Tambah Role</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Role</th>
               <th>Deskripsi</th> <!-- tambahkan -->
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($roles as $role)
        <tr>
            <td>{{ $role->role_id }}</td>
            <td>{{ $role->role_name }}</td>
            <td>{{ $role->desc ?? '-' }}</td> <!-- tampilkan deskripsi -->

            <td>
                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus role ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">Tidak ada data role.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection