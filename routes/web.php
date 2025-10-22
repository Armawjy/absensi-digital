<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// =================== ADMIN CONTROLLERS ===================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\TahunPelajaranController;
use App\Http\Controllers\Admin\HariLiburController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\NotifikasiController as AdminNotifikasiController;
use App\Http\Controllers\Admin\DataSekolahController;
use App\Http\Controllers\Admin\PiketController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\RekapAbsensiController as AdminRekapAbsensiController;

// =================== GURU CONTROLLERS ===================
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\KelasController as GuruKelasController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\RekapAbsensiController as GuruRekapController;
use App\Http\Controllers\Guru\NotifikasiController as GuruNotifikasiController;
use App\Http\Controllers\Guru\ProfilController as GuruProfilController;

// =================== SISWA CONTROLLERS ===================
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\AbsensiController as SiswaAbsensiController;
use App\Http\Controllers\Siswa\NotifikasiController as SiswaNotifikasiController;
use App\Http\Controllers\Siswa\ProfilController as SiswaProfilController;


// ======================================================
// =================== LOGIN / LOGOUT ===================
// ======================================================
// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ======================================================
// =================== ADMIN SECTION ====================
// ======================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'checkRole:admin'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // MASTER DATA
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('admin', AdminController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('piket', PiketController::class);
    Route::resource('tahun-pelajaran', TahunPelajaranController::class);

    // HARI LIBUR
    Route::resource('hari-libur', HariLiburController::class)->except(['show', 'edit', 'update']);

    // ABSENSI
    Route::get('/absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/kelola/{kelas_id}', [AdminAbsensiController::class, 'kelola'])->name('absensi.kelola');
    Route::get('/absensi/kelola/{kelas_id}/{bulan}', [AdminAbsensiController::class, 'detailBulan'])->name('absensi.detail');

    // REKAP ABSENSI
    Route::get('/rekap', [AdminRekapAbsensiController::class, 'index'])->name('absensi.rekap');
    Route::get('/rekap/export/pdf', [AdminRekapAbsensiController::class, 'exportPdf'])->name('rekap.export.pdf');
    Route::get('/rekap/export/excel', [AdminRekapAbsensiController::class, 'exportExcel'])->name('rekap.export.excel');
    Route::post('/rekap/tingkat', [AdminRekapAbsensiController::class, 'rekapPerTingkat'])->name('rekap.per-tingkat');

    // DATA SEKOLAH
    Route::get('/data-sekolah', [DataSekolahController::class, 'index'])->name('data-sekolah.index');
    Route::post('/data-sekolah/update', [DataSekolahController::class, 'update'])->name('data-sekolah.update');
    // Import Data Siswa
    Route::get('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::post('/siswa/import', [SiswaController::class, 'storeImport'])->name('siswa.import.store');


    // NOTIFIKASI
    Route::get('/notifikasi', [AdminNotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('/notifikasi/kirim', [AdminNotifikasiController::class, 'store'])->name('notifikasi.kirim');
    Route::delete('/notifikasi/{id}', [AdminNotifikasiController::class, 'destroy'])->name('notifikasi.hapus');

    // PROFIL
    Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil');
    Route::post('/profil/update', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/update-foto', [AdminProfilController::class, 'updateFoto'])->name('profil.update.foto');
    Route::post('/profil/update-akun', [AdminProfilController::class, 'updateAkun'])->name('profil.update.akun');
});


// ======================================================
// =================== GURU SECTION =====================
// ======================================================
Route::prefix('guru')->name('guru.')->middleware(['auth', 'checkRole:guru'])->group(function () {

    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [GuruKelasController::class, 'dataSiswa'])->name('siswa');

    Route::prefix('wali-kelas')->group(function () {
        Route::get('/kelas', [GuruKelasController::class, 'index'])->name('wali.kelas');
        Route::get('/kelola-absen', [GuruAbsensiController::class, 'kelola'])->name('wali.absensi.kelola');
        Route::get('/rekap-absen', [GuruRekapController::class, 'index'])->name('wali.absensi.rekap');
    });

    Route::get('/notifikasi', [GuruNotifikasiController::class, 'index'])->name('notifikasi');
    Route::get('/profil', [GuruProfilController::class, 'index'])->name('profil');
});


// ======================================================
// =================== SISWA SECTION ====================
// ======================================================
Route::prefix('siswa')->name('siswa.')->middleware('checkRole:siswa')->group(function () {

    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/absensi', [SiswaAbsensiController::class, 'index'])->name('absensi');
    Route::get('/notifikasi', [SiswaNotifikasiController::class, 'index'])->name('notifikasi');
    Route::get('/profil', [SiswaProfilController::class, 'index'])->name('profil');
});
