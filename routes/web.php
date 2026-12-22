<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaController;
use App\Http\Controllers\Dokter\RiwayatController;
use App\Http\Controllers\Pasien\DaftarPoliController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('obat', ObatController::class)->except(['show'])->names('obat');
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', [DokterController::class, 'dashboard'])->name('dokter.dashboard');
    Route::resource('jadwal-periksa', JadwalPeriksaController::class)->except(['show'])->names('jadwal-periksa');
    Route::get('/periksa', [PeriksaController::class, 'index'])->name('dokter.periksa.index');
    Route::get('/periksa/{daftarPoli}/create', [PeriksaController::class, 'create'])->name('dokter.periksa.create');
    Route::post('/periksa/{daftarPoli}', [PeriksaController::class, 'store'])->name('dokter.periksa.store');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('dokter.riwayat.index');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', [PasienController::class, 'dashboard'])->name('pasien.dashboard');
    Route::get('/daftar-poli', [DaftarPoliController::class, 'index'])->name('pasien.daftar-poli.index');
    Route::get('/daftar-poli/create', [DaftarPoliController::class, 'create'])->name('pasien.daftar-poli.create');
    Route::post('/daftar-poli', [DaftarPoliController::class, 'store'])->name('pasien.daftar-poli.store');
});
