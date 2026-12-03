<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangAuditLog;
use App\Models\RenbangRoadmap;
use App\Models\RenbangRoadmapItem;
use App\Models\RenbangTemplate;
use App\Services\Renbang\DocxExportService;
use App\Services\Renbang\PdfRenderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RoadmapController extends Controller
{
    public function __construct(
        protected PdfRenderService $pdfRenderService,
        protected DocxExportService $docxExportService
    ) {}

    /**
     * Buat roadmap baru dari formulir/template.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'template_type' => ['required', 'string', 'max:60'],
            'template_id' => ['nullable', 'exists:renbang_templates,id'],
            'planning_period_id' => ['nullable', 'exists:planning_periods,id'],
            'start_year' => ['required', 'integer', 'min:2020', 'max:2050'],
            'end_year' => ['required', 'integer', 'gte:start_year', 'max:2060'],
            'executive_summary' => ['nullable', 'string', 'max:5000'],
            'auto_populate_programs' => ['nullable', 'boolean'],
        ]);

        RenbangTemplate::ensureSystemTemplates();
        $template = ! empty($validated['template_id'])
            ? RenbangTemplate::find($validated['template_id'])
            : RenbangTemplate::where('type', 'roadmap')->first();

        $roadmap = RenbangRoadmap::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? 'Dokumen Peta Jalan Strategis Organisasi',
            'template_type' => $validated['template_type'],
            'template_id' => $template?->id,
            'planning_period_id' => $validated['planning_period_id'] ?? null,
            'start_year' => $validated['start_year'],
            'end_year' => $validated['end_year'],
            'status' => 'draft',
            'executive_summary' => $validated['executive_summary'] ?? 'Roadmap ini memetakan tahapan implementasi program strategis, target tahunan, indikator keberhasilan, dan milestone prioritas.',
            'closing_notes' => 'Roadmap ini bersifat dinamis dan dievaluasi secara berkala melalui RENBANG Management Center.',
            'page_settings' => $template?->page_settings ?? [
                'orientation' => 'landscape',
                'paper_size' => 'a4',
                'margin_top' => 14,
                'margin_right' => 14,
                'margin_bottom' => 14,
                'margin_left' => 14,
                'header_text' => 'RENBANG Management Center — Roadmap Strategis',
                'footer_text' => 'Dokumen Perencanaan Resmi Kwarda Jawa Barat',
                'show_page_numbers' => true,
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
                ['id' => 'rm-cover', 'type' => 'cover', 'title' => 'Cover', 'enabled' => true],
                ['id' => 'rm-exec', 'type' => 'executive_summary', 'title' => 'Executive Summary', 'enabled' => true],
                ['id' => 'rm-timeline', 'type' => 'timeline_visual', 'title' => 'Timeline Visual', 'enabled' => true],
                ['id' => 'rm-milestones', 'type' => 'milestone_table', 'title' => 'Tabel Milestone', 'enabled' => true],
                ['id' => 'rm-indicators', 'type' => 'indicators', 'title' => 'Indikator Keberhasilan', 'enabled' => true],
                ['id' => 'rm-closing', 'type' => 'closing', 'title' => 'Penutup', 'enabled' => true],
            ],
            'created_by' => Auth::id(),
        ]);

        // Opsi pengisian awal otomatis dari program existing pada periode terpilih
        if (! empty($validated['auto_populate_programs'])) {
            $progs = Program::with('bidang')
                ->when($roadmap->planning_period_id, fn ($q) => $q->where('planning_period_id', $roadmap->planning_period_id))
                ->limit(10)
                ->get();

            $yearSpan = max(1, ($roadmap->end_year - $roadmap->start_year) + 1);
            foreach ($progs as $idx => $p) {
                $targetYear = $roadmap->start_year + ($idx % $yearSpan);
                RenbangRoadmapItem::create([
                    'roadmap_id' => $roadmap->id,
                    'program_id' => $p->id,
                    'phase' => 'Fase '.(int) (floor($idx / 3) + 1),
                    'year' => $targetYear,
                    'quarter' => 'Q'.(($idx % 4) + 1),
                    'strategic_program' => $p->name,
                    'milestone' => 'Implementasi & Evaluasi '.$p->name,
                    'indicator' => 'Persentase keterlaksanaan kegiatan program',
                    'target_value' => '100%',
                    'pic' => $p->person_in_charge ?: ($p->bidang?->name ?? 'Bidang Pelaksana'),
                    'priority' => $idx < 3 ? 'tinggi' : 'sedang',
                    'status' => 'rencana',
                    'progress_percent' => 0,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        RenbangAuditLog::record('roadmap_created', $roadmap, 'Roadmap "'.$roadmap->title.'" dibuat');

        return redirect()
            ->route('renbang.roadmaps.show', $roadmap)
            ->with('success', 'Roadmap berhasil dibuat. Anda dapat menambahkan milestone dan mengatur layout ekspor PDF.');
    }

    /**
     * Tampilan Roadmap Studio (Timeline, Tabel, Visual Roadmap, Per Tahun, Per Program + Layout Editor).
     */
    public function show(Request $request, RenbangRoadmap $roadmap): View
    {
        $roadmap->load(['items.program.bidang', 'planningPeriod', 'creator', 'approver']);
        $programs = Program::with('bidang')->orderBy('name')->get();
        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $templates = RenbangTemplate::where('type', 'roadmap')->orderBy('name')->get();

        $viewMode = (string) $request->query('view', 'timeline');
        if (! in_array($viewMode, ['timeline', 'table', 'visual', 'by_year', 'by_program', 'layout'], true)) {
            $viewMode = 'timeline';
        }

        $itemsByYear = $roadmap->items->groupBy('year')->sortKeys();
        $itemsByPhase = $roadmap->items->groupBy('phase');
        $itemsByProgram = $roadmap->items->groupBy('strategic_program');

        return view('renbang.roadmaps.show', compact(
            'roadmap',
            'programs',
            'periods',
            'templates',
            'viewMode',
            'itemsByYear',
            'itemsByPhase',
            'itemsByProgram'
        ));
    }

    /**
     * Tambahkan fase/milestone baru ke roadmap.
     */
    public function storeItem(Request $request, RenbangRoadmap $roadmap): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'phase' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:2020', 'max:2060'],
            'quarter' => ['nullable', 'string', 'max:20'],
            'strategic_program' => ['required', 'string', 'max:255'],
            'milestone' => ['required', 'string', 'max:255'],
            'indicator' => ['nullable', 'string', 'max:255'],
            'target_value' => ['nullable', 'string', 'max:120'],
            'pic' => ['nullable', 'string', 'max:120'],
            'priority' => ['required', 'in:tinggi,sedang,rendah'],
            'status' => ['required', 'in:rencana,berjalan,selesai,tertunda'],
            'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['roadmap_id'] = $roadmap->id;
        $validated['sort_order'] = ($roadmap->items()->max('sort_order') ?? 0) + 1;

        $item = RenbangRoadmapItem::create($validated);

        RenbangAuditLog::record('roadmap_item_added', $roadmap, 'Milestone "'.$item->milestone.'" ditambahkan ke roadmap');

        return back()->with('success', 'Milestone roadmap berhasil ditambahkan.');
    }

    /**
     * Perbarui status/progres item roadmap.
     */
    public function updateItem(Request $request, RenbangRoadmap $roadmap, RenbangRoadmapItem $item): RedirectResponse
    {
        if ($item->roadmap_id !== $roadmap->id) {
            abort(404);
        }

        $validated = $request->validate([
            'phase' => ['sometimes', 'string', 'max:100'],
            'year' => ['sometimes', 'integer', 'min:2020', 'max:2060'],
            'priority' => ['sometimes', 'in:tinggi,sedang,rendah'],
            'status' => ['required', 'in:rencana,berjalan,selesai,tertunda'],
            'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $item->update($validated);

        return back()->with('success', 'Progres milestone diperbarui.');
    }

    /**
     * Hapus item milestone roadmap.
     */
    public function destroyItem(RenbangRoadmap $roadmap, RenbangRoadmapItem $item): RedirectResponse
    {
        if ($item->roadmap_id !== $roadmap->id) {
            abort(404);
        }

        $item->delete();

        return back()->with('success', 'Milestone berhasil dihapus.');
    }

    /**
     * Simpan pengaturan Layout Editor, konten Executive Summary/Penutup, dan branding roadmap.
     */
    public function updateLayout(Request $request, RenbangRoadmap $roadmap): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'executive_summary' => ['nullable', 'string', 'max:8000'],
            'closing_notes' => ['nullable', 'string', 'max:4000'],
            'orientation' => ['required', 'in:portrait,landscape'],
            'paper_size' => ['required', 'in:a4,letter,legal'],
            'header_text' => ['nullable', 'string', 'max:200'],
            'footer_text' => ['nullable', 'string', 'max:200'],
            'show_page_numbers' => ['nullable', 'boolean'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'font_family' => ['nullable', 'string', 'max:100'],
            'organization_name' => ['nullable', 'string', 'max:200'],
            'unit_name' => ['nullable', 'string', 'max:200'],
            'enabled_sections' => ['nullable', 'array'],
            'save_as_template' => ['nullable', 'boolean'],
            'template_name' => ['nullable', 'string', 'max:150'],
        ]);

        $enabledList = $validated['enabled_sections'] ?? ['cover', 'executive_summary', 'timeline_visual', 'milestone_table', 'indicators', 'closing'];
        $sectionDefinitions = [
            ['id' => 'rm-cover', 'type' => 'cover', 'title' => 'Cover Roadmap'],
            ['id' => 'rm-exec', 'type' => 'executive_summary', 'title' => 'Executive Summary'],
            ['id' => 'rm-timeline', 'type' => 'timeline_visual', 'title' => 'Timeline Visual'],
            ['id' => 'rm-milestones', 'type' => 'milestone_table', 'title' => 'Tabel Milestone'],
            ['id' => 'rm-indicators', 'type' => 'indicators', 'title' => 'Indikator Keberhasilan'],
            ['id' => 'rm-closing', 'type' => 'closing', 'title' => 'Penutup'],
        ];
        $sections = array_map(fn (array $s): array => array_merge($s, [
            'enabled' => in_array($s['type'], $enabledList, true),
        ]), $sectionDefinitions);

        $pageSettings = [
            'orientation' => $validated['orientation'],
            'paper_size' => $validated['paper_size'],
            'margin_top' => 14,
            'margin_right' => 14,
            'margin_bottom' => 14,
            'margin_left' => 14,
            'header_text' => $validated['header_text'] ?? 'RENBANG Management Center',
            'footer_text' => $validated['footer_text'] ?? 'Dokumen Roadmap Resmi',
            'show_page_numbers' => (bool) ($validated['show_page_numbers'] ?? true),
        ];

        $branding = array_merge($roadmap->branding ?? [], [
            'organization_name' => $validated['organization_name'] ?? 'Kwartir Daerah Gerakan Pramuka Jawa Barat',
            'unit_name' => $validated['unit_name'] ?? 'Badan Perencanaan dan Pengembangan (RENBANG)',
            'primary_color' => $validated['primary_color'] ?? '#0F172A',
            'secondary_color' => $validated['secondary_color'] ?? '#0D9488',
            'font_family' => $validated['font_family'] ?? 'DejaVu Sans, Arial, sans-serif',
            'logo_path' => 'logo.png',
        ]);

        $roadmap->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? $roadmap->subtitle,
            'executive_summary' => $validated['executive_summary'] ?? $roadmap->executive_summary,
            'closing_notes' => $validated['closing_notes'] ?? $roadmap->closing_notes,
            'page_settings' => $pageSettings,
            'branding' => $branding,
            'sections' => $sections,
        ]);

        if (! empty($validated['save_as_template']) && ! empty($validated['template_name'])) {
            RenbangTemplate::create([
                'name' => $validated['template_name'],
                'type' => 'roadmap',
                'category' => $roadmap->template_type,
                'description' => 'Template roadmap disimpan dari '.$roadmap->title,
                'page_settings' => $pageSettings,
                'branding' => $branding,
                'sections' => $sections,
                'is_system' => false,
                'created_by' => Auth::id(),
            ]);
        }

        RenbangAuditLog::record('roadmap_layout_updated', $roadmap, 'Layout dan konfigurasi roadmap diperbarui');

        return redirect()
            ->route('renbang.roadmaps.show', ['roadmap' => $roadmap, 'view' => 'layout'])
            ->with('success', 'Pengaturan layout roadmap berhasil disimpan.');
    }

    /**
     * Sahkan (Approve) Roadmap — hanya dilakukan manual oleh pengguna berwenang.
     */
    public function approve(RenbangRoadmap $roadmap): RedirectResponse
    {
        $roadmap->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        RenbangAuditLog::record('roadmap_approved', $roadmap, 'Roadmap disetujui oleh '.Auth::user()?->name);

        return back()->with('success', 'Roadmap telah disetujui dan siap didistribusikan.');
    }

    /**
     * Preview dokumen Roadmap sebelum ekspor PDF.
     */
    public function preview(RenbangRoadmap $roadmap): View
    {
        $roadmap->load(['items', 'planningPeriod', 'creator', 'approver']);

        return view('renbang.roadmaps.pdf', [
            'roadmap' => $roadmap,
            'itemsByYear' => $roadmap->items->groupBy('year')->sortKeys(),
            'isPreview' => true,
        ]);
    }

    /**
     * Ekspor Roadmap ke berkas PDF siap unduh (Server-side Dompdf).
     */
    public function exportPdf(RenbangRoadmap $roadmap): Response
    {
        $roadmap->load(['items', 'planningPeriod', 'creator', 'approver']);
        $page = $roadmap->page_settings ?? [];

        return $this->pdfRenderService->downloadFromView(
            'renbang.roadmaps.pdf',
            [
                'roadmap' => $roadmap,
                'itemsByYear' => $roadmap->items->groupBy('year')->sortKeys(),
                'isPreview' => false,
            ],
            'Roadmap_'.Str::slug($roadmap->title).'.pdf',
            (string) ($page['paper_size'] ?? 'a4'),
            (string) ($page['orientation'] ?? 'landscape'),
            (bool) ($page['show_page_numbers'] ?? true)
        );
    }

    /**
     * Ekspor Roadmap ke format Word (.docx).
     */
    public function exportDocx(RenbangRoadmap $roadmap): StreamedResponse
    {
        $roadmap->load('items');

        $sections = [
            ['title' => 'Executive Summary', 'content' => (string) ($roadmap->executive_summary ?: '-')],
            ['title' => 'Penutup', 'content' => (string) ($roadmap->closing_notes ?: '-')],
        ];

        $rows = [];
        foreach ($roadmap->items as $idx => $item) {
            $rows[] = [
                (string) ($idx + 1),
                $item->phase,
                (string) $item->year.($item->quarter ? ' ('.$item->quarter.')' : ''),
                $item->strategic_program,
                $item->milestone,
                (string) ($item->indicator ?: '-').' / '.($item->target_value ?: '-'),
                (string) ($item->pic ?: '-'),
                strtoupper($item->status).' ('.$item->progress_percent.'%)',
            ];
        }

        return $this->docxExportService->downloadDocx(
            'Roadmap_'.Str::slug($roadmap->title).'.docx',
            $roadmap->title,
            (string) ($roadmap->subtitle ?: ($roadmap->start_year.' - '.$roadmap->end_year)),
            $sections,
            [[
                'headers' => ['No', 'Fase', 'Tahun', 'Program Strategis', 'Milestone', 'Indikator & Target', 'PIC', 'Status'],
                'rows' => $rows,
            ]]
        );
    }

    /**
     * Hapus roadmap.
     */
    public function destroy(RenbangRoadmap $roadmap): RedirectResponse
    {
        $title = $roadmap->title;
        $roadmap->delete();

        RenbangAuditLog::record('roadmap_deleted', null, 'Roadmap "'.$title.'" dihapus');

        return redirect()
            ->route('renbang.perencanaan.index', ['section' => 'roadmap'])
            ->with('success', 'Roadmap berhasil dihapus.');
    }
}
