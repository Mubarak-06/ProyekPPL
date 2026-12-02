<?php

use App\Http\Controllers\Pelanggan\AkunController;
use App\Http\Controllers\Pelanggan\AuthController;
use App\Http\Controllers\Pelanggan\CheckoutController;
use App\Http\Controllers\Pelanggan\KeranjangController;
use App\Http\Controllers\Pelanggan\ProdukController;
use App\Http\Middleware\LarangKurir;
use Illuminate\Support\Facades\Route;

Route::middleware(LarangKurir::class)->group(function () {
    Route::get('/produk', [ProdukController::class, 'index'])->name('pelanggan.produk');
    Route::get('/produk/{produk}', [ProdukController::class, 'show'])->whereNumber('produk')->name('pelanggan.produk.show');
    Route::view('/tentang-kami', 'pelanggan.tentang')->name('pelanggan.tentang');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'pelanggan.auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/daftar', 'pelanggan.auth.daftar')->name('pelanggan.daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:5,1');
    Route::view('/lupa-password', 'pelanggan.auth.lupa-password')->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'kirimReset'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', fn(string $token) => view('pelanggan.auth.reset-password', compact('token')))->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware(LarangKurir::class)->group(function () {
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->block(60, 30)
        ->name('pelanggan.keranjang');
    Route::post('/keranjang/pilihan', [KeranjangController::class, 'pilih'])->block(60, 30)->name('pelanggan.keranjang.pilih');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'store'])->whereNumber('produk')->block(60, 30)->name('pelanggan.keranjang.store');
    Route::put('/keranjang/{produk}', [KeranjangController::class, 'update'])->whereNumber('produk')->block(60, 30)->name('pelanggan.keranjang.update');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->whereNumber('id')->block(60, 30)->name('pelanggan.keranjang.destroy');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('pelanggan.logout');

Route::middleware(['auth', LarangKurir::class])->name('pelanggan.')->group(function () {
    Route::post('/keranjang/{produk}/favorit', [KeranjangController::class, 'favorit'])
        ->whereNumber('produk')
        ->block(60, 30)
        ->name('keranjang.favorit');
    Route::get('/checkout', [CheckoutController::class, 'index'])->block(60, 30)->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->block(60, 30)->name('checkout.store');
    Route::get('/akun', [AkunController::class, 'profil'])->name('profil');
    Route::get('/akun/edit', [AkunController::class, 'editProfil'])->name('profil.edit');
    Route::put('/akun', [AkunController::class, 'updateProfil'])->name('profil.update');
    Route::get('/alamat', [AkunController::class, 'alamat'])->name('alamat');
    Route::get('/alamat/tambah', [AkunController::class, 'formAlamat'])->name('alamat.create');
    Route::post('/alamat', [AkunController::class, 'simpanAlamat'])->name('alamat.store');
    Route::get('/alamat/{id}/edit', [AkunController::class, 'formAlamat'])->whereNumber('id')->name('alamat.edit');
    Route::put('/alamat/{id}', [AkunController::class, 'simpanAlamat'])->whereNumber('id')->name('alamat.update');
    Route::delete('/alamat/{id}', [AkunController::class, 'hapusAlamat'])->whereNumber('id')->name('alamat.destroy');
    Route::get('/wilayah', [AkunController::class, 'wilayah'])->name('wilayah');
    Route::get('/pesanan', [AkunController::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/{id}', [AkunController::class, 'detailPesanan'])->whereNumber('id')->name('pesanan.show');
    Route::get('/pesanan/{id}/pembayaran', [AkunController::class, 'pembayaran'])->whereNumber('id')->name('pembayaran');
    Route::post('/pesanan/{id}/pembayaran/snap', [AkunController::class, 'tokenSnap'])
        ->whereNumber('id')->middleware('throttle:10,1')->name('pembayaran.snap');
    Route::post('/pesanan/{id}/pembayaran/periksa', [AkunController::class, 'periksaStatusSnap'])
        ->whereNumber('id')->middleware('throttle:5,1')->name('pembayaran.periksa');
    Route::post('/pesanan/{id}/bukti', [AkunController::class, 'unggahBukti'])->whereNumber('id')->middleware('throttle:10,1')->name('pesanan.bukti');
    Route::get('/pesanan/{id}/bukti', [AkunController::class, 'lihatBukti'])->whereNumber('id')->name('pesanan.bukti.show');
});
