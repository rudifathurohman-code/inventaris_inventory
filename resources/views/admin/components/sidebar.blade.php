<style>
    .sidebar {
        background-color: #f8f9fa; /* putih tulang */
        min-height: 100vh;
        width: 250px;
        border-right: 1px solid #e0e0e0;
        padding-top: 80px;
        position: fixed;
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
        <!-- Dashboard -->
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
               href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <!-- Manajemen Barang -->
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.assets.index') ? 'active' : '' }}" 
               href="{{ route('admin.assets.index') }}">
                <i class="fas fa-boxes"></i> Manajemen Barang
            </a>
        </li>

        <!-- Manajemen ROle -->
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.roles.index') ? 'active' : '' }}" 
               href="{{ route('admin.roles.index') }}">
                <i  class="fas fa-user-shield"></i> Manajemen Role
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.employees.index') ? 'active' : '' }}" 
               href="{{ route('admin.employees.index') }}">
                <i class="fas fa-users-cog"></i> Manajemen Pegawai
            </a>
        </li>
        
        


        <!-- History -->
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.history') ? 'active' : '' }}" 
               href="#">
                <i class="fas fa-history"></i> History Peminjaman
            </a>
        </li>

         <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.history') ? 'active' : '' }}" 
               href="#">
                <i class="fas fa-history"></i> History Pengembalian
            </a>
        </li>

        <!-- Laporan -->
        <li class="nav-item mb-2">
            <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" 
               href="#">
                <i class="fas fa-chart-line"></i> Laporan
            </a>
        </li>

        <!-- Logout -->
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
