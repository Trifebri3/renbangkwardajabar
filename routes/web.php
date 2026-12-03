<?php

use App\Http\Controllers\admin\AiSettingController;
use App\Http\Controllers\admin\ImpersonationController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\eksekutif\ExecutiveDashboardController;
use App\Http\Controllers\monev\KegiatanLaporanController;
use App\Http\Controllers\monev\MonevDashboardController;
use App\Http\Controllers\NewDashboardController;
use App\Http\Controllers\perencanaan\BidangManagementController;
use App\Http\Controllers\perencanaan\KegiatanController;
use App\Http\Controllers\perencanaan\PerencanaanDashboardController;
use App\Http\Controllers\perencanaan\PlanningPeriodController;
use App\Http\Controllers\perencanaan\ProgramController;
use App\Http\Controllers\perencanaan\RekapController;
use App\Http\Controllers\perencanaan\WilayahController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\renbang\AiAssistantController;
use App\Http\Controllers\renbang\DashboardBuilderController;
use App\Http\Controllers\renbang\DatasetController;
use App\Http\Controllers\renbang\EvaluationController;
use App\Http\Controllers\renbang\MonitoringController;
use App\Http\Controllers\renbang\PerencanaanController as RenbangPerencanaanController;
use App\Http\Controllers\renbang\ReportStudioController;
use App\Http\Controllers\renbang\RoadmapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // New Dashboard: 1 Tampilan dengan 2 Menu (Monitoring & Evaluasi Laporan) + Export PDF
    Route::get('/new-dashboard', [NewDashboardController::class, 'index'])->name('new-dashboard');
    Route::get('/new-dashboard/export-pdf', [NewDashboardController::class, 'exportPdf'])->name('new-dashboard.export-pdf');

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

        // Pengaturan AI / LLM (di Settings Aplikasi Utama)
        Route::get('/ai-settings', [AiSettingController::class, 'index'])->name('ai-settings.index')->middleware('permission:admin.ai-settings.manage');
        Route::put('/ai-settings', [AiSettingController::class, 'update'])->name('ai-settings.update')->middleware('permission:admin.ai-settings.manage');
        Route::post('/ai-settings/test', [AiSettingController::class, 'testConnection'])->name('ai-settings.test')->middleware('permission:admin.ai-settings.manage');
    });

    // =========================================================================
    // RENBANG MANAGEMENT CENTER — Dedicated Workspace (Hanya 3 Menu Utama)
    // =========================================================================
    Route::prefix('renbang')->name('renbang.')->group(function () {
        Route::get('/', [MonitoringController::class, 'index'])->name('index');

        // 1. MENU MONITORING
        Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/program/{program}', [MonitoringController::class, 'showProgram'])->name('monitoring.program.show');
        Route::get('/monitoring/kegiatan/{kegiatan}', [MonitoringController::class, 'showKegiatan'])->name('monitoring.kegiatan.show');
        Route::post('/monitoring/notes', [MonitoringController::class, 'storeNote'])->name('monitoring.notes.store');

        // 2. MENU PERENCANAAN & ROADMAP STUDIO
        Route::get('/perencanaan', [RenbangPerencanaanController::class, 'index'])->name('perencanaan.index');
        Route::post('/perencanaan/budget-items', [RenbangPerencanaanController::class, 'storeBudgetItem'])->name('perencanaan.budget.store');
        Route::delete('/perencanaan/budget-items/{budgetItem}', [RenbangPerencanaanController::class, 'destroyBudgetItem'])->name('perencanaan.budget.destroy');

        Route::post('/roadmaps', [RoadmapController::class, 'store'])->name('roadmaps.store');
        Route::get('/roadmaps/{roadmap}', [RoadmapController::class, 'show'])->name('roadmaps.show');
        Route::put('/roadmaps/{roadmap}/layout', [RoadmapController::class, 'updateLayout'])->name('roadmaps.layout.update');
        Route::post('/roadmaps/{roadmap}/approve', [RoadmapController::class, 'approve'])->name('roadmaps.approve')->middleware('permission:renbang.report.approve');
        Route::get('/roadmaps/{roadmap}/preview', [RoadmapController::class, 'preview'])->name('roadmaps.preview');
        Route::get('/roadmaps/{roadmap}/export-pdf', [RoadmapController::class, 'exportPdf'])->name('roadmaps.export-pdf');
        Route::get('/roadmaps/{roadmap}/export-docx', [RoadmapController::class, 'exportDocx'])->name('roadmaps.export-docx');
        Route::delete('/roadmaps/{roadmap}', [RoadmapController::class, 'destroy'])->name('roadmaps.destroy');
        Route::post('/roadmaps/{roadmap}/items', [RoadmapController::class, 'storeItem'])->name('roadmaps.items.store');
        Route::put('/roadmaps/{roadmap}/items/{item}', [RoadmapController::class, 'updateItem'])->name('roadmaps.items.update');
        Route::delete('/roadmaps/{roadmap}/items/{item}', [RoadmapController::class, 'destroyItem'])->name('roadmaps.items.destroy');

        // 3. MENU EVALUASI & LAPORAN (Data Management, Analytics, Dashboard Builder, Evaluation, Report Studio, Template Library)
        Route::get('/evaluasi', [EvaluationController::class, 'index'])->name('evaluasi.index');
        Route::post('/evaluasi', [EvaluationController::class, 'store'])->name('evaluasi.store');
        Route::post('/evaluasi/{evaluation}/approve', [EvaluationController::class, 'approve'])->name('evaluasi.approve')->middleware('permission:renbang.report.approve');
        Route::delete('/evaluasi/{evaluation}', [EvaluationController::class, 'destroy'])->name('evaluasi.destroy');

        // Data Management & Analytics
        Route::get('/datasets', [DatasetController::class, 'index'])->name('datasets.index');
        Route::post('/datasets', [DatasetController::class, 'store'])->name('datasets.store');
        Route::post('/datasets/sample', [DatasetController::class, 'createSample'])->name('datasets.sample');
        Route::get('/datasets/{dataset}', [DatasetController::class, 'show'])->name('datasets.show');
        Route::post('/datasets/{dataset}/process', [DatasetController::class, 'process'])->name('datasets.process');
        Route::get('/datasets/{dataset}/export-excel', [DatasetController::class, 'exportExcel'])->name('datasets.export-excel');
        Route::delete('/datasets/{dataset}', [DatasetController::class, 'destroy'])->name('datasets.destroy');

        // Custom Dashboard Builder
        Route::get('/dashboards', [DashboardBuilderController::class, 'index'])->name('dashboards.index');
        Route::post('/dashboards', [DashboardBuilderController::class, 'store'])->name('dashboards.store');
        Route::get('/dashboards/{dashboard}', [DashboardBuilderController::class, 'show'])->name('dashboards.show');
        Route::post('/dashboards/{dashboard}/widgets', [DashboardBuilderController::class, 'addWidget'])->name('dashboards.widgets.store');
        Route::delete('/dashboards/{dashboard}/widgets/{widgetId}', [DashboardBuilderController::class, 'removeWidget'])->name('dashboards.widgets.destroy');
        Route::delete('/dashboards/{dashboard}', [DashboardBuilderController::class, 'destroy'])->name('dashboards.destroy');

        // Report Studio & Template Library
        Route::get('/reports', [ReportStudioController::class, 'index'])->name('reports.index');
        Route::get('/reports/create', [ReportStudioController::class, 'create'])->name('reports.create');
        Route::post('/reports', [ReportStudioController::class, 'store'])->name('reports.store');
        Route::get('/reports/{report}/studio', [ReportStudioController::class, 'edit'])->name('reports.edit');
        Route::put('/reports/{report}', [ReportStudioController::class, 'update'])->name('reports.update');
        Route::post('/reports/{report}/approve', [ReportStudioController::class, 'approve'])->name('reports.approve')->middleware('permission:renbang.report.approve');
        Route::get('/reports/{report}/preview', [ReportStudioController::class, 'preview'])->name('reports.preview');
        Route::get('/reports/{report}/export-pdf', [ReportStudioController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::get('/reports/{report}/export-docx', [ReportStudioController::class, 'exportDocx'])->name('reports.export-docx');
        Route::get('/reports/{report}/export-excel', [ReportStudioController::class, 'exportExcel'])->name('reports.export-excel');
        Route::delete('/reports/{report}', [ReportStudioController::class, 'destroy'])->name('reports.destroy');
        Route::post('/templates/{template}/duplicate', [ReportStudioController::class, 'duplicateTemplate'])->name('templates.duplicate');

        // AI Assistant Server-Side Endpoint
        Route::post('/ai/assist', [AiAssistantController::class, 'assist'])->name('ai.assist');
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
