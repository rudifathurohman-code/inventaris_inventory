<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f8fafc 0%, #e8eef3 100%);
      font-family: "Poppins", sans-serif;
      min-height: 100vh;
    }

    .dashboard-header {
      text-align: center;
      margin-top: 40px;
      margin-bottom: 30px;
    }

    .dashboard-header h2 {
      font-weight: 600;
      color: #333;
    }

    .dashboard-header p {
      color: #666;
      font-size: 15px;
    }

    .dashboard-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      transition: all 0.35s ease;
      height: 100%;
      background: #fff;
      overflow: hidden;
    }

    .dashboard-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }

    .card-body {
      padding: 30px 25px;
    }

    .icon-box {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      color: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .card-footer {
      background: #f9fafc !important;
      border-top: none !important;
      padding: 14px 0;
      font-weight: 600;
    }

    .card-footer small {
      color: #0d6efd;
    }

    /* Animasi halus saat hover ikon */
    .icon-box i {
      transition: transform 0.3s ease;
    }

    .dashboard-card:hover .icon-box i {
      transform: rotate(12deg) scale(1.15);
    }

    /* Responsif spacing */
    @media (max-width: 768px) {
      .dashboard-header {
        margin-top: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container py-4">
    

    <div class="row g-4 justify-content-center">

      <!-- Card: Daftar Barang -->
      <div class="col-12 col-sm-6 col-lg-4">
        <a href="#" class="text-decoration-none">
          <div class="card dashboard-card text-center">
            <div class="card-body">
              <div class="icon-box bg-primary">
                <i class="fas fa-boxes"></i>
              </div>
              <h5 class="card-title mt-2">Daftar Barang</h5>
              <p class="text-muted mb-0">Lihat, ajukan, dan kelola data barang inventaris.</p>
            </div>
            <div class="card-footer">
              <small>Klik untuk membuka</small>
            </div>
          </div>
        </a>
      </div>

      <!-- Card: Riwayat Peminjaman -->
      <div class="col-12 col-sm-6 col-lg-4">
        <a href="#" class="text-decoration-none">
          <div class="card dashboard-card text-center">
            <div class="card-body">
              <div class="icon-box bg-info">
                <i class="fas fa-history"></i>
              </div>
              <h5 class="card-title mt-2">Riwayat Peminjaman</h5>
              <p class="text-muted mb-0">Pantau status dan riwayat peminjaman barang Anda.</p>
            </div>
            <div class="card-footer">
              <small>Klik untuk membuka</small>
            </div>
          </div>
        </a>
      </div>

      <!-- Card: Profil -->
      <div class="col-12 col-sm-6 col-lg-4">
        <a href="#" class="text-decoration-none">
          <div class="card dashboard-card text-center">
            <div class="card-body">
              <div class="icon-box bg-success">
                <i class="fas fa-user-circle"></i>
              </div>
              <h5 class="card-title mt-2">Profil Saya</h5>
              <p class="text-muted mb-0">Lihat dan perbarui informasi akun Anda.</p>
            </div>
            <div class="card-footer">
              <small>Klik untuk membuka</small>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
