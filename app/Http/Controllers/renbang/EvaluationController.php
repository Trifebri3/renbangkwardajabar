<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangAuditLog;
use App\Models\RenbangCustomDashboard;
use App\Models\RenbangDataset;
use App\Models\RenbangEvaluation;
use App\Models\RenbangReport;
use App\Models\RenbangTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    /**
     * Menu 3 — EVALUASI & LAPORAN (Pusat 3 Layanan Utama + Evaluation Management).
     */
    public function index(): View
    {
        RenbangTemplate::ensureSystemTemplates();

        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $programs = Program::with('bidang')->orderBy('name')->get();
        $kegiatans = Kegiatan::with('program')->orderBy('name')->get();

        $evaluations = RenbangEvaluation::with(['program', 'kegiatan', 'planningPeriod', 'evaluator', 'approver'])
            ->latest()
            ->get();

        $stats = [
            'datasets' => RenbangDataset::count(),
            'dashboards' => RenbangCustomDashboard::count(),
            'evaluations' => $evaluations->count(),
            'reports' => RenbangReport::count(),
            'templates' => RenbangTemplate::count(),
        ];

        $recentReports = RenbangReport::with(['template', 'creator'])->latest()->limit(5)->get();
        $recentDatasets = RenbangDataset::latest()->limit(5)->get();

        return view('renbang.evaluasi.index', compact(
            'periods',
            'programs',
            'kegiatans',
            'evaluations',
            'stats',
            'recentReports',
            'recentDatasets'
        ));
    }

    /**
     * Simpan formulir evaluasi program/kegiatan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'planning_period_id' => ['nullable', 'exists:planning_periods,id'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'kegiatan_id' => ['nullable', 'exists:kegiatans,id'],
            'target_capaian' => ['required', 'numeric', 'min:0', 'max:100'],
            'realisasi_capaian' => ['required', 'numeric', 'min:0', 'max:200'],
            'efektivitas_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'efisiensi_anggaran_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'kesesuaian_pelaksanaan' => ['required', 'in:sangat_sesuai,sesuai,cukup_sesuai,tidak_sesuai'],
            'capaian_indikator' => ['nullable', 'string', 'max:2000'],
            'kendala' => ['nullable', 'string', 'max:2000'],
            'faktor_pendukung' => ['nullable', 'string', 'max:2000'],
            'temuan' => ['nullable', 'string', 'max:3000'],
            'rekomendasi' => ['nullable', 'string', 'max:3000'],
            'ai_assisted' => ['nullable', 'boolean'],
        ]);

        $evaluation = RenbangEvaluation::create([
            'title' => $validated['title'],
            'planning_period_id' => $validated['planning_period_id'] ?? null,
            'program_id' => $validated['program_id'] ?? null,
            'kegiatan_id' => $validated['kegiatan_id'] ?? null,
            'target_capaian' => $validated['target_capaian'],
            'realisasi_capaian' => $validated['realisasi_capaian'],
            'efektivitas_score' => $validated['efektivitas_score'],
            'efisiensi_anggaran_score' => $validated['efisiensi_anggaran_score'],
            'kesesuaian_pelaksanaan' => $validated['kesesuaian_pelaksanaan'],
            'capaian_indikator' => $validated['capaian_indikator'] ?? null,
            'kendala' => $validated['kendala'] ?? null,
            'faktor_pendukung' => $validated['faktor_pendukung'] ?? null,
            'temuan' => $validated['temuan'] ?? null,
            'rekomendasi' => $validated['rekomendasi'] ?? null,
            'status' => 'draft',
            'ai_assisted' => (bool) ($validated['ai_assisted'] ?? false),
            'evaluated_by' => Auth::id(),
        ]);

        RenbangAuditLog::record('evaluation_created', $evaluation, 'Evaluasi "'.$evaluation->title.'" dibuat');

        return back()->with('success', 'Evaluasi program/kegiatan berhasil disimpan.');
    }

    /**
     * Sahkan (Approve) Evaluasi.
     */
    public function approve(RenbangEvaluation $evaluation): RedirectResponse
    {
        $evaluation->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        RenbangAuditLog::record('evaluation_approved', $evaluation, 'Evaluasi disetujui oleh '.Auth::user()?->name);

        return back()->with('success', 'Dokumen evaluasi telah disetujui.');
    }

    /**
     * Hapus evaluasi.
     */
    public function destroy(RenbangEvaluation $evaluation): RedirectResponse
    {
        $title = $evaluation->title;
        $evaluation->delete();

        RenbangAuditLog::record('evaluation_deleted', null, 'Evaluasi "'.$title.'" dihapus');

        return back()->with('success', 'Data evaluasi dihapus.');
    }
}
