<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AlumniController as PublicAlumniController;
use App\Http\Controllers\Public\GaleriController as PublicGaleriController;
use App\Http\Controllers\Public\KegiatanController as PublicKegiatanController;
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\PiketController as PublicPiketController;
use App\Http\Controllers\Public\PrestasiController as PublicPrestasiController;
use App\Http\Controllers\Public\StrukturController as PublicStrukturController;
use App\Http\Controllers\Public\TalentaController as PublicTalentaController;
use App\Http\Controllers\Shared;
use App\Http\Controllers\Siswa;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Publik Rayon Sukasari 1 (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('struktur', [PublicStrukturController::class, 'index'])->name('public.struktur');
Route::get('piket', [PublicPiketController::class, 'index'])->name('public.piket');
Route::get('kegiatan', [PublicKegiatanController::class, 'index'])->name('public.kegiatan.index');
Route::get('kegiatan/{slug}', [PublicKegiatanController::class, 'show'])->name('public.kegiatan.show');
Route::get('galeri', [PublicGaleriController::class, 'index'])->name('public.galeri');
Route::get('prestasi', [PublicPrestasiController::class, 'index'])->name('public.prestasi');
Route::get('talenta', [PublicTalentaController::class, 'index'])->name('public.talenta.index');
Route::get('talenta/{username}', [PublicTalentaController::class, 'show'])->name('public.talenta.show');
Route::get('alumni', [PublicAlumniController::class, 'index'])->name('alumni.index');
Route::get('alumni/tracer/{token}', [PublicAlumniController::class, 'tracerForm'])->name('alumni.tracer.form');
Route::post('alumni/tracer/{token}', [PublicAlumniController::class, 'tracerUpdate'])->name('alumni.tracer.update')->middleware('throttle:15,1');

/*
|--------------------------------------------------------------------------
| Autentikasi (guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Kumpulan route bersama (dipakai beberapa panel)
|--------------------------------------------------------------------------
*/

// Anggota: CRUD penuh (admin, guru)
$siswaFull = function () {
    Route::get('siswa', [Shared\SiswaController::class, 'index'])->name('siswa.index');
    Route::get('siswa/data', [Shared\SiswaController::class, 'data'])->name('siswa.data');
    Route::get('siswa/export', [Shared\SiswaController::class, 'export'])->name('siswa.export');
    Route::get('siswa/pdf', [Shared\SiswaController::class, 'pdf'])->name('siswa.pdf');
    Route::get('siswa/import', [Shared\SiswaController::class, 'importForm'])->name('siswa.import');
    Route::post('siswa/import', [Shared\SiswaController::class, 'import'])->name('siswa.import.store');
    Route::get('siswa/template', [Shared\SiswaController::class, 'template'])->name('siswa.template');
    Route::get('siswa/create', [Shared\SiswaController::class, 'create'])->name('siswa.create');
    Route::post('siswa', [Shared\SiswaController::class, 'store'])->name('siswa.store');
    Route::get('siswa/{siswa}', [Shared\SiswaController::class, 'show'])->name('siswa.show');
    Route::get('siswa/{siswa}/edit', [Shared\SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('siswa/{siswa}', [Shared\SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('siswa/{siswa}', [Shared\SiswaController::class, 'destroy'])->name('siswa.destroy');
};

// Anggota: hanya lihat (pengurus)
$siswaView = function () {
    Route::get('siswa', [Shared\SiswaController::class, 'index'])->name('siswa.index');
    Route::get('siswa/data', [Shared\SiswaController::class, 'data'])->name('siswa.data');
    Route::get('siswa/{siswa}', [Shared\SiswaController::class, 'show'])->name('siswa.show');
};

// Pengumuman: kelola (admin, guru, pengurus)
$pengumumanManage = function () {
    Route::get('pengumuman', [Shared\PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('pengumuman/data', [Shared\PengumumanController::class, 'data'])->name('pengumuman.data');
    Route::get('pengumuman/create', [Shared\PengumumanController::class, 'create'])->name('pengumuman.create');
    Route::post('pengumuman', [Shared\PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('pengumuman/{pengumuman}/edit', [Shared\PengumumanController::class, 'edit'])->name('pengumuman.edit');
    Route::put('pengumuman/{pengumuman}', [Shared\PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('pengumuman/{pengumuman}', [Shared\PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
};

// Absensi: input manual (admin, guru, pengurus)
$absensiInput = function () {
    Route::get('absensi', [Shared\AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('absensi', [Shared\AbsensiController::class, 'store'])->name('absensi.store');
};

// Absensi: rekap + ekspor (admin, guru)
$absensiRekap = function () {
    Route::get('absensi/rekap', [Shared\AbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::get('absensi/rekap/export', [Shared\AbsensiController::class, 'export'])->name('absensi.export');
};

// Piket: jadwal + validasi (admin, guru)
$piketManage = function () {
    Route::get('piket', [Shared\PiketController::class, 'index'])->name('piket.index');
    Route::post('piket/generate', [Shared\PiketController::class, 'generate'])->name('piket.generate');
    Route::patch('piket/{jadwal}/approve', [Shared\PiketController::class, 'approve'])->name('piket.approve');
    Route::patch('piket/{jadwal}/reject', [Shared\PiketController::class, 'reject'])->name('piket.reject');
    Route::patch('piket/{jadwal}/move', [Shared\PiketController::class, 'move'])->name('piket.move');
};

// Alumni: kelola & kelulusan (admin, guru)
$alumniManage = function () {
    Route::get('alumni', [Shared\AlumniController::class, 'index'])->name('alumni.index');
    Route::get('alumni/data', [Shared\AlumniController::class, 'data'])->name('alumni.data');
    Route::get('alumni/export', [Shared\AlumniController::class, 'export'])->name('alumni.export');
    Route::get('alumni/pdf', [Shared\AlumniController::class, 'pdf'])->name('alumni.pdf');
    Route::post('alumni/graduate', [Shared\AlumniController::class, 'graduate'])->name('alumni.graduate');
    Route::get('alumni/create', [Shared\AlumniController::class, 'create'])->name('alumni.create');
    Route::post('alumni', [Shared\AlumniController::class, 'store'])->name('alumni.store');
    Route::get('alumni/{alumni}/edit', [Shared\AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('alumni/{alumni}', [Shared\AlumniController::class, 'update'])->name('alumni.update');
    Route::delete('alumni/{alumni}', [Shared\AlumniController::class, 'destroy'])->name('alumni.destroy');
};

// Uang Kas: kelola transaksi (admin, guru, pengurus)
$kasManage = function () {
    Route::get('kas', [Shared\UangKasController::class, 'index'])->name('kas.index');
    Route::get('kas/data', [Shared\UangKasController::class, 'data'])->name('kas.data');
    Route::get('kas/create', [Shared\UangKasController::class, 'create'])->name('kas.create');
    Route::post('kas', [Shared\UangKasController::class, 'store'])->name('kas.store');
    Route::get('kas/{kas}/edit', [Shared\UangKasController::class, 'edit'])->name('kas.edit');
    Route::put('kas/{kas}', [Shared\UangKasController::class, 'update'])->name('kas.update');
    Route::delete('kas/{kas}', [Shared\UangKasController::class, 'destroy'])->name('kas.destroy');
};

// Poin Kedisiplinan: kelola (admin, guru)
$poinManage = function () {
    Route::get('poin', [Shared\PoinKedisiplinanController::class, 'index'])->name('poin.index');
    Route::get('poin/data', [Shared\PoinKedisiplinanController::class, 'data'])->name('poin.data');
    Route::get('poin/create', [Shared\PoinKedisiplinanController::class, 'create'])->name('poin.create');
    Route::post('poin', [Shared\PoinKedisiplinanController::class, 'store'])->name('poin.store');
    Route::get('poin/{poin}/edit', [Shared\PoinKedisiplinanController::class, 'edit'])->name('poin.edit');
    Route::put('poin/{poin}', [Shared\PoinKedisiplinanController::class, 'update'])->name('poin.update');
    Route::delete('poin/{poin}', [Shared\PoinKedisiplinanController::class, 'destroy'])->name('poin.destroy');
};

// Jurnal Bimbingan: kelola (admin, guru)
$jurnalManage = function () {
    Route::get('jurnal', [Shared\JurnalBimbinganController::class, 'index'])->name('jurnal.index');
    Route::get('jurnal/data', [Shared\JurnalBimbinganController::class, 'data'])->name('jurnal.data');
    Route::get('jurnal/create', [Shared\JurnalBimbinganController::class, 'create'])->name('jurnal.create');
    Route::post('jurnal', [Shared\JurnalBimbinganController::class, 'store'])->name('jurnal.store');
    Route::get('jurnal/siswa/{siswa}/pdf', [Shared\JurnalBimbinganController::class, 'pdfSiswa'])->name('jurnal.pdf-siswa');
    Route::get('jurnal/{jurnal}', [Shared\JurnalBimbinganController::class, 'show'])->name('jurnal.show');
    Route::get('jurnal/{jurnal}/edit', [Shared\JurnalBimbinganController::class, 'edit'])->name('jurnal.edit');
    Route::put('jurnal/{jurnal}', [Shared\JurnalBimbinganController::class, 'update'])->name('jurnal.update');
    Route::delete('jurnal/{jurnal}', [Shared\JurnalBimbinganController::class, 'destroy'])->name('jurnal.destroy');
};

// Kegiatan Rayon: kelola agenda & presensi (admin, guru, pengurus)
$kegiatanManage = function () {
    Route::get('kegiatan', [Shared\KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('kegiatan/data', [Shared\KegiatanController::class, 'data'])->name('kegiatan.data');
    Route::get('kegiatan/create', [Shared\KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('kegiatan', [Shared\KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('kegiatan/{kegiatan}', [Shared\KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::get('kegiatan/{kegiatan}/edit', [Shared\KegiatanController::class, 'edit'])->name('kegiatan.edit');
    Route::put('kegiatan/{kegiatan}', [Shared\KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('kegiatan/{kegiatan}', [Shared\KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
    Route::post('kegiatan/{kegiatan}/presensi', [Shared\KegiatanController::class, 'presensi'])->name('kegiatan.presensi');
};

// Galeri Rayon: foto & multi-upload (admin, guru, pengurus)
$galeriManage = function () {
    Route::get('galeri', [Shared\GaleriController::class, 'index'])->name('galeri.index');
    Route::post('galeri', [Shared\GaleriController::class, 'store'])->name('galeri.store');
    Route::delete('galeri/{galeri}', [Shared\GaleriController::class, 'destroy'])->name('galeri.destroy');
};

// Prestasi Siswa: verifikasi & kelola (admin, guru)
$prestasiManage = function () {
    Route::get('prestasi', [Shared\PrestasiController::class, 'index'])->name('prestasi.index');
    Route::get('prestasi/data', [Shared\PrestasiController::class, 'data'])->name('prestasi.data');
    Route::get('prestasi/create', [Shared\PrestasiController::class, 'create'])->name('prestasi.create');
    Route::post('prestasi', [Shared\PrestasiController::class, 'store'])->name('prestasi.store');
    Route::get('prestasi/{prestasi}/edit', [Shared\PrestasiController::class, 'edit'])->name('prestasi.edit');
    Route::put('prestasi/{prestasi}', [Shared\PrestasiController::class, 'update'])->name('prestasi.update');
    Route::patch('prestasi/{prestasi}/verify', [Shared\PrestasiController::class, 'verify'])->name('prestasi.verify');
    Route::delete('prestasi/{prestasi}', [Shared\PrestasiController::class, 'destroy'])->name('prestasi.destroy');
};

// Talenta Siswa: kurasi & unggulan (admin, guru)
$talentaManage = function () {
    Route::get('talenta', [Shared\TalentaController::class, 'index'])->name('talenta.index');
    Route::get('talenta/data', [Shared\TalentaController::class, 'data'])->name('talenta.data');
    Route::get('talenta/{talenta}', [Shared\TalentaController::class, 'show'])->name('talenta.show');
    Route::patch('talenta/{talenta}/feature', [Shared\TalentaController::class, 'toggleFeatured'])->name('talenta.feature');
    Route::patch('talenta/{talenta}/verify', [Shared\TalentaController::class, 'toggleVerified'])->name('talenta.verify');
    Route::delete('talenta/{talenta}', [Shared\TalentaController::class, 'destroy'])->name('talenta.destroy');
};

// Pusat Laporan: agregasi, cetak, PDF & Excel (admin, guru, pengurus)
$laporanView = function () {
    Route::get('laporan', [Shared\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/pdf', [Shared\LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('laporan/export', [Shared\LaporanController::class, 'export'])->name('laporan.export');
};

// Sertifikat Keahlian & Lisensi Siswa: telaah & verifikasi (admin, guru)
$sertifikatManage = function () {
    Route::get('sertifikat', [Shared\SertifikatVerifikasiController::class, 'index'])->name('sertifikat.index');
    Route::patch('sertifikat/{sertifikat}/verify', [Shared\SertifikatVerifikasiController::class, 'verify'])->name('sertifikat.verify');
    Route::patch('sertifikat/{sertifikat}/reject', [Shared\SertifikatVerifikasiController::class, 'reject'])->name('sertifikat.reject');
};

// Kotak Aspirasi & Layanan Konseling Sebaya Rayon Sukasari 1 (admin, guru)
$aspirasiManage = function () {
    Route::get('aspirasi', [Shared\AspirasiManageController::class, 'index'])->name('aspirasi.index');
    Route::patch('aspirasi/{aspirasi}', [Shared\AspirasiManageController::class, 'update'])->name('aspirasi.update');
};

/*
|--------------------------------------------------------------------------
| Area terautentikasi (semua role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('unread', [NotifikasiController::class, 'unread'])->name('unread');
        Route::post('read-all', [NotifikasiController::class, 'readAll'])->name('read-all');
        Route::post('{notifikasi}/read', [NotifikasiController::class, 'read'])->name('read');
    });

    // Detail pengumuman: dapat dibuka semua role (otorisasi per rayon via Policy)
    Route::get('pengumuman/{pengumuman}', [Shared\PengumumanController::class, 'show'])
        ->whereNumber('pengumuman')->name('pengumuman.show');
});

/*
|--------------------------------------------------------------------------
| Admin Rayon
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () use (
    $siswaFull, $pengumumanManage, $absensiInput, $absensiRekap, $piketManage, $alumniManage,
    $kasManage, $poinManage, $jurnalManage, $kegiatanManage, $galeriManage, $prestasiManage, $talentaManage, $sertifikatManage, $aspirasiManage, $laporanView
) {
    Route::get('dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Aktivasi akun baru
    Route::patch('users/{user}/activate', [Admin\UserActivationController::class, 'activate'])->name('users.activate');
    Route::delete('users/{user}/reject', [Admin\UserActivationController::class, 'reject'])->name('users.reject');

    // Kelola user
    Route::get('guru', fn () => redirect()->route('admin.users.index', ['role' => 'guru']))->name('guru.index');
    Route::get('users/data', [Admin\UserController::class, 'data'])->name('users.data');
    Route::post('users/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::patch('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::resource('users', Admin\UserController::class)->except('show');

    // Master data
    Route::prefix('master')->name('master.')->group(function () {
        $entity = 'jurusan|rombel|area-piket|kategori-pelanggaran|kategori-kas';

        Route::get('/', [Admin\MasterDataController::class, 'index'])->name('index');
        Route::get('{entity}', [Admin\MasterDataController::class, 'entity'])->where('entity', $entity)->name('entity');
        Route::get('{entity}/data', [Admin\MasterDataController::class, 'data'])->where('entity', $entity)->name('data');
        Route::post('{entity}', [Admin\MasterDataController::class, 'store'])->where('entity', $entity)->name('store');
        Route::put('{entity}/{id}', [Admin\MasterDataController::class, 'update'])->where('entity', $entity)->whereNumber('id')->name('update');
        Route::delete('{entity}/{id}', [Admin\MasterDataController::class, 'destroy'])->where('entity', $entity)->whereNumber('id')->name('destroy');
    });

    // Activity Log & Backup Database
    Route::get('activity', [Admin\ActivityLogController::class, 'index'])->name('activity.index');
    Route::get('activity/data', [Admin\ActivityLogController::class, 'data'])->name('activity.data');
    Route::get('backup', [Admin\BackupController::class, 'index'])->name('backup.index');
    Route::get('backup/download', [Admin\BackupController::class, 'download'])->name('backup.download');

    $siswaFull();
    $pengumumanManage();
    $absensiInput();
    $absensiRekap();
    $piketManage();
    $alumniManage();
    $kasManage();
    $poinManage();
    $jurnalManage();
    $kegiatanManage();
    $galeriManage();
    $prestasiManage();
    $talentaManage();
    $sertifikatManage();
    $aspirasiManage();
    $laporanView();
});

/*
|--------------------------------------------------------------------------
| Guru Rayon
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:guru'])->prefix('guru')->name('guru.')->group(function () use (
    $siswaFull, $pengumumanManage, $absensiInput, $absensiRekap, $piketManage, $alumniManage,
    $kasManage, $poinManage, $jurnalManage, $kegiatanManage, $galeriManage, $prestasiManage, $talentaManage, $sertifikatManage, $aspirasiManage, $laporanView
) {
    Route::get('dashboard', [Guru\DashboardController::class, 'index'])->name('dashboard');

    // Aktivasi / penolakan pendaftar siswa baru di rayon binaan
    Route::patch('users/{user}/activate', [Admin\UserActivationController::class, 'activate'])->name('users.activate');
    Route::delete('users/{user}/reject', [Admin\UserActivationController::class, 'reject'])->name('users.reject');

    $siswaFull();
    $pengumumanManage();
    $absensiInput();
    $absensiRekap();
    $piketManage();
    $alumniManage();
    $kasManage();
    $poinManage();
    $jurnalManage();
    $kegiatanManage();
    $galeriManage();
    $prestasiManage();
    $talentaManage();
    $sertifikatManage();
    $aspirasiManage();
    $laporanView();
});

/*
|--------------------------------------------------------------------------
| Siswa Rayon Sukasari 1
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('dashboard', [Siswa\DashboardController::class, 'index'])->name('dashboard');
    Route::get('kartu', Siswa\KartuController::class)->name('kartu');

    Route::get('pengumuman', [Shared\PengumumanController::class, 'index'])->name('pengumuman.index');

    Route::get('absensi', [Siswa\AbsensiController::class, 'index'])->name('absensi.index');

    Route::get('piket', [Siswa\PiketController::class, 'index'])->name('piket.index');
    Route::post('piket/{jadwal}/upload', [Siswa\PiketController::class, 'upload'])->name('piket.upload');

    // Keuangan Kas Rayon (Transparansi Saldo)
    Route::get('kas', [Siswa\UangKasController::class, 'index'])->name('kas.index');

    // Poin Kedisiplinan & Apresiasi
    Route::get('poin', [Siswa\PoinController::class, 'index'])->name('poin.index');

    // Jurnal Bimbingan
    Route::get('jurnal', [Siswa\JurnalController::class, 'index'])->name('jurnal.index');

    // Prestasi Siswa (Pengajuan Mandiri)
    Route::get('prestasi', [Siswa\PrestasiController::class, 'index'])->name('prestasi.index');
    Route::get('prestasi/create', [Siswa\PrestasiController::class, 'create'])->name('prestasi.create');
    Route::post('prestasi', [Siswa\PrestasiController::class, 'store'])->name('prestasi.store');

    // Sertifikat Keahlian & Lisensi
    Route::get('sertifikat', [Siswa\SertifikatController::class, 'index'])->name('sertifikat.index');
    Route::post('sertifikat', [Siswa\SertifikatController::class, 'store'])->name('sertifikat.store');
    Route::delete('sertifikat/{sertifikat}', [Siswa\SertifikatController::class, 'destroy'])->name('sertifikat.destroy');

    // Talenta & Portofolio Siswa
    Route::get('talenta', [Siswa\TalentaController::class, 'index'])->name('talenta.index');
    Route::put('talenta', [Siswa\TalentaController::class, 'update'])->name('talenta.update');
    Route::post('talenta/karya', [Siswa\TalentaController::class, 'storeKarya'])->name('talenta.karya.store');
    Route::delete('talenta/karya/{karya}', [Siswa\TalentaController::class, 'destroyKarya'])->name('talenta.karya.destroy');

    // Suara Sukasari 1: Kotak Aspirasi & Layanan Konseling Sebaya
    Route::get('aspirasi', [Siswa\AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::post('aspirasi', [Siswa\AspirasiController::class, 'store'])->name('aspirasi.store');
});

/*
|--------------------------------------------------------------------------
| Pengurus (siswa + role pengurus): Kas, Kegiatan, Galeri, Laporan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:pengurus'])->prefix('pengurus')->name('pengurus.')->group(function () use (
    $siswaView, $pengumumanManage, $absensiInput, $kasManage, $kegiatanManage, $galeriManage, $laporanView
) {
    $siswaView();
    $pengumumanManage();
    $absensiInput();
    Route::get('piket', [Shared\PiketController::class, 'index'])->name('piket.index');
    Route::patch('piket/{jadwal}/approve', [Shared\PiketController::class, 'approve'])->name('piket.approve');
    Route::patch('piket/{jadwal}/reject', [Shared\PiketController::class, 'reject'])->name('piket.reject');
    $kasManage();
    $kegiatanManage();
    $galeriManage();
    $laporanView();
});
