<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInfoController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\AdminUserController;

// Halaman Publik
Route::get('/', [ServiceController::class, 'home'])->name('home');
Route::get('/api/layanan/{service}/kuota', [ServiceController::class, 'checkQuota'])->name('layanan.quota');
Route::get('/api/layanan/{service}/kuota-bulan', [ServiceController::class, 'checkMonthlyQuota'])->name('layanan.quota.month');
Route::get('/api/cek-nik', [AuthController::class, 'checkNik'])->name('api.check-nik');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

// Login Warga (NIK)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

// Login Admin (Email, tanpa NIK)
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Registrasi Warga (NIK)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

// Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Lupa & Reset Password
Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Verifikasi 2 Langkah Puzzle
Route::get('/verifikasi-puzzle', [AuthController::class, 'showPuzzleVerify'])->name('puzzle.verify');
Route::post('/verifikasi-puzzle', [AuthController::class, 'verifyPuzzle'])->name('puzzle.verify.post');
    });

// Fitur User & Admin (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profil/foto', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
     Route::delete('/profil', [ProfileController::class, 'destroyAccount'])->name('profile.destroy');

    // Booking Nomor Antrean
    Route::get('/antrean-saya', [BookingController::class, 'myBookings'])->name('booking.my');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('layanan', ServiceController::class)->except(['show']);
    Route::get('/kelola-antrean', [BookingController::class, 'adminIndex'])->name('booking.admin');
    Route::patch('/kelola-antrean/{booking}/status', [BookingController::class, 'updateStatus'])->name('booking.status');
    Route::resource('pengumuman', AnnouncementController::class)->except(['show']);
    Route::resource('info-masyarakat', PublicInfoController::class)->except(['show']);
    Route::get('/kelola-antrean/export', [BookingController::class, 'exportCsv'])->name('booking.export');
    Route::get('/log-aktivitas', [LoginLogController::class, 'index'])->name('logs.index');
    Route::get('/kelola-admin', [AdminUserController::class, 'index'])->name('admins.index');
    Route::get('/kelola-admin/tambah', [AdminUserController::class, 'create'])->name('admins.create');
    Route::post('/kelola-admin', [AdminUserController::class, 'store'])->name('admins.store');
    Route::delete('/kelola-admin/{admin}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
});