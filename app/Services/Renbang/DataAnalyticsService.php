<?php

namespace App\Services\Renbang;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangDataset;
use App\Models\RenbangEvaluation;
use App\Models\RenbangMonitoringNote;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;

class DataAnalyticsService
{
    public function __construct(
        protected ExcelSpreadsheetService $spreadsheetService
    ) {}

    /**
     * Jalankan analisis komprehensif pada dataset (Deskriptif, Komparatif, Tren, Korelasi, Proyeksi, Geografis).
     *
     * @param  list<string>  $columns
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    public function analyzeDataset(array $columns, array $rows): array
    {
        $rowCount = count($rows);
        if ($rowCount === 0 || empty($columns)) {
            return [
                'row_count' => 0,
                'numeric_stats' => [],
                'categorical_stats' => [],
                'correlations' => [],
                'trends' => [],
                'geographic' => [],
                'insights' => ['Dataset kosong — unggah atau tambahkan data terlebih dahulu untuk menghasilkan analisis.'],
                'limitations' => ['Data tidak mencukupi untuk analisis statistik maupun prediktif.'],
            ];
        }

        $numericSeries = [];
        $categoricalSeries = [];

        foreach ($columns as $col) {
            $nums = [];
            $texts = [];
            foreach ($rows as $idx => $row) {
                $val = $row[$col] ?? null;
                if ($val === null || $val === '') {
                    continue;
                }
                if (is_numeric($val) || (is_string($val) && preg_match('/^(Rp\s*)?-?\d[\d.,]*%?$/i', trim($val)))) {
                    $nums[$idx] = $this->spreadsheetService->cleanNumber($val);
                } else {
                    $texts[$idx] = trim((string) $val);
                }
            }

            if (count($nums) >= max(1, (int) floor($rowCount * 0.6))) {
                $numericSeries[$col] = $nums;
            } elseif (count($texts) > 0) {
                $categoricalSeries[$col] = $texts;
            }
        }

        // 1. Descriptive Analytics
        $numericStats = [];
        foreach ($numericSeries as $col => $series) {
            $vals = array_values($series);
            sort($vals);
            $n = count($vals);
            $sum = array_sum($vals);
            $mean = $n > 0 ? $sum / $n : 0.0;
            $median = $n % 2 === 1
                ? $vals[(int) floor($n / 2)]
                : ($vals[($n / 2) - 1] + $vals[$n / 2]) / 2;

            $variance = 0.0;
            foreach ($vals as $v) {
                $variance += ($v - $mean) ** 2;
            }
            $stdDev = $n > 1 ? sqrt($variance / ($n - 1)) : 0.0;

            $numericStats[$col] = [
                'count' => $n,
                'sum' => round($sum, 2),
                'mean' => round($mean, 2),
                'median' => round($median, 2),
                'min' => round($vals[0], 2),
                'max' => round($vals[$n - 1], 2),
                'std_dev' => round($stdDev, 2),
            ];
        }

        // 2. Categorical & Comparative Analytics
        $categoricalStats = [];
        $firstNumericCol = array_key_first($numericSeries);
        foreach ($categoricalSeries as $col => $series) {
            $counts = [];
            $sums = [];
            foreach ($series as $rowIdx => $label) {
                $counts[$label] = ($counts[$label] ?? 0) + 1;
                if ($firstNumericCol !== null && isset($numericSeries[$firstNumericCol][$rowIdx])) {
                    $sums[$label] = ($sums[$label] ?? 0.0) + $numericSeries[$firstNumericCol][$rowIdx];
                }
            }
            arsort($counts);
            $top = array_slice($counts, 0, 10, true);
            $breakdown = [];
            foreach ($top as $label => $cnt) {
                $breakdown[] = [
                    'label' => $label,
                    'count' => $cnt,
                    'share_percent' => round(($cnt / $rowCount) * 100, 1),
                    'metric_sum' => isset($sums[$label]) ? round($sums[$label], 2) : null,
                ];
            }

            $categoricalStats[$col] = [
                'unique_count' => count($counts),
                'metric_column' => $firstNumericCol,
                'top_categories' => $breakdown,
            ];
        }

        // 3. Trend & Predictive Linear Regression (bila >= 3 baris numerik)
        $trends = [];
        $limitations = [];
        foreach ($numericSeries as $col => $series) {
            $vals = array_values($series);
            $n = count($vals);
            if ($n < 3) {
                continue;
            }
            $first = $vals[0];
            $last = $vals[$n - 1];
            $growthPct = abs($first) > 0.0001 ? round((($last - $first) / abs($first)) * 100, 1) : null;

            // Simple linear regression y = a + b*x
            $sumX = 0.0;
            $sumY = 0.0;
            $sumXY = 0.0;
            $sumX2 = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $x = (float) ($i + 1);
                $y = (float) $vals[$i];
                $sumX += $x;
                $sumY += $y;
                $sumXY += $x * $y;
                $sumX2 += $x * $x;
            }
            $denom = ($n * $sumX2) - ($sumX * $sumX);
            $slope = abs($denom) > 0.0001 ? (($n * $sumXY) - ($sumX * $sumY)) / $denom : 0.0;
            $intercept = ($sumY - ($slope * $sumX)) / $n;
            $nextForecast = round($intercept + ($slope * ($n + 1)), 2);

            $trends[$col] = [
                'direction' => $slope > 0.01 ? 'naik' : ($slope < -0.01 ? 'turun' : 'stabil'),
                'slope' => round($slope, 3),
                'growth_percent' => $growthPct,
                'next_period_forecast' => $nextForecast,
                'series' => array_slice($vals, 0, 24),
            ];
        }

        if (empty($trends)) {
            $limitations[] = 'Jumlah baris numerik kurang dari 3 titik sehingga analisis tren dan proyeksi belum dapat dihitung.';
        }

        // 4. Correlation Analysis (Pearson r)
        $correlations = [];
        $numKeys = array_keys($numericSeries);
        if (count($numKeys) >= 2 && $rowCount >= 3) {
            for ($i = 0; $i < count($numKeys); $i++) {
                for ($j = $i + 1; $j < count($numKeys); $j++) {
                    $colA = $numKeys[$i];
                    $colB = $numKeys[$j];
                    $r = $this->pearsonCorrelation($numericSeries[$colA], $numericSeries[$colB]);
                    if ($r !== null) {
                        $absR = abs($r);
                        $strength = $absR >= 0.7 ? 'kuat' : ($absR >= 0.4 ? 'sedang' : 'lemah');
                        $correlations[] = [
                            'var_a' => $colA,
                            'var_b' => $colB,
                            'coefficient' => round($r, 3),
                            'strength' => $strength,
                            'direction' => $r >= 0 ? 'positif' : 'negatif',
                        ];
                    }
                }
            }
        } else {
            $limitations[] = 'Diperlukan minimal 2 variabel numerik dan 3 baris data untuk analisis korelasi.';
        }

        // 5. Geographic Analysis (Jawa Barat Kabupaten/Kota)
        $geographic = [];
        foreach ($categoricalSeries as $col => $series) {
            $geoHits = [];
            foreach ($series as $rowIdx => $val) {
                $resolved = $this->spreadsheetService->resolveKabupaten($val);
                if ($resolved !== null) {
                    $name = $resolved['nama'];
                    if (! isset($geoHits[$name])) {
                        $geoHits[$name] = ['kabupaten' => $name, 'count' => 0, 'metric_sum' => 0.0];
                    }
                    $geoHits[$name]['count']++;
                    if ($firstNumericCol !== null && isset($numericSeries[$firstNumericCol][$rowIdx])) {
                        $geoHits[$name]['metric_sum'] += $numericSeries[$firstNumericCol][$rowIdx];
                    }
                }
            }
            if (! empty($geoHits)) {
                uasort($geoHits, fn (array $a, array $b): int => $b['count'] <=> $a['count']);
                $geographic = [
                    'column' => $col,
                    'metric_column' => $firstNumericCol,
                    'regions' => array_values($geoHits),
                ];
                break;
            }
        }

        // 6. Insight Terstruktur Otomatis (100% berbasis angka aktual)
        $insights = [];
        $insights[] = "Dataset terdiri dari {$rowCount} baris data dan ".count($columns).' kolom ('.count($numericStats).' numerik, '.count($categoricalStats).' kategorikal).';

        foreach (array_slice($numericStats, 0, 3, true) as $col => $stat) {
            $insights[] = "Variabel \"{$col}\" memiliki total ".number_format($stat['sum'], 2, ',', '.').', rata-rata '.number_format($stat['mean'], 2, ',', '.').', rentang '.number_format($stat['min'], 2, ',', '.').' hingga '.number_format($stat['max'], 2, ',', '.').'.';
        }

        foreach (array_slice($trends, 0, 2, true) as $col => $tr) {
            $growthLabel = $tr['growth_percent'] !== null ? " ({$tr['growth_percent']}%)" : '';
            $insights[] = "Tren \"{$col}\" menunjukkan arah {$tr['direction']}{$growthLabel} dengan proyeksi periode berikutnya sebesar ".number_format($tr['next_period_forecast'], 2, ',', '.').'.';
        }

        if (! empty($correlations)) {
            $topCorr = $correlations[0];
            $insights[] = "Korelasi antara \"{$topCorr['var_a']}\" dan \"{$topCorr['var_b']}\" bersifat {$topCorr['strength']} {$topCorr['direction']} (r = {$topCorr['coefficient']}).";
        }

        return [
            'row_count' => $rowCount,
            'numeric_stats' => $numericStats,
            'categorical_stats' => $categoricalStats,
            'correlations' => $correlations,
            'trends' => $trends,
            'geographic' => $geographic,
            'insights' => $insights,
            'limitations' => $limitations,
        ];
    }

    /**
     * Hitung metrik aktual sistem RENBANG (Program, Kegiatan, Anggaran, Peserta, Dataset, Evaluasi).
     *
     * @return array<string, mixed>
     */
    public function computeWorkspaceSnapshot(?PlanningPeriod $period, User $user, ?int $bidangId = null, ?string $wilayah = null, ?int $programId = null): array
    {
        $accessibleBidangs = $user->accessibleBidangs();

        $programsQuery = Program::with([
            'bidang',
            'planningPeriod',
            'kegiatans.outputs',
            'kegiatans.outcomes',
            'kegiatans.lokasis',
            'kegiatans.laporan.photos',
        ])->when($period, fn ($q) => $q->where('planning_period_id', $period->id));

        if (! $user->canAccessAllBidangs()) {
            $programsQuery->whereIn('bidang_id', $user->accessibleBidangIds());
        } elseif ($bidangId) {
            $programsQuery->where('bidang_id', $bidangId);
        }

        if ($programId) {
            $programsQuery->where('id', $programId);
        }

        $programs = $programsQuery->orderBy('name')->get();
        $kegiatans = $programs->flatMap->kegiatans;

        if ($wilayah) {
            $wilayahLower = strtolower($wilayah);
            $kegiatans = $kegiatans->filter(fn (Kegiatan $k): bool => str_contains(strtolower((string) $k->kabupaten_nama), $wilayahLower)
                || str_contains(strtolower((string) $k->tempat), $wilayahLower)
            )->values();
        }

        $totalProgram = $programs->count();
        $totalKegiatan = $kegiatans->count();
        $reported = $kegiatans->filter(fn (Kegiatan $k): bool => $k->laporan !== null);
        $unreported = $kegiatans->filter(fn (Kegiatan $k): bool => $k->laporan === null);

        $totalUsulan = (float) $kegiatans->sum('anggaran_usulan');
        $totalNphd = (float) $kegiatans->sum('anggaran_nphd');
        $totalRealisasi = (float) $reported->sum(fn (Kegiatan $k): float => (float) ($k->laporan?->realisasi_anggaran ?? 0));
        $baseAnggaran = $totalNphd > 0 ? $totalNphd : $totalUsulan;
        $persenPenyerapan = $baseAnggaran > 0 ? round(($totalRealisasi / $baseAnggaran) * 100, 1) : 0.0;
        $sisaAnggaran = max(0.0, $baseAnggaran - $totalRealisasi);

        $targetPeserta = (int) $kegiatans->sum('target_peserta');
        $realisasiPeserta = (int) $reported->sum(fn (Kegiatan $k): int => (int) ($k->laporan?->realisasi_peserta ?? 0));
        $persenPeserta = $targetPeserta > 0 ? round(($realisasiPeserta / $targetPeserta) * 100, 1) : 0.0;
        $persenProgres = $totalKegiatan > 0 ? round(($reported->count() / $totalKegiatan) * 100, 1) : 0.0;

        // Perbandingan per Bidang
        $bidangComparison = $accessibleBidangs->map(function (Bidang $bidang) use ($programs): array {
            $bProgs = $programs->where('bidang_id', $bidang->id);
            $bKegs = $bProgs->flatMap->kegiatans;
            $bRep = $bKegs->filter(fn (Kegiatan $k): bool => $k->laporan !== null);
            $usulan = (float) $bKegs->sum('anggaran_usulan');
            $nphd = (float) $bKegs->sum('anggaran_nphd');
            $realisasi = (float) $bRep->sum(fn (Kegiatan $k): float => (float) ($k->laporan?->realisasi_anggaran ?? 0));
            $base = $nphd > 0 ? $nphd : $usulan;

            return [
                'bidang_id' => $bidang->id,
                'code' => $bidang->code,
                'name' => $bidang->name,
                'programs_count' => $bProgs->count(),
                'kegiatans_count' => $bKegs->count(),
                'reported_count' => $bRep->count(),
                'progres_percent' => $bKegs->count() > 0 ? round(($bRep->count() / $bKegs->count()) * 100, 1) : 0.0,
                'usulan' => $usulan,
                'nphd' => $nphd,
                'realisasi' => $realisasi,
                'serapan_percent' => $base > 0 ? round(($realisasi / $base) * 100, 1) : 0.0,
            ];
        })->values();

        // Monitoring Data Summary
        $datasetsQuery = RenbangDataset::query();
        if (! $user->canAccessAllBidangs()) {
            $bidangIds = $user->accessibleBidangIds();
            $datasetsQuery->where(function ($q) use ($bidangIds, $user): void {
                $q->whereIn('bidang_id', $bidangIds)
                    ->orWhere('access_level', 'internal')
                    ->orWhere('access_level', 'public')
                    ->orWhere('created_by', $user->id);
            });
        }
        $datasets = $datasetsQuery->get();

        $dataMetrics = [
            'total_datasets' => $datasets->count(),
            'total_rows' => (int) $datasets->sum('row_count'),
            'incomplete_count' => (int) $datasets->sum('missing_count'),
            'unvalidated_datasets' => $datasets->where('status', 'raw')->count(),
            'duplicate_rows' => (int) $datasets->sum('duplicate_count'),
            'avg_quality_score' => $datasets->count() > 0 ? round((float) $datasets->avg('quality_score'), 1) : 0.0,
        ];

        // Perbandingan antar periode
        $periodComparison = PlanningPeriod::orderBy('start_year')->get()->map(function (PlanningPeriod $p): array {
            $kegs = Kegiatan::whereHas('program', fn ($q) => $q->where('planning_period_id', $p->id))
                ->with('laporan')
                ->get();
            $rep = $kegs->filter(fn (Kegiatan $k): bool => $k->laporan !== null);

            return [
                'period' => $p->name,
                'kegiatan_count' => $kegs->count(),
                'reported_count' => $rep->count(),
                'usulan' => (float) $kegs->sum('anggaran_usulan'),
                'realisasi' => (float) $rep->sum(fn (Kegiatan $k): float => (float) ($k->laporan?->realisasi_anggaran ?? 0)),
            ];
        })->values();

        // Catatan monitoring terbaru & evaluasi
        $recentNotes = RenbangMonitoringNote::with(['program', 'kegiatan', 'user'])
            ->latest()
            ->limit(15)
            ->get();

        $evaluations = RenbangEvaluation::with(['program', 'kegiatan'])
            ->when($period, fn ($q) => $q->where('planning_period_id', $period->id))
            ->latest()
            ->get();

        return [
            'programs' => $programs,
            'kegiatans' => $kegiatans,
            'accessible_bidangs' => $accessibleBidangs,
            'kpis' => [
                'total_program' => $totalProgram,
                'total_kegiatan' => $totalKegiatan,
                'sudah_lapor' => $reported->count(),
                'belum_lapor' => $unreported->count(),
                'persen_progres' => $persenProgres,
                'total_usulan' => $totalUsulan,
                'total_nphd' => $totalNphd,
                'total_realisasi' => $totalRealisasi,
                'sisa_anggaran' => $sisaAnggaran,
                'persen_penyerapan' => $persenPenyerapan,
                'target_peserta' => $targetPeserta,
                'realisasi_peserta' => $realisasiPeserta,
                'persen_peserta' => $persenPeserta,
            ],
            'bidang_comparison' => $bidangComparison,
            'period_comparison' => $periodComparison,
            'data_metrics' => $dataMetrics,
            'datasets' => $datasets,
            'recent_notes' => $recentNotes,
            'evaluations' => $evaluations,
        ];
    }

    /**
     * Hitung korelasi Pearson r untuk dua seri indeks-terpasang.
     *
     * @param  array<int, float>  $seriesA
     * @param  array<int, float>  $seriesB
     */
    protected function pearsonCorrelation(array $seriesA, array $seriesB): ?float
    {
        $commonKeys = array_intersect(array_keys($seriesA), array_keys($seriesB));
        $n = count($commonKeys);
        if ($n < 3) {
            return null;
        }

        $sumX = 0.0;
        $sumY = 0.0;
        $sumXY = 0.0;
        $sumX2 = 0.0;
        $sumY2 = 0.0;

        foreach ($commonKeys as $k) {
            $x = (float) $seriesA[$k];
            $y = (float) $seriesB[$k];
            $sumX += $x;
            $sumY += $y;
            $sumXY += $x * $y;
            $sumX2 += $x * $x;
            $sumY2 += $y * $y;
        }

        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $denomA = ($n * $sumX2) - ($sumX * $sumX);
        $denomB = ($n * $sumY2) - ($sumY * $sumY);
        $denom = sqrt(max(0.0, $denomA * $denomB));

        if ($denom <= 0.000001) {
            return null;
        }

        return max(-1.0, min(1.0, $numerator / $denom));
    }
}
