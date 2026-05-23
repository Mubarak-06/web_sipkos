<?php

use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE UNTUK GUEST (Belum Login)
// ==========================================
Route::get('/', [KosController::class, 'landing'])->name('landing');
Route::get('/login', [KosController::class, 'showLogin'])->name('login');
Route::post('/login', [KosController::class, 'login']);

Route::get('/register', [KosController::class, 'showRegister'])->name('register');
Route::post('/register', [KosController::class, 'register']);


// ==========================================
// RUTE UNTUK AUTH (Harus Login Terlebih Dahulu)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Halaman Utama Pencarian Kos
    Route::get('/home', [KosController::class, 'home'])->name('home');
    
    // Halaman Detail Kos
    Route::get('/detail-kos', [KosController::class, 'detail'])->name('detail');
    
    // Halaman My Bookings
    Route::get('/my-bookings', [KosController::class, 'bookings'])->name('bookings');
    
    // Proses Logout
    Route::post('/logout', [KosController::class, 'logout'])->name('logout');
    
    Route::middleware([\App\Http\Middleware\Admin::class])->group(function () {
        Route::get('/admin', [KosController::class, 'admin'])->name('admin');
        // Nanti kamu bisa tambah rute POST, PUT, atau DELETE untuk CRUD kos di sini
    });
});