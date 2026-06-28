<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\FakultasController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KrsController as AdminKrsController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\TahunAkademikController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\NilaiController as DosenNilaiController;
use App\Http\Controllers\Dosen\PresensiController as DosenPresensiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\KhsController as MahasiswaKhsController;
use App\Http\Controllers\Mahasiswa\KrsController as MahasiswaKrsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('fakultas', FakultasController::class);
    Route::resource('program-studi', ProgramStudiController::class);
    Route::resource('tahun-akademik', TahunAkademikController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('mata-kuliah', MataKuliahController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::get('krs', [AdminKrsController::class, 'index'])->name('krs.index');
    Route::get('krs/{krs}', [AdminKrsController::class, 'show'])->name('krs.show');
    Route::post('krs/{krs}/approve', [AdminKrsController::class, 'approve'])->name('krs.approve');
    Route::post('krs/{krs}/reject', [AdminKrsController::class, 'reject'])->name('krs.reject');

});

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {

    Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');

    Route::get('nilai', [DosenNilaiController::class, 'index'])->name('nilai.index');
    Route::get('nilai/{jadwal}', [DosenNilaiController::class, 'show'])->name('nilai.show');
    Route::post('nilai/{jadwal}', [DosenNilaiController::class, 'update'])->name('nilai.update');

    Route::get('presensi', [DosenPresensiController::class, 'index'])->name('presensi.index');
    Route::get('presensi/{jadwal}', [DosenPresensiController::class, 'show'])->name('presensi.show');
    Route::post('presensi/{jadwal}', [DosenPresensiController::class, 'update'])->name('presensi.update');

});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

    Route::get('krs', [MahasiswaKrsController::class, 'index'])->name('krs.index');
    Route::get('krs/create', [MahasiswaKrsController::class, 'create'])->name('krs.create');
    Route::get('krs/{krs}', [MahasiswaKrsController::class, 'show'])->name('krs.show');
    Route::post('krs/{krs}/add-jadwal', [MahasiswaKrsController::class, 'addJadwal'])->name('krs.add-jadwal');
    Route::delete('krs/{krs}/remove-jadwal/{detail}', [MahasiswaKrsController::class, 'removeJadwal'])->name('krs.remove-jadwal');
    Route::post('krs/{krs}/submit', [MahasiswaKrsController::class, 'submit'])->name('krs.submit');

    Route::get('khs', [MahasiswaKhsController::class, 'index'])->name('khs.index');

});

require __DIR__.'/auth.php';
