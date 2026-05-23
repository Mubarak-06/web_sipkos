<?php

use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE UNTUK GUEST (Belum Login)
// ==========================================

// Landing Page
Route::get('/', [KosController::class, 'landing'])->name('landing');

// Login
Route::get('/login', [KosController::class, 'showLogin'])->name('login');
Route::post('/login', [KosController::class, 'login']);

// Register
Route::get('/register', [KosController::class, 'showRegister'])->name('register');
Route::post('/register', [KosController::class, 'register']);


// ==========================================
// RUTE UNTUK AUTH (Harus Login)
// ==========================================
Route::middleware('auth')->group(function () {

    // Home
    Route::get('/home', [KosController::class, 'home'])->name('home');

    // Detail Kos
    Route::get('/detail-kos', [KosController::class, 'detail'])->name('detail');

    // Halaman Booking Kos Baru
    Route::get('/booking-kos', function () {
        return view('booking');
    })->name('booking.kos');

    // My Bookings
    Route::get('/my-bookings', [KosController::class, 'bookings'])->name('bookings');

    // Logout
    Route::post('/logout', [KosController::class, 'logout'])->name('logout');

    
    // ==========================================
    // RUTE KHUSUS ADMIN
    // ==========================================
    Route::middleware([\App\Http\Middleware\Admin::class])->group(function () {

        Route::get('/admin', [KosController::class, 'admin'])->name('admin');

        // nanti route CRUD kos bisa ditambahkan di sini

    });

});