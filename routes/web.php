<?php

use Illuminate\Support\Facades\Route;

// Import Controller Frontend & Autentikasi
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;

// Import Controller Backend Admin
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PelangganController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat di mana Anda mendaftarkan rute-rute untuk aplikasi Anda.
| Rute-rute ini dimuat oleh RouteServiceProvider dalam grup yang berisi 
| middleware "web".
|
*/

// =========================================================================
// 1. RUTE FRONTEND (Pelanggan / Pengunjung Kedai Kopi)
// =========================================================================

// Halaman Beranda / Home (Menampilkan cuplikan beberapa menu)
Route::get('/', [MenuController::class, 'index'])->name('home');

// Halaman Daftar Semua Menu Pengunjung
Route::get('/menu-list', [MenuController::class, 'allMenu'])->name('front.menu');

// Halaman Tentang Kami (About Us)
Route::get('/about', function () { 
    return view('front.about'); 
})->name('about');

// Halaman Hubungi Kami (Contact Us)
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'sendMessage'])->name('contact.send');


// =========================================================================
// 2. RUTE KERANJANG BELANJA (Cart Session)
// =========================================================================

// Menampilkan isi keranjang belanja
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Menambahkan item kopi ke dalam session keranjang
Route::get('/cart/add/{id}', [MenuController::class, 'addToCart'])->name('cart.add');


// =========================================================================
// 3. RUTE BACKEND ADMIN (Manajemen Data & Dashboard - Oracle DB)
// =========================================================================

// Mengelompokkan rute admin dengan middleware 'auth' dan prefix 'admin'
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Halaman Dashboard Utama Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Custom Route untuk Index Menu Admin (agar mengarah ke adminIndex di MenuController)
    Route::get('/menu', [MenuController::class, 'adminIndex'])->name('menu.index');
    // CRUD Menu Sisanya (Create, Store, Show, Edit, Update, Destroy)
    Route::resource('menu', MenuController::class)->except(['index']);

    // CRUD Kategori Menu
    Route::resource('kategori', KategoriController::class);

    // RUTE KUSTOM PESANAN (Wajib ditaruh SEBELUM Route::resource agar tidak bentrok)
    Route::get('/pesanan/{pesanan}/nota', [PesananController::class, 'nota'])->name('pesanan.nota');
    Route::get('/pesanan/{pesanan}/cetak', [PesananController::class, 'cetak'])->name('pesanan.cetak');

    // CRUD Utama Pesanan
    Route::resource('pesanan', PesananController::class);

    // CRUD Data Pelanggan / Member
    Route::resource('pelanggan', PelangganController::class);

});


// =========================================================================
// 4. RUTE AUTENTIKASI (Login, Register, Logout, dll.)
// =========================================================================

// Memanggil rute-rute bawaan Laravel dari file routes/auth.php
require __DIR__.'/auth.php';