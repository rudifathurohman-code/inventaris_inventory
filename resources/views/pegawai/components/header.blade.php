<!-- HEADER NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm py-3 px-4 fixed-top" style="background-color: #fff;">
  <div class="container-fluid">

    <!-- LOGO / BRAND -->
    <a class="navbar-brand fw-bold d-flex align-items-center text-dark" href="#">
      <i class="fas fa-boxes me-2 fs-4 text-primary"></i> Inventory System
    </a>

    <!-- Toggle Button (mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- NAVBAR CONTENT -->
    <div class="collapse navbar-collapse justify-content-between" id="navbarContent">
      
      <!-- MENU LINKS -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
         
      </ul>

      <!-- USER PROFILE DROPDOWN -->
      <!-- Dropdown Profil Pegawai -->
<div class="dropdown">
    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" 
       id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="{{ asset('images/profile.svg') }}" alt="Profile" 
             class="rounded-circle me-2" width="38" height="38">
        <span class="fw-semibold">{{ auth()->user()->employee?->nama ?? 'Pegawai' }}</span>
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="profileDropdown">
        <li class="dropdown-item-text text-secondary small px-3">
            Masuk sebagai <strong>{{ auth()->user()->username ?? 'User' }}</strong>
        </li>
        <li><hr class="dropdown-divider"></li>

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

    </div>
  </div>
</nav>

<!-- Spasi agar konten tidak tertutup header -->
<div style="height: 90px;"></div>

<style>
/* Warna dasar navbar */
.navbar {
  transition: all 0.3s ease;
}

/* Brand (Logo) */
.navbar-brand {
  font-size: 1.25rem;
  letter-spacing: 0.5px;
}

/* Link menu */
.nav-link {
  color: #333 !important;
  font-weight: 500;
  transition: all 0.2s ease;
  padding: 8px 15px !important;
  border-radius: 6px;
}

/* Hover dan active link */
.nav-link:hover, 
.nav-link.active {
  color: #fff !important;
  background-color: #0d6efd !important;
}

/* Dropdown style */
.dropdown-menu {
  min-width: 180px;
  border-radius: 10px;
  font-size: 0.95rem;
}

.dropdown-item:hover {
  background-color: #f1f1f1;
}

/* Navbar responsif */
.navbar-toggler {
  border: none;
}

.navbar-toggler:focus {
  box-shadow: none;
}
</style>
