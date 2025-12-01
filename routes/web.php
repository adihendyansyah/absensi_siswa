<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\RekapController;


/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'index'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::get('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

// Dashboard Guru
Route::get('/dashboard-guru', function () {
    return view('dashboard.guru');
})->middleware(['auth', 'role:guru'])->name('dashboard.guru');

// Dashboard Siswa
Route::get('/dashboard-siswa', function () {
    return view('dashboard.siswa');
})->middleware(['auth', 'role:siswa'])->name('dashboard.siswa');


/*
|--------------------------------------------------------------------------
| ROUTE UNTUK GURU SAJA
|--------------------------------------------------------------------------
|
| Hanya guru yang boleh mengelola data:
| - Kelas
| - Siswa
| - Absensi
| - Rekap Absensi Kelas
|
*/

Route::middleware(['auth', 'role:guru'])->group(function () {

    // CRUD Kelas
    Route::resource('/kelas', KelasController::class);

    // CRUD Siswa
    Route::resource('/siswa', SiswaController::class);

    // Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/show', [AbsensiController::class, 'show'])->name('absensi.show');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::get('/absensi/{id}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/absensi/{id}', [AbsensiController::class, 'update'])->name('absensi.update');


    // Rekap untuk Guru
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::post('/rekap/show', [RekapController::class, 'show'])->name('rekap.show');
});


/*
|--------------------------------------------------------------------------
| ROUTE UNTUK SISWA SAJA
|--------------------------------------------------------------------------
|
| Siswa hanya boleh melihat rekap absensi miliknya sendiri.
|
*/

Route::middleware(['auth', 'role:siswa'])->group(function () {

    // Rekap Absensi Pribadi
    Route::get('/rekap-saya', [RekapController::class, 'rekapSiswa'])
        ->name('rekap.siswa');
});


//DEFAULT ROUTE
Route::get('/', function () {
    return redirect('/login');
});
