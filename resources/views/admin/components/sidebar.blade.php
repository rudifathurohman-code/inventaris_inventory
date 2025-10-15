<div class="sidebar p-3">
    <h5 class="text-center mb-4">Admin Panel</h5>
    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <form action="{{ route('admin.dashboard') }}" method="GET">
                <button type="submit" class="btn btn-light w-100 text-start">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </button>
            </form>
        </li>

        <li class="nav-item mb-2">
            <form action="{{ route('admin.assets.index') }}" method="GET">
                <button type="submit" class="btn btn-light w-100 text-start">
                    <i class="fas fa-boxes"></i> Manajemen Barang
                </button>
            </form>
        </li>

        <li class="nav-item mb-2">
            <form action="{{ route('admin.employees.index') }}" method="GET">
                <button type="submit" class="btn btn-light w-100 text-start">
                    <i class="fas fa-users"></i> Manajemen Pegawai
                </button>
            </form>
        </li>

         <li class="nav-item mb-2">
            <form action="#" method="GET">
                <button type="submit" class="btn btn-light w-100 text-start">
                    <i class="fas fa-history"></i> History
                </button>
            </form>
        </li>


        <li class="nav-item mb-2">
            <form action="#" method="GET">
                <button type="submit" class="btn btn-light w-100 text-start">
                    <i class="fas fa-history"></i> Laporan
                </button>
            </form>
        </li>

        <li class="nav-item mt-5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>
