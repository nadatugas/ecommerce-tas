<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', function () {
    return view('pelanggan.beranda');
})->name('home');

Route::get('/katalog', function () {
    return 'Halaman Katalog';
})->name('katalog.index');

Route::get('/keranjang', function () {
    return 'Halaman Keranjang';
})->name('keranjang.index');

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan-saya', function () {
        return 'Riwayat Pesanan';
    })->name('pesanan.index');

    Route::get('/profil', function () {
        return 'Profil Pelanggan';
    })->name('profil.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/kategori', function () {
        return 'Kelola Kategori';
    })->name('kategori.index');

    Route::get('/produk', function () {
        return 'Kelola Produk';
    })->name('produk.index');

    Route::get('/pesanan', function () {
        return 'Kelola Pesanan';
    })->name('pesanan.index');

    Route::get('/pelanggan', function () {
        return 'Data Pelanggan';
    })->name('pelanggan.index');

    Route::get('/laporan', function () {
        return 'Laporan Penjualan';
    })->name('laporan.index');
});