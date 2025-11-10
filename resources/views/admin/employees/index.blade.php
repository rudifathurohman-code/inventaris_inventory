@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Pegawai</h2>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Tambah Pegawai</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Divisi</th>
            <th>Jabatan</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($employees as $emp)
        <tr>
            <td>{{ $emp->employee_id }}</td>
            <td>{{ $emp->nip }}</td>
            <td>{{ $emp->nama }}</td>
            <td>{{ $emp->divisi }}</td>
            <td>{{ $emp->jabatan }}</td>
            <td>{{ $emp->email }}</td>
            <td>
                @if($emp->status)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Nonaktif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.employees.edit', $emp) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.employees.destroy', $emp) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data pegawai.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection