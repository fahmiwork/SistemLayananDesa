<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\User\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController;

// =========================================================
// 1. GUEST ROUTES (Hanya Bisa Diakses Jika Belum Login)
// =========================================================
Route::get('/', [HomeController::class, 'dashboard'])->name('welcome');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout bisa diakses kapan saja oleh user yang sedang login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================================================
// 2. PROTECTION AUTH UMUM (Wajib Login)
// =========================================================
Route::middleware('auth')->group(function () {
    
    // -----------------------------------------------------
    // SISI USER BIASA (Murni menggunakan RegistrationController)
    // -----------------------------------------------------
    Route::get('/dashboard', [UserDashboardController::class, 'index']) ->name('user.dashboard.index');
    Route::get('/layanan', [RegistrationController::class, 'index'])->name('user.services');
    Route::get('/layanan/{id}/daftar', [RegistrationController::class, 'createForm'])->name('user.register');
    Route::post('/layanan/{id}/submit', [RegistrationController::class, 'storeForm'])->name('user.submit');
    Route::get('/profil', [ProfileController::class, 'index'])->name('user.profile');
    
    // CETAK SISI USER: Ditaruh di sini agar user biasa lolos dari penolakan middleware admin
    Route::get('/user/print-document/{reg_code}', [ServiceController::class, 'printDocument'])->name('user.print_document');

    // -----------------------------------------------------
    // SISI ADMIN (Hanya Bisa Diakses Jika Role == Admin)
    // -----------------------------------------------------
    Route::middleware(\App\Http\Middleware\EnsureUserHasRole::class)
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            
            Route::get('/dashboard', [DashboardController::class, 'index']) ->name('dashboard.index');
            // Master Kelola Requirements (Syarat Berkas)
            Route::get('/requirements', [RequirementController::class, 'index'])->name('requirements.index');
            Route::post('/requirements', [RequirementController::class, 'store'])->name('requirements.store');
            Route::put('/requirements/{id}', [RequirementController::class, 'update'])->name('requirements.update');
            Route::delete('/requirements/{id}', [RequirementController::class, 'destroy'])->name('requirements.destroy');

            // Master Kelola Services (Layanan)
            Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
            Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
            Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
            Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
            Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
            Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
            
            // Halaman Berkas Masuk Pendaftar Admin
            Route::get('/incoming-documents', [ServiceController::class, 'adminIncomingDocuments'])->name('documents.index');

            // Proses Aksi Tombol Setujui Berkas Pendaftar
            Route::post('/approve/{reg_code}', [ServiceController::class, 'approveRegistration'])->name('approve');

            // CETAK SISI ADMIN: Menggunakan prefix 'admin.' bawaan grup
            Route::get('/print-document/{reg_code}', [ServiceController::class, 'printDocument'])->name('print_document');
    });
});