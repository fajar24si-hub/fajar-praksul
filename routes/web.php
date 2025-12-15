<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;

// Dashboard
Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Pelanggan
Route::resource('pelanggan', PelangganController::class);

// CRUD Produk
Route::resource('produk', ProdukController::class);


// Jika ingin custom URL:
// Route::get('/data-pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
// Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
// dll...
