<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerencanaanDashboardController extends Controller
{
    /**
     * Display the planning control dashboard and progress matrix.
     */
    public function index(Request $request): View
    {
        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();

        $selectedPeriodId = $request->input('period_id');
        if ($selectedPeriodId) {
            $selectedPeriod = PlanningPeriod::find($selectedPeriodId);
        } else {
            $selectedPeriod = PlanningPeriod::where('is_active', true)->first() ?? $periods->first();
        }

        $bidangMatrix = [];
        $bidangChartData = [];
        $summary = [
            'total_bidang' => 0,
            'total_program' => 0,
            'total_kegiatan' => 0,
            'total_usulan' => 0.0,
            'total_nphd' => 0.0,
            'total_selisih' => 0.0,
        ];

        $nphdStats = [
            'terisi' => 0,
            'perlu_update' => 0,
            'situasional' => 0,
        ];

        $targetStats = [
            'lengkap' => 0,
            'perlu_update' => 0,
            'total_output' => 0,
        ];

        $statusStats = [
            'disetujui' => 0,
            'review' => 0,
            'revisi' => 0,
            'draft' => 0,
        ];

        /** @var User $user */
        $user = $request->user();

        if ($selectedPeriod) {
            $bidangs = $user->accessibleBidangs();
            $summary['total_bidang'] = $bidangs->count();

            // Load all accessible programs with kegiatans and outputs
            $allPrograms = Program::where('planning_period_id', $selectedPeriod->id)
                ->whereIn('bidang_id', $user->accessibleBidangIds())
                ->with(['kegiatans.outputs', 'bidang'])
                ->get();

            $allKegiatans = $allPrograms->flatMap->kegiatans;

            $statusStats['disetujui'] = $allPrograms->where('status', 'disetujui')->count();
            $statusStats['review'] = $allPrograms->where('status', 'review')->count();
            $statusStats['revisi'] = $allPrograms->where('status', 'revisi')->count();
            $statusStats['draft'] = $allPrograms->where('status', 'draft')->count();

            $nphdStats['terisi'] = $allKegiatans->filter(fn ($k) => $k->isNphdUpdated() && ! $k->is_situasional)->count();
            $nphdStats['perlu_update'] = $allKegiatans->filter(fn ($k) => $k->needsNphdUpdate())->count();
            $nphdStats['situasional'] = $allKegiatans->filter(fn ($k) => $k->is_situasional)->count();

            $targetStats['lengkap'] = $allKegiatans->filter(fn ($k) => $k->hasOutputs())->count();
            $targetStats['perlu_update'] = $allKegiatans->filter(fn ($k) => $k->needsTargetUpdate())->count();
            $targetStats['total_output'] = (int) $allKegiatans->sum(fn ($k) => $k->outputs->count());

            foreach ($bidangs as $bidang) {
                $metrics = $bidang->calculateProgress($selectedPeriod);
                $bidangPrograms = $allPrograms->where('bidang_id', $bidang->id);
                $bidangKegiatans = $bidangPrograms->flatMap->kegiatans;

                $bidangNeedsNphd = $bidangKegiatans->filter(fn ($k) => $k->needsNphdUpdate())->count();
                $bidangNeedsTarget = $bidangKegiatans->filter(fn ($k) => $k->needsTargetUpdate())->count();
                $bidangCompletedNphd = $bidangKegiatans->filter(fn ($k) => $k->isNphdUpdated() && ! $k->is_situasional)->count();
                $bidangCompletedTarget = $bidangKegiatans->filter(fn ($k) => $k->hasOutputs())->count();

                $bidangMatrix[] = [
                    'bidang' => $bidang,
                    'metrics' => $metrics,
                    'needs_nphd' => $bidangNeedsNphd,
                    'needs_target' => $bidangNeedsTarget,
                    'completed_nphd' => $bidangCompletedNphd,
                    'completed_target' => $bidangCompletedTarget,
                ];

                $summary['total_program'] += $metrics['total_program'];
                $summary['total_kegiatan'] += $metrics['total_kegiatan'];
                $summary['total_usulan'] += $metrics['total_usulan'];
                $summary['total_nphd'] += $metrics['total_nphd'];
                $summary['total_selisih'] += $metrics['selisih'];

                if ($metrics['total_program'] > 0 || $metrics['total_usulan'] > 0) {
                    $bidangChartData[] = [
                        'name' => $bidang->name,
                        'code' => $bidang->code,
                        'usulan' => $metrics['total_usulan'],
                        'nphd' => $metrics['total_nphd'],
                        'selisih' => $metrics['selisih'],
                        'program_count' => $metrics['total_program'],
                        'kegiatan_count' => $metrics['total_kegiatan'],
                    ];
                }
            }
        }

        $persenNphd = $summary['total_usulan'] > 0
            ? round(($summary['total_nphd'] / $summary['total_usulan']) * 100, 1)
            : 0;

        $persenSelisih = max(0, round(100 - $persenNphd, 1));

        $persenTarget = $summary['total_kegiatan'] > 0
            ? round(($targetStats['lengkap'] / $summary['total_kegiatan']) * 100, 1)
            : 0;

        $isNphdPhaseActive = $selectedPeriod ? $selectedPeriod->isNphdPhaseActive() : false;
        $isTargetPhaseActive = $selectedPeriod ? $selectedPeriod->isTargetPhaseActive() : false;
        $isSubmissionOpen = $selectedPeriod ? $selectedPeriod->isSubmissionOpen() : true;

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

        // Recent submitted / active programs for quick access (scoped to accessible bidangs)
        $recentPrograms = $selectedPeriod
            ? Program::where('planning_period_id', $selectedPeriod->id)
                ->whereIn('bidang_id', $user->accessibleBidangIds())
                ->with(['bidang', 'kegiatans'])
                ->latest('updated_at')
                ->take(5)
                ->get()
            : collect();

        return view('perencanaan.dashboard', [
            'periods' => $periods,
            'selectedPeriod' => $selectedPeriod,
            'bidangMatrix' => $bidangMatrix,
            'summary' => $summary,
            'nphdStats' => $nphdStats,
            'targetStats' => $targetStats,
            'statusStats' => $statusStats,
            'bidangChartData' => $bidangChartData,
            'monthlyAnalytics' => $monthlyAnalytics,
            'persenNphd' => $persenNphd,
            'persenSelisih' => $persenSelisih,
            'persenTarget' => $persenTarget,
            'isNphdPhaseActive' => $isNphdPhaseActive,
            'isTargetPhaseActive' => $isTargetPhaseActive,
            'isSubmissionOpen' => $isSubmissionOpen,
            'recentPrograms' => $recentPrograms,
        ]);
    }
}
