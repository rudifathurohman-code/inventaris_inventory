<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Register untuk user biasa (publik)
Route::get('/register', [App\Http\Controllers\Auth\UserRegisterController::class, 'showRegistrationForm'])
    ->name('user.register.form');
Route::post('/register', [App\Http\Controllers\Auth\UserRegisterController::class, 'register'])
    ->name('user.register');

// Login & Logout
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout');

// Dashboard (hanya untuk yang sudah login)
Route::middleware(['auth'])->group(function () {

    // Redirect /home ke dashboard sesuai role
    Route::get('/home', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isOperator()) {
            return redirect()->route('operator.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    })->name('home');

    // Dashboard User Biasa
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    // Dashboard Operator
    Route::get('/operator/dashboard', function () {
        return view('operator.dashboard');
    })->name('operator.dashboard');

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});