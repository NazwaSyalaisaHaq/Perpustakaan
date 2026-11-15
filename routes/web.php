
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/login');
});

// =====================================
// LOGIN ADMIN
// =====================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// =====================================
// LUPA PASSWORD - OTP
// =====================================

Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/lupa-password/kirim-otp', [AuthController::class, 'sendOtp'])
    ->name('password.sendOtp');

Route::get('/verifikasi-otp', [AuthController::class, 'showVerifyOtp'])
    ->name('password.verify');

Route::post('/verifikasi-otp', [AuthController::class, 'verifyOtp'])
    ->name('password.verify.process');

Route::get('/reset-password', [AuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');

// =====================================
// DASHBOARD
// =====================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth.admin')
    ->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.admin')
    ->name('logout');

Route::middleware('auth.admin')->group(function () {

    // DATA BUKU
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::put('/buku/{id_buku}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id_buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

    // DATA ANGGOTA
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::put('/anggota/{id_anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{id_anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');

    // DATA PEMINJAMAN
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // DATA PENGEMBALIAN
    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');

    Route::post('/pengembalian', [PengembalianController::class, 'store'])
        ->name('pengembalian.store');

    // PROFIL ADMINISTRATOR
    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profil.password');
});