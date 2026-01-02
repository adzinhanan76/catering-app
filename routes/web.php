<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================================
// AREA CUSTOMER
// ==========================================================
Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/customer/dashboard', [DashboardController::class, 'customerDashboard'])->name('customer.dashboard');
    
    // Menu untuk customer
    Route::get('/menu', [MenuController::class, 'customerIndex'])->name('customer.menu.index');

    // Manajemen Pesanan Customer
    Route::prefix('pesanan')->name('customer.pesanan.')->group(function () {
        Route::get('/create', [PesananController::class, 'create'])->name('create');
        Route::post('/', [PesananController::class, 'store'])->name('store');
        Route::get('/', [PesananController::class, 'customerIndex'])->name('index');
        
        Route::put('/{id}/cancel', [PesananController::class, 'cancel'])->name('cancel');
        Route::get('/{id}', [PesananController::class, 'show'])->name('show');
    });
    
    // Pembayaran customer (INI JALUR YANG BENAR)
    Route::prefix('pembayaran')->name('customer.pembayaran.')->group(function () {
        Route::get('/{id}/create', [PembayaranController::class, 'create'])->name('create');
        Route::post('/{id}', [PembayaranController::class, 'store'])->name('store');
    });
});

// ==========================================================
// AREA ADMIN
// ==========================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    
    // CRUD Menu
    Route::resource('menu', MenuController::class)->except(['show']);
    
    // Manajemen Pesanan Admin
    Route::prefix('pesanan')->name('pesanan.')->group(function () {
        Route::get('/', [PesananController::class, 'indexAdmin'])->name('index');
        Route::get('/{id}', [PesananController::class, 'show'])->name('show');
        Route::put('/{id}', [PesananController::class, 'updateStatus'])->name('update');
        Route::delete('/{id}', [PesananController::class, 'destroy'])->name('destroy');
    });
    
    // Manajemen Pembayaran Admin
    Route::prefix('pembayaran')->name('pembayaran.')->group(function () {
        Route::get('/', [PembayaranController::class, 'indexAdmin'])->name('index');
        Route::get('/{id}', [PembayaranController::class, 'show'])->name('show');
        Route::put('/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('verifikasi');
        Route::put('/{id}/tolak', [PembayaranController::class, 'tolak'])->name('tolak');
        Route::delete('/{id}', [PembayaranController::class, 'destroy'])->name('destroy');
        // SAYA SUDAH HAPUS BARIS YANG MENYEBABKAN ERROR DI SINI
    });
});

// Home setelah login
Route::get('/home', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('customer.dashboard');
    }
    return redirect()->route('login');
})->name('home');