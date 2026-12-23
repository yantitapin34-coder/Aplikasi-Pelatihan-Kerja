<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PesertaPelatihanController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\PenjajakanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\RapatController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\TindakLanjutController;

/*
|--------------------------------------------------------------------------
| GUEST (belum login) - tidak ada register, akun dibuat oleh Admin
|--------------------------------------------------------------------------
*/
// Halaman login selalu tampil (tidak dialihkan ke dashboard), walau sesi lama masih ada.
Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| SUDAH LOGIN (Admin dan Petugas): logout dan profil akun sendiri
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN: dashboard admin dan pengelolaan akun petugas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // Kelola akun petugas (HANYA Admin)
    Route::resource('petugas', PetugasController::class)->except(['show'])
        ->parameters(['petugas' => 'petugas']);
});

/*
|--------------------------------------------------------------------------
| Admin dan Petugas: program & kuota, laporan, hapus data peserta
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])->prefix('admin')->name('admin.')->group(function () {
    // Program pelatihan + kuota
    Route::resource('pelatihan', PelatihanController::class)->except(['show']);

    // Data pelatih dan rapat penempatan
    Route::resource('pelatih', PelatihController::class)->except(['show'])->parameters(['pelatih' => 'pelatih']);
    Route::resource('rapat', RapatController::class)->except(['show'])->parameters(['rapat' => 'rapat']);

    // Penjajakan perusahaan: mencari tahu perusahaan yang bersedia bekerja sama
    Route::resource('penjajakan', PenjajakanController::class)->except(['show'])->parameters(['penjajakan' => 'penjajakan']);

    // Kehadiran peserta per pertemuan
    Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::get('/kehadiran/{pelatihan}', [KehadiranController::class, 'show'])->name('kehadiran.show');
    Route::get('/kehadiran/{pelatihan}/lembar', [KehadiranController::class, 'cetakLembar'])->name('kehadiran.lembar');
    Route::get('/kehadiran/{pelatihan}/rekap', [KehadiranController::class, 'lihatRekap'])->name('kehadiran.rekap');
    Route::post('/kehadiran/{pelatihan}/rekap', [KehadiranController::class, 'unggahRekap'])->name('kehadiran.rekap.unggah');
    Route::post('/kehadiran/{pelatihan}/hitung', [KehadiranController::class, 'hitungHasil'])->name('kehadiran.hitung');
    Route::put('/kehadiran/{pelatihan}', [KehadiranController::class, 'update'])->name('kehadiran.update');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    // Hapus data peserta
    Route::delete('/peserta/{peserta}', [ProfilController::class, 'destroyAdmin'])->name('peserta.destroy');
});

/*
|--------------------------------------------------------------------------
| KHUSUS PETUGAS: dashboard petugas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ALUR PESERTA: dipakai Petugas (kerja harian) dan Admin (melihat/mengelola semua data)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    // Satu halaman lima tab (mendaftar -> tes -> pelatihan -> alumni -> kerja)
    Route::get('/alur', [AlurController::class, 'index'])->name('alur.index');

    // Pendaftaran baru: petugas menginput peserta yang datang ke kantor
    Route::get('/pendaftaran/baru', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

    // Pemeriksaan berkas / verifikasi
    Route::get('/pendaftaran', fn () => redirect()->route('alur.index', ['tab' => 'mendaftar']))->name('pendaftaran.index');
    Route::get('/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    Route::post('/pendaftaran/{pendaftaran}/dihubungi', [PendaftaranController::class, 'tandaiDihubungi'])->name('pendaftaran.dihubungi');
    Route::get('/pendaftaran/{pendaftaran}/berkas/{berkas}', [PendaftaranController::class, 'showBerkas'])->name('pendaftaran.berkas.show');
    Route::post('/pendaftaran/{pendaftaran}/berkas', [PendaftaranController::class, 'uploadBerkas'])->name('pendaftaran.berkas.upload');

    // Pelatihan kerja dan hasil pelatihan

    // Peserta pelatihan berjalan
    Route::resource('peserta-pelatihan', PesertaPelatihanController::class)
        ->parameters(['peserta-pelatihan' => 'pesertaPelatihan'])
        ->only(['edit', 'update', 'destroy']);
    Route::get('/peserta-pelatihan', fn () => redirect()->route('alur.index', ['tab' => 'pelatihan']))->name('peserta-pelatihan.index');

    // Alumni
    Route::resource('alumni', AlumniController::class)
        ->parameters(['alumni' => 'alumni'])
        ->except(['show', 'index']);
    Route::get('/alumni', fn () => redirect()->route('alur.index', ['tab' => 'alumni']))->name('alumni.index');

    // Penempatan kerja alumni
    Route::resource('penempatan', PenempatanController::class)->except(['show', 'index']);
    // Catat hasil menghubungi alumni (2 kali setahun), dilakukan dari form penempatan
    Route::post('/penempatan/{penempatan}/hubungi', [TindakLanjutController::class, 'store'])->name('penempatan.hubungi');
    Route::get('/penempatan', fn () => redirect()->route('alur.index', ['tab' => 'kerja']))->name('penempatan.index');

    // Data peserta (lihat + ubah biodata)
    Route::get('/peserta', [ProfilController::class, 'indexPeserta'])->name('peserta.index');
    Route::get('/peserta/{peserta}/edit', [ProfilController::class, 'editPeserta'])->name('peserta.edit');
    Route::put('/peserta/{peserta}', [ProfilController::class, 'updatePeserta'])->name('peserta.update');
});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('login')->with('error', 'Halaman yang Anda cari tidak ditemukan.');
});
