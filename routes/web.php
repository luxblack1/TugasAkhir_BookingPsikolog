<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PsikologController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Klien\BookingController as KlienBookingController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/psikolog', [PublicController::class, 'index'])->name('psikolog.index');
Route::get('/psikolog/{psikolog}', [PublicController::class, 'show'])->name('psikolog.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('psikolog', PsikologController::class)->except(['show']);
    Route::resource('jadwal', JadwalController::class)->except(['show']);

    Route::get('/booking', [AdminBookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{booking}', [AdminBookingController::class, 'show'])->name('booking.show');
    Route::patch('/booking/{booking}/konfirmasi', [AdminBookingController::class, 'konfirmasi'])->name('booking.konfirmasi');
    Route::patch('/booking/{booking}/tolak', [AdminBookingController::class, 'tolak'])->name('booking.tolak');
    Route::patch('/booking/{booking}/selesai', [AdminBookingController::class, 'selesai'])->name('booking.selesai');
});

Route::middleware(['auth', 'role:klien'])->group(function () {
    Route::get('/riwayat', [KlienBookingController::class, 'index'])->name('klien.riwayat');
    Route::get('/booking/buat/{jadwal}', [KlienBookingController::class, 'create'])->name('klien.booking.create');
    Route::post('/booking/buat/{jadwal}', [KlienBookingController::class, 'store'])->name('klien.booking.store');
    Route::get('/booking/{booking}', [KlienBookingController::class, 'show'])->name('klien.booking.show');
    Route::post('/booking/{booking}/upload-bukti', [KlienBookingController::class, 'uploadBukti'])->name('klien.booking.upload');
    Route::patch('/booking/{booking}/batal', [KlienBookingController::class, 'batal'])->name('klien.booking.batal');
});

Route::get('/booking/{booking}/bukti', [KlienBookingController::class, 'lihatBukti'])
    ->middleware('auth')
    ->name('booking.bukti');
