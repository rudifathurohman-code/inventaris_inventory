<style>
    .sidebar {
        background-color: #f8f9fa; /* putih tulang */
        min-height: 100vh;
        width: 250px;
        border-right: 1px solid #e0e0e0;
        padding-top: 80px; /* memberi jarak dari header agar tidak menabrak */
        position: fixed; /* biar tetap di kiri */
        top: 0;
        left: 0;
        z-index: 998;
    }

    .sidebar h5 {
        color: #343a40;
        font-weight: 600;
    }

    .sidebar .nav-link {
        color: #555;
        font-size: 15px;
        padding: 10px 15px;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar .nav-link i {
        font-size: 16px;
        color: #0d6efd;
    }

    .sidebar .nav-link.active,
    .sidebar .nav-link:hover {
        background-color: #e9ecef;
        color: #0d6efd;
        font-weight: 600;
    }

    .sidebar .btn-light {
        border: 1px solid #dee2e6;
        color: #495057;
        transition: all 0.3s;
    }

    .sidebar .btn-light:hover {
        background-color: #f1f3f5;
        color: #0d6efd;
    }
</style>

<div class="sidebar p-3">
    <h5 class="text-center mb-5 fw-bold"></h5>
    <ul class="nav flex-column">
        <li class="nav-item mb-4">
            
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}" href="{{ route('operator.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="#">
                <i class="fas fa-clipboard-check"></i> verikasi peminjaman
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="#">
                <i  class="fas fa-undo"></i> verikasi pengembalian
            </a>
        
    </li>
    <li class="nav-item mb-2">
            <a class="nav-link" href="#">
                <i class="fas fa-history"></i> histoy peminjaman
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="#">
                <i class="fas fa-undo-alt"></i> histoy pengembalian
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="#">
                <i class="fas fa-exclamation-triangle""></i> laporan kerusakan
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
