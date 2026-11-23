<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\KelulusanController;
use App\Http\Controllers\PesertaPelatihanController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| GUEST (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'));

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

/*
|--------------------------------------------------------------------------
| SUDAH LOGIN (semua role)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

    // Profil diri sendiri
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| AREA ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // 1. Master data pelatihan
    Route::resource('pelatihan', PelatihanController::class)->except(['show']);

    // 2. Alur peserta: satu halaman lima tab (mendaftar -> tes -> pelatihan -> alumni -> kerja)
    Route::get('/alur', [AlurController::class, 'index'])->name('alur.index');

    // 3. Pendaftaran peserta (verifikasi berkas)
    Route::get('/pendaftaran', fn () => redirect()->route('admin.alur.index', ['tab' => 'mendaftar']))->name('pendaftaran.index');
    Route::get('/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    Route::get('/pendaftaran/{pendaftaran}/berkas/{berkas}', [PendaftaranController::class, 'showBerkasAdmin'])->name('pendaftaran.berkas.show');

    // 4. Hasil tes seleksi
    Route::resource('kelulusan', KelulusanController::class)->except(['show', 'index']);
    Route::get('/kelulusan', fn () => redirect()->route('admin.alur.index', ['tab' => 'tes']))->name('kelulusan.index');

    // 5. Peserta pelatihan berjalan
    Route::resource('peserta-pelatihan', PesertaPelatihanController::class)
        ->parameters(['peserta-pelatihan' => 'pesertaPelatihan'])
        ->except(['show', 'index']);
    Route::get('/peserta-pelatihan', fn () => redirect()->route('admin.alur.index', ['tab' => 'pelatihan']))->name('peserta-pelatihan.index');

    // 6. Alumni
    Route::resource('alumni', AlumniController::class)
        ->parameters(['alumni' => 'alumni'])
        ->except(['show', 'index']);
    Route::get('/alumni', fn () => redirect()->route('admin.alur.index', ['tab' => 'alumni']))->name('alumni.index');

    // 7. Penempatan kerja alumni
    Route::resource('penempatan', PenempatanController::class)->except(['show', 'index']);
    Route::get('/penempatan', fn () => redirect()->route('admin.alur.index', ['tab' => 'kerja']))->name('penempatan.index');

    // 8. Laporan lima daftar proses pelatihan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    // Data peserta (kelola admin)
    Route::get('/peserta', [ProfilController::class, 'indexAdmin'])->name('peserta.index');
    Route::delete('/peserta/{peserta}', [ProfilController::class, 'destroyAdmin'])->name('peserta.destroy');
});

/*
|--------------------------------------------------------------------------
| AREA PESERTA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'peserta'])->name('dashboard');

    // Riwayat pendaftaran milik sendiri + formulir pendaftaran satu halaman
    Route::get('/pendaftaran', [PendaftaranController::class, 'indexPeserta'])->name('peserta.pendaftaran.index');
    Route::get('/pendaftaran/daftar', [PendaftaranController::class, 'formulirPeserta'])->name('peserta.pendaftaran.formulir');
    Route::post('/pendaftaran/daftar', [PendaftaranController::class, 'kirimFormulir'])->name('peserta.pendaftaran.kirim');
    Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroyPeserta'])->name('peserta.pendaftaran.destroy');

    // Berkas persyaratan: wajib lengkap saat mendaftar, halaman ini untuk melihat/mengganti
    Route::get('/pendaftaran/{pendaftaran}/berkas', [PendaftaranController::class, 'berkasPeserta'])->name('peserta.pendaftaran.berkas');
    Route::post('/pendaftaran/{pendaftaran}/berkas', [PendaftaranController::class, 'uploadBerkasPeserta'])->name('peserta.pendaftaran.berkas.upload');
    Route::get('/pendaftaran/{pendaftaran}/berkas/{berkas}', [PendaftaranController::class, 'showBerkasPeserta'])->name('peserta.pendaftaran.berkas.show');
});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('login')->with('error', 'Halaman yang Anda cari tidak ditemukan.');
});
