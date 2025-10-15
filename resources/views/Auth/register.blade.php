<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register | Inventory</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="background: url('{{ asset('images/backroundd.jpg') }}') no-repeat center center fixed; background-size: cover; font-family: 'Poppins', sans-serif;">

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg border-0 p-4" style="max-width: 800px; width: 100%; border-radius: 20px;">
            <div class="row g-0 align-items-center">
                
                <!-- Gambar ilustrasi -->
                <div class="col-md-6 text-center d-none d-md-block">
                    <img src="{{ asset('images/p1.png') }}" alt="Illustration" class="img-fluid p-3">
                </div>

                <!-- Form Register -->
                <div class="col-md-6">
                    <div class="p-4">
                        <!-- Logo -->
                       

                        <h3 class="text-center mb-3">Create Account</h3>
                        <p class="text-muted text-center">Register to manage your inventory easily</p>

                        <form method="POST" action="{{ route('user.register') }}">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="username" class="form-control" placeholder="Full Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email / Phone" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Register Account</button>

                            <div class="text-center mt-3">
                                Already have an account? <a href="{{ route('login') }}">Log In</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
