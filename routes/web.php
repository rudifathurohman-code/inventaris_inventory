<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManageEmployeeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboard;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Pegawai\BorrowRequestController as PegawaiBorrowController;
use App\Http\Controllers\Operator\BorrowRequestController as OperatorBorrowController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ======================
// ADMIN: DASHBOARD
// ======================
Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');

// ======================
// ADMIN: ROLES
// ======================
Route::resource('users', UserController::class)->names('admin.users');

// ======================
// ADMIN: EMPLOYEES (Pegawai)
// ======================
Route::get('/admin/employees', [ManageEmployeeController::class, 'index'])->name('admin.employees.index');
Route::get('/admin/employees/create', [ManageEmployeeController::class, 'create'])->name('admin.employees.create');
Route::post('/admin/employees', [ManageEmployeeController::class, 'store'])->name('admin.employees.store');
Route::get('/admin/employees/{employee}/edit', [ManageEmployeeController::class, 'edit'])->name('admin.employees.edit');
Route::put('/admin/employees/{employee}', [ManageEmployeeController::class, 'update'])->name('admin.employees.update');
Route::delete('/admin/employees/{employee}', [ManageEmployeeController::class, 'destroy'])->name('admin.employees.destroy');

// ======================
// ADMIN: ASSETS
// ======================
Route::resource('admin/assets', AssetController::class)->names('admin.assets');

// ======================
// PEGAWAI: PENGAJUAN PEMINJAMAN (tanpa group, controller di root)
// ======================
// ======================
// PEGAWAI: PENGAJUAN PEMINJAMAN (tanpa group)
// ======================

// Index: Daftar pengajuan pegawai
Route::get('/pegawai/borrow-requests', [PegawaiBorrowController::class, 'index'])
    ->name('pegawai.borrow-requests.index');

// Create: Form ajukan peminjaman
Route::get('/pegawai/borrow-requests/create', [PegawaiBorrowController::class, 'create'])
    ->name('pegawai.borrow-requests.create');

// Store: Simpan pengajuan
Route::post('/pegawai/borrow-requests', [PegawaiBorrowController::class, 'store'])
    ->name('pegawai.borrow-requests.store');

// Hapus pengajuan (opsional, jika dibutuhkan)
Route::delete('/pegawai/borrow-requests/{borrowRequest}', [PegawaiBorrowController::class, 'destroy'])
    ->name('pegawai.borrow-requests.destroy');

    // ======================
// OPERATOR: VERIFIKASI PEMINJAMAN (tanpa group)
// ======================

// Index: Daftar pengajuan pending
Route::get('/operator/borrow-requests', [OperatorBorrowController::class, 'index'])
->name('operator.borrow-requests.index');

// Verifikasi pengajuan
Route::post('/operator/borrow-requests/{id}/verify', [OperatorBorrowController::class, 'verify'])
->name('operator.borrow-requests.verify');

// Tolak pengajuan
Route::post('/operator/borrow-requests/{id}/reject', [OperatorBorrowController::class, 'reject'])
->name('operator.borrow-requests.reject');


// ======================
// AUTH ROUTES
// ======================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Route untuk form data karyawan
Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');

// Route untuk simpan data karyawan
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');

// ======================
// DASHBOARD PER ROLE
// ======================
Route::get('/operator/dashboard', [OperatorDashboard::class, 'index'])->name('operator.dashboard');
Route::get('/pegawai/dashboard', [PegawaiController::class, 'dashboard'])->name('pegawai.dashboard');