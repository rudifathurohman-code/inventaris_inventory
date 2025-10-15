<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Diri Pegawai | Inventory</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('images/backroundd.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .image-section {
            position: relative;
            text-align: center;
        }
        .image-text {
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            color: #0d6efd;
            font-size: 1.3rem;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg border-0 p-4" style="max-width: 950px; width: 100%;">
            <div class="row g-0 align-items-center">

                <!-- Bagian gambar -->
                <div class="col-md-6 d-none d-md-block image-section">
                    <img src="{{ asset('images/p1.png') }}" alt="Illustration" class="img-fluid p-3">
                    
                </div>

                <!-- Form Employee -->
                <div class="col-md-6">
                    <div class="p-4">
                        <div class="text-center mb-3">
                            <h3 class="fw-bold text-primary">Isi Data Diri Pegawai</h3>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form method="POST" action="{{ route('employee.registration.store') }}">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" placeholder="NIP" value="{{ old('nip') }}" required>
                                @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <input type="text" name="divisi" class="form-control @error('divisi') is-invalid @enderror" placeholder="Divisi" value="{{ old('divisi') }}" required>
                                @error('divisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" placeholder="Jabatan" value="{{ old('jabatan') }}" required>
                                @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="tidak aktif" {{ old('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Simpan & Lanjut ke Register</button>
                        </form>

                        <div class="text-center mt-3">
                            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</body>
</html>
