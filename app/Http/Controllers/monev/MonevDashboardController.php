<?php

namespace App\Http\Controllers\monev;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonevDashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Monitoring dan Evaluasi (Pelaporan Realisasi).
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Dapatkan periode aktif
        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();
        $selectedPeriodId = $request->query('period_id', $periods->where('is_active', true)->first()?->id ?? $periods->first()?->id);
        $activePeriod = $periods->firstWhere('id', (int) $selectedPeriodId) ?? $periods->first();

        // 2. Dapatkan bidang yang dapat diakses user
        $accessibleBidangs = $user->accessibleBidangs();
        $selectedBidangId = $request->query('bidang_id');

        // 3. Query Program & Kegiatan pada periode terpilih
        $programsQuery = Program::with(['bidang', 'kegiatans.outputs', 'kegiatans.lokasis', 'kegiatans.laporan.photos'])
            ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id));

        // Jika user dibatasi bidang (bukan admin/renbang/pimpinan)
        if (! $user->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda'])) {
            $programsQuery->whereIn('bidang_id', $accessibleBidangs->pluck('id'));
        } elseif ($selectedBidangId) {
            $programsQuery->where('bidang_id', (int) $selectedBidangId);
        }

        $programs = $programsQuery->get();

        // Kumpulkan seluruh kegiatan
        $allKegiatans = $programs->flatMap->kegiatans;

        // Filter status pelaporan dari query param jika ada
        $filterStatus = $request->query('status'); // 'wajib_lapor', 'sudah_lapor'

        // 4. Hitung Statistik Ringkasan Monev
        $totalKegiatan = $allKegiatans->count();
        $reportedKegiatans = $allKegiatans->filter(fn ($k) => $k->laporan !== null);
        $pendingKegiatans = $allKegiatans->filter(fn ($k) => $k->laporan === null);

        $totalSudahLapor = $reportedKegiatans->count();
        $totalBelumLapor = $pendingKegiatans->count();
        $persentaseLapor = $totalKegiatan > 0 ? round(($totalSudahLapor / $totalKegiatan) * 100, 1) : 0;

        // Hitung Keuangan (Rencana vs Realisasi)
        $totalAnggaranRencana = (float) $allKegiatans->sum('anggaran_usulan');
        $totalAnggaranNphd = (float) $allKegiatans->sum('anggaran_nphd');
        $totalRealisasiAnggaran = (float) $reportedKegiatans->sum(fn ($k) => (float) $k->laporan->realisasi_anggaran);
        $persentasePenyerapan = $totalAnggaranRencana > 0 ? round(($totalRealisasiAnggaran / $totalAnggaranRencana) * 100, 1) : 0;
        $totalSisaEfisiensi = $totalAnggaranRencana - $totalRealisasiAnggaran;

        // Hitung Peserta (Target vs Realisasi)
        $totalTargetPeserta = (int) $allKegiatans->sum('target_peserta');
        $totalRealisasiPeserta = (int) $reportedKegiatans->sum(fn ($k) => (int) $k->laporan->realisasi_peserta);
        $persentasePeserta = $totalTargetPeserta > 0 ? round(($totalRealisasiPeserta / $totalTargetPeserta) * 100, 1) : 0;

        // 5. Matriks per Bidang
        $allBidangs = Bidang::where('is_active', true)->get();
        $bidangMatrix = $allBidangs->map(function ($b) use ($activePeriod) {
            $progs = Program::where('bidang_id', $b->id)
                ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id))
                ->with(['kegiatans.laporan'])
                ->get();

            $kegs = $progs->flatMap->kegiatans;
            $kegsCount = $kegs->count();
            $reportedCount = $kegs->filter(fn ($k) => $k->laporan !== null)->count();
            $rencanaAnggaran = (float) $kegs->sum('anggaran_usulan');
            $realisasiAnggaran = (float) $kegs->filter(fn ($k) => $k->laporan !== null)->sum(fn ($k) => (float) $k->laporan->realisasi_anggaran);

            return [
                'bidang' => $b,
                'programs_count' => $progs->count(),
                'kegiatans_count' => $kegsCount,
                'reported_count' => $reportedCount,
                'pending_count' => $kegsCount - $reportedCount,
                'progress_percent' => $kegsCount > 0 ? round(($reportedCount / $kegsCount) * 100) : 0,
                'rencana_anggaran' => $rencanaAnggaran,
                'realisasi_anggaran' => $realisasiAnggaran,
                'penyerapan_percent' => $rencanaAnggaran > 0 ? round(($realisasiAnggaran / $rencanaAnggaran) * 100, 1) : 0,
            ];
        });

        // 6. Filter daftar kegiatan untuk tabel tampilan
        $displayedKegiatans = $allKegiatans->when($filterStatus === 'sudah_lapor', function ($collection) {
            return $collection->filter(fn ($k) => $k->laporan !== null);
        })->when($filterStatus === 'wajib_lapor', function ($collection) {
            return $collection->filter(fn ($k) => $k->laporan === null);
        });

        // Cek status fase Monev pada periode aktif
        $isMonevPhaseActive = $activePeriod ? $activePeriod->isMonevOpen() : false;

        return view('monev.index', compact(
            'periods',
            'activePeriod',
            'accessibleBidangs',
            'selectedPeriodId',
            'selectedBidangId',
            'filterStatus',
            'totalKegiatan',
            'totalSudahLapor',
            'totalBelumLapor',
            'persentaseLapor',
            'totalAnggaranRencana',
            'totalAnggaranNphd',
            'totalRealisasiAnggaran',
            'persentasePenyerapan',
            'totalSisaEfisiensi',
            'totalTargetPeserta',
            'totalRealisasiPeserta',
            'persentasePeserta',
            'bidangMatrix',
            'displayedKegiatans',
            'isMonevPhaseActive'
        ));
    }

    /**
     * Unduh template file Excel untuk input Pelaporan Monev & Realisasi Kegiatan.
     */
    public function downloadTemplate(ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        $headers = [
            'ID Kegiatan (Opsional)',
            'Nama Kegiatan',
            'Tanggal Mulai (YYYY-MM-DD)',
            'Tanggal Selesai (YYYY-MM-DD)',
            'Waktu Pelaksanaan',
            'Tempat Realisasi',
            'Realisasi Anggaran (Rp)',
            'Sumber Anggaran',
            'Realisasi Peserta (Orang)',
            'Deskripsi Hasil & Capaian',
            'Kendala & Hambatan',
            'Solusi & Tindak Lanjut',
        ];

        $sampleRows = [
            [
                '',
                'Jambore Daerah Penggalang Jabar 2026',
                '2026-06-20',
                '2026-06-25',
                '20-25 Juni 2026',
                'Bumi Perkemahan Kiara Payung, Sumedang',
                98500000,
                'Hibah NPHD Pemprov Jabar',
                1950,
                'Kegiatan terlaksana dengan sukses dan diikuti oleh 27 Kwarcab se-Jawa Barat dengan antusiasme sangat tinggi.',
                'Kondisi cuaca hujan pada hari kedua di lokasi perkemahan.',
                'Optimalisasi tenda serbaguna dan koordinasi intensif bersama BPBD serta panitia medis.',
            ],
            [
                '',
                'Rapat Koordinasi Pimpinan Kontingen Cabang se-Jawa Barat',
                '2026-04-12',
                '2026-04-12',
                '12 April 2026',
                'Gedung Kwarda Jawa Barat, Jl. Cikutra',
                14500000,
                'Hibah NPHD Pemprov Jabar',
                54,
                'Disepakati teknis alur pendaftaran kontingen dan kuota per kemah cabang.',
                'Tidak ada kendala berarti.',
                'Tindak lanjut sosialisasi petunjuk teknis ke masing-masing Kwarcab.',
            ],
        ];

        $columnFormats = [
            6 => 'currency',
            8 => 'number',
        ];

        return $spreadsheetService->downloadXmlSpreadsheet(
            'Template_Pelaporan_Monev_Kwarda_Jabar.xls',
            'Template Monev',
            $headers,
            $sampleRows,
            $columnFormats
        );
    }

    /**
     * Export data monitoring dan evaluasi realisasi kegiatan ke format spreadsheet Excel.
     */
    public function exportExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $accessibleBidangs = $user->accessibleBidangs();

        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();
        $selectedPeriodId = $request->query('period_id', $periods->where('is_active', true)->first()?->id ?? $periods->first()?->id);
        $activePeriod = $periods->firstWhere('id', (int) $selectedPeriodId) ?? $periods->first();

        $selectedBidangId = $request->query('bidang_id');

        $programsQuery = Program::with(['bidang', 'kegiatans.outputs', 'kegiatans.lokasis', 'kegiatans.laporan'])
            ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id));

        if (! $user->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda'])) {
            $programsQuery->whereIn('bidang_id', $accessibleBidangs->pluck('id'));
        } elseif ($selectedBidangId) {
            $programsQuery->where('bidang_id', (int) $selectedBidangId);
        }

        $programs = $programsQuery->get();
        $allKegiatans = $programs->flatMap->kegiatans;

        $headers = [
            'No',
            'Bidang Pelaksana',
            'Nama Program Kerja',
            'Nama Kegiatan',
            'Kabupaten / Kota',
            'Waktu Rencana',
            'Target Anggaran (Rp)',
            'Realisasi Anggaran (Rp)',
            'Persentase Serapan (%)',
            'Target Peserta',
            'Realisasi Peserta',
            'Status Laporan',
            'Tanggal Dilaporkan',
            'Deskripsi Capaian & Hasil',
        ];

        $rows = [];
        $no = 1;
        foreach ($allKegiatans as $k) {
            $laporan = $k->laporan;
            $targetAnggaran = (float) ($k->anggaran_nphd > 0 ? $k->anggaran_nphd : $k->anggaran_usulan);
            $realisasiAnggaran = $laporan ? (float) $laporan->realisasi_anggaran : 0.0;
            $persenSerapan = $targetAnggaran > 0 ? round(($realisasiAnggaran / $targetAnggaran) * 100, 1) : 0.0;
            $statusLaporan = $laporan ? 'SUDAH LAPOR' : 'WAJIB LAPOR';
            $tglLapor = $laporan && $laporan->reported_at ? $laporan->reported_at->format('d/m/Y H:i') : '-';

            $kabupatenDisplay = $k->lokasis->isNotEmpty()
                ? $k->lokasis->pluck('kabupaten_nama')->filter()->unique()->implode(', ')
                : ($k->kabupaten_nama ?: '-');

            $rows[] = [
                $no++,
                $k->program?->bidang?->name ?? '-',
                $k->program?->name ?? '-',
                $k->name,
                $kabupatenDisplay,
                $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-'),
                $targetAnggaran,
                $realisasiAnggaran,
                $persenSerapan,
                (int) $k->target_peserta,
                $laporan ? (int) $laporan->realisasi_peserta : 0,
                $statusLaporan,
                $tglLapor,
                $laporan?->deskripsi_hasil ?: '-',
            ];
        }

        $columnFormats = [
            6 => 'currency',
            7 => 'currency',
            8 => 'number',
            9 => 'number',
            10 => 'number',
        ];

        $filename = 'Rekapitulasi_Monev_Realisasi_Kwarda_Jabar_'.($activePeriod?->start_year ?? '2026').'.xls';

        return $spreadsheetService->downloadXmlSpreadsheet(
            $filename,
            'Data Monev Realisasi',
            $headers,
            $rows,
            $columnFormats
        );
    }
}
