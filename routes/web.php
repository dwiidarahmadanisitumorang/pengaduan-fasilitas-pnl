<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeknisiAuthController;
use App\Http\Controllers\TeknisiController;

// ==========================
// LANDING PAGE
// ==========================
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ==========================
// LOGIN USER BIASA
// ==========================
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.submit');

Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.submit');

Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// ==========================
// DASHBOARD USER BIASA
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::resource('pengaduan', PengaduanController::class);
    Route::resource('laporan', LaporanController::class);
});

// ==========================
// ADMIN LOGIN
// ==========================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

// ==========================
// ADMIN DASHBOARD
// ==========================
Route::middleware(['admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // ======================
    // PENGADUAN
    // ======================
    Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])
        ->name('admin.pengaduan.index');

    Route::get('/pengaduan/{id}/tanggapan', [PengaduanController::class, 'tanggapan'])
        ->name('admin.pengaduan.tanggapan');

    Route::post('/pengaduan/{id}/tanggapan', [PengaduanController::class, 'simpanTanggapan'])
        ->name('admin.pengaduan.tanggapan.store');

    Route::post('/pengaduan/{id}/teruskan', [AdminController::class, 'teruskanKeTeknisi'])
        ->name('admin.pengaduan.teruskan');

    Route::delete('/pengaduan/{id}', [PengaduanController::class, 'adminDestroy'])
        ->name('admin.pengaduan.destroy');

    // ======================
    // USERS (PENGGUNA)
    // ======================
    Route::get('/users', [AdminController::class, 'userIndex'])
        ->name('admin.users.index');

    Route::get('/users/create', [AdminController::class, 'userCreate'])
        ->name('admin.users.create');

    Route::post('/users/store', [AdminController::class, 'userStore'])
        ->name('admin.users.store');

    Route::get('/users/{id}', [AdminController::class, 'userShow'])
        ->name('admin.users.show');

    Route::get('/users/{id}/edit', [AdminController::class, 'userEdit'])
        ->name('admin.users.edit');

    Route::put('/users/{id}', [AdminController::class, 'userUpdate'])
        ->name('admin.users.update');

    Route::delete('/users/{id}', [AdminController::class, 'userDestroy'])
        ->name('admin.users.destroy');

    // ======================
    // LOGOUT ADMIN
    // ======================
    Route::post('/logout', [AdminAuthController::class,'logout'])
        ->name('admin.logout');

    // ======================
    // LAPORAN ADMIN
    // ======================
    Route::get('/laporan', [LaporanController::class, 'adminIndex'])
        ->name('admin.laporan.index');

    // ✅ ROUTE PRINT (WAJIB DI ATAS {id})
    Route::get('/laporan/print', [LaporanController::class, 'print'])
        ->name('admin.laporan.print');

    Route::get('/laporan/{id}', [LaporanController::class, 'adminShow'])
        ->name('admin.laporan.show');

    Route::delete('/laporan/{id}', [LaporanController::class, 'adminDestroy'])
        ->name('admin.laporan.destroy');
});

// ==========================
// TEKNISI LOGIN
// ==========================
Route::get('/teknisi/login', [TeknisiAuthController::class, 'showLoginForm'])->name('teknisi.login');
Route::post('/teknisi/login', [TeknisiAuthController::class, 'login'])->name('teknisi.login.submit');

// ==========================
// TEKNISI DASHBOARD
// ==========================
Route::middleware(['teknisi'])->group(function () {
    Route::get('/teknisi/dashboard', [TeknisiController::class,'index'])->name('teknisi.dashboard');
    Route::get('/teknisi/laporan', [TeknisiController::class,'laporan'])->name('teknisi.laporan');
    Route::get('/teknisi/laporan/{laporan}/edit', [TeknisiController::class,'edit'])->name('teknisi.laporan.edit');
    Route::post('/teknisi/laporan/update/{laporan}', [TeknisiController::class,'updateStatus'])->name('teknisi.updateStatus');
    Route::get('/teknisi/daftar', [TeknisiController::class,'daftar'])->name('teknisi.index');
    Route::post('/teknisi/logout', [TeknisiAuthController::class,'logout'])->name('teknisi.logout');
});
