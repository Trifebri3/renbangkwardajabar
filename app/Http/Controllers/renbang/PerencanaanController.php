<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangAuditLog;
use App\Models\RenbangBudgetItem;
use App\Models\RenbangRoadmap;
use App\Models\RenbangTemplate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerencanaanController extends Controller
{
    /**
     * Menu 2 — PERENCANAAN (Program, Kegiatan, Anggaran, Roadmap Management).
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        RenbangTemplate::ensureSystemTemplates();

        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $selectedPeriodId = $request->query('period_id');
        $activePeriod = $selectedPeriodId
            ? $periods->firstWhere('id', (int) $selectedPeriodId)
            : ($periods->firstWhere('is_active', true) ?? $periods->first());

        $accessibleBidangs = $user->accessibleBidangs();
        $selectedBidangId = $request->query('bidang_id') ? (int) $request->query('bidang_id') : null;

        $subTab = (string) $request->query('section', 'program');
        if (! in_array($subTab, ['program', 'kegiatan', 'anggaran', 'roadmap'], true)) {
            $subTab = 'program';
        }

        $programsQuery = Program::with(['bidang', 'planningPeriod', 'kegiatans.outputs', 'kegiatans.outcomes'])
            ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id));

        if (! $user->canAccessAllBidangs()) {
            $programsQuery->whereIn('bidang_id', $user->accessibleBidangIds());
        } elseif ($selectedBidangId) {
            $programsQuery->where('bidang_id', $selectedBidangId);
        }

        $programs = $programsQuery->orderBy('name')->get();
        $kegiatans = $programs->flatMap->kegiatans;

        $kegiatanIds = $kegiatans->pluck('id')->all();
        $budgetItems = RenbangBudgetItem::with(['kegiatan.program.bidang'])
            ->whereIn('kegiatan_id', $kegiatanIds)
            ->latest()
            ->get();

        $roadmaps = RenbangRoadmap::with(['planningPeriod', 'items'])
            ->latest()
            ->get();

        $roadmapTemplates = RenbangTemplate::where('type', 'roadmap')->orderBy('name')->get();

        $summary = [
            'total_program' => $programs->count(),
            'total_kegiatan' => $kegiatans->count(),
            'total_usulan' => (float) $kegiatans->sum('anggaran_usulan'),
            'total_nphd' => (float) $kegiatans->sum('anggaran_nphd'),
            'total_budget_items' => (float) $budgetItems->sum('total_anggaran'),
            'total_roadmaps' => $roadmaps->count(),
        ];

        return view('renbang.perencanaan.index', compact(
            'periods',
            'activePeriod',
            'accessibleBidangs',
            'selectedBidangId',
            'subTab',
            'programs',
            'kegiatans',
            'budgetItems',
            'roadmaps',
            'roadmapTemplates',
            'summary'
        ));
    }

    /**
     * Simpan rincian komponen anggaran perencanaan baru.
     */
    public function storeBudgetItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatans,id'],
            'komponen' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'kategori_belanja' => ['required', 'string', 'max:100'],
            'sumber_pendanaan' => ['required', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $kegiatan = Kegiatan::with('program')->findOrFail($validated['kegiatan_id']);

        $item = RenbangBudgetItem::create([
            'program_id' => $kegiatan->program_id,
            'kegiatan_id' => $kegiatan->id,
            'komponen' => $validated['komponen'],
            'volume' => $validated['volume'],
            'satuan' => $validated['satuan'],
            'harga_satuan' => $validated['harga_satuan'],
            'kategori_belanja' => $validated['kategori_belanja'],
            'sumber_pendanaan' => $validated['sumber_pendanaan'],
            'keterangan' => $validated['keterangan'] ?? null,
            'created_by' => Auth::id(),
        ]);

        RenbangAuditLog::record(
            'budget_item_created',
            $item,
            'Komponen anggaran "'.$item->komponen.'" ditambahkan ke kegiatan '.$kegiatan->name
        );

        return redirect()
            ->route('renbang.perencanaan.index', ['section' => 'anggaran', 'period_id' => $kegiatan->program?->planning_period_id])
            ->with('success', 'Komponen anggaran berhasil ditambahkan.');
    }

    /**
     * Hapus rincian komponen anggaran.
     */
    public function destroyBudgetItem(RenbangBudgetItem $budgetItem): RedirectResponse
    {
        $name = $budgetItem->komponen;
        $budgetItem->delete();

        RenbangAuditLog::record('budget_item_deleted', null, 'Komponen anggaran "'.$name.'" dihapus');

        return back()->with('success', 'Komponen anggaran berhasil dihapus.');
    }
}
