<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Arahkan root (/) ke halaman login
Route::get('/', fn () => redirect()->route('login'));

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (11 Menu)
Route::prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/guru', 'guru')->name('guru');
    Route::post('/guru', 'storeGuru')->name('guru.store');
    Route::get('/guru/{guru}', 'showGuru')->name('guru.show');
    Route::put('/guru/{guru}', 'updateGuru')->name('guru.update');
        Route::delete('/guru/{guru}', 'destroyGuru')->name('guru.destroy');
    Route::get('/santri', 'santri')->name('santri');
    Route::post('/santri', 'storeSantri')->name('santri.store');
        Route::put('/santri/{santri}', 'updateSantri')->name('santri.update');
        Route::delete('/santri/{santri}', 'destroySantri')->name('santri.destroy');
    Route::get('/kelas-tahfizh', 'kelas')->name('kelas');
    Route::post('/kelas-tahfizh', 'storeKelas')->name('kelas.store');
        Route::put('/kelas-tahfizh/{kelas}', 'updateKelas')->name('kelas.update');
        Route::delete('/kelas-tahfizh/{kelas}', 'destroyKelas')->name('kelas.destroy');
        Route::post('/kelas-tahfizh/{kelas}/santri', 'syncSantriKelas')->name('kelas.santri');
    Route::get('/data-alquran', 'alquran')->name('alquran');
    Route::get('/jadwal', 'jadwal')->name('jadwal');
    Route::post('/jadwal', 'storeJadwal')->name('jadwal.store');
    Route::put('/jadwal/{jadwal}', 'updateJadwal')->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', 'destroyJadwal')->name('jadwal.destroy');
    Route::get('/target-hafalan', 'target')->name('target');
    Route::post('/target-hafalan', 'storeTarget')->name('target.store');
    Route::get('/setoran-hafalan', 'setoran')->name('setoran');
    Route::delete('/setoran-hafalan/{setoran}', 'destroySetoran')->name('setoran.destroy');
    Route::post('/setoran-hafalan', 'storeSetoran')->name('setoran.store');
    Route::get('/murajaah', 'murajaah')->name('murajaah');
    Route::post('/murajaah', 'storeMurajaah')->name('murajaah.store');
    Route::get('/laporan', 'laporan')->name('laporan');
    Route::get('/pengaturan', 'pengaturan')->name('pengaturan');
});

// Halaman Guru Pembimbing Halaqah
Route::prefix('guru')->name('guru.')->middleware('guru.auth')->controller(\App\Http\Controllers\GuruController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/santri-binaan', 'santri')->name('santri');
    Route::get('/setoran-hafalan', 'setoran')->name('setoran');
    Route::post('/setoran-hafalan', 'storeSetoran')->name('setoran.store');
    Route::get('/murajaah', 'murajaah')->name('murajaah');
    Route::post('/murajaah', 'storeMurajaah')->name('murajaah.store');
    Route::get('/jadwal', 'jadwal')->name('jadwal');
    Route::post('/jadwal', 'storeJadwal')->name('jadwal.store');
    Route::put('/jadwal/{jadwal}', 'updateJadwal')->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', 'destroyJadwal')->name('jadwal.destroy');
    Route::post('/jadwal', 'storeJadwal')->name('jadwal.store');
    Route::put('/jadwal/{jadwal}', 'updateJadwal')->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', 'destroyJadwal')->name('jadwal.destroy');
    Route::get('/target-hafalan', 'target')->name('target');
    Route::post('/target-hafalan', 'storeTarget')->name('target.store');
});


// Halaman Santri
Route::prefix('santri')->name('santri.')->middleware('santri.auth')->controller(\App\Http\Controllers\SantriController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/hafalan', 'hafalan')->name('hafalan');
    Route::get('/murajaah', 'murajaah')->name('murajaah');
    Route::get('/jadwal', 'jadwal')->name('jadwal');
    Route::get('/profil', 'profil')->name('profil');
    Route::post('/profil/foto', 'updateFoto')->name('profil.foto');
    Route::post('/profil/foto', 'updateFoto')->name('profil.foto');
});
Route::get('/admin/dashboard/santri-aktif', [\App\Http\Controllers\AdminController::class, 'realtimeSantriAktif'])->name('admin.dashboard.santri-aktif');

Route::get('/admin/dashboard/guru-musyrif', [\App\Http\Controllers\AdminController::class, 'realtimeGuruMusyrif'])->name('admin.dashboard.guru-musyrif');

