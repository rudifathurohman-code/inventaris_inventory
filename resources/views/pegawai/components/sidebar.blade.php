<div class="sidebar p-3">
    <h5 class="text-center mb-4 fw-bold">Pegawai Panel</h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}" href="{{ route('pegawai.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pegawai.borrowings.*') ? 'active' : '' }}" href="{{ route('pegawai.borrowings.index') }}">
                <i class="fas fa-boxes"></i> Daftar Barang
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-history"></i> Riwayat Peminjaman
            </a>
        </li>
        <li class="nav-item mt-5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>