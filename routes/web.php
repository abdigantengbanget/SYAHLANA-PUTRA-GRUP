<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- HALAMAN BERANDA ---
Route::get('/', [HomeController::class, 'index'])->name('home');


// --- HALAMAN PRODUK ---
// Menampilkan daftar produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Menampilkan detail produk (Opsional, jika nanti dibutuhkan)
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');


// --- HALAMAN TESTIMONI ---
// Menampilkan semua testimoni
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimoni.index');

// Proses simpan testimoni baru
Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimoni.store');

// Route Delete (Untuk menghapus ulasan)
// Catatan: Gunakan method DELETE untuk keamanan, akses lewat form @method('DELETE')
Route::delete('/testimoni/{id}', [TestimonialController::class, 'destroy'])->name('testimoni.destroy');


// Tambahkan ini sementara di web.php
Route::get('/clear', function() {
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    return "Cache dibersihkan!";
});
// --- AUTHENTICATION (Opsional) ---
// require __DIR__.'/auth.php';