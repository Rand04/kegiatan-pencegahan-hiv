<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PelaksanaanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\BobotController;
use App\Http\Controllers\SawController;


// Halaman utama login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('wilayah', WilayahController::class);
    Route::resource('kegiatan', KegiatanController::class);
    Route::get('/peta', [PetaController::class, 'index'])->name('peta');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/users/{user}/reset-password', [UserController::class, 'resetPasswordForm'])->name('users.reset-password');
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password.update');
    Route::resource('kriteria', KriteriaController::class)->except(['show'])->parameters(['kriteria' => 'kriteria']);
    Route::get('/bobot', [BobotController::class, 'index'])->name('bobot.index');
    Route::post('/bobot', [BobotController::class, 'store'])->name('bobot.store');
    Route::delete('/bobot/{bobot}', [BobotController::class, 'destroy'])->name('bobot.destroy');
    Route::get('/saw', [SawController::class, 'index'])->name('saw');
});

// Route Petugas
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');
    Route::resource('pelaksanaan', PelaksanaanController::class);
});

// Route Kepala Puskesmas
Route::middleware(['auth', 'role:kepala_puskesmas'])->prefix('kepala')->name('kepala.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kepala'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/peta', [PetaController::class, 'index'])->name('peta');
    Route::get('/saw', [SawController::class, 'index'])->name('saw');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
