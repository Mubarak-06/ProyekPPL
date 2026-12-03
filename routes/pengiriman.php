<?php

use App\Http\Controllers\OperasionalPengirimanController as Pengiriman;
use App\Http\Middleware\PastikanAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', PastikanAdmin::class])
    ->prefix('admin/pengiriman')
    ->name('admin.pengiriman.')
    ->group(function () {
        foreach ([
            'siapkan',
            'tindak-lanjut',
            'kirim-ekspedisi',
            'sampai-ekspedisi',
        ] as $aksi) {
            Route::post("/{id}/{$aksi}", [Pengiriman::class, 'ubah'])
                ->whereNumber('id')
                ->defaults('aksi', $aksi)
                ->name($aksi);
        }
    });

Route::middleware('auth')
    ->prefix('pesanan/pengiriman')
    ->name('pelanggan.pengiriman.')
    ->group(function () {
        foreach (['terima', 'kendala'] as $aksi) {
            Route::post("/{id}/{$aksi}", [Pengiriman::class, 'ubah'])
                ->whereNumber('id')
                ->defaults('aksi', $aksi)
                ->name($aksi);
        }
    });