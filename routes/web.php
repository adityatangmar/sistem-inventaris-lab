<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\KondisiBarangController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;


// ==========================================
// HALAMAN AWAL
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==========================================
// LOGIN DAN LOGOUT
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});


// ==========================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // FITUR ADMIN DAN LABORAN
    // ======================================

    Route::middleware('role:admin,laboran')->group(function () {

        // Data Barang
        Route::resource('barangs', BarangController::class);


        // Lokasi: Admin dan Laboran hanya bisa melihat
        Route::get('/lokasis', [LokasiController::class, 'index'])
            ->name('lokasis.index');

        Route::get('/lokasis/{lokasi}', [LokasiController::class, 'show'])
            ->whereNumber('lokasi')
            ->name('lokasis.show');


        // Kondisi Barang: Admin dan Laboran hanya bisa melihat
        Route::get('/kondisi-barangs', [
            KondisiBarangController::class,
            'index'
        ])->name('kondisi-barangs.index');

        Route::get('/kondisi-barangs/{kondisiBarang}', [
            KondisiBarangController::class,
            'show'
        ])
        ->whereNumber('kondisiBarang')
        ->name('kondisi-barangs.show');


        // Mutasi Barang
        Route::resource('mutasis', MutasiController::class)
            ->only(['index', 'create', 'store', 'show']);


        // Peminjaman Barang
        Route::resource('peminjamans', PeminjamanController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Pengembalian Barang
        Route::post(
            '/peminjamans/{peminjaman}/kembalikan',
            [PeminjamanController::class, 'kembalikan']
        )->name('peminjamans.kembalikan');


        // Laporan Inventaris
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

    });


    // ======================================
    // KHUSUS ADMIN
    // ======================================

    Route::middleware('role:admin')->group(function () {

        // Pengelolaan Lokasi
        Route::resource('lokasis', LokasiController::class)
            ->except(['index', 'show']);


        // Pengelolaan Kondisi Barang
        Route::resource('kondisi-barangs', KondisiBarangController::class)
            ->except(['index', 'show']);

    });

});