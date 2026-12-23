<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pengguna;
use Illuminate\Support\Facades\Route;

// Buka website -> Login
Route::get('/', [AuthController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {    // Login
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    // Register
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Flowchart Pengguna
Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/beranda', [Pengguna\BerandaController::class, 'index'])->name('beranda');
    Route::get('/ringkasan', [Pengguna\RingkasanController::class, 'index'])->name('ringkasan');
    Route::get('/transaksi', [Pengguna\TransaksiController::class, 'index'])->name('transaksi.index');

    Route::get('/transaksi/export', [Pengguna\TransaksiController::class, 'export'])
        ->name('transaksi.export');

    Route::post('/transaksi', [Pengguna\TransaksiController::class, 'store'])->name('transaksi.store');
    Route::delete('/transaksi/{transaction}', [Pengguna\TransaksiController::class, 'destroy'])->name('transaksi.destroy');
    Route::get('/anggaran', [Pengguna\AnggaranController::class, 'index'])->name('anggaran.index');
    Route::put('/anggaran/{category}', [Pengguna\AnggaranController::class, 'update'])->name('anggaran.update');
    Route::put('/anggaran/custom/{budget}', [Pengguna\AnggaranController::class, 'updateCustom'])->name('anggaran.updateCustom');
    Route::post('/anggaran', [Pengguna\AnggaranController::class, 'store'])->name('anggaran.store');
    Route::delete('/anggaran/{budget}', [Pengguna\AnggaranController::class, 'destroy'])->name('anggaran.destroy');
    Route::delete('/anggaran/kategori/{category}', [Pengguna\AnggaranController::class, 'destroyCategory'])->name('anggaran.destroyCategory');
    Route::get('/analisis', [Pengguna\AnalisisController::class, 'index'])->name('analisis');
});

// Flowchart Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pengguna', Admin\UserController::class)->except('show')->parameters(['pengguna' => 'user']);
    Route::resource('kategori', Admin\CategoryController::class)->except('show')->parameters(['kategori' => 'category']);
    Route::get('/transaksi', [Admin\MonitorController::class, 'transaksi'])->name('transaksi');
    Route::get('/anggaran', [Admin\MonitorController::class, 'anggaran'])->name('anggaran');
    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan');
    Route::get('/pengaturan', [Admin\PengaturanController::class, 'edit'])->name('pengaturan');
    Route::put('/pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
});
