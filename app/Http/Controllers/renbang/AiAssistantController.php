<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangDataset;
use App\Models\RenbangReport;
use App\Models\RenbangRoadmap;
use App\Models\User;
use App\Services\Ai\RenbangAiAssistantService;
use App\Services\Renbang\DataAnalyticsService;
use App\Services\Renbang\DataProcessingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiAssistantController extends Controller
{
    public function __construct(
        protected RenbangAiAssistantService $assistantService,
        protected DataAnalyticsService $analyticsService,
        protected DataProcessingService $processingService
    ) {}

    /**
     * Endpoint server-side untuk 6 AI Assistants berbasis data aktual (tidak pernah mengekspos API key).
     */
    public function assist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'feature' => ['required', 'in:data_assistant,analytics_assistant,report_assistant,evaluation_assistant,roadmap_assistant,writing_assistant'],
            'instruction' => ['required', 'string', 'max:2000'],
            'dataset_id' => ['nullable', 'exists:renbang_datasets,id'],
            'report_id' => ['nullable', 'exists:renbang_reports,id'],
            'roadmap_id' => ['nullable', 'exists:renbang_roadmaps,id'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'original_text' => ['nullable', 'string', 'max:8000'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $groundingData = [];
        $dataSources = [];

        if (! empty($validated['dataset_id'])) {
            $dataset = RenbangDataset::with('versions')->find($validated['dataset_id']);
            if ($dataset && $dataset->latestVersion()) {
                $ver = $dataset->latestVersion();
                $cols = $ver->columns ?? [];
                $rows = $ver->rows;
                $groundingData['dataset'] = [
                    'name' => $dataset->name,
                    'code' => $dataset->code,
                    'version' => $dataset->current_version,
                    'status' => $dataset->status,
                ];
                $groundingData['quality'] = $ver->quality_report ?? $this->processingService->assessQuality($cols, $rows);
                $analysis = $this->analyticsService->analyzeDataset($cols, $rows);
                $groundingData['numeric_stats'] = $analysis['numeric_stats'];
                $groundingData['trends'] = $analysis['trends'];
                $groundingData['correlations'] = $analysis['correlations'];
                $groundingData['insights'] = $analysis['insights'];
                $groundingData['limitations'] = $analysis['limitations'];
                $dataSources[] = 'Dataset: '.$dataset->name.' ('.$dataset->code.' v'.$dataset->current_version.')';
            }
        }

        if (! empty($validated['roadmap_id'])) {
            $roadmap = RenbangRoadmap::with('items')->find($validated['roadmap_id']);
            if ($roadmap) {
                $groundingData['roadmap'] = [
                    'title' => $roadmap->title,
                    'period' => $roadmap->start_year.'-'.$roadmap->end_year,
                    'items_count' => $roadmap->items->count(),
                    'items' => $roadmap->items->take(20)->map(fn ($i): array => [
                        'phase' => $i->phase,
                        'year' => $i->year,
                        'program' => $i->strategic_program,
                        'milestone' => $i->milestone,
                        'target' => $i->target_value,
                        'status' => $i->status,
                        'progress' => $i->progress_percent,
                    ])->all(),
                ];
                $dataSources[] = 'Roadmap: '.$roadmap->title;
            }
        }

        if (! empty($validated['report_id'])) {
            $report = RenbangReport::with('planningPeriod')->find($validated['report_id']);
            if ($report) {
                $period = $report->planningPeriod ?? PlanningPeriod::where('is_active', true)->first();
                $snapshot = $this->analyticsService->computeWorkspaceSnapshot($period, $user);
                $groundingData['kpis'] = $snapshot['kpis'];
                $groundingData['bidang_comparison'] = $snapshot['bidang_comparison']->take(10)->all();
                $dataSources[] = 'Laporan: '.$report->title.' (Periode '.($period?->name ?? 'Aktif').')';
            }
        }

        if (! empty($validated['program_id'])) {
            $program = Program::with(['bidang', 'kegiatans.laporan'])->find($validated['program_id']);
            if ($program) {
                $kegs = $program->kegiatans;
                $rep = $kegs->filter(fn ($k): bool => $k->laporan !== null);
                $groundingData['program'] = [
                    'name' => $program->name,
                    'bidang' => $program->bidang?->name,
                    'kegiatan_total' => $kegs->count(),
                    'kegiatan_terlapor' => $rep->count(),
                    'usulan' => (float) $kegs->sum('anggaran_usulan'),
                    'realisasi' => (float) $rep->sum(fn ($k): float => (float) ($k->laporan?->realisasi_anggaran ?? 0)),
                ];
                $dataSources[] = 'Program: '.$program->name;
            }
        }

        if (empty($groundingData) && $validated['feature'] !== 'writing_assistant') {
            $activePeriod = PlanningPeriod::where('is_active', true)->first() ?? PlanningPeriod::latest('start_year')->first();
            $snapshot = $this->analyticsService->computeWorkspaceSnapshot($activePeriod, $user);
            $groundingData['kpis'] = $snapshot['kpis'];
            $dataSources[] = 'Snapshot Sistem RENBANG (Periode '.($activePeriod?->name ?? 'Aktif').')';
        }

        if (! empty($validated['original_text'])) {
            $groundingData['original_text'] = $validated['original_text'];
            $dataSources[] = 'Naskah Section Pengguna';
        }

        $result = $this->assistantService->assist(
            $validated['feature'],
            $validated['instruction'],
            $groundingData,
            $dataSources
        );

        return response()->json($result);
    }
}
