<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapController extends Controller
{
    /**
     * Tampilan rekapitulasi perencanaan dalam bentuk tabel matriks (Readonly untuk Pimpinan & Renbang).
     */
    public function index(Request $request): View
    {
        return view('perencanaan.rekap.index', $this->getRekapData($request, true));
    }

    /**
     * Tampilan format cetak resmi / template PDF rekapitulasi perencanaan.
     */
    public function print(Request $request): View
    {
        return view('perencanaan.rekap.print', $this->getRekapData($request, false));
    }

    /**
     * Export matriks rekapitulasi perencanaan kerja dan anggaran seluruh bidang ke format spreadsheet Excel.
     */
    public function exportExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        $data = $this->getRekapData($request, false);
        $programs = $data['programs'];
        $selectedPeriod = $data['selectedPeriod'];

        $headers = [
            'No',
            'Bidang Pelaksana',
            'Nama Program Kerja',
            'Nama Kegiatan',
            'Jenis',
            'Waktu Pelaksanaan',
            'Kabupaten / Kota',
            'Tempat / Lokasi',
            'Target Peserta',
            'Usulan Anggaran (Rp)',
            'Alokasi NPHD (Rp)',
            'Selisih / Gap (Rp)',
            'Status NPHD',
        ];

        $rows = [];
        $no = 1;

        foreach ($programs as $p) {
            foreach ($p->kegiatans as $k) {
                $usulan = (float) $k->anggaran_usulan;
                $nphd = (float) $k->anggaran_nphd;
                $gap = $usulan - $nphd;
                $statusNphd = $k->is_situasional ? 'SITUASIONAL' : ($nphd > 0 ? 'DEFINITIF' : 'BELUM INPUT');

                $rows[] = [
                    $no++,
                    $p->bidang?->name ?? '-',
                    $p->name,
                    $k->name,
                    $k->is_situasional ? 'Situasional' : 'Reguler',
                    $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-'),
                    $k->kabupaten_nama ?: '-',
                    $k->tempat ?: '-',
                    (int) $k->target_peserta,
                    $usulan,
                    $nphd,
                    $gap,
                    $statusNphd,
                ];
            }
        }

        $columnFormats = [
            8 => 'number',
            9 => 'currency',
            10 => 'currency',
            11 => 'currency',
        ];

        $filename = 'Rekapitulasi_Perencanaan_Kwarda_Jabar_'.($selectedPeriod?->start_year ?? '2026').'.xls';

        return $spreadsheetService->downloadXmlSpreadsheet(
            $filename,
            'Rekapitulasi Perencanaan',
            $headers,
            $rows,
            $columnFormats
        );
    }

    /**
     * Ambil data rekapitulasi perencanaan sesuai parameter filter request.
     *
     * @return array<string, mixed>
     */
    private function getRekapData(Request $request, bool $paginate = false): array
    {
        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();

        // Default periode aktif jika tidak dipilih
        $activePeriod = $periods->firstWhere('is_active', true) ?? $periods->first();
        $selectedPeriodId = $request->query('period_id', $activePeriod?->id);
        $selectedPeriod = $periods->firstWhere('id', $selectedPeriodId);

        $bidangs = Bidang::where('is_active', true)->orderBy('name')->get();
        $selectedBidangId = $request->query('bidang_id');
        $selectedBidang = $bidangs->firstWhere('id', $selectedBidangId);

        $kategori = $request->query('kategori'); // 'all', 'reguler', 'situasional'
        $search = trim((string) $request->query('q', ''));

        $programsQuery = Program::query()
            ->with([
                'bidang',
                'planningPeriod',
                'kegiatans' => function ($query) use ($search, $kategori) {
                    if ($kategori === 'situasional') {
                        $query->where('is_situasional', true);
                    } elseif ($kategori === 'reguler') {
                        $query->where('is_situasional', false);
                    }

                    if (! empty($search)) {
                        $query->where(function ($sub) use ($search) {
                            $sub->where('name', 'like', "%{$search}%")
                                ->orWhere('tempat', 'like', "%{$search}%")
                                ->orWhere('bulan_pelaksanaan', 'like', "%{$search}%");
                        });
                    }

                    $query->with('outputs')->orderBy('id');
                },
            ]);

        if ($selectedPeriodId) {
            $programsQuery->where('planning_period_id', $selectedPeriodId);
        }

        if ($selectedBidangId) {
            $programsQuery->where('bidang_id', $selectedBidangId);
        }

        if (! empty($search)) {
            $programsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('person_in_charge', 'like', "%{$search}%")
                    ->orWhereHas('kegiatans', function ($kQuery) use ($search) {
                        $kQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('tempat', 'like', "%{$search}%")
                            ->orWhere('bulan_pelaksanaan', 'like', "%{$search}%");
                    });
            });
        }

        // Dataset utuh untuk perhitungan metrik eksekutif & grafik analitik
        $allPrograms = (clone $programsQuery)->orderBy('bidang_id')->orderBy('id')->get();

        // Dataset tabel (menggunakan paginasi jika diminta)
        $programs = $paginate
            ? (clone $programsQuery)->orderBy('bidang_id')->orderBy('id')->paginate(10)->withQueryString()
            : $allPrograms;

        // Rekapitulasi Statistik Eksekutif & Analitik Lengkap
        $allKegiatans = $allPrograms->flatMap->kegiatans;
        $totalKegiatan = $allKegiatans->count();
        $totalUsulan = (float) $allKegiatans->sum('anggaran_usulan');
        $totalNphd = (float) $allKegiatans->sum('anggaran_nphd');
        $totalPeserta = (int) $allKegiatans->sum('target_peserta');
        $totalOutputs = (int) $allKegiatans->sum(fn ($k) => $k->outputs->count());
        $totalHasTor = (int) $allKegiatans->filter(fn ($k) => ! empty($k->tor_file))->count();
        $selisihAnggaran = $totalUsulan - $totalNphd;
        $persenNphd = $totalUsulan > 0 ? round(($totalNphd / $totalUsulan) * 100, 1) : 0;
        $rataPeserta = $totalKegiatan > 0 ? (int) round($totalPeserta / $totalKegiatan) : 0;
        $rataAnggaranKegiatan = $totalKegiatan > 0 ? (float) round($totalUsulan / $totalKegiatan) : 0;
        $biayaPerPeserta = $totalPeserta > 0 ? (float) round($totalUsulan / $totalPeserta) : 0;

        $summary = [
            'total_program' => $allPrograms->count(),
            'total_kegiatan' => $totalKegiatan,
            'total_reguler' => $allKegiatans->where('is_situasional', false)->count(),
            'total_situasional' => $allKegiatans->where('is_situasional', true)->count(),
            'total_anggaran_usulan' => $totalUsulan,
            'total_anggaran_nphd' => $totalNphd,
            'total_selisih_anggaran' => $selisihAnggaran,
            'persen_nphd' => $persenNphd,
            'total_peserta' => $totalPeserta,
            'rata_peserta' => $rataPeserta,
            'rata_anggaran_kegiatan' => $rataAnggaranKegiatan,
            'biaya_per_peserta' => $biayaPerPeserta,
            'total_outputs' => $totalOutputs,
            'total_has_tor' => $totalHasTor,
        ];

        // Analitik Per Bidang (Komparasi Usulan & NPHD)
        $groupedByBidang = $allPrograms->groupBy('bidang_id');
        $bidangAnalytics = [];
        foreach ($bidangs as $b) {
            $bPrograms = $groupedByBidang->get($b->id, collect());
            $bKegiatans = $bPrograms->flatMap->kegiatans;
            $bUsulan = (float) $bKegiatans->sum('anggaran_usulan');
            $bNphd = (float) $bKegiatans->sum('anggaran_nphd');
            $bPeserta = (int) $bKegiatans->sum('target_peserta');
            $bPersen = $totalUsulan > 0 ? round(($bUsulan / $totalUsulan) * 100, 1) : 0;

            $cleanShort = preg_replace('/^Bidang\s+/i', '', $b->name);
            if (mb_strlen($cleanShort) > 28) {
                $cleanShort = Str::limit($cleanShort, 26);
            }

            if ($bPrograms->isNotEmpty() || ! $selectedBidangId) {
                $bidangAnalytics[] = [
                    'id' => $b->id,
                    'code' => $b->code,
                    'name' => $b->name,
                    'short_name' => $b->code ?: $cleanShort,
                    'display_name' => $cleanShort,
                    'program_count' => $bPrograms->count(),
                    'kegiatan_count' => $bKegiatans->count(),
                    'anggaran_usulan' => $bUsulan,
                    'anggaran_nphd' => $bNphd,
                    'target_peserta' => $bPeserta,
                    'persentase' => $bPersen,
                ];
            }
        }
        usort($bidangAnalytics, fn ($a, $b) => $b['anggaran_usulan'] <=> $a['anggaran_usulan']);

        // Analitik Distribusi Waktu (Bulan Pelaksanaan)
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $monthlyAnalytics = [];
        foreach ($monthNames as $m) {
            $matching = $allKegiatans->filter(function ($k) use ($m) {
                return ! empty($k->bulan_pelaksanaan) && stripos($k->bulan_pelaksanaan, $m) !== false;
            });
            $monthlyAnalytics[] = [
                'month' => $m,
                'count' => $matching->count(),
                'anggaran' => (float) $matching->sum('anggaran_usulan'),
            ];
        }

        // Analitik Status Verifikasi Program
        $statusAnalytics = [
            'disetujui' => $allPrograms->where('status', 'disetujui')->count(),
            'review' => $allPrograms->whereIn('status', ['review', 'diajukan'])->count(),
            'revisi' => $allPrograms->where('status', 'revisi')->count(),
            'draft' => $allPrograms->whereIn('status', ['draft', 'dalam_pengisian'])->count(),
        ];

        return [
            'programs' => $programs,
            'periods' => $periods,
            'bidangs' => $bidangs,
            'selectedPeriodId' => $selectedPeriodId,
            'selectedPeriod' => $selectedPeriod,
            'selectedBidangId' => $selectedBidangId,
            'selectedBidang' => $selectedBidang,
            'kategori' => $kategori,
            'search' => $search,
            'summary' => $summary,
            'bidangAnalytics' => $bidangAnalytics,
            'monthlyAnalytics' => $monthlyAnalytics,
            'statusAnalytics' => $statusAnalytics,
        ];
    }
}
