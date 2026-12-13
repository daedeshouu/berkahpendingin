<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;

Route::get('/', [KatalogController::class, 'index'])->name('katalog');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.show');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{produk}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::post('/checkout', [PesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan-saya', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('produk', ProdukController::class)->except('show');
    Route::resource('pesanan', AdminPesananController::class)->only(['index', 'show', 'update']);
});