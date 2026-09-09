<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProgramController extends Controller
{
    /**
     * Display a listing of programs with filters scoped to user accessible bidangs.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();
        $bidangs = $user->accessibleBidangs();
        $allowedBidangIds = $user->accessibleBidangIds();

        $activePeriod = $periods->firstWhere('is_active', true) ?? $periods->first();
        $selectedPeriodId = $request->input('period_id', $activePeriod?->id);
        $selectedPeriod = $periods->firstWhere('id', $selectedPeriodId);

        $query = Program::with(['planningPeriod', 'bidang', 'kegiatans.outputs', 'kegiatans.outcomes'])
            ->whereIn('bidang_id', $allowedBidangIds);

        if ($selectedPeriodId) {
            $query->where('planning_period_id', $selectedPeriodId);
        }

        if ($bidangId = $request->input('bidang_id')) {
            if (in_array((int) $bidangId, $allowedBidangIds, true)) {
                $query->where('bidang_id', $bidangId);
            }
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter status NPHD (kegiatan yang perlu update vs selesai)
        $filterNphd = $request->input('filter_nphd');
        if ($filterNphd === 'need_update') {
            $query->whereHas('kegiatans', function ($kQ) {
                $kQ->where('is_situasional', false)->where('anggaran_nphd', '<=', 0);
            });
        } elseif ($filterNphd === 'completed') {
            $query->whereDoesntHave('kegiatans', function ($kQ) {
                $kQ->where('is_situasional', false)->where('anggaran_nphd', '<=', 0);
            })->has('kegiatans');
        }

        // Filter status Target Capaian Output
        $filterTarget = $request->input('filter_target');
        if ($filterTarget === 'need_update') {
            $query->whereHas('kegiatans', function ($kQ) {
                $kQ->whereDoesntHave('outputs');
            });
        } elseif ($filterTarget === 'completed') {
            $query->whereDoesntHave('kegiatans', function ($kQ) {
                $kQ->whereDoesntHave('outputs');
            })->has('kegiatans');
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('person_in_charge', 'like', "%{$search}%");
            });
        }

        $programs = $query->latest('updated_at')->paginate(15)->withQueryString();

        // Hitung statistik NPHD dan Target untuk periode terpilih pada bidang pengguna
        $allAccessiblePrograms = Program::with(['kegiatans.outputs'])
            ->whereIn('bidang_id', $allowedBidangIds)
            ->when($selectedPeriodId, fn ($q) => $q->where('planning_period_id', $selectedPeriodId))
            ->get();

        $allAccessibleKegiatans = $allAccessiblePrograms->flatMap->kegiatans;
        $totalKegiatans = $allAccessibleKegiatans->count();
        $completedNphdKegiatans = $allAccessibleKegiatans->filter(fn ($k) => $k->isNphdUpdated())->count();
        $pendingNphdKegiatans = $allAccessibleKegiatans->filter(fn ($k) => $k->needsNphdUpdate())->count();
        $nphdProgressPercent = $totalKegiatans > 0 ? (int) round(($completedNphdKegiatans / $totalKegiatans) * 100) : 100;

        $completedTargetKegiatans = $allAccessibleKegiatans->filter(fn ($k) => $k->hasOutputs())->count();
        $pendingTargetKegiatans = $allAccessibleKegiatans->filter(fn ($k) => $k->needsTargetUpdate())->count();
        $targetProgressPercent = $totalKegiatans > 0 ? (int) round(($completedTargetKegiatans / $totalKegiatans) * 100) : 100;

        $isNphdPhaseActive = $selectedPeriod ? $selectedPeriod->isNphdPhaseActive() : false;
        $isTargetPhaseActive = $selectedPeriod ? $selectedPeriod->isTargetPhaseActive() : false;
        $isSubmissionOpen = $selectedPeriod ? $selectedPeriod->isSubmissionOpen() : true;

        return view('perencanaan.program.index', compact(
            'programs',
            'periods',
            'bidangs',
            'selectedPeriod',
            'isNphdPhaseActive',
            'isTargetPhaseActive',
            'isSubmissionOpen',
            'totalKegiatans',
            'completedNphdKegiatans',
            'pendingNphdKegiatans',
            'nphdProgressPercent',
            'completedTargetKegiatans',
            'pendingTargetKegiatans',
            'targetProgressPercent',
            'filterNphd',
            'filterTarget'
        ));
    }

    /**
     * Show the form for creating a new program.
     */
    public function create(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $periods = PlanningPeriod::where('is_active', true)->orderBy('start_year', 'desc')->get();
        $bidangs = $user->accessibleBidangs();

        if ($bidangs->isEmpty()) {
            return redirect()->route('perencanaan.program.index')
                ->with('error', 'Akun Anda belum ditugaskan ke bidang kerja manapun. Hubungi administrator.');
        }

        // Cek apakah jendela pengajuan sedang ditutup
        $activePeriod = $periods->first();
        $canBypass = $user->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda']);
        if ($activePeriod && ! $activePeriod->isSubmissionOpen() && ! $canBypass) {
            return redirect()->route('perencanaan.program.index')
                ->with('error', 'Jendela pembuatan & pengajuan program kerja untuk periode ini sedang DITUTUP oleh Renbang/Admin.');
        }

        return view('perencanaan.program.create', compact('periods', 'bidangs'));
    }

    /**
     * Store a newly created program in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'planning_period_id' => ['required', 'exists:planning_periods,id'],
            'bidang_id' => ['required', 'exists:bidangs,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'person_in_charge' => ['nullable', 'string', 'max:255'],
            'tor_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);

        // Cek apakah jendela pengajuan periode terkait sedang ditutup
        $period = PlanningPeriod::findOrFail($validated['planning_period_id']);
        $canBypass = $user->hasRole(['admin', 'staf-renbang', 'pimpinan-kwarda']);
        if (! $period->isSubmissionOpen() && ! $canBypass) {
            return redirect()->route('perencanaan.program.index')
                ->with('error', 'Jendela pembuatan & pengajuan program kerja untuk periode ini sedang DITUTUP oleh Renbang/Admin.');
        }

        // Enforce that user can only create program for their own assigned bidang
        if (! $user->canAccessBidang((int) $validated['bidang_id'])) {
            abort(403, 'Anda tidak berhak membuat program untuk bidang lain.');
        }

        $validated['status'] = 'aktif';

        if ($request->hasFile('tor_file')) {
            $file = $request->file('tor_file');
            $path = $file->store('tor_documents/programs', 'public');
            $validated['tor_file'] = $path;
            $validated['tor_original_name'] = $file->getClientOriginalName();
        }

        $program = Program::create($validated);

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', "Program '{$program->name}' berhasil dibuat.");
    }

    /**
     * Display the simple program view & kegiatan list.
     */
    public function show(Request $request, Program $program): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke program bidang ini.');
        }

        // If accessed by sequential numerical ID or non-canonical slug, redirect to canonical slug URL
        if ($request->segment(3) !== $program->slug && ! empty($program->slug)) {
            return redirect()->route('perencanaan.program.show', $program, 301);
        }

        $program->load([
            'planningPeriod',
            'bidang',
            'kegiatans.outputs',
            'kegiatans.outcomes',
            'kegiatans.lokasis',
        ]);

        $isNphdPhaseActive = $program->planningPeriod ? $program->planningPeriod->isNphdPhaseActive() : false;
        $isTargetPhaseActive = $program->planningPeriod ? $program->planningPeriod->isTargetPhaseActive() : false;

        return view('perencanaan.program.show', compact('program', 'isNphdPhaseActive', 'isTargetPhaseActive'));
    }

    /**
     * Update the specified program in storage.
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke program bidang ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'person_in_charge' => ['nullable', 'string', 'max:255'],
            'tor_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ]);

        // Handle delete existing TOR
        if ($request->boolean('delete_tor')) {
            if ($program->tor_file && Storage::disk('public')->exists($program->tor_file)) {
                Storage::disk('public')->delete($program->tor_file);
            }
            $validated['tor_file'] = null;
            $validated['tor_original_name'] = null;
        } elseif ($request->hasFile('tor_file')) {
            if ($program->tor_file && Storage::disk('public')->exists($program->tor_file)) {
                Storage::disk('public')->delete($program->tor_file);
            }
            $file = $request->file('tor_file');
            $path = $file->store('tor_documents/programs', 'public');
            $validated['tor_file'] = $path;
            $validated['tor_original_name'] = $file->getClientOriginalName();
        }

        $program->update($validated);

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Informasi program berhasil diperbarui.');
    }

    /**
     * Remove the specified program from storage.
     */
    public function destroy(Program $program): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke program bidang ini.');
        }

        if ($program->tor_file && Storage::disk('public')->exists($program->tor_file)) {
            Storage::disk('public')->delete($program->tor_file);
        }

        $name = $program->name;
        $program->delete();

        return redirect()->route('perencanaan.program.index')
            ->with('success', "Program '{$name}' berhasil dihapus.");
    }

    /**
     * Download the optional TOR/Proposal document for a program.
     */
    public function downloadTor(Program $program): StreamedResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke program bidang ini.');
        }

        if (! $program->tor_file || ! Storage::disk('public')->exists($program->tor_file)) {
            return redirect()->route('perencanaan.program.show', $program)
                ->with('error', 'Dokumen TOR/Proposal tidak ditemukan atau belum dilampirkan.');
        }

        $filename = $program->tor_original_name ?: basename($program->tor_file);

        return Storage::disk('public')->download($program->tor_file, $filename);
    }

    /**
     * Unduh template file Excel untuk input Program Perencanaan.
     */
    public function downloadTemplate(ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        $headers = [
            'Nama Program',
            'Bidang',
            'Tahun Anggaran',
            'Penanggung Jawab',
            'Deskripsi Program',
            'Status (draft/submitted/approved)',
        ];

        $sampleRows = [
            [
                'Penyelenggaraan Jambore Daerah Jawa Barat 2026',
                'Bidang Pembinaan Anggota Muda',
                '2026',
                'Kak Kakang',
                'Perkemahan akbar Pramuka Penggalang se-Jawa Barat di Buper Kiara Payung',
                'submitted',
            ],
            [
                'Peningkatan Mutu dan Akreditasi Pelatih Pembina Pramuka',
                'Pusdiklatda / Litbang',
                '2026',
                'Kak Mulyana',
                'Penyelenggaraan Kursus Pelatih Lanjutan (KPL) dan sertifikasi pembina',
                'draft',
            ],
            [
                'Publikasi Citra Gerakan Pramuka dan Pengelolaan Konten Digital',
                'Bidang Informasi & Komunikasi',
                '2026',
                'Kak Humas',
                'Pengelolaan portal media sosial, majalah digital, dan siaran pers Kwarda Jabar',
                'draft',
            ],
        ];

        return $spreadsheetService->downloadXmlSpreadsheet(
            'Template_Input_Program_Kwarda_Jabar.xls',
            'Template Program',
            $headers,
            $sampleRows
        );
    }

    /**
     * Export data program perencanaan kerja ke format spreadsheet Excel.
     */
    public function exportExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $allowedBidangIds = $user->accessibleBidangIds();

        $selectedPeriodId = $request->input('period_id');
        $query = Program::with(['planningPeriod', 'bidang', 'kegiatans'])
            ->whereIn('bidang_id', $allowedBidangIds);

        if ($selectedPeriodId) {
            $query->where('planning_period_id', $selectedPeriodId);
        }

        if ($bidangId = $request->input('bidang_id')) {
            if (in_array((int) $bidangId, $allowedBidangIds, true)) {
                $query->where('bidang_id', $bidangId);
            }
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('person_in_charge', 'like', "%{$search}%");
            });
        }

        $programs = $query->orderBy('bidang_id')->orderBy('name')->get();

        $headers = [
            'No',
            'Nama Program Kerja',
            'Bidang Pelaksana',
            'Tahun / Periode',
            'Penanggung Jawab',
            'Jumlah Kegiatan',
            'Total Usulan Anggaran',
            'Total Alokasi NPHD',
            'Status Verifikasi',
            'Terakhir Diperbarui',
        ];

        $rows = [];
        $no = 1;
        foreach ($programs as $p) {
            $totalUsulan = (float) $p->kegiatans->sum('anggaran_usulan');
            $totalNphd = (float) $p->kegiatans->sum('anggaran_nphd');

            $rows[] = [
                $no++,
                $p->name,
                $p->bidang?->name ?? '-',
                $p->planningPeriod?->name ?? '-',
                $p->person_in_charge ?? '-',
                $p->kegiatans->count(),
                $totalUsulan,
                $totalNphd,
                strtoupper($p->status),
                $p->updated_at?->format('d/m/Y H:i') ?? '-',
            ];
        }

        $columnFormats = [
            6 => 'currency',
            7 => 'currency',
            5 => 'number',
        ];

        return $spreadsheetService->downloadXmlSpreadsheet(
            'Rekap_Program_Perencanaan_Kwarda_Jabar.xls',
            'Data Program',
            $headers,
            $rows,
            $columnFormats
        );
    }

    /**
     * Import data program dari berkas spreadsheet (.xlsx, .xls, .csv).
     */
    public function importExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $allowedBidangIds = $user->accessibleBidangIds();

        $rawRows = $spreadsheetService->parseUploadedFile($request->file('file'));

        if (count($rawRows) < 2) {
            return redirect()->route('perencanaan.program.index')
                ->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
        }

        $allBidangs = Bidang::where('is_active', true)->get();
        $periods = PlanningPeriod::all();
        $activePeriod = $periods->firstWhere('is_active', true) ?? $periods->first();

        $importedCount = 0;
        $skippedCount = 0;

        // Lewati baris 0 (header)
        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $programName = trim((string) ($row[0] ?? ''));

            if (empty($programName)) {
                continue;
            }

            // 1. Cari Bidang
            $bidangText = trim((string) ($row[1] ?? ''));
            $matchedBidang = null;

            if (! empty($bidangText)) {
                $matchedBidang = $allBidangs->first(function ($b) use ($bidangText) {
                    return strcasecmp($b->name, $bidangText) === 0
                        || strcasecmp($b->code, $bidangText) === 0
                        || str_contains(strtolower($b->name), strtolower($bidangText))
                        || str_contains(strtolower($bidangText), strtolower($b->name));
                });
            }

            // Fallback ke bidang pertama yang dapat diakses user
            if (! $matchedBidang) {
                $matchedBidang = $allBidangs->firstWhere('id', $allowedBidangIds[0] ?? null);
            }

            if (! $matchedBidang || ! $user->canAccessBidang($matchedBidang->id)) {
                $skippedCount++;

                continue;
            }

            // 2. Cari Periode Perencanaan
            $periodText = trim((string) ($row[2] ?? ''));
            $matchedPeriod = null;
            if (! empty($periodText)) {
                $matchedPeriod = $periods->first(function ($p) use ($periodText) {
                    return str_contains((string) $p->name, $periodText)
                        || (string) $p->start_year === $periodText;
                });
            }
            if (! $matchedPeriod) {
                $matchedPeriod = $activePeriod;
            }

            if (! $matchedPeriod) {
                $skippedCount++;

                continue;
            }

            $pic = trim((string) ($row[3] ?? ''));
            $desc = trim((string) ($row[4] ?? ''));
            $rawStatus = strtolower(trim((string) ($row[5] ?? '')));
            $status = in_array($rawStatus, ['draft', 'submitted', 'approved', 'rejected'], true) ? $rawStatus : 'submitted';

            Program::updateOrCreate([
                'bidang_id' => $matchedBidang->id,
                'planning_period_id' => $matchedPeriod->id,
                'name' => $programName,
            ], [
                'person_in_charge' => $pic ?: null,
                'description' => $desc ?: null,
                'status' => $status,
            ]);

            $importedCount++;
        }

        $msg = "Berhasil mengimpor {$importedCount} data program kerja.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} baris dilewati karena hak akses bidang atau data tidak valid).";
        }

        return redirect()->route('perencanaan.program.index')->with('success', $msg);
    }
}
