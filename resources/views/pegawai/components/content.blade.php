<div class="container-fluid">
    <div class="row g-4">
        <!-- Card: Daftar Barang -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('pegawai.borrowings.index') }}" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-primary text-white">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h5 class="card-title">Daftar Barang</h5>
                        <p class="card-text text-muted">Lihat dan ajukan peminjaman barang</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-primary">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card: Riwayat Peminjaman -->
        <div class="col-md-6 col-lg-4">
            <a href="#" class="text-decoration-none">
                <div class="card dashboard-card">
                    <div class="card-body text-center">
                        <div class="icon-box bg-info text-white">
                            <i class="fas fa-history"></i>
                        </div>
                        <h5 class="card-title">Riwayat Peminjaman</h5>
                        <p class="card-text text-muted">Lihat status peminjaman Anda</p>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-info">Klik untuk membuka</small>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
.dashboard-card {
    height: 100%;
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.icon-box {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.8rem;
}
.card-footer {
    background: transparent !important;
    border: none !important;
    padding: 12px 0 0 !important;
}
.card-footer small {
    font-weight: 600;
}
</style>