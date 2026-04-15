<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\Buku;
use App\Models\Pinjaman;
use App\Models\User;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');

// Dashboard Routes (Authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
        ->middleware('admin')
        ->name('admin.dashboard');
    
    // User Dashboard
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])
        ->name('user.dashboard');
});

Route::resource('buku', BukuController::class);
// direct borrow action (create pinjaman directly from buku list)
Route::post('pinjaman/direct/{buku}', [PinjamanController::class, 'directStore'])->name('pinjaman.direct');
Route::resource('pinjaman', PinjamanController::class);

// route untuk pengembalian buku
Route::post('pinjaman/{id}/kembalikan', [PinjamanController::class, 'kembalikan'])->name('pinjaman.kembalikan');

// halaman pengembalian (daftar yang dipinjam)
Route::get('pengembalian', [PinjamanController::class, 'pengembalian'])->name('pengembalian.index');
