
<?php

use Illuminate\Support\Facades\Route;

// ======================================================
// AUTH CONTROLLERS
// ======================================================
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// ======================================================
// MIDDLEWARE
// ======================================================
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\PetugasMiddleware;
use App\Http\Middleware\MasyarakatMiddleware;

// ======================================================
// ADMIN CONTROLLERS
// ======================================================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MasyarakatController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\VerifikasiController as AdminVerifikasiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ErdController;
use App\Http\Controllers\Staff\DokumenController as StaffDokumenController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\SyaratController;

// ======================================================
// PETUGAS CONTROLLERS
// ======================================================
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PengajuanController as PetugasPengajuanController;
use App\Http\Controllers\Petugas\VerifikasiController as PetugasVerifikasiController;
use App\Http\Controllers\Petugas\TanggapanController;
use App\Http\Controllers\Petugas\StatusController;

// ======================================================
// MASYARAKAT CONTROLLERS
// ======================================================
use App\Http\Controllers\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\PengajuanController as MasyarakatPengajuanController;
use App\Http\Controllers\Masyarakat\RiwayatController;
use App\Http\Controllers\Masyarakat\DokumenController;
use App\Http\Controllers\Masyarakat\ProfilController;


// ======================================================
// HALAMAN UTAMA
// ======================================================

Route::get('/', function () {

    if (auth()->check()) {

        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        if ($role === 'masyarakat') {
            return redirect()->route('masyarakat.dashboard');
        }
    }

    return view('welcome');

})->name('welcome');


// ======================================================
// SYARAT PENGAJUAN BANTUAN (halaman publik)
// ======================================================

Route::get('/syarat-pengajuan', [SyaratController::class, 'index'])
    ->name('syarat');


// ======================================================
// LOGIN DAN REGISTER
// ======================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.process');

});


// ======================================================
// ADMIN
// ======================================================

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ==================================================
        // DASHBOARD
        // ==================================================

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // ==================================================
        // DATA PENGAJUAN
        // ==================================================

        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])
            ->name('pengajuan.index');

        // Detail pengajuan
        Route::get('/pengajuan/{id}', [AdminPengajuanController::class, 'detail'])
            ->whereNumber('id')
            ->name('pengajuan.detail');

        // Halaman edit status pengajuan
        Route::get('/pengajuan/{id}/edit', [AdminPengajuanController::class, 'edit'])
            ->whereNumber('id')
            ->name('pengajuan.edit');

        // Simpan perubahan status pengajuan
        Route::put('/pengajuan/{id}', [AdminPengajuanController::class, 'update'])
            ->whereNumber('id')
            ->name('pengajuan.update');

        // Hapus pengajuan
        Route::delete('/pengajuan/{id}', [AdminPengajuanController::class, 'destroy'])
            ->whereNumber('id')
            ->name('pengajuan.destroy');

        // Cetak pengajuan
        Route::get('/pengajuan/{id}/cetak', [AdminPengajuanController::class, 'cetak'])
            ->whereNumber('id')
            ->name('pengajuan.cetak');


        // ==================================================
        // DAFTAR DOKUMEN
        // ==================================================

        Route::get('/dokumen', [StaffDokumenController::class, 'index'])
            ->name('dokumen.index');

        Route::get('/dokumen/{id}', [StaffDokumenController::class, 'lihat'])
            ->whereNumber('id')
            ->name('dokumen.lihat');

        Route::get('/dokumen/{id}/unduh', [StaffDokumenController::class, 'unduh'])
            ->whereNumber('id')
            ->name('dokumen.unduh');


        // ==================================================
        // ERD DATABASE
        // ==================================================

        Route::get('/erd', [ErdController::class, 'index'])
            ->name('erd');


        // ==================================================
        // DATA MASYARAKAT
        // ==================================================

        Route::get('/masyarakat', [MasyarakatController::class, 'index'])
            ->name('masyarakat.index');

        Route::get('/masyarakat/create', [MasyarakatController::class, 'create'])
            ->name('masyarakat.create');

        Route::post('/masyarakat', [MasyarakatController::class, 'store'])
            ->name('masyarakat.store');

        Route::get('/masyarakat/{id}', [MasyarakatController::class, 'detail'])
            ->whereNumber('id')
            ->name('masyarakat.detail');

        Route::get('/masyarakat/{id}/edit', [MasyarakatController::class, 'edit'])
            ->whereNumber('id')
            ->name('masyarakat.edit');

        Route::put('/masyarakat/{id}', [MasyarakatController::class, 'update'])
            ->whereNumber('id')
            ->name('masyarakat.update');

        Route::delete('/masyarakat/{id}', [MasyarakatController::class, 'destroy'])
            ->whereNumber('id')
            ->name('masyarakat.destroy');


        // ==================================================
        // DATA PETUGAS
        // ==================================================

        Route::get('/petugas', [PetugasController::class, 'index'])
            ->name('petugas.index');

        Route::get('/petugas/create', [PetugasController::class, 'create'])
            ->name('petugas.create');

        Route::post('/petugas', [PetugasController::class, 'store'])
            ->name('petugas.store');

        Route::get('/petugas/{id}', [PetugasController::class, 'detail'])
            ->whereNumber('id')
            ->name('petugas.detail');

        Route::get('/petugas/{id}/edit', [PetugasController::class, 'edit'])
            ->whereNumber('id')
            ->name('petugas.edit');

        Route::put('/petugas/{id}', [PetugasController::class, 'update'])
            ->whereNumber('id')
            ->name('petugas.update');

        Route::delete('/petugas/{id}', [PetugasController::class, 'destroy'])
            ->whereNumber('id')
            ->name('petugas.destroy');


        // ==================================================
        // KATEGORI PENGAJUAN
        // ==================================================

        Route::get('/kategori', [KategoriController::class, 'index'])
            ->name('kategori.index');

        Route::get('/kategori/create', [KategoriController::class, 'create'])
            ->name('kategori.create');

        Route::post('/kategori', [KategoriController::class, 'store'])
            ->name('kategori.store');

        Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])
            ->whereNumber('id')
            ->name('kategori.edit');

        Route::put('/kategori/{id}', [KategoriController::class, 'update'])
            ->whereNumber('id')
            ->name('kategori.update');

        Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
            ->whereNumber('id')
            ->name('kategori.destroy');


        // ==================================================
        // VERIFIKASI
        // ==================================================

        Route::get('/verifikasi', [AdminVerifikasiController::class, 'index'])
            ->name('verifikasi.index');

        Route::get('/verifikasi/{id}', [AdminVerifikasiController::class, 'detail'])
            ->whereNumber('id')
            ->name('verifikasi.detail');


        // ==================================================
        // LAPORAN
        // ==================================================

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');


        // ==================================================
        // MANAJEMEN USER
        // ==================================================

        Route::get('/user', [UserController::class, 'index'])
            ->name('user.index');

        Route::get('/user/create', [UserController::class, 'create'])
            ->name('user.create');

        Route::post('/user', [UserController::class, 'store'])
            ->name('user.store');

        Route::get('/user/{id}/edit', [UserController::class, 'edit'])
            ->whereNumber('id')
            ->name('user.edit');

        Route::put('/user/{id}', [UserController::class, 'update'])
            ->whereNumber('id')
            ->name('user.update');

        Route::delete('/user/{id}', [UserController::class, 'destroy'])
            ->whereNumber('id')
            ->name('user.destroy');

    });


// ======================================================
// PETUGAS
// ======================================================

Route::middleware(['auth', PetugasMiddleware::class])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
            ->name('dashboard');

        // DATA PENGAJUAN
        Route::get('/pengajuan', [PetugasPengajuanController::class, 'index'])
            ->name('pengajuan.index');

        Route::get('/pengajuan/{id}', [PetugasPengajuanController::class, 'detail'])
            ->whereNumber('id')
            ->name('pengajuan.detail');

        Route::post('/pengajuan/{id}/proses', [PetugasPengajuanController::class, 'proses'])
            ->whereNumber('id')
            ->name('pengajuan.proses');

        // VERIFIKASI
        Route::get('/verifikasi', [PetugasVerifikasiController::class, 'index'])
            ->name('verifikasi.index');

        // TANGGAPAN
        Route::get('/tanggapan', [TanggapanController::class, 'index'])
            ->name('tanggapan.index');

        Route::get('/tanggapan/create', [TanggapanController::class, 'create'])
            ->name('tanggapan.create');

        Route::post('/tanggapan', [TanggapanController::class, 'store'])
            ->name('tanggapan.store');

        // STATUS
        Route::get('/status', [StatusController::class, 'index'])
            ->name('status.index');

        // DAFTAR DOKUMEN
        Route::get('/dokumen', [StaffDokumenController::class, 'index'])
            ->name('dokumen.index');

        Route::get('/dokumen/{id}', [StaffDokumenController::class, 'lihat'])
            ->whereNumber('id')
            ->name('dokumen.lihat');

        Route::get('/dokumen/{id}/unduh', [StaffDokumenController::class, 'unduh'])
            ->whereNumber('id')
            ->name('dokumen.unduh');

    });


// ======================================================
// MASYARAKAT
// ======================================================

Route::middleware(['auth', MasyarakatMiddleware::class])
    ->prefix('masyarakat')
    ->name('masyarakat.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [MasyarakatDashboardController::class, 'index'])
            ->name('dashboard');

        // PENGAJUAN
        Route::get('/pengajuan', [MasyarakatPengajuanController::class, 'index'])
            ->name('pengajuan.index');

        Route::get('/pengajuan/create', [MasyarakatPengajuanController::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan', [MasyarakatPengajuanController::class, 'store'])
            ->name('pengajuan.store');

        Route::get('/pengajuan/{id}', [MasyarakatPengajuanController::class, 'detail'])
            ->whereNumber('id')
            ->name('pengajuan.detail');

        Route::get('/pengajuan/{id}/edit', [MasyarakatPengajuanController::class, 'edit'])
            ->whereNumber('id')
            ->name('pengajuan.edit');

        Route::put('/pengajuan/{id}', [MasyarakatPengajuanController::class, 'update'])
            ->whereNumber('id')
            ->name('pengajuan.update');

        Route::delete('/pengajuan/{id}', [MasyarakatPengajuanController::class, 'destroy'])
            ->whereNumber('id')
            ->name('pengajuan.destroy');


        // DOKUMEN
        Route::get('/dokumen', [DokumenController::class, 'index'])
            ->name('dokumen.index');

        Route::get('/dokumen/upload', [DokumenController::class, 'upload'])
            ->name('dokumen.upload');

        Route::post('/dokumen', [DokumenController::class, 'store'])
            ->name('dokumen.store');

        Route::get('/dokumen/{id}', [DokumenController::class, 'lihat'])
            ->whereNumber('id')
            ->name('dokumen.lihat');

        Route::get('/dokumen/{id}/unduh', [DokumenController::class, 'unduh'])
            ->whereNumber('id')
            ->name('dokumen.unduh');

        Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy'])
            ->whereNumber('id')
            ->name('dokumen.destroy');


        // RIWAYAT
        Route::get('/riwayat', [RiwayatController::class, 'index'])
            ->name('riwayat.index');

        // STATUS
        Route::get('/status', [RiwayatController::class, 'index'])
            ->name('status.index');


        // PROFIL
        Route::get('/profil', [ProfilController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

    });


// ======================================================
// NOTIFIKASI (semua role yang sudah login)
// ======================================================

Route::middleware('auth')
    ->prefix('notifikasi')
    ->name('notifikasi.')
    ->group(function () {

        Route::get('/', [NotifikasiController::class, 'index'])
            ->name('index');

        Route::post('/baca-semua', [NotifikasiController::class, 'bacaSemua'])
            ->name('baca-semua');

        Route::get('/{id}/buka', [NotifikasiController::class, 'buka'])
            ->whereNumber('id')
            ->name('buka');

    });


// ======================================================
// LOGOUT
// ======================================================

Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
