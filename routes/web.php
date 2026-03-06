<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Organisasi
Route::prefix('organisasi')->name('organisasi.')->group(function () {
    Route::get('/', fn() => view('organisasi.index'))->name('index');
    Route::get('/profil', fn() => view('organisasi.profil'))->name('profil');
    Route::get('/departemen', fn() => view('organisasi.departemen'))->name('departemen');
    Route::get('/jabatan', fn() => view('organisasi.jabatan'))->name('jabatan');
});

// Karyawan
Route::prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/', fn() => view('karyawan.index'))->name('index');
    Route::get('/import', fn() => view('karyawan.import'))->name('import');
    Route::get('/kkdbk', fn() => view('kkdbk.index'))->name('kkdbk');
    Route::get('/ABK', fn() => view('ABK.index'))->name('ABK');
});

// Profile
Route::get('/profile', fn() => view('profile'))->name('profile');

// Absensi
Route::get('/absensi', fn() => view('absensi.index'))->name('absensi.index');

// Laporan
Route::get('/laporan', fn() => view('laporan.index'))->name('laporan.index');
