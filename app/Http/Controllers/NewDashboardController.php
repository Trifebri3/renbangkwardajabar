<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NewDashboardController extends Controller
{
    /**
     * Tampilkan halaman New Dashboard yang memadukan menu Perencanaan, Monitoring, dan Evaluasi Laporan.
     */
    public function index(Request $request): View
    {
        $data = $this->prepareDashboardData($request);

        return view('new-dashboard.index', $data);
    }

    /**
     * Tampilan cetak / Export PDF resmi untuk Perencanaan, Monitoring, & Evaluasi Laporan.
     */
    public function exportPdf(Request $request): View
    {
        $data = $this->prepareDashboardData($request);

        return view('new-dashboard.export-pdf', $data);
    }

    /**
     * Siapkan dan hitung metrik statistik data perencanaan, monitoring, dan evaluasi laporan.
     *
     * @return array<string, mixed>
     */
    protected function prepareDashboardData(Request $request): array
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Data Periode Perencanaan
        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();
        $selectedPeriodId = $request->query('period_id', $periods->where('is_active', true)->first()?->id ?? $periods->first()?->id);
        $activePeriod = $periods->firstWhere('id', (int) $selectedPeriodId) ?? $periods->first();

        // 2. Data Bidang yang dapat diakses pengguna
        $accessibleBidangs = $user->accessibleBidangs();
        $selectedBidangId = $request->query('bidang_id');

        // 3. Tab aktif: 'perencanaan', 'monitoring', atau 'evaluasi'
        $activeTab = $request->query('tab', 'monitoring');
        if (! in_array($activeTab, ['perencanaan', 'monitoring', 'evaluasi'], true)) {
            $activeTab = 'monitoring';
        }

        // 4. Query Program dan Kegiatan beserta relasinya
        $programsQuery = Program::with([
            'bidang',
            'kegiatans.outputs',
            'kegiatans.lokasis',
            'kegiatans.laporan.photos',
            'kegiatans.laporan.user',
        ])->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id));

        // Pembatasan hak akses bidang
        if (! $user->canAccessAllBidangs()) {
            $programsQuery->whereIn('bidang_id', $user->accessibleBidangIds());
        } elseif ($selectedBidangId) {
            $programsQuery->where('bidang_id', (int) $selectedBidangId);
        }

        $programs = $programsQuery->get();
        $allKegiatans = $programs->flatMap->kegiatans;

        // 5. Filter Pencarian dan Status
        $search = trim((string) $request->query('search', ''));
        $filterStatus = $request->query('status'); // 'sudah_lapor', 'belum_lapor', 'situasional', 'reguler'

        // 6. Hitung Statistik Ringkasan Perencanaan & Monitoring
        $totalProgram = $programs->count();
        $totalKegiatan = $allKegiatans->count();
        $totalReguler = $allKegiatans->where('is_situasional', false)->count();
        $totalSituasional = $allKegiatans->where('is_situasional', true)->count();

        $reportedKegiatans = $allKegiatans->filter(fn (Kegiatan $k) => $k->laporan !== null);
        $pendingKegiatans = $allKegiatans->filter(fn (Kegiatan $k) => $k->laporan === null);

        $totalSudahLapor = $reportedKegiatans->count();
        $totalBelumLapor = $pendingKegiatans->count();
        $persentaseLapor = $totalKegiatan > 0 ? round(($totalSudahLapor / $totalKegiatan) * 100, 1) : 0;

        // Anggaran: Usulan vs NPHD vs Realisasi
        $totalAnggaranUsulan = (float) $allKegiatans->sum('anggaran_usulan');
        $totalAnggaranNphd = (float) $allKegiatans->sum('anggaran_nphd');
        $totalSelisihAnggaran = $totalAnggaranUsulan - $totalAnggaranNphd;
        $totalRealisasiAnggaran = (float) $reportedKegiatans->sum(fn (Kegiatan $k) => (float) ($k->laporan?->realisasi_anggaran ?? 0));
        $persentasePenyerapan = $totalAnggaranUsulan > 0 ? round(($totalRealisasiAnggaran / $totalAnggaranUsulan) * 100, 1) : 0;
        $totalSisaAnggaran = $totalAnggaranUsulan - $totalRealisasiAnggaran;

        // Peserta: Target vs Realisasi
        $totalTargetPeserta = (int) $allKegiatans->sum('target_peserta');
        $totalRealisasiPeserta = (int) $reportedKegiatans->sum(fn (Kegiatan $k) => (int) ($k->laporan?->realisasi_peserta ?? 0));
        $persentasePeserta = $totalTargetPeserta > 0 ? round(($totalRealisasiPeserta / $totalTargetPeserta) * 100, 1) : 0;

        // Metrik khusus Perencanaan
        $totalOutputIndicators = (int) $allKegiatans->sum(fn (Kegiatan $k) => $k->outputs->count());
        $programStatusStats = [
            'disetujui' => $programs->where('status', 'disetujui')->count(),
            'review' => $programs->where('status', 'review')->count(),
            'revisi' => $programs->where('status', 'revisi')->count(),
            'draft' => $programs->where('status', 'draft')->count(),
        ];
        $kegiatanNphdStats = [
            'definitif' => $allKegiatans->filter(fn (Kegiatan $k) => ! $k->is_situasional && (float) $k->anggaran_nphd > 0)->count(),
            'belum_input' => $allKegiatans->filter(fn (Kegiatan $k) => ! $k->is_situasional && ((float) $k->anggaran_nphd <= 0 || empty($k->anggaran_nphd)))->count(),
            'situasional' => $allKegiatans->where('is_situasional', true)->count(),
        ];

        // 7. Matriks Progres per Bidang
        $allBidangs = $user->canAccessAllBidangs()
            ? Bidang::where('is_active', true)->orderBy('name')->get()
            : $accessibleBidangs;

        $bidangMatrix = $allBidangs->map(function (Bidang $b) use ($activePeriod) {
            $progs = Program::where('bidang_id', $b->id)
                ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id))
                ->with(['kegiatans.laporan'])
                ->get();

            $kegs = $progs->flatMap->kegiatans;
            $kegsCount = $kegs->count();
            $reportedCount = $kegs->filter(fn (Kegiatan $k) => $k->laporan !== null)->count();
            $rencanaAnggaran = (float) $kegs->sum('anggaran_usulan');
            $alokasiNphd = (float) $kegs->sum('anggaran_nphd');
            $selisihAnggaran = $rencanaAnggaran - $alokasiNphd;
            $realisasiAnggaran = (float) $kegs->filter(fn (Kegiatan $k) => $k->laporan !== null)->sum(fn (Kegiatan $k) => (float) ($k->laporan?->realisasi_anggaran ?? 0));

            return [
                'bidang' => $b,
                'programs_count' => $progs->count(),
                'kegiatans_count' => $kegsCount,
                'reported_count' => $reportedCount,
                'pending_count' => $kegsCount - $reportedCount,
                'progress_percent' => $kegsCount > 0 ? round(($reportedCount / $kegsCount) * 100) : 0,
                'rencana_anggaran' => $rencanaAnggaran,
                'alokasi_nphd' => $alokasiNphd,
                'selisih_anggaran' => $selisihAnggaran,
                'realisasi_anggaran' => $realisasiAnggaran,
                'penyerapan_percent' => $rencanaAnggaran > 0 ? round(($realisasiAnggaran / $rencanaAnggaran) * 100, 1) : 0,
            ];
        });

        // 8. Terapkan filter pada kumpulan kegiatan yang ditampilkan
        $filteredKegiatans = $allKegiatans;

        if ($search !== '') {
            $searchLower = strtolower($search);
            $filteredKegiatans = $filteredKegiatans->filter(function (Kegiatan $k) use ($searchLower) {
                return str_contains(strtolower($k->name), $searchLower)
                    || str_contains(strtolower($k->program->name ?? ''), $searchLower)
                    || str_contains(strtolower($k->program->bidang->name ?? ''), $searchLower)
                    || str_contains(strtolower($k->tempat ?? ''), $searchLower)
                    || str_contains(strtolower($k->kabupaten_nama ?? ''), $searchLower);
            });
        }

        if ($filterStatus === 'sudah_lapor') {
            $filteredKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => $k->laporan !== null);
        } elseif ($filterStatus === 'belum_lapor') {
            $filteredKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => $k->laporan === null);
        } elseif ($filterStatus === 'situasional') {
            $filteredKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => $k->is_situasional);
        } elseif ($filterStatus === 'reguler') {
            $filteredKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => ! $k->is_situasional);
        }

        // Pisahkan daftar untuk tab Perencanaan, Monitoring, dan Evaluasi Laporan
        $perencanaanKegiatans = $filteredKegiatans->values();
        $monitoringKegiatans = $filteredKegiatans->values();
        $evaluasiKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => $k->laporan !== null)->values();
        $belumLaporKegiatans = $filteredKegiatans->filter(fn (Kegiatan $k) => $k->laporan === null)->values();

        // Status fase perencanaan & monev
        $isSubmissionPhaseActive = $activePeriod ? $activePeriod->isSubmissionOpen() : false;
        $isNphdPhaseActive = $activePeriod ? $activePeriod->isNphdPhaseActive() : false;
        $isTargetPhaseActive = $activePeriod ? $activePeriod->isTargetPhaseActive() : false;
        $isMonevPhaseActive = $activePeriod ? $activePeriod->isMonevOpen() : false;

        // Ekspor PDF jenis dokumen
        $exportType = $request->query('type', $activeTab);

        return compact(
            'periods',
            'activePeriod',
            'accessibleBidangs',
            'selectedPeriodId',
            'selectedBidangId',
            'activeTab',
            'search',
            'filterStatus',
            'totalProgram',
            'totalKegiatan',
            'totalReguler',
            'totalSituasional',
            'totalSudahLapor',
            'totalBelumLapor',
            'persentaseLapor',
            'totalAnggaranUsulan',
            'totalAnggaranNphd',
            'totalSelisihAnggaran',
            'totalRealisasiAnggaran',
            'persentasePenyerapan',
            'totalSisaAnggaran',
            'totalTargetPeserta',
            'totalRealisasiPeserta',
            'persentasePeserta',
            'totalOutputIndicators',
            'programStatusStats',
            'kegiatanNphdStats',
            'bidangMatrix',
            'programs',
            'perencanaanKegiatans',
            'monitoringKegiatans',
            'evaluasiKegiatans',
            'belumLaporKegiatans',
            'isSubmissionPhaseActive',
            'isNphdPhaseActive',
            'isTargetPhaseActive',
            'isMonevPhaseActive',
            'exportType'
        );
    }
}
