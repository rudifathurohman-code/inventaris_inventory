<div class="header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2>Selamat Datang, {{ auth()->user()->employee?->nama ?? 'Operator' }}!</h2>
            <p class="mb-0 text-muted">Kelola peminjaman dan pengembalian barang inventaris</p>
        </div>
        <span class="badge bg-success fs-6">
            <i class="fas fa-user me-1"></i> Operator
        </span>
    </div>
</div>