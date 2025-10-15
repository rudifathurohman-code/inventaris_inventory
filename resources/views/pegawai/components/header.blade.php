<div class="header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2>Selamat Datang, {{ auth()->user()->employee?->nama ?? 'Pegawai' }}!</h2>
            <p class="mb-0 text-muted">Ajukan peminjaman barang inventaris</p>
        </div>
        <span class="badge bg-primary fs-6">
            <i class="fas fa-user me-1"></i> Pegawai
        </span>
    </div>
</div>