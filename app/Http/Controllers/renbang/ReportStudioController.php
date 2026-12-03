<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use App\Models\RenbangAuditLog;
use App\Models\RenbangDataset;
use App\Models\RenbangReport;
use App\Models\RenbangTemplate;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use App\Services\Renbang\DataAnalyticsService;
use App\Services\Renbang\DocxExportService;
use App\Services\Renbang\PdfRenderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportStudioController extends Controller
{
    /**
     * 10 Jenis Laporan standar RENBANG Management Center.
     *
     * @var list<string>
     */
    public const REPORT_TYPES = [
        'Data Inventory Report',
        'Data Quality Report',
        'Data Processing Report',
        'Data Analysis Report',
        'Program Monitoring Report',
        'Budget Realization Report',
        'Program Evaluation Report',
        'Executive Summary Report',
        'Comprehensive Annual Report',
        'Custom Report',
    ];

    public function __construct(
        protected DataAnalyticsService $analyticsService,
        protected PdfRenderService $pdfRenderService,
        protected DocxExportService $docxExportService,
        protected ExcelSpreadsheetService $spreadsheetService
    ) {}

    /**
     * Daftar Laporan & Template Library.
     */
    public function index(): View
    {
        RenbangTemplate::ensureSystemTemplates();

        $reports = RenbangReport::with(['template', 'dataset', 'planningPeriod', 'creator', 'approver'])
            ->latest()
            ->get();

        $templates = RenbangTemplate::orderByDesc('is_system')->orderBy('type')->orderBy('name')->get();
        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $datasets = RenbangDataset::orderBy('name')->get();
        $reportTypes = self::REPORT_TYPES;

        return view('renbang.reports.index', compact(
            'reports',
            'templates',
            'periods',
            'datasets',
            'reportTypes'
        ));
    }

    /**
     * Halaman Buat Laporan Baru (dapat dipanggil dengan prefill query params).
     */
    public function create(Request $request): View
    {
        RenbangTemplate::ensureSystemTemplates();

        $templates = RenbangTemplate::where('type', 'report')->orderByDesc('is_system')->orderBy('name')->get();
        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $datasets = RenbangDataset::orderBy('name')->get();
        $reportTypes = self::REPORT_TYPES;

        $selectedType = (string) $request->query('type', 'Executive Summary Report');
        $selectedPeriodId = $request->query('period_id') ? (int) $request->query('period_id') : ($periods->firstWhere('is_active', true)?->id ?? $periods->first()?->id);
        $selectedDatasetId = $request->query('dataset_id') ? (int) $request->query('dataset_id') : null;
        $selectedTemplateId = $request->query('template_id') ? (int) $request->query('template_id') : null;

        return view('renbang.reports.create', compact(
            'templates',
            'periods',
            'datasets',
            'reportTypes',
            'selectedType',
            'selectedPeriodId',
            'selectedDatasetId',
            'selectedTemplateId'
        ));
    }

    /**
     * Simpan laporan baru dari template dan arahkan ke Report Layout Studio.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'report_type' => ['required', 'string', 'max:80'],
            'template_id' => ['nullable', 'exists:renbang_templates,id'],
            'dataset_id' => ['nullable', 'exists:renbang_datasets,id'],
            'planning_period_id' => ['nullable', 'exists:planning_periods,id'],
        ]);

        RenbangTemplate::ensureSystemTemplates();

        $template = ! empty($validated['template_id'])
            ? RenbangTemplate::find($validated['template_id'])
            : RenbangTemplate::where('type', 'report')->first();

        $dataSources = [];
        if (! empty($validated['planning_period_id'])) {
            $period = PlanningPeriod::find($validated['planning_period_id']);
            if ($period) {
                $dataSources[] = 'Periode Perencanaan: '.$period->name;
            }
        }
        if (! empty($validated['dataset_id'])) {
            $ds = RenbangDataset::find($validated['dataset_id']);
            if ($ds) {
                $dataSources[] = 'Dataset: '.$ds->name.' ('.$ds->code.' v'.$ds->current_version.')';
            }
        }
        if (empty($dataSources)) {
            $dataSources[] = 'Database Sistem RENBANG Kwarda Jawa Barat';
        }

        $report = RenbangReport::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? $validated['report_type'].' — Kwarda Jawa Barat',
            'report_type' => $validated['report_type'],
            'template_id' => $template?->id,
            'dataset_id' => $validated['dataset_id'] ?? null,
            'planning_period_id' => $validated['planning_period_id'] ?? null,
            'page_settings' => $template?->page_settings ?? [
                'orientation' => 'portrait',
                'paper_size' => 'a4',
                'margin_top' => 15,
                'margin_right' => 15,
                'margin_bottom' => 15,
                'margin_left' => 15,
                'header_text' => 'RENBANG Management Center — Kwarda Jawa Barat',
                'footer_text' => 'Dokumen Resmi Perencanaan, Monitoring & Evaluasi',
                'show_page_numbers' => true,
                'spacing' => 'normal',
            ],
            'branding' => $template?->branding ?? [
                'organization_name' => 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
                'unit_name' => 'Badan Perencanaan dan Pengembangan (RENBANG)',
                'logo_path' => 'logo.png',
                'primary_color' => '#0F172A',
                'secondary_color' => '#0D9488',
                'font_family' => 'DejaVu Sans, Arial, sans-serif',
            ],
            'sections' => $template?->sections ?? [
                ['id' => 'sec-cover', 'type' => 'cover', 'title' => 'Halaman Sampul', 'content' => $validated['title']],
                ['id' => 'sec-exec', 'type' => 'executive_summary', 'title' => 'Ringkasan Eksekutif', 'content' => 'Ringkasan capaian utama berbasis data aktual.'],
                ['id' => 'sec-kpi', 'type' => 'kpi_card', 'title' => 'Indikator Kinerja Utama', 'content' => 'KPI terhitung otomatis dari database sistem.'],
                ['id' => 'sec-table', 'type' => 'table', 'title' => 'Tabel Rekapitulasi Data', 'content' => 'Rekapitulasi data aktual program/dataset.'],
                ['id' => 'sec-rec', 'type' => 'paragraph', 'title' => 'Rekomendasi', 'content' => 'Rekomendasi tindak lanjut berbasis temuan.'],
                ['id' => 'sec-sign', 'type' => 'signature_block', 'title' => 'Lembar Pengesahan', 'content' => 'Pengesahan pejabat berwenang.'],
            ],
            'data_sources' => $dataSources,
            'status' => 'draft',
            'created_by' => Auth::id(),
        ]);

        RenbangAuditLog::record('report_created', $report, 'Laporan "'.$report->title.'" ('.$report->report_type.') dibuat');

        return redirect()
            ->route('renbang.reports.edit', $report)
            ->with('success', 'Draft laporan dibuat! Atur struktur, branding, dan isi naskah di Report Layout Studio.');
    }

    /**
     * Standard Report Layout Studio Editor.
     */
    public function edit(RenbangReport $report): View
    {
        $report->load(['template', 'dataset.versions', 'planningPeriod', 'creator', 'approver']);
        $templates = RenbangTemplate::where('type', 'report')->orderByDesc('is_system')->orderBy('name')->get();
        $datasets = RenbangDataset::orderBy('name')->get();
        $periods = PlanningPeriod::orderByDesc('start_year')->get();

        return view('renbang.reports.studio', compact('report', 'templates', 'datasets', 'periods'));
    }

    /**
     * Simpan perubahan Report Layout Studio (Page Settings, Branding, Sections JSON, Template Save).
     */
    public function update(Request $request, RenbangReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,review'],
            'orientation' => ['required', 'in:portrait,landscape'],
            'paper_size' => ['required', 'in:a4,letter,legal'],
            'margin_top' => ['nullable', 'integer', 'min:5', 'max:40'],
            'margin_right' => ['nullable', 'integer', 'min:5', 'max:40'],
            'margin_bottom' => ['nullable', 'integer', 'min:5', 'max:40'],
            'margin_left' => ['nullable', 'integer', 'min:5', 'max:40'],
            'spacing' => ['nullable', 'in:compact,normal,relaxed'],
            'header_text' => ['nullable', 'string', 'max:200'],
            'footer_text' => ['nullable', 'string', 'max:200'],
            'show_page_numbers' => ['nullable', 'boolean'],
            'organization_name' => ['nullable', 'string', 'max:200'],
            'unit_name' => ['nullable', 'string', 'max:200'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'font_family' => ['nullable', 'string', 'max:120'],
            'sections_json' => ['required', 'string'],
            'ai_assisted' => ['nullable', 'boolean'],
            'save_as_template' => ['nullable', 'boolean'],
            'template_name' => ['nullable', 'string', 'max:150'],
        ]);

        $decodedSections = json_decode($validated['sections_json'], true);
        if (! is_array($decodedSections)) {
            return back()->with('error', 'Format struktur section tidak valid.');
        }

        $sanitizedSections = [];
        foreach (array_values($decodedSections) as $idx => $sec) {
            if (! is_array($sec)) {
                continue;
            }
            $sanitizedSections[] = [
                'id' => (string) ($sec['id'] ?? 'sec-'.$idx),
                'type' => (string) ($sec['type'] ?? 'paragraph'),
                'title' => (string) ($sec['title'] ?? 'Bagian '.($idx + 1)),
                'content' => (string) ($sec['content'] ?? ''),
            ];
        }

        $pageSettings = [
            'orientation' => $validated['orientation'],
            'paper_size' => $validated['paper_size'],
            'margin_top' => (int) ($validated['margin_top'] ?? 15),
            'margin_right' => (int) ($validated['margin_right'] ?? 15),
            'margin_bottom' => (int) ($validated['margin_bottom'] ?? 15),
            'margin_left' => (int) ($validated['margin_left'] ?? 15),
            'spacing' => $validated['spacing'] ?? 'normal',
            'header_text' => $validated['header_text'] ?? 'RENBANG Management Center',
            'footer_text' => $validated['footer_text'] ?? 'Dokumen Laporan Resmi',
            'show_page_numbers' => (bool) ($validated['show_page_numbers'] ?? true),
        ];

        $branding = [
            'organization_name' => $validated['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
            'unit_name' => $validated['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)',
            'logo_path' => 'logo.png',
            'primary_color' => $validated['primary_color'] ?? '#0F172A',
            'secondary_color' => $validated['secondary_color'] ?? '#0D9488',
            'font_family' => $validated['font_family'] ?? 'DejaVu Sans, Arial, sans-serif',
        ];

        $report->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? $report->subtitle,
            'status' => $report->status === 'approved' ? 'review' : $validated['status'],
            'page_settings' => $pageSettings,
            'branding' => $branding,
            'sections' => $sanitizedSections,
            'ai_assisted' => $report->ai_assisted || (bool) ($validated['ai_assisted'] ?? false),
        ]);

        if (! empty($validated['save_as_template']) && ! empty($validated['template_name'])) {
            RenbangTemplate::create([
                'name' => $validated['template_name'],
                'type' => 'report',
                'category' => $report->report_type,
                'description' => 'Template disimpan dari '.$report->title,
                'page_settings' => $pageSettings,
                'branding' => $branding,
                'sections' => $sanitizedSections,
                'is_system' => false,
                'created_by' => Auth::id(),
            ]);
        }

        RenbangAuditLog::record('report_updated', $report, 'Layout dan isi laporan "'.$report->title.'" diperbarui');

        return redirect()
            ->route('renbang.reports.edit', $report)
            ->with('success', 'Perubahan Report Layout Studio berhasil disimpan.');
    }

    /**
     * Sahkan (Approve) Laporan secara manual oleh Reviewer / Pimpinan.
     */
    public function approve(RenbangReport $report): RedirectResponse
    {
        $report->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        RenbangAuditLog::record('report_approved', $report, 'Laporan "'.$report->title.'" disetujui oleh '.Auth::user()?->name);

        return back()->with('success', 'Laporan telah disetujui secara resmi.');
    }

    /**
     * Preview dokumen laporan siap cetak sebelum ekspor PDF.
     */
    public function preview(RenbangReport $report): View
    {
        return view('renbang.reports.pdf', array_merge(
            $this->buildReportRenderData($report),
            ['isPreview' => true]
        ));
    }

    /**
     * Ekspor Laporan ke PDF binary siap cetak (Server-side Dompdf).
     */
    public function exportPdf(RenbangReport $report): Response
    {
        $renderData = $this->buildReportRenderData($report);
        $page = $report->page_settings ?? [];

        return $this->pdfRenderService->downloadFromView(
            'renbang.reports.pdf',
            array_merge($renderData, ['isPreview' => false]),
            'Laporan_'.Str::slug($report->title).'.pdf',
            (string) ($page['paper_size'] ?? 'a4'),
            (string) ($page['orientation'] ?? 'portrait'),
            (bool) ($page['show_page_numbers'] ?? true)
        );
    }

    /**
     * Ekspor Laporan ke Microsoft Word (.docx).
     */
    public function exportDocx(RenbangReport $report): StreamedResponse
    {
        $renderData = $this->buildReportRenderData($report);
        $sections = [];
        foreach ($report->sections ?? [] as $sec) {
            if (in_array($sec['type'] ?? '', ['cover', 'page_break', 'toc'], true)) {
                continue;
            }
            $sections[] = [
                'title' => (string) ($sec['title'] ?? 'Bagian'),
                'content' => (string) ($sec['content'] ?? ''),
            ];
        }

        $tables = [];
        if (! empty($renderData['tableHeaders']) && ! empty($renderData['tableRows'])) {
            $tables[] = [
                'headers' => $renderData['tableHeaders'],
                'rows' => array_slice($renderData['tableRows'], 0, 100),
            ];
        }

        return $this->docxExportService->downloadDocx(
            'Laporan_'.Str::slug($report->title).'.docx',
            $report->title,
            (string) ($report->subtitle ?? $report->report_type),
            $sections,
            $tables
        );
    }

    /**
     * Ekspor data tabel laporan ke format Excel (.xls).
     */
    public function exportExcel(RenbangReport $report): StreamedResponse
    {
        $renderData = $this->buildReportRenderData($report);

        return $this->spreadsheetService->downloadXmlSpreadsheet(
            'Data_'.Str::slug($report->title).'.xls',
            'Data Laporan',
            $renderData['tableHeaders'],
            $renderData['tableRows']
        );
    }

    /**
     * Duplikasi template dari Template Library.
     */
    public function duplicateTemplate(RenbangTemplate $template): RedirectResponse
    {
        $copy = $template->replicate(['slug', 'is_system', 'created_by']);
        $copy->name = $template->name.' (Salinan)';
        $copy->slug = Str::slug($copy->name).'-'.strtolower(Str::random(5));
        $copy->is_system = false;
        $copy->created_by = Auth::id();
        $copy->save();

        return back()->with('success', 'Template "'.$copy->name.'" berhasil diduplikasi ke Template Library.');
    }

    /**
     * Hapus laporan.
     */
    public function destroy(RenbangReport $report): RedirectResponse
    {
        $title = $report->title;
        $report->delete();

        RenbangAuditLog::record('report_deleted', null, 'Laporan "'.$title.'" dihapus');

        return redirect()->route('renbang.reports.index')->with('success', 'Laporan dihapus.');
    }

    /**
     * Kumpulkan data aktual dari database/dataset untuk dirender di Preview, PDF, DOCX, dan Excel.
     *
     * @return array<string, mixed>
     */
    protected function buildReportRenderData(RenbangReport $report): array
    {
        /** @var User $user */
        $user = Auth::user();
        $report->load(['dataset.versions', 'planningPeriod', 'creator', 'approver']);

        $period = $report->planningPeriod
            ?? PlanningPeriod::where('is_active', true)->first()
            ?? PlanningPeriod::latest('start_year')->first();

        $snapshot = $this->analyticsService->computeWorkspaceSnapshot($period, $user);

        $datasetAnalytics = null;
        $tableHeaders = ['Bidang', 'Program', 'Kegiatan', 'Usulan (Rp)', 'NPHD (Rp)', 'Realisasi (Rp)', '% Serap'];
        $tableRows = [];

        if ($report->dataset && $report->dataset->latestVersion()) {
            $ver = $report->dataset->latestVersion();
            $cols = $ver->columns ?? [];
            $rows = $ver->rows;
            $datasetAnalytics = $this->analyticsService->analyzeDataset($cols, $rows);

            $tableHeaders = $cols;
            foreach (array_slice($rows, 0, 80) as $r) {
                $line = [];
                foreach ($cols as $c) {
                    $line[] = (string) ($r[$c] ?? '');
                }
                $tableRows[] = $line;
            }
        } else {
            foreach ($snapshot['bidang_comparison'] as $b) {
                $tableRows[] = [
                    '['.$b['code'].'] '.$b['name'],
                    (string) $b['programs_count'],
                    (string) $b['kegiatans_count'],
                    number_format($b['usulan'], 0, ',', '.'),
                    number_format($b['nphd'], 0, ',', '.'),
                    number_format($b['realisasi'], 0, ',', '.'),
                    $b['serapan_percent'].'%',
                ];
            }
        }

        return [
            'report' => $report,
            'period' => $period,
            'snapshot' => $snapshot,
            'datasetAnalytics' => $datasetAnalytics,
            'tableHeaders' => $tableHeaders,
            'tableRows' => $tableRows,
        ];
    }
}
