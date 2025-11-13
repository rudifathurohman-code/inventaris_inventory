@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Manajemen Pengguna</h3>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Tambah Pengguna
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @php
            $allUsers = [];
            foreach ($roles as $role) {
                foreach ($role->users as $user) {
                    $allUsers[] = (object) [
                        'id'        => $user->id ?? $user->user_id,
                        'username'  => $user->username,
                        'role_name' => $role->role_name,
                        'status'    => $user->status ?? 'inactive',
                        'user'      => $user,
                    ];
                }
            }
            usort($allUsers, fn($a, $b) => $a->id <=> $b->id);
        @endphp

        @forelse($allUsers as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->username }}</td>
            <td>{{ ucfirst($item->role_name) }}</td>
            <td>
                @if($item->status === 'active')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.roles.edit', $item->user->id ?? $item->user->user_id) }}" 
                   class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i>
                </a>
                
    <form action="{{ route('admin.roles.destroy', $item->user) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('⚠️ Yakin ingin menghapus pengguna \'{{ $item->username }}\'?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Tidak ada data pengguna.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
