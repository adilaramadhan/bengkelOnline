<?php

use App\Http\Controllers\BeliController;
use App\Http\Controllers\Cabang\DashboardController as CabangDashboardController;
use App\Http\Controllers\Customer\KeranjangController;
use App\Http\Controllers\Cabang\KonfirmasiPembelianController;
use App\Http\Controllers\Cabang\ProdukController as CabangProdukController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\KatalogController;
use App\Http\Controllers\Customer\PembelianController as CustomerPembelianController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukPublicController;
use App\Http\Controllers\Pusat\AdminCabangController;
use App\Http\Controllers\Pusat\BrandController as PusatBrandController;
use App\Http\Controllers\Pusat\DashboardController as PusatDashboardController;
use App\Http\Controllers\Pusat\KategoriController as PusatKategoriController;
use App\Http\Controllers\Pusat\LaporanPembelianController;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login-untuk-beli/{produk}', function (Produk $produk) {
        session(['url.intended' => route('produk.show', $produk)]);

        return redirect()->route('login')->with('warning', 'Silakan masuk untuk menambahkan ke keranjang atau membeli.');
    })->name('login.untuk-beli');

    Route::get('/login-untuk-keranjang', function () {
        session(['url.intended' => route('customer.keranjang.index')]);

        return redirect()->route('login')->with('warning', 'Silakan masuk untuk melihat keranjang.');
    })->name('login.untuk-keranjang');
});

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/katalog', [LandingController::class, 'katalog'])->name('katalog');
Route::get('/produk/{produk}', [ProdukPublicController::class, 'show'])->name('produk.show');
Route::get('/beli/{produk}', BeliController::class)->name('beli');

Route::get('/dashboard', function () {
    return redirect(auth()->user()->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:ADM_PUSAT'])->prefix('pusat')->name('pusat.')->group(function () {
    Route::get('/dashboard', PusatDashboardController::class)->name('dashboard');
    Route::resource('admin-cabang', AdminCabangController::class)->except(['show']);
    Route::resource('kategori', PusatKategoriController::class)->except(['show']);
    Route::resource('brand', PusatBrandController::class)->except(['show']);
    Route::get('laporan-pembelian', [LaporanPembelianController::class, 'index'])->name('laporan-pembelian.index');
    Route::get('laporan-pembelian/export', [LaporanPembelianController::class, 'export'])->name('laporan-pembelian.export');
});

Route::middleware(['auth', 'role:ADM_CAB'])->prefix('cabang')->name('cabang.')->group(function () {
    Route::get('/dashboard', CabangDashboardController::class)->name('dashboard');
    Route::resource('produk', CabangProdukController::class)->except(['show']);
    Route::get('konfirmasi-pembelian', [KonfirmasiPembelianController::class, 'index'])->name('konfirmasi-pembelian.index');
    Route::patch('konfirmasi-pembelian/{pesanan_id}', [KonfirmasiPembelianController::class, 'update'])
        ->where('pesanan_id', '[0-9a-fA-F\\-]{36}')
        ->name('konfirmasi-pembelian.update');
});

Route::middleware(['auth', 'role:User'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
    Route::get('produk', [KatalogController::class, 'index'])->name('produk.index');
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
    Route::get('pembelian/checkout', [CustomerPembelianController::class, 'checkout'])->name('pembelian.checkout');
    Route::post('pembelian/checkout', [CustomerPembelianController::class, 'checkoutConfirm'])->name('pembelian.checkout.confirm');
    Route::get('pembelian/create/{produk}', [CustomerPembelianController::class, 'create'])->name('pembelian.create');
    Route::get('pembelian', [CustomerPembelianController::class, 'index'])->name('pembelian.index');
    Route::get('pesanan/{pesanan_id}', [CustomerPembelianController::class, 'show'])
        ->where('pesanan_id', '[0-9a-fA-F\\-]{36}')
        ->name('pesanan.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
