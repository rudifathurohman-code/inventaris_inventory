<div class="sidebar p-3">
    <h5 class="text-center mb-4 fw-bold">Operator Panel</h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}" href="{{ route('operator.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.borrowings.*') ? 'active' : '' }}" href="{{ route('operator.borrowings.index') }}">
                <i class="fas fa-clipboard-list"></i> Verifikasi Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.returns.*') ? 'active' : '' }}" href="{{ route('operator.returns.index') }}">
                <i class="fas fa-undo"></i> Verifikasi Pengembalian
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.history.borrowings') ? 'active' : '' }}" href="{{ route('operator.history.borrowings') }}">
                <i class="fas fa-history"></i> History Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.history.returns') ? 'active' : '' }}" href="{{ route('operator.history.returns') }}">
                <i class="fas fa-history"></i> History Pengembalian
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('operator.damage-reports.*') ? 'active' : '' }}" href="{{ route('operator.damage-reports.index') }}">
                <i class="fas fa-exclamation-triangle"></i> Laporan Kerusakan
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