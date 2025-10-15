<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeRegistrationController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PegawaiBorrowingController;
use App\Http\Controllers\OperatorBorrowingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di file ini kita mendefinisikan semua route web aplikasi.
| Ada route publik (login/register), dan route yang butuh autentikasi (role).
|
*/

// ===============================
// 🔹 ROUTE UTAMA (Redirect ke Login)
// ===============================
Route::get('/', function () {
    return redirect()->route('login');
});


// ===============================
// 🔹 AUTHENTICATION (LOGIN / REGISTER)
// ===============================

// Register user biasa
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


// ===============================
// 🔹 EMPLOYEE REGISTRATION (Sebelum Login)
// ===============================
Route::get('/employee-registration', [EmployeeRegistrationController::class, 'showForm'])
    ->name('employee.registration.form');
Route::post('/employee-registration', [EmployeeRegistrationController::class, 'store'])
    ->name('employee.registration.store');


// ===============================
// 🔹 DASHBOARD & FITUR PER ROLE
// ===============================
Route::middleware(['auth'])->group(function () {

    // =========================
    // 🟢 ADMIN
    // =========================
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Assets
        Route::resource('admin/assets', AssetController::class)
            ->names('admin.assets');

        // CRUD Employees
        Route::resource('admin/employees', EmployeeController::class)
            ->names('admin.employees');

        // Operator Management
        Route::get('/admin/operators', [OperatorController::class, 'index'])
            ->name('admin.operators.index');
    });


    // =========================
    // 🟣 OPERATOR
    // =========================
    Route::middleware('role:operator')->group(function () {
        Route::get('/operator/dashboard', function () {
            return view('operator.dashboard');
        })->name('operator.dashboard');

        // Borrowing Approval
        Route::prefix('operator/borrowings')->name('operator.borrowings.')->group(function () {
            Route::get('/', [OperatorBorrowingController::class, 'index'])->name('index');
            Route::post('/{borrowRequest}/approve', [OperatorBorrowingController::class, 'approve'])->name('approve');
            Route::post('/{borrowRequest}/reject', [OperatorBorrowingController::class, 'reject'])->name('reject');
        });
    });


    // =========================
    // 🔵 PEGAWAI
    // =========================
    Route::middleware('role:pegawai')->group(function () {
        Route::get('/pegawai/dashboard', function () {
            return view('pegawai.dashboard');
        })->name('pegawai.dashboard');

        // Borrowing Request
        Route::prefix('pegawai/borrowings')->name('pegawai.borrowings.')->group(function () {
            Route::get('/', [PegawaiBorrowingController::class, 'index'])->name('index');
            Route::get('/create/{asset}', [PegawaiBorrowingController::class, 'create'])->name('create');
            Route::post('/', [PegawaiBorrowingController::class, 'store'])->name('store');
        });
    });


    // =========================
    // 🔘 USER BIASA
    // =========================
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', function () {
            return view('user.dashboard');
        })->name('user.dashboard');
    });


    // =========================
    // ⚙️ HALAMAN UMUM
    // =========================
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});
