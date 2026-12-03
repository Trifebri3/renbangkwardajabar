<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\RenbangAuditLog;
use App\Models\RenbangCustomDashboard;
use App\Models\RenbangDataset;
use App\Services\Renbang\DataAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardBuilderController extends Controller
{
    public function __construct(
        protected DataAnalyticsService $analyticsService
    ) {}

    /**
     * Daftar custom dashboards & form pembuatan dashboard baru.
     */
    public function index(): View
    {
        $dashboards = RenbangCustomDashboard::with(['dataset', 'creator'])->latest()->get();
        $datasets = RenbangDataset::orderBy('name')->get();

        return view('renbang.dashboards.index', compact('dashboards', 'datasets'));
    }

    /**
     * Buat custom dashboard baru berdasarkan dataset yang dipilih.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'dataset_id' => ['required', 'exists:renbang_datasets,id'],
            'visibility' => ['required', 'in:private,bidang,internal'],
        ]);

        $dataset = RenbangDataset::with('versions')->findOrFail($validated['dataset_id']);
        $latest = $dataset->latestVersion();
        $columns = $latest?->columns ?? [];
        $rows = $latest?->rows ?? [];
        $analytics = $this->analyticsService->analyzeDataset($columns, $rows);

        $firstNum = array_key_first($analytics['numeric_stats']);
        $firstCat = array_key_first($analytics['categorical_stats']);

        $widgets = [];
        if ($firstNum !== null) {
            $widgets[] = [
                'id' => 'w-'.Str::random(5),
                'type' => 'kpi',
                'title' => 'Total '.$firstNum,
                'metric_column' => $firstNum,
                'aggregation' => 'sum',
            ];
            $widgets[] = [
                'id' => 'w-'.Str::random(5),
                'type' => 'kpi',
                'title' => 'Rata-rata '.$firstNum,
                'metric_column' => $firstNum,
                'aggregation' => 'avg',
            ];
        }
        if ($firstCat !== null && $firstNum !== null) {
            $widgets[] = [
                'id' => 'w-'.Str::random(5),
                'type' => 'bar',
                'title' => 'Perbandingan '.$firstNum.' per '.$firstCat,
                'label_column' => $firstCat,
                'metric_column' => $firstNum,
            ];
        }
        $widgets[] = [
            'id' => 'w-'.Str::random(5),
            'type' => 'table',
            'title' => 'Tabel Data '.$dataset->name,
        ];

        $dashboard = RenbangCustomDashboard::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'dataset_id' => $dataset->id,
            'widgets' => $widgets,
            'filters' => ['category_column' => $firstCat],
            'visibility' => $validated['visibility'],
            'created_by' => Auth::id(),
        ]);

        RenbangAuditLog::record('custom_dashboard_created', $dashboard, 'Custom Dashboard "'.$dashboard->title.'" dibuat');

        return redirect()
            ->route('renbang.dashboards.show', $dashboard)
            ->with('success', 'Dashboard interaktif berhasil dibuat! Anda dapat menambahkan KPI, grafik, dan filter.');
    }

    /**
     * Tampilkan dashboard interaktif dengan widget KPI, grafik Chart.js, filter, dan unduh data.
     */
    public function show(Request $request, RenbangCustomDashboard $dashboard): View
    {
        $dashboard->load(['dataset.versions', 'creator']);
        $latest = $dashboard->dataset?->latestVersion();
        $columns = $latest?->columns ?? [];
        $allRows = $latest?->rows ?? [];

        // Filter dinamis
        $filterCol = (string) $request->query('filter_col', '');
        $filterVal = (string) $request->query('filter_val', '');

        $rows = $allRows;
        if ($filterCol !== '' && $filterVal !== '' && in_array($filterCol, $columns, true)) {
            $rows = array_values(array_filter($allRows, fn (array $r): bool => strcasecmp(trim((string) ($r[$filterCol] ?? '')), $filterVal) === 0));
        }

        $analytics = $this->analyticsService->analyzeDataset($columns, $rows);

        return view('renbang.dashboards.show', compact(
            'dashboard',
            'columns',
            'rows',
            'allRows',
            'analytics',
            'filterCol',
            'filterVal'
        ));
    }

    /**
     * Tambah widget baru (KPI / Grafik Bar / Line / Doughnut / Tabel) ke dashboard.
     */
    public function addWidget(Request $request, RenbangCustomDashboard $dashboard): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:kpi,bar,line,doughnut,table'],
            'title' => ['required', 'string', 'max:150'],
            'label_column' => ['nullable', 'string', 'max:100'],
            'metric_column' => ['nullable', 'string', 'max:100'],
            'aggregation' => ['nullable', 'in:sum,avg,min,max,count'],
        ]);

        $widgets = $dashboard->widgets ?? [];
        $widgets[] = [
            'id' => 'w-'.Str::random(6),
            'type' => $validated['type'],
            'title' => $validated['title'],
            'label_column' => $validated['label_column'] ?? null,
            'metric_column' => $validated['metric_column'] ?? null,
            'aggregation' => $validated['aggregation'] ?? 'sum',
        ];

        $dashboard->update(['widgets' => $widgets]);

        return back()->with('success', 'Widget "'.$validated['title'].'" ditambahkan ke dashboard.');
    }

    /**
     * Hapus widget dari dashboard.
     */
    public function removeWidget(RenbangCustomDashboard $dashboard, string $widgetId): RedirectResponse
    {
        $widgets = array_values(array_filter(
            $dashboard->widgets ?? [],
            fn (array $w): bool => ($w['id'] ?? '') !== $widgetId
        ));

        $dashboard->update(['widgets' => $widgets]);

        return back()->with('success', 'Widget dihapus dari dashboard.');
    }

    /**
     * Hapus custom dashboard.
     */
    public function destroy(RenbangCustomDashboard $dashboard): RedirectResponse
    {
        $dashboard->delete();

        return redirect()->route('renbang.dashboards.index')->with('success', 'Dashboard berhasil dihapus.');
    }
}
