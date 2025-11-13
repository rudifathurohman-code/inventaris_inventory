@extends('admin.layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid px-4 py-4">

    <!-- Judul Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard Admin
        </h3>
        <span class="text-muted small">Selamat datang, {{ Auth::user()->name ?? 'Admin' }}</span>
    </div>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <!-- Total User -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 stat-card bg-gradient-primary text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">User</h6>
                        <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                    </div>
                    <div class="icon bg-white text-primary rounded-circle p-3">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Operator -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 stat-card bg-gradient-success text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Operator</h6>
                        <h3 class="fw-bold mb-0">{{ $operatorCount }}</h3>
                    </div>
                    <div class="icon bg-white text-success rounded-circle p-3">
                        <i class="fas fa-user-cog fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 stat-card bg-gradient-danger text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Admin</h6>
                        <h3 class="fw-bold mb-0">{{ $adminCount }}</h3>
                    </div>
                    <div class="icon bg-white text-danger rounded-circle p-3">
                        <i class="fas fa-user-shield fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pegawai -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 stat-card bg-gradient-secondary text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase mb-1">Pegawai</h6>
                        <h3 class="fw-bold mb-0">{{ $pegawaiCount }}</h3>
                    </div>
                    <div class="icon bg-white text-secondary rounded-circle p-3">
                        <i class="fas fa-briefcase fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row bawah -->
    <div class="row g-4">
        <!-- Aktivitas Terbaru -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom fw-semibold">
                    <i class="fas fa-history me-2 text-primary"></i> Aktivitas Terbaru
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($recentActivities as $activity)
                        <li class="list-group-item d-flex align-items-center">
                            <i class="fas fa-circle text-success me-2" style="font-size: 8px;"></i>
                            {{ $activity }}
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                            Belum ada aktivitas terbaru.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Informasi Sistem -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom fw-semibold">
                    <i class="fas fa-info-circle me-2 text-primary"></i> Informasi Sistem
                </div>
                <div class="card-body">
                    <p><i class="fas fa-server text-secondary me-2"></i><strong>Versi Laravel:</strong> {{ app()->version() }}</p>
                    <p><i class="fas fa-database text-secondary me-2"></i><strong>Database:</strong> MySQL</p>
                    <p><i class="fas fa-clock text-secondary me-2"></i><strong>Waktu Server:</strong> {{ now()->format('d M Y - H:i') }}</p>
                    <hr>
                    
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    .stat-card {
        border-radius: 12px;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .bg-gradient-primary { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .bg-gradient-success { background: linear-gradient(135deg, #10b981, #059669); }
    .bg-gradient-danger  { background: linear-gradient(135deg, #ef4444, #b91c1c); }
    .bg-gradient-secondary { background: linear-gradient(135deg, #6b7280, #4b5563); }
</style>
@endsection
