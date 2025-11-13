<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManageEmployeeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Operator\DashboardController as OperatorDashboard;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\EmployeeController;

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
Route::get('/admin/roles', [RoleController::class, 'index'])->name('admin.roles.index');
Route::get('/admin/roles/create', [RoleController::class, 'create'])->name('admin.roles.create');
Route::post('/admin/roles', [RoleController::class, 'store'])->name('admin.roles.store');
Route::get('/admin/roles/{role}/edit', [RoleController::class, 'edit'])->name('admin.roles.edit');
Route::put('/admin/roles/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
Route::delete('/admin/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');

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
Route::get('/pegawai/borrow/create', [BorrowRequestController::class, 'create'])->name('pegawai.borrow.create');
Route::post('/pegawai/borrow', [BorrowRequestController::class, 'store'])->name('pegawai.borrow.store');
Route::get('/pegawai/borrow', [BorrowRequestController::class, 'index'])->name('pegawai.borrow.index');
Route::get('/pegawai/borrow/{req_id}', [BorrowRequestController::class, 'show'])->name('pegawai.borrow.show');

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