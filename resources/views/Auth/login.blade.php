<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Inventory</title>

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
        <div class="card shadow-lg border-0 p-4" style="max-width: 850px; width: 100%;">
            <div class="row g-0 align-items-center">

                <!-- Bagian gambar + teks -->
                <div class="col-md-6 d-none d-md-block image-section">
                    
                    <img src="{{ asset('images/p2.png') }}" alt="Illustration" class="img-fluid p-3">
                </div>

                <!-- Form Login -->
                <div class="col-md-6">
                    <div class="p-4">
                        <div class="text-center mb-3">
                            <h3 class="fw-bold text-primary">Login</h3>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first('username') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control"
                                    placeholder="Username"
                                    value="{{ old('username') }}"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Password"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>

                            <div class="text-center mt-3">
                                Belum punya akun? <a href="{{ route('employee.registration.form') }}">Daftar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
