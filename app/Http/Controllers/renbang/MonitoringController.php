<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangAuditLog;
use App\Models\RenbangMonitoringNote;
use App\Models\User;
use App\Services\Renbang\DataAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function __construct(
        protected DataAnalyticsService $analyticsService
    ) {}

    /**
     * Menu 1 — MONITORING (Dashboard, Program, Kegiatan, Anggaran, Data).
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $selectedPeriodId = $request->query('period_id');
        $activePeriod = $selectedPeriodId
            ? $periods->firstWhere('id', (int) $selectedPeriodId)
            : ($periods->firstWhere('is_active', true) ?? $periods->first());

        $selectedBidangId = $request->query('bidang_id') ? (int) $request->query('bidang_id') : null;
        $selectedProgramId = $request->query('program_id') ? (int) $request->query('program_id') : null;
        $selectedWilayah = trim((string) $request->query('wilayah', '')) ?: null;
        $subTab = (string) $request->query('section', 'dashboard');
        if (! in_array($subTab, ['dashboard', 'program', 'kegiatan', 'anggaran', 'data'], true)) {
            $subTab = 'dashboard';
        }

        $snapshot = $this->analyticsService->computeWorkspaceSnapshot(
            $activePeriod,
            $user,
            $selectedBidangId,
            $selectedWilayah,
            $selectedProgramId
        );

        // Ambil catatan terbaru per program dan per kegiatan untuk status keterlambatan
        $programNotes = RenbangMonitoringNote::whereNotNull('program_id')
            ->latest()
            ->get()
            ->groupBy('program_id')
            ->map->first();

        $kegiatanNotes = RenbangMonitoringNote::whereNotNull('kegiatan_id')
            ->latest()
            ->get()
            ->groupBy('kegiatan_id')
            ->map->first();

        $wilayahOptions = $snapshot['kegiatans']
            ->pluck('kabupaten_nama')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('renbang.monitoring.index', [
            'periods' => $periods,
            'activePeriod' => $activePeriod,
            'selectedBidangId' => $selectedBidangId,
            'selectedProgramId' => $selectedProgramId,
            'selectedWilayah' => $selectedWilayah,
            'wilayahOptions' => $wilayahOptions,
            'subTab' => $subTab,
            'snapshot' => $snapshot,
            'programNotes' => $programNotes,
            'kegiatanNotes' => $kegiatanNotes,
        ]);
    }

    /**
     * Halaman Detail Monitoring untuk Program.
     */
    public function showProgram(Program $program): View
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessAllBidangs() && ! in_array($program->bidang_id, $user->accessibleBidangIds(), true)) {
            abort(403, 'Anda tidak memiliki akses ke program bidang ini.');
        }

        $program->load(['bidang', 'planningPeriod', 'kegiatans.outputs', 'kegiatans.outcomes', 'kegiatans.laporan.photos']);

        $kegiatans = $program->kegiatans;
        $reportedCount = $kegiatans->filter(fn (Kegiatan $k): bool => $k->laporan !== null)->count();
        $progresPersen = $kegiatans->count() > 0 ? round(($reportedCount / $kegiatans->count()) * 100, 1) : 0;

        $totalUsulan = (float) $kegiatans->sum('anggaran_usulan');
        $totalNphd = (float) $kegiatans->sum('anggaran_nphd');
        $totalRealisasi = (float) $kegiatans->filter(fn (Kegiatan $k): bool => $k->laporan !== null)
            ->sum(fn (Kegiatan $k): float => (float) ($k->laporan?->realisasi_anggaran ?? 0));

        $notes = RenbangMonitoringNote::with('user')
            ->where('program_id', $program->id)
            ->latest()
            ->get();

        $auditLogs = RenbangAuditLog::with('user')
            ->where('auditable_type', Program::class)
            ->where('auditable_id', $program->id)
            ->latest()
            ->limit(20)
            ->get();

        return view('renbang.monitoring.detail', [
            'entityType' => 'program',
            'program' => $program,
            'kegiatan' => null,
            'progresPersen' => $progresPersen,
            'totalUsulan' => $totalUsulan,
            'totalNphd' => $totalNphd,
            'totalRealisasi' => $totalRealisasi,
            'notes' => $notes,
            'auditLogs' => $auditLogs,
        ]);
    }

    /**
     * Halaman Detail Monitoring untuk Kegiatan.
     */
    public function showKegiatan(Kegiatan $kegiatan): View
    {
        $kegiatan->load(['program.bidang', 'program.planningPeriod', 'outputs', 'outcomes', 'lokasis', 'laporan.photos']);

        /** @var User $user */
        $user = Auth::user();
        if (! $user->canAccessAllBidangs() && ! in_array($kegiatan->program->bidang_id, $user->accessibleBidangIds(), true)) {
            abort(403, 'Anda tidak memiliki akses ke kegiatan bidang ini.');
        }

        $notes = RenbangMonitoringNote::with('user')
            ->where('kegiatan_id', $kegiatan->id)
            ->latest()
            ->get();

        $auditLogs = RenbangAuditLog::with('user')
            ->where('auditable_type', Kegiatan::class)
            ->where('auditable_id', $kegiatan->id)
            ->latest()
            ->limit(20)
            ->get();

        $progresPersen = $kegiatan->laporan ? 100 : ($notes->first()?->progres_persen ?? 0);

        return view('renbang.monitoring.detail', [
            'entityType' => 'kegiatan',
            'program' => $kegiatan->program,
            'kegiatan' => $kegiatan,
            'progresPersen' => $progresPersen,
            'totalUsulan' => (float) $kegiatan->anggaran_usulan,
            'totalNphd' => (float) $kegiatan->anggaran_nphd,
            'totalRealisasi' => (float) ($kegiatan->laporan?->realisasi_anggaran ?? 0),
            'notes' => $notes,
            'auditLogs' => $auditLogs,
        ]);
    }

    /**
     * Simpan catatan monitoring baru untuk Program atau Kegiatan.
     */
    public function storeNote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'kegiatan_id' => ['nullable', 'exists:kegiatans,id'],
            'status_keterlambatan' => ['required', 'in:tepat_waktu,perhatian,terlambat,selesai'],
            'progres_persen' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan' => ['required', 'string', 'max:2000'],
            'tindak_lanjut' => ['nullable', 'string', 'max:2000'],
        ]);

        if (empty($validated['program_id']) && empty($validated['kegiatan_id'])) {
            return back()->with('error', 'Pilih program atau kegiatan yang dimonitor.');
        }

        $note = RenbangMonitoringNote::create([
            'program_id' => $validated['program_id'] ?? null,
            'kegiatan_id' => $validated['kegiatan_id'] ?? null,
            'user_id' => Auth::id(),
            'status_keterlambatan' => $validated['status_keterlambatan'],
            'progres_persen' => $validated['progres_persen'],
            'catatan' => $validated['catatan'],
            'tindak_lanjut' => $validated['tindak_lanjut'] ?? null,
        ]);

        $targetModel = $note->kegiatan ?? $note->program;
        RenbangAuditLog::record(
            'monitoring_note_added',
            $targetModel,
            'Catatan monitoring ditambahkan (Progres '.$note->progres_persen.'%, Status: '.$note->status_keterlambatan.')',
            null,
            $validated
        );

        return back()->with('success', 'Catatan monitoring berhasil disimpan ke riwayat.');
    }
}
