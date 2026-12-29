<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LppmController;
use App\Http\Controllers\DashboardController;
use App\Models\Announcement;
use App\Http\Controllers\Dosen\ProposalController;
use App\Http\Controllers\Dosen\PelaksanaanController;
use App\Http\Controllers\Dosen\LaporanAkhirController;
use App\Http\Controllers\WadirII\WadirIIController;
use App\Http\Controllers\WadirII\AnggaranLppmController;
use App\Http\Controllers\Direktur\DirekturController;
use App\Http\Controllers\Administrasi\SurattugasController;
use App\Http\Controllers\Admin\RincianAnggaranController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);


// Halaman Publik Khusus
Route::get('/berita', [\App\Http\Controllers\PublicController::class, 'berita'])->name('publik.berita');
Route::get('/pengumuman', [\App\Http\Controllers\PublicController::class, 'pengumuman'])->name('publik.pengumuman');
Route::get('/penelitian', [\App\Http\Controllers\PublicController::class, 'penelitian'])->name('publik.penelitian');
Route::get('/pengabdian', [\App\Http\Controllers\PublicController::class, 'pengabdian'])->name('publik.pengabdian');

// Form Kontak (Publik, tanpa autentikasi)
Route::post('/kontak/kirim', [\App\Http\Controllers\KontakController::class, 'kirim'])->middleware('throttle:5,1')->name('kontak.kirim');

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama (Bisa diakses semua role yang login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    /* -------------------------- AKSES: LPPM & ADMINISTRASI -------------------------- */
    Route::middleware(['auth', 'verified', 'checkroles:lppm,administrasi'])->group(function () {
        // Manajemen User
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::post('/users/import-mahasiswa', [UserController::class, 'importMahasiswa'])->name('users.import-mahasiswa');
        Route::post('/users/bulk-toggle-active', [UserController::class, 'bulkToggleActive'])->name('users.bulk-toggle-active');
        Route::post('/users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');
        Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

        // Manajemen Berita/Pengumuman
        Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class)->except(['show']);
        Route::post('/announcements/{id}/toggle', [\App\Http\Controllers\Admin\AnnouncementController::class, 'toggle'])->name('announcements.toggle');
    });

    /* -------------------------- ROLE: LPPM (Verifikasi) -------------------------- */
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->user()->role !== 'lppm') {
            abort(403, 'Hanya LPPM yang diizinkan mengakses halaman ini.');
        }
        return $next($request);
    }], function () {
        Route::get('/lppm/verifikasi', [LppmController::class, 'index'])->name('lppm.index');
        Route::post('/lppm/verifikasi/{id}', [LppmController::class, 'approve'])->name('lppm.approve');
        Route::post('/lppm/konfirmasi-relokasi/{id}', [LppmController::class, 'konfirmasiRelokasi'])->name('lppm.konfirmasi_relokasi');
        Route::get('/lppm/verifikasi-laporan', [LppmController::class, 'laporanIndex'])->name('lppm.laporan.index');
        Route::post('/lppm/verifikasi-laporan/{id}', [LppmController::class, 'laporanApprove'])->name('lppm.laporan.approve');
        Route::get('/lppm/kakak-tangguh', [\App\Http\Controllers\KakakTangguhController::class, 'index'])->name('kakak-tangguh.index');
        Route::post('/lppm/kakak-tangguh/export', [\App\Http\Controllers\KakakTangguhController::class, 'export'])->name('kakak-tangguh.export');
        Route::get('/lppm/monitoring-riwayat', [LppmController::class, 'riwayatDosen'])->name('lppm.monitoring.index');
        Route::get('/lppm/monitoring-logbook/{id}', [LppmController::class, 'showLogbook'])->name('lppm.monitoring.logbook');
        Route::post('/lppm/logbook/store/{proposal_id}', [LppmController::class, 'storeManual'])->name('lppm.logbook.store_manual');
        Route::put('/lppm/logbook/update/{id}', [LppmController::class, 'updateManual'])->name('lppm.logbook.update_manual');
        Route::delete('/lppm/logbook/delete/{id}', [LppmController::class, 'destroyLogbook'])->name('lppm.logbook.destroy');
        Route::post('/lppm/set-active-ketua', [LppmController::class, 'setActiveKetua'])->name('lppm.set_active_ketua');
        // Manajemen Rincian Anggaran (LPPM)
        Route::get('/lppm/anggaran-rincian', [RincianAnggaranController::class, 'index'])->name('lppm.anggaran.index');
        // Pengaturan Sistem (khusus LPPM)
        Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/update', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/folder/add', [\App\Http\Controllers\SettingController::class, 'addFolder'])->name('settings.addFolder');
        Route::delete('/settings/folder/{id}', [\App\Http\Controllers\SettingController::class, 'deleteFolder'])->name('settings.deleteFolder');
                            });

    Route::group(['middleware' => function ($request, $next) {
        $role = auth()->user()->role;
        if ($role !== 'wadir_ii' && $role !== 'direktur') {
            abort(403, 'Hanya Wadir II atau Direktur yang diizinkan mengakses halaman ini.');
        }
        return $next($request);
    }], function () {
        Route::get('/wadir-ii/pencairan', [WadirIIController::class, 'dashboardWadir'])->name('wadir_ii.index');
        Route::get('/wadir-ii/proposal/{id}', [WadirIIController::class, 'showProposal'])->name('wadir_ii.proposal.show');
        Route::post('/wadir-ii/pencairan/{id}/proses', [WadirIIController::class, 'prosesKeuangan'])->name('wadir_ii.proses');
        Route::get('/wadir-ii/riwayat', [WadirIIController::class, 'riwayatPencairan'])->name('wadir_ii.riwayat');
        Route::post('/wadir-ii/riwayat/{id}/update', [WadirIIController::class, 'updateRiwayat'])->name('wadir_ii.riwayat.update');
        Route::get('/wadir-ii/pencairan/cetak/{id}', [WadirIIController::class, 'cetakBuktiPencairan'])->name('wadir_ii.cetakBukti');
                // Manajemen Rincian Anggaran (Wadir II)
        Route::get('/wadir-ii/anggaran-rincian', [\App\Http\Controllers\Admin\RincianAnggaranController::class, 'wadirIndex'])->name('wadir_ii.anggaran_rincian.index');
        Route::post('/wadir-ii/anggaran-rincian/store', [\App\Http\Controllers\Admin\RincianAnggaranController::class, 'store'])->name('wadir_ii.anggaran_rincian.store');
        Route::put('/wadir-ii/anggaran-rincian/{id}/update', [\App\Http\Controllers\Admin\RincianAnggaranController::class, 'update'])->name('wadir_ii.anggaran_rincian.update');
        Route::delete('/wadir-ii/anggaran-rincian/{id}/destroy', [\App\Http\Controllers\Admin\RincianAnggaranController::class, 'destroy'])->name('wadir_ii.anggaran_rincian.destroy');
        // Manajemen Anggaran LPPM (Wadir II)
        Route::get('/wadir-ii/anggaran-lppm', [AnggaranLppmController::class, 'index'])->name('wadir_ii.anggaran.index');
        Route::post('/wadir-ii/anggaran-lppm/store', [AnggaranLppmController::class, 'store'])->name('wadir_ii.anggaran.store');
        Route::put('/wadir-ii/anggaran-lppm/{id}/update', [AnggaranLppmController::class, 'update'])->name('wadir_ii.anggaran.update');
        Route::delete('/wadir-ii/anggaran-lppm/{id}/destroy', [AnggaranLppmController::class, 'destroy'])->name('wadir_ii.anggaran.destroy');
        Route::post('/wadir-ii/anggaran-lppm/{id}/verifikasi', [AnggaranLppmController::class, 'verifikasi'])->name('wadir_ii.anggaran.verifikasi');
        Route::patch('/wadir-ii/anggaran-lppm/{id}/toggle-status', [AnggaranLppmController::class, 'toggleStatus'])->name('wadir_ii.anggaran.toggle_status');
    });

    /* -------------------------- ROLE: ADMINISTRASI -------------------------- */
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->user()->role !== 'administrasi') {
            abort(403, 'Akses khusus bagian Administrasi.');
        }
        return $next($request);
    }], function () {
        Route::get('/administrasi/surat-tugas', [SurattugasController::class, 'index'])->name('admin.surat.index');
        Route::get('/administrasi/surat-tugas/riwayat', [SurattugasController::class, 'riwayat'])->name('admin.surat.riwayat');
        Route::post('/administrasi/surat-tugas/store/{id}', [SurattugasController::class, 'store'])->name('admin.surat.store');
        Route::get('/administrasi/surat-tugas/cetak/{id}', [SurattugasController::class, 'cetakSurat'])->name('admin.surat.cetak');
    });

    /* -------------------------- ROLE: DOSEN, MAHASISWA, LPPM, & KEUANGAN -------------------------- */
    Route::group(['middleware' => function ($request, $next) {
        $role = auth()->user()->role;
        if ($role !== 'dosen' && $role !== 'mahasiswa' && $role !== 'lppm' && $role !== 'wadir_ii' && $role !== 'direktur' && $role !== 'ppm' && $role !== 'kaprodi') {
            abort(403, 'Akses tidak sah.');
        }
        return $next($request);
    }], function () {
        Route::get('/proposal/baru', [ProposalController::class, 'create'])->name('proposal.create');
        Route::post('/proposal/store', [ProposalController::class, 'store'])->name('proposal.store');
        Route::get('/proposal/riwayat', [ProposalController::class, 'index'])->name('proposal.index');
        Route::get('/proposal/edit/{id}', [ProposalController::class, 'edit'])->name('proposal.edit');
        Route::put('/proposal/update/{id}', [ProposalController::class, 'update'])->name('proposal.update');
        Route::delete('/proposal/hapus/{id}', [ProposalController::class, 'destroy'])->name('proposal.destroy');

        Route::get('/pelaksanaan', [PelaksanaanController::class, 'index'])->name('dosen.pelaksanaan.index');
        Route::get('/pelaksanaan/{id}/detail', [PelaksanaanController::class, 'detail'])->name('dosen.pelaksanaan.detail');
        Route::post('/pelaksanaan/{id}/store', [PelaksanaanController::class, 'store'])->name('dosen.pelaksanaan.store');
        Route::get('/pelaksanaan/export-pdf/{id}', [PelaksanaanController::class, 'exportPdf'])->name('dosen.pelaksanaan.pdf');
        Route::put('/pelaksanaan/logbook/{id}/update', [PelaksanaanController::class, 'update'])->name('dosen.pelaksanaan.update');
        Route::delete('/pelaksanaan/logbook/{id}/destroy', [PelaksanaanController::class, 'destroy'])->name('dosen.pelaksanaan.destroy');

        Route::get('/laporan-akhir', [LaporanAkhirController::class, 'index'])->name('dosen.laporan.index');
        Route::post('/laporan-akhir/{id}', [LaporanAkhirController::class, 'store'])->name('dosen.laporan.store');
        Route::get('/kakak-tangguh-lokasi', [\App\Http\Controllers\KakakTangguhController::class, 'lokasi'])->name('kakak-tangguh.lokasi');
        Route::get('/kakak-tangguh/{id}', [\App\Http\Controllers\KakakTangguhController::class, 'form'])->name('kakak-tangguh.form');
        Route::post('/kakak-tangguh/{id}', [\App\Http\Controllers\KakakTangguhController::class, 'store'])->name('kakak-tangguh.store');

        Route::get('/proposal/cetak-f1/{id}', [ProposalController::class, 'cetakF1'])->name('proposal.cetakF1');
        Route::get('/proposal/cetak-f2/{id}', [ProposalController::class, 'cetakF2'])->name('proposal.cetakF2');
        Route::get('/proposal/cetak-f3/{id}', [ProposalController::class, 'cetakF3'])->name('proposal.cetakF3');
        Route::get('/proposal/cetak-bukti/{id}', [ProposalController::class, 'cetakBukti'])->name('proposal.cetakBukti');
    });

    Route::group(['middleware' => function ($request, $next) {
        $role = auth()->user()->role;
        if (!in_array($role, ['direktur', 'ppm', 'kaprodi'])) {
            abort(403, 'Akses khusus bagian Direktur, Pusat Penjaminan Mutu, & Kaprodi.');
        }
        return $next($request);
    }], function () {
        Route::get('/arsip', [\App\Http\Controllers\ArchiveController::class, 'index'])->name('arsip.index');
        Route::get('/arsip/mou/{id}', [\App\Http\Controllers\ArchiveController::class, 'viewMou'])->name('arsip.mou');
        Route::post('/direktur/set-active-direktur', [DashboardController::class, 'setActiveDirektur'])->name('direktur.set_active_direktur');
    });

    /* -------------------------- ROLE: DIREKTUR (Pengesahan Pendanaan) -------------------------- */
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->user()->role !== 'direktur') {
            abort(403, 'Hanya Direktur yang dapat mengakses halaman pengesahan pendanaan.');
        }
        return $next($request);
    }], function () {
        Route::get('/direktur/pengesahan', [DirekturController::class, 'antreanPengesahan'])->name('direktur.pengesahan');
        Route::post('/direktur/pengesahan/{id}/sahkan', [DirekturController::class, 'sahkan'])->name('direktur.sahkan');
        Route::put('/direktur/pengesahan/{id}/edit', [DirekturController::class, 'editPengesahan'])->name('direktur.edit_pengesahan');
        Route::get('/direktur/riwayat-pengesahan', [DirekturController::class, 'riwayat'])->name('direktur.riwayat_pengesahan');
        // Pengesahan Anggaran LPPM
        Route::get('/direktur/anggaran-lppm', [DirekturController::class, 'daftarAnggaranLppm'])->name('direktur.anggaran_lppm');
        Route::post('/direktur/anggaran-lppm/{id}/sahkan', [DirekturController::class, 'ratifyAnggaran'])->name('direktur.anggaran_lppm.ratify');
    });

    // Berkas privat (MoU, laporan akhir, dokumentasi) — hanya pemilik & role terkait
    Route::get('/berkas/{path}', [\App\Http\Controllers\BerkasController::class, 'lihat'])
        ->where('path', '.*')->name('berkas.lihat');
});

/* -------------------------- AKSES PUBLIK: VERIFIKASI QR CODE -------------------------- */
Route::get('/v/{code}', [SurattugasController::class, 'verifikasiPublik'])->name('surat.verify');

require __DIR__ . '/auth.php';

