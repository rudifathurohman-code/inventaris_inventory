<div class="container-fluid">
    <div class="row g-4">
        <!-- Card: Verifikasi Peminjaman -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('operator.borrowings.index') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h5 class="card-title">Verifikasi Peminjaman</h5>
                        <p class="card-text text-muted">Kelola permintaan peminjaman barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-primary">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card: Verifikasi Pengembalian -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('operator.returns.index') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-success text-white">
                            <i class="fas fa-undo"></i>
                        </div>
                        <h5 class="card-title">Verifikasi Pengembalian</h5>
                        <p class="card-text text-muted">Periksa dan konfirmasi pengembalian barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-success">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card: History Peminjaman -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('operator.history.borrowings') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-info text-white">
                            <i class="fas fa-history"></i>
                        </div>
                        <h5 class="card-title">History Peminjaman</h5>
                        <p class="card-text text-muted">Lihat riwayat peminjaman barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-info">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card: History Pengembalian -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('operator.history.returns') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-warning text-dark">
                            <i class="fas fa-history"></i>
                        </div>
                        <h5 class="card-title">History Pengembalian</h5>
                        <p class="card-text text-muted">Lihat riwayat pengembalian barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-warning">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card: Laporan Kerusakan -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('operator.damage-reports.index') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-danger text-white">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h5 class="card-title">Laporan Kerusakan</h5>
                        <p class="card-text text-muted">Input dan kelola laporan kerusakan barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-danger">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>