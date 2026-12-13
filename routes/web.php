<?php

use App\Http\Controllers\AdminPeminjamanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:laboran')->group(function () {
        Route::resource('barang', BarangController::class)->except('show');

        Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])->name('admin.peminjaman.index');
        Route::patch('/admin/peminjaman/{peminjaman}/approve', [AdminPeminjamanController::class, 'approve'])->name('admin.peminjaman.approve');
        Route::patch('/admin/peminjaman/{peminjaman}/reject', [AdminPeminjamanController::class, 'reject'])->name('admin.peminjaman.reject');
        Route::patch('/admin/peminjaman/{peminjaman}/return', [AdminPeminjamanController::class, 'returnItem'])->name('admin.peminjaman.return');

        Route::get('/admin/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
    });

    Route::middleware('role:siswa')->group(function () {
        Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
        Route::post('/peminjaman', [SiswaPeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/riwayat-pinjam', [SiswaPeminjamanController::class, 'index'])->name('peminjaman.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
