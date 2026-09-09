<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanningPeriodController extends Controller
{
    /**
     * Display a listing of planning periods.
     */
    public function index(): View
    {
        $periods = PlanningPeriod::withCount('programs')
            ->orderBy('start_year', 'desc')
            ->get();

        return view('perencanaan.periode.index', compact('periods'));
    }

    /**
     * Store a newly created planning period in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:planning_periods,name'],
            'start_year' => ['required', 'integer', 'min:2020', 'max:2050'],
            'end_year' => ['required', 'integer', 'gte:start_year', 'max:2050'],
            'status' => ['required', 'string', 'in:aktif,draft,selesai,arsip'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'is_submission_open' => ['nullable', 'boolean'],
            'submission_notes' => ['nullable', 'string', 'max:1000'],
            'is_nphd_fiksasi_phase' => ['nullable', 'boolean'],
            'nphd_phase_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_submission_open'] = $request->boolean('is_submission_open', true);
        $validated['is_nphd_fiksasi_phase'] = $request->boolean('is_nphd_fiksasi_phase', false);

        PlanningPeriod::create($validated);

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Periode perencanaan '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Update the specified planning period in storage.
     */
    public function update(Request $request, PlanningPeriod $periode): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:planning_periods,name,'.$periode->id],
            'start_year' => ['required', 'integer', 'min:2020', 'max:2050'],
            'end_year' => ['required', 'integer', 'gte:start_year', 'max:2050'],
            'status' => ['required', 'string', 'in:aktif,draft,selesai,arsip'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'is_submission_open' => ['nullable', 'boolean'],
            'submission_notes' => ['nullable', 'string', 'max:1000'],
            'is_nphd_fiksasi_phase' => ['nullable', 'boolean'],
            'nphd_phase_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', $periode->is_active);
        $validated['is_submission_open'] = $request->boolean('is_submission_open', $periode->is_submission_open);
        $validated['is_nphd_fiksasi_phase'] = $request->boolean('is_nphd_fiksasi_phase', $periode->is_nphd_fiksasi_phase);

        $periode->update($validated);

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Periode '{$periode->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified planning period from storage.
     */
    public function destroy(PlanningPeriod $periode): RedirectResponse
    {
        if ($periode->programs()->exists()) {
            return redirect()->route('perencanaan.periode.index')
                ->with('error', "Periode '{$periode->name}' tidak dapat dihapus karena sudah memiliki program kerja terkait.");
        }

        $name = $periode->name;
        $periode->delete();

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Periode '{$name}' berhasil dihapus.");
    }

    /**
     * Toggle active state of planning period.
     */
    public function toggleActive(PlanningPeriod $periode): RedirectResponse
    {
        $periode->update(['is_active' => ! $periode->is_active]);

        $statusText = $periode->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Periode '{$periode->name}' berhasil {$statusText}.");
    }

    /**
     * Toggle buka/tutup jendela pengajuan pembuatan program.
     */
    public function toggleSubmission(PlanningPeriod $periode): RedirectResponse
    {
        $periode->update(['is_submission_open' => ! $periode->is_submission_open]);

        $statusText = $periode->is_submission_open ? 'DIBUKA' : 'DITUTUP';

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Jendela pengajuan program periode '{$periode->name}' berhasil {$statusText}.");
    }

    /**
     * Toggle aktif/nonaktif fase wajib update NPHD & fiksasi anggaran.
     */
    public function toggleNphdFiksasi(PlanningPeriod $periode): RedirectResponse
    {
        $periode->update(['is_nphd_fiksasi_phase' => ! $periode->is_nphd_fiksasi_phase]);

        $statusText = $periode->is_nphd_fiksasi_phase ? 'DIAKTIFKAN' : 'DINONAKTIFKAN';

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Fase wajib update NPHD & fiksasi anggaran periode '{$periode->name}' berhasil {$statusText}.");
    }

    /**
     * Toggle aktif/nonaktif fase wajib update target capaian (output).
     */
    public function toggleTargetFiksasi(PlanningPeriod $periode): RedirectResponse
    {
        $periode->update(['is_target_fiksasi_phase' => ! $periode->is_target_fiksasi_phase]);

        $statusText = $periode->is_target_fiksasi_phase ? 'DIAKTIFKAN' : 'DINONAKTIFKAN';

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Fase wajib update target capaian periode '{$periode->name}' berhasil {$statusText}.");
    }

    /**
     * Toggle aktif/nonaktif fase Monitoring & Evaluasi (Pelaporan Kegiatan).
     */
    public function toggleMonev(PlanningPeriod $periode): RedirectResponse
    {
        $periode->update(['is_monev_open' => ! $periode->is_monev_open]);

        $statusText = $periode->is_monev_open ? 'DIBUKA' : 'DITUTUP';

        return redirect()->route('perencanaan.periode.index')
            ->with('success', "Fase Monitoring & Evaluasi (Pelaporan Realisasi) periode '{$periode->name}' berhasil {$statusText}.");
    }
}
