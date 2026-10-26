<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\RiwayatStokController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Informasi Manajemen Stok CV Xentra Mesin Laundry
|--------------------------------------------------------------------------
*/

// Root Redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'Owner'
            ? redirect()->route('owner.dashboard')
            : redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::post('/quick-login', [AuthController::class, 'quickLogin'])->name('quick-login');
});

// Menu & Fitur Reset Kata Sandi (Dapat diakses tamu atau user login)
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'processResetPassword'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Laporan Persediaan & Ekspor - Bersama (Admin & Owner)
    Route::middleware('role:Admin,Owner')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/persediaan', [LaporanController::class, 'persediaan'])->name('laporan.persediaan');
        Route::get('/laporan/persediaan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.persediaan.pdf');
        Route::get('/laporan/persediaan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.persediaan.excel');
        
        // Ekspor Transaksi Mutasi (Admin & Owner)
        Route::get('/riwayat-stok/export/pdf', [RiwayatStokController::class, 'exportPdf'])->name('riwayat-stok.export.pdf');
        Route::get('/riwayat-stok/export/excel', [RiwayatStokController::class, 'exportExcel'])->name('riwayat-stok.export.excel');
    });

    // -------------------------------------------------------------
    // KHUSUS ADMIN OPERASIONAL (CRUD Lengkap, Mutasi, Manajemen Data)
    // -------------------------------------------------------------
    Route::middleware('role:Admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

        // Master Barang (Inventory)
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/export/excel', [BarangController::class, 'exportExcel'])->name('barang.export.excel');
        Route::get('/barang/export/pdf', [BarangController::class, 'exportPdf'])->name('barang.export.pdf');
        Route::post('/barang/import', [BarangController::class, 'importExcel'])->name('barang.import');
        Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');
        Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

        // Transaksi Stok Masuk
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
        Route::get('/stok-masuk/create', [StokMasukController::class, 'create'])->name('stok-masuk.create');
        Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');
        Route::get('/stok-masuk/{id}', [StokMasukController::class, 'show'])->name('stok-masuk.show');

        // Transaksi Stok Keluar
        Route::get('/stok-keluar', [StokKeluarController::class, 'index'])->name('stok-keluar.index');
        Route::get('/stok-keluar/create', [StokKeluarController::class, 'create'])->name('stok-keluar.create');
        Route::post('/stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store');
        Route::get('/stok-keluar/{id}', [StokKeluarController::class, 'show'])->name('stok-keluar.show');

        // Riwayat Stok / Audit Trail Mutasi
        Route::get('/riwayat-stok', [RiwayatStokController::class, 'index'])->name('riwayat-stok.index');
        Route::get('/riwayat-stok/export/pdf', [RiwayatStokController::class, 'exportPdf'])->name('riwayat-stok.export.pdf');
        Route::get('/riwayat-stok/export/excel', [RiwayatStokController::class, 'exportExcel'])->name('riwayat-stok.export.excel');

        // Data Pemasok
        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::put('/pemasok/{id}', [PemasokController::class, 'update'])->name('pemasok.update');
        Route::delete('/pemasok/{id}', [PemasokController::class, 'destroy'])->name('pemasok.destroy');

        // Data Pelanggan
        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        // Manajemen User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // -------------------------------------------------------------
    // KHUSUS PEMILIK / OWNER (Pemantauan Eksekutif & Mode Read-Only)
    // -------------------------------------------------------------
    Route::middleware('role:Owner')->group(function () {
        Route::get('/owner/dashboard', [DashboardController::class, 'ownerDashboard'])->name('owner.dashboard');
        Route::get('/owner/laporan-transaksi', [LaporanController::class, 'laporanTransaksiOwner'])->name('owner.laporan');
    });
});
