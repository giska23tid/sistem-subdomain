
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Opd\DashboardOpdController;
use App\Http\Controllers\Opd\PermohonanOpdController;
use App\Http\Controllers\Opd\PerubahanSubdomainController;
use App\Http\Controllers\Opd\SubdomainOpdController;

use App\Http\Controllers\Petugas\DashboardPetugasController;
use App\Http\Controllers\Petugas\LaporanMonitoringController;
use App\Http\Controllers\Petugas\PermohonanPendaftaranController;
use App\Http\Controllers\Petugas\DetailPermohonanController;
use App\Http\Controllers\Petugas\PermohonanPerubahanController;
use App\Http\Controllers\Petugas\DetailPerubahanController;
use App\Http\Controllers\Petugas\SubdomainController;
use App\Http\Controllers\Petugas\MonitoringController;
use App\Http\Controllers\Petugas\SuratTindakLanjutController;
use App\Http\Controllers\Petugas\ManajemenUserController;
use App\Http\Controllers\Opd\InformasiAkunController;

// ==================================================
// LANDING PAGE DAN LOGIN
// ==================================================

// Halaman utama langsung menampilkan login gabungan
Route::get('/', function () {
    return view('auth.login-opd');
})->name('pilih-login');

// Halaman login
Route::get('/login', function () {
    return view('auth.login-opd');
})->name('login');

// Proses login gabungan OPD dan Petugas
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');


// ==================================================
// REGISTER
// ==================================================

// Pendaftaran akun OPD
Route::get('/register/opd', function () {
    return view('auth.register-opd');
})->name('register.opd');

Route::post('/register/opd', [
    AuthController::class,
    'registerOpd'
])->name('register.opd.submit');


// ==================================================
// LOGOUT
// ==================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================================
// HALAMAN OPD
// ==================================================

Route::middleware(['auth', 'role:opd'])->group(function () {

    // DASHBOARD OPD
    Route::get('/prototype/opd', [
        DashboardOpdController::class,
        'index'
    ])->name('prototype.opd');


    // PENDAFTARAN SUBDOMAIN
    Route::get('/prototype/pendaftaran', function () {
        return view('opd.pendaftaran');
    })->name('prototype.pendaftaran');

    Route::post('/prototype/pendaftaran', [
        PermohonanOpdController::class,
        'store'
    ])->name('opd.permohonan.store');


    // PERUBAHAN NAMA SUBDOMAIN
    Route::get('/prototype/perubahan', [
        PerubahanSubdomainController::class,
        'index'
    ])->name('prototype.perubahan');

    Route::post('/prototype/perubahan', [
        PerubahanSubdomainController::class,
        'store'
    ])->name('opd.permohonan.perubahan.store');


    // DAFTAR SUBDOMAIN OPD
    Route::get('/prototype/subdomain', [
        SubdomainOpdController::class,
        'index'
    ])->name('prototype.subdomain');


    // DOWNLOAD SURAT TINDAK LANJUT OPD
    Route::get('/prototype/opd/permohonan/{id}/surat', [
        SuratTindakLanjutController::class,
        'downloadOpd'
    ])->name('opd.surat.download');


    // ALTERNATIF DOWNLOAD SURAT OPD
    Route::get('/prototype/opd/surat/{id}/download', [
        SuratTindakLanjutController::class,
        'downloadOpd'
    ])->name('opd.surat.download.alternatif');


    // NOTIFIKASI OPD
    Route::post('/prototype/opd/notifikasi/{id}/dibaca', [
        DashboardOpdController::class,
        'tandaiDibaca'
    ])->name('opd.notifikasi.dibaca');

    Route::post('/prototype/opd/notifikasi/dibaca-semua', [
        DashboardOpdController::class,
        'tandaiSemuaDibaca'
    ])->name('opd.notifikasi.dibacaSemua');

    // ==================================================
    // INFORMASI AKUN OPD
    // ==================================================

    // MENAMPILKAN INFORMASI AKUN
    Route::get('/prototype/opd/informasi-akun', [
        InformasiAkunController::class,
        'index'
    ])->name('opd.informasi-akun');


    // MENGUBAH PASSWORD AKUN OPD
    Route::put('/prototype/opd/informasi-akun/password', [
        InformasiAkunController::class,
        'updatePassword'
    ])->name('opd.informasi-akun.password');

});


// ==================================================
// HALAMAN PETUGAS DISKOMINFOTIK
// ==================================================

Route::middleware(['auth', 'role:petugas'])->group(function () {

    // DASHBOARD PETUGAS
    Route::get('/prototype/petugas', [
        DashboardPetugasController::class,
        'index'
    ])->name('prototype.petugas');


    // DAFTAR PERMOHONAN PENDAFTARAN
    Route::get('/prototype/petugas/pendaftaran', [
        PermohonanPendaftaranController::class,
        'index'
    ])->name('petugas.pendaftaran');


    // DETAIL PERMOHONAN PENDAFTARAN
    Route::get('/prototype/petugas/pendaftaran/{id}', [
        DetailPermohonanController::class,
        'show'
    ])->name('petugas.detail-permohonan');


    // MENERIMA PERMOHONAN PENDAFTARAN
    Route::post('/prototype/petugas/pendaftaran/{id}/terima', [
        DetailPermohonanController::class,
        'terima'
    ])->name('petugas.permohonan.terima');


    // MENOLAK PERMOHONAN PENDAFTARAN
    Route::post('/prototype/petugas/pendaftaran/{id}/tolak', [
        DetailPermohonanController::class,
        'tolak'
    ])->name('petugas.permohonan.tolak');


    // DAFTAR PERMOHONAN PERUBAHAN
    Route::get('/prototype/petugas/perubahan', [
        PermohonanPerubahanController::class,
        'index'
    ])->name('petugas.perubahan');


    // LIHAT DOKUMEN PERMOHONAN PERUBAHAN
    Route::get('/prototype/petugas/perubahan/dokumen/{id}', [
        DetailPerubahanController::class,
        'lihatDokumen'
    ])->name('petugas.perubahan.dokumen');


    // DETAIL PERMOHONAN PERUBAHAN
    Route::get('/prototype/petugas/perubahan/{id}', [
        DetailPerubahanController::class,
        'show'
    ])->name('petugas.detail-perubahan');


    // MENERIMA PERMOHONAN PERUBAHAN
    Route::post('/prototype/petugas/perubahan/{id}/terima', [
        DetailPerubahanController::class,
        'terima'
    ])->name('petugas.perubahan.terima');


    // MENOLAK PERMOHONAN PERUBAHAN
    Route::post('/prototype/petugas/perubahan/{id}/tolak', [
        DetailPerubahanController::class,
        'tolak'
    ])->name('petugas.perubahan.tolak');


    // DATA SUBDOMAIN
    Route::get('/prototype/petugas/subdomain', [
        SubdomainController::class,
        'index'
    ])->name('petugas.subdomain');


    // ==================================================
    // MANAJEMEN USER PETUGAS
    // ==================================================

    // MENAMPILKAN DAFTAR USER PETUGAS
    Route::get('/prototype/petugas/users', [
        ManajemenUserController::class,
        'index'
    ])->name('petugas.users');


    // MENAMBAHKAN USER PETUGAS
    Route::post('/prototype/petugas/users', [
        ManajemenUserController::class,
        'store'
    ])->name('petugas.users.store');


    // MENGUBAH PASSWORD USER PETUGAS
    Route::put('/prototype/petugas/users/{id}/password', [
        ManajemenUserController::class,
        'updatePassword'
    ])->name('petugas.users.password');


    // MENGHAPUS USER PETUGAS
    Route::delete('/prototype/petugas/users/{id}', [
        ManajemenUserController::class,
        'destroy'
    ])->name('petugas.users.destroy');


    // ==================================================
    // MONITORING
    // ==================================================

    // HALAMAN MONITORING
    Route::get('/prototype/petugas/monitoring', [
        MonitoringController::class,
        'index'
    ])->name('petugas.monitoring');


    // SIMPAN HASIL MONITORING
    Route::post('/prototype/petugas/monitoring/{id}', [
        MonitoringController::class,
        'store'
    ])->name('petugas.monitoring.store');


    // DOWNLOAD LAPORAN PDF
    Route::get('/prototype/petugas/monitoring/download', [
        LaporanMonitoringController::class,
        'downloadBaru'
    ])->name('petugas.monitoring.download');


    // RIWAYAT LAPORAN MONITORING
    Route::get('/prototype/petugas/laporan-monitoring', [
        LaporanMonitoringController::class,
        'index'
    ])->name('petugas.laporan');


    // DOWNLOAD ULANG LAPORAN
    Route::get('/prototype/petugas/laporan-monitoring/{id}/download', [
        LaporanMonitoringController::class,
        'downloadUlang'
    ])->name('petugas.laporan.download');


    // ==================================================
    // SURAT TINDAK LANJUT PERMOHONAN
    // ==================================================

    // DOWNLOAD SURAT PENDAFTARAN
    Route::get('/prototype/petugas/pendaftaran/{id}/surat', [
        SuratTindakLanjutController::class,
        'downloadPetugas'
    ])->name('petugas.surat.pendaftaran');


    // DOWNLOAD SURAT PERUBAHAN
    Route::get('/prototype/petugas/perubahan/{id}/surat', [
        SuratTindakLanjutController::class,
        'downloadPetugas'
    ])->name('petugas.surat.perubahan');


    // DOWNLOAD SURAT TINDAK LANJUT
    Route::get('/prototype/petugas/surat/{id}/download', [
        SuratTindakLanjutController::class,
        'downloadPetugas'
    ])->name('petugas.surat.download');


    // Manajemen Akun OPD
    Route::put('/prototype/petugas/users/opd/{id}', [
        ManajemenUserController::class,
        'updateOpd'
    ])->name('petugas.users.opd.update');

    Route::put('/prototype/petugas/users/opd/{id}/password', [
        ManajemenUserController::class,
        'updateOpdPassword'
    ])->name('petugas.users.opd.password');

});
