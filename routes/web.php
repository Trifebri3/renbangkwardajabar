<?php

use App\Http\Controllers\admin\ImpersonationController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\eksekutif\ExecutiveDashboardController;
use App\Http\Controllers\monev\KegiatanLaporanController;
use App\Http\Controllers\monev\MonevDashboardController;
use App\Http\Controllers\perencanaan\BidangManagementController;
use App\Http\Controllers\perencanaan\KegiatanController;
use App\Http\Controllers\perencanaan\PerencanaanDashboardController;
use App\Http\Controllers\perencanaan\PlanningPeriodController;
use App\Http\Controllers\perencanaan\ProgramController;
use App\Http\Controllers\perencanaan\RekapController;
use App\Http\Controllers\perencanaan\WilayahController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Sistem: Roles & Users
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:roles.view');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:roles.create');
        Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('permission:roles.view');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:roles.edit');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:roles.delete');

        Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('permission:users.view');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->middleware('permission:users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('permission:users.create');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show')->middleware('permission:users.view');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('permission:users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('permission:users.edit');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:users.delete');

        // Impersonate (Login Sebagai Pengguna Lain)
        Route::post('/impersonate/{user}', [ImpersonationController::class, 'impersonate'])->name('impersonate');
        Route::post('/impersonate-leave', [ImpersonationController::class, 'leave'])->name('impersonate.leave');
        Route::get('/impersonate-leave', [ImpersonationController::class, 'leave'])->name('impersonate.leave.get');
    });

    // Modul Master Perencanaan (Tahunan / Multitahun)
    Route::prefix('perencanaan')->name('perencanaan.')->middleware('permission:perencanaan.view')->group(function () {
        // Dashboard Pengendalian & Matriks Perencanaan
        Route::get('/', PerencanaanDashboardController::class.'@index')->name('dashboard');

        // Master Periode Perencanaan
        Route::get('/periode', [PlanningPeriodController::class, 'index'])->name('periode.index')->middleware('permission:perencanaan.periode.view');
        Route::post('/periode', [PlanningPeriodController::class, 'store'])->name('periode.store')->middleware('permission:perencanaan.periode.create');
        Route::put('/periode/{periode}', [PlanningPeriodController::class, 'update'])->name('periode.update')->middleware('permission:perencanaan.periode.edit');
        Route::delete('/periode/{periode}', [PlanningPeriodController::class, 'destroy'])->name('periode.destroy')->middleware('permission:perencanaan.periode.delete');
        Route::patch('/periode/{periode}/toggle-active', [PlanningPeriodController::class, 'toggleActive'])->name('periode.toggle-active')->middleware('permission:perencanaan.periode.edit');
        Route::patch('/periode/{periode}/toggle-submission', [PlanningPeriodController::class, 'toggleSubmission'])->name('periode.toggle-submission')->middleware('permission:perencanaan.periode.edit');
        Route::patch('/periode/{periode}/toggle-nphd', [PlanningPeriodController::class, 'toggleNphdFiksasi'])->name('periode.toggle-nphd')->middleware('permission:perencanaan.periode.edit');
        Route::patch('/periode/{periode}/toggle-target', [PlanningPeriodController::class, 'toggleTargetFiksasi'])->name('periode.toggle-target')->middleware('permission:perencanaan.periode.edit');
        Route::patch('/periode/{periode}/toggle-monev', [PlanningPeriodController::class, 'toggleMonev'])->name('periode.toggle-monev')->middleware('permission:perencanaan.periode.edit');

        // Master Bidang Pelaksana
        Route::get('/bidang', [BidangManagementController::class, 'index'])->name('bidang.index')->middleware('permission:perencanaan.bidang.view');
        Route::post('/bidang', [BidangManagementController::class, 'store'])->name('bidang.store')->middleware('permission:perencanaan.bidang.create');
        Route::put('/bidang/{bidang}', [BidangManagementController::class, 'update'])->name('bidang.update')->middleware('permission:perencanaan.bidang.edit');
        Route::delete('/bidang/{bidang}', [BidangManagementController::class, 'destroy'])->name('bidang.destroy')->middleware('permission:perencanaan.bidang.delete');
        Route::post('/bidang/{bidang}/assign-users', [BidangManagementController::class, 'assignUsers'])->name('bidang.assign-users')->middleware('permission:perencanaan.bidang.edit');

        // Program Kerja & Multi-Step Builder
        Route::get('/program', [ProgramController::class, 'index'])->name('program.index')->middleware('permission:perencanaan.program.view');
        Route::get('/program/download-template', [ProgramController::class, 'downloadTemplate'])->name('program.template')->middleware('permission:perencanaan.program.view');
        Route::get('/program/export-excel', [ProgramController::class, 'exportExcel'])->name('program.export-excel')->middleware('permission:perencanaan.program.view');
        Route::post('/program/import-excel', [ProgramController::class, 'importExcel'])->name('program.import-excel')->middleware('permission:perencanaan.program.create');
        Route::get('/program/create', [ProgramController::class, 'create'])->name('program.create')->middleware('permission:perencanaan.program.create');
        Route::post('/program', [ProgramController::class, 'store'])->name('program.store')->middleware('permission:perencanaan.program.create');
        Route::get('/program/{program}', [ProgramController::class, 'show'])->name('program.show')->middleware('permission:perencanaan.program.view');
        Route::put('/program/{program}', [ProgramController::class, 'update'])->name('program.update')->middleware('permission:perencanaan.program.edit');
        Route::delete('/program/{program}', [ProgramController::class, 'destroy'])->name('program.destroy')->middleware('permission:perencanaan.program.delete');
        Route::get('/program/{program}/tor', [ProgramController::class, 'downloadTor'])->name('program.tor.download')->middleware('permission:perencanaan.program.view');

        // Kegiatan & Dual Anggaran
        Route::get('/kegiatan/download-template', [KegiatanController::class, 'downloadTemplate'])->name('kegiatan.template')->middleware('permission:perencanaan.kegiatan.view');
        Route::get('/kegiatan/export-excel', [KegiatanController::class, 'exportExcel'])->name('kegiatan.export-excel')->middleware('permission:perencanaan.kegiatan.view');
        Route::post('/kegiatan/import-excel', [KegiatanController::class, 'importExcel'])->name('kegiatan.import-excel')->middleware('permission:perencanaan.kegiatan.create');
        Route::post('/program/{program}/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store')->middleware('permission:perencanaan.kegiatan.create');
        Route::put('/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update')->middleware('permission:perencanaan.kegiatan.edit');
        Route::delete('/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy')->middleware('permission:perencanaan.kegiatan.delete');
        Route::get('/kegiatan/{kegiatan}/tor', [KegiatanController::class, 'downloadTor'])->name('kegiatan.tor.download')->middleware('permission:perencanaan.kegiatan.view');

        // Indikator Output & Outcome
        Route::post('/kegiatan/{kegiatan}/output', [KegiatanController::class, 'storeOutput'])->name('output.store')->middleware('permission:perencanaan.kegiatan.edit');
        Route::put('/output/{output}', [KegiatanController::class, 'updateOutput'])->name('output.update')->middleware('permission:perencanaan.kegiatan.edit');
        Route::delete('/output/{output}', [KegiatanController::class, 'destroyOutput'])->name('output.destroy')->middleware('permission:perencanaan.kegiatan.delete');
        Route::post('/kegiatan/{kegiatan}/outcome', [KegiatanController::class, 'storeOutcome'])->name('outcome.store')->middleware('permission:perencanaan.kegiatan.edit');
        Route::delete('/outcome/{outcome}', [KegiatanController::class, 'destroyOutcome'])->name('outcome.destroy')->middleware('permission:perencanaan.kegiatan.delete');

        // Rekapitulasi Perencanaan (Readonly untuk Pimpinan & Renbang)
        Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index')->middleware('permission:perencanaan.rekap.view');
        Route::get('/rekap/export-excel', [RekapController::class, 'exportExcel'])->name('rekap.export-excel')->middleware('permission:perencanaan.rekap.view');
        Route::get('/rekap/cetak', [RekapController::class, 'print'])->name('rekap.print')->middleware('permission:perencanaan.rekap.view');

        // Data Wilayah Jawa Barat (Kabupaten, Kecamatan, Kelurahan)
        Route::get('/wilayah/kabupaten', [WilayahController::class, 'getKabupaten'])->name('wilayah.kabupaten');
        Route::get('/wilayah/kecamatan/{kabupatenId}', [WilayahController::class, 'getKecamatan'])->name('wilayah.kecamatan');
        Route::get('/wilayah/kelurahan/{kecamatanId}', [WilayahController::class, 'getKelurahan'])->name('wilayah.kelurahan');
    });

    // Modul Monitoring & Evaluasi (Monev & Pelaporan Realisasi)
    Route::prefix('monev')->name('monev.')->group(function () {
        Route::get('/', [MonevDashboardController::class, 'index'])->name('index');
        Route::get('/download-template', [MonevDashboardController::class, 'downloadTemplate'])->name('template');
        Route::get('/export-excel', [MonevDashboardController::class, 'exportExcel'])->name('export-excel');
        Route::post('/import-excel', [KegiatanLaporanController::class, 'importExcel'])->name('import-excel');
        Route::get('/kegiatan/{kegiatan}/lapor', [KegiatanLaporanController::class, 'create'])->name('kegiatan.lapor');
        Route::post('/kegiatan/{kegiatan}/lapor', [KegiatanLaporanController::class, 'store'])->name('kegiatan.store');
        Route::get('/kegiatan/{kegiatan}', [KegiatanLaporanController::class, 'show'])->name('kegiatan.show');
        Route::get('/laporan/{laporan}/download', [KegiatanLaporanController::class, 'downloadLaporan'])->name('laporan.download');
        Route::delete('/photo/{photo}', [KegiatanLaporanController::class, 'destroyPhoto'])->name('photo.destroy');
    });

    // Dashboard Eksekutif & Peta Wilayah Jawa Barat (Rekapan Terpadu & Indikator Kinerja)
    Route::prefix('eksekutif')->name('eksekutif.')->group(function () {
        Route::get('/', [ExecutiveDashboardController::class, 'index'])->name('index')->middleware('permission:dashboard.eksekutif.view');
        Route::post('/access', [ExecutiveDashboardController::class, 'updateAccess'])->name('access.update')->middleware('role:admin');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
