<?php

namespace App\Http\Controllers\renbang;

use App\Http\Controllers\Controller;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangAuditLog;
use App\Models\RenbangDataset;
use App\Models\RenbangDatasetVersion;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use App\Services\Renbang\DataAnalyticsService;
use App\Services\Renbang\DataProcessingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatasetController extends Controller
{
    public function __construct(
        protected DataProcessingService $processingService,
        protected DataAnalyticsService $analyticsService,
        protected ExcelSpreadsheetService $spreadsheetService
    ) {}

    /**
     * Daftar dataset dan formulir Data Collection (Upload Excel/CSV/PDF & Input Manual).
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $datasetsQuery = RenbangDataset::with(['bidang', 'planningPeriod', 'program', 'creator'])->latest();
        if (! $user->canAccessAllBidangs()) {
            $bidangIds = $user->accessibleBidangIds();
            $datasetsQuery->where(function ($q) use ($bidangIds, $user): void {
                $q->whereIn('bidang_id', $bidangIds)
                    ->orWhereIn('access_level', ['internal', 'public'])
                    ->orWhere('created_by', $user->id);
            });
        }

        $datasets = $datasetsQuery->get();
        $periods = PlanningPeriod::orderByDesc('start_year')->get();
        $bidangs = $user->accessibleBidangs();
        $programs = Program::orderBy('name')->get();

        return view('renbang.datasets.index', compact('datasets', 'periods', 'bidangs', 'programs'));
    }

    /**
     * Unggah file (Excel/CSV/PDF) atau simpan input data manual ke Dataset v1.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'planning_period_id' => ['nullable', 'exists:planning_periods,id'],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'access_level' => ['required', 'in:private,bidang,internal,public'],
            'input_mode' => ['required', 'in:upload,manual'],
            'data_file' => ['required_if:input_mode,upload', 'nullable', 'file', 'mimes:csv,txt,xls,xlsx,xml,pdf', 'max:10240'],
            'manual_text' => ['required_if:input_mode,manual', 'nullable', 'string', 'max:500000'],
        ]);

        $filePath = null;
        $originalName = null;
        $warnings = [];

        if ($validated['input_mode'] === 'upload' && $request->hasFile('data_file')) {
            $file = $request->file('data_file');
            $originalName = $file->getClientOriginalName();
            $filePath = $file->store('renbang/datasets', 'local');
            $ingested = $this->processingService->ingestUploadedFile($file);
            $columns = $ingested['columns'];
            $rows = $ingested['rows'];
            $sourceType = $ingested['source_type'];
            $warnings = $ingested['warnings'];
        } else {
            $parsed = $this->processingService->parseManualText((string) ($validated['manual_text'] ?? ''));
            $columns = $parsed['columns'];
            $rows = $parsed['rows'];
            $sourceType = 'manual';
        }

        $quality = $this->processingService->assessQuality($columns, $rows);

        $dataset = RenbangDataset::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'planning_period_id' => $validated['planning_period_id'] ?? null,
            'bidang_id' => $validated['bidang_id'] ?? null,
            'program_id' => $validated['program_id'] ?? null,
            'source_type' => $sourceType,
            'file_path' => $filePath,
            'original_filename' => $originalName,
            'current_version' => 1,
            'status' => 'raw',
            'quality_score' => $quality['quality_score'],
            'row_count' => $quality['row_count'],
            'column_count' => $quality['column_count'],
            'duplicate_count' => $quality['duplicate_count'],
            'missing_count' => $quality['missing_count'],
            'metadata' => [
                'warnings' => $warnings,
                'uploaded_at' => now()->toIso8601String(),
            ],
            'data_dictionary' => $quality['data_dictionary'],
            'access_level' => $validated['access_level'],
            'created_by' => Auth::id(),
        ]);

        RenbangDatasetVersion::create([
            'dataset_id' => $dataset->id,
            'version_number' => 1,
            'columns' => $columns,
            'rows_json' => json_encode($rows, JSON_UNESCAPED_UNICODE),
            'quality_report' => $quality,
            'processing_log' => ['Dataset versi 1 diunggah/dibuat (sumber: '.$sourceType.').'],
            'change_notes' => 'Inisialisasi dataset v1',
            'created_by' => Auth::id(),
        ]);

        RenbangAuditLog::record('dataset_created', $dataset, 'Dataset "'.$dataset->name.'" diunggah ('.$quality['row_count'].' baris)');

        return redirect()
            ->route('renbang.datasets.show', $dataset)
            ->with('success', 'Dataset berhasil disimpan ('.$quality['row_count'].' baris, Skor Kualitas '.$quality['quality_score'].'%).');
    }

    /**
     * Buat Sample Dataset siap pakai agar pengguna awam bisa langsung mencoba Validasi, Cleaning, & Analisis.
     */
    public function createSample(): RedirectResponse
    {
        $columns = ['Periode', 'Kabupaten_Kota', 'Bidang', 'Target_Peserta', 'Realisasi_Peserta', 'Anggaran_Rencana', 'Realisasi_Anggaran'];
        $rows = [
            ['Periode' => '2026-Q1', 'Kabupaten_Kota' => 'Kota Bandung', 'Bidang' => 'Binamuda', 'Target_Peserta' => '300', 'Realisasi_Peserta' => '295', 'Anggaran_Rencana' => 'Rp 75.000.000', 'Realisasi_Anggaran' => 'Rp 72.500.000'],
            ['Periode' => '2026-Q1', 'Kabupaten_Kota' => 'Kabupaten Sumedang', 'Bidang' => 'Binawasa', 'Target_Peserta' => '250', 'Realisasi_Peserta' => '240', 'Anggaran_Rencana' => 'Rp 60.000.000', 'Realisasi_Anggaran' => 'Rp 58.000.000'],
            ['Periode' => '2026-Q2', 'Kabupaten_Kota' => 'Kabupaten Bogor', 'Bidang' => 'Orgakum', 'Target_Peserta' => '400', 'Realisasi_Peserta' => '415', 'Anggaran_Rencana' => 'Rp 95.000.000', 'Realisasi_Anggaran' => 'Rp 91.200.000'],
            ['Periode' => '2026-Q2', 'Kabupaten_Kota' => 'Kabupaten Garut', 'Bidang' => 'Abdimas', 'Target_Peserta' => '500', 'Realisasi_Peserta' => '480', 'Anggaran_Rencana' => 'Rp 110.000.000', 'Realisasi_Anggaran' => 'Rp 104.500.000'],
            ['Periode' => '2026-Q3', 'Kabupaten_Kota' => 'Kota Cirebon', 'Bidang' => 'Binamuda', 'Target_Peserta' => '350', 'Realisasi_Peserta' => null, 'Anggaran_Rencana' => 'Rp 85.000.000', 'Realisasi_Anggaran' => 'Rp 79.000.000'],
            ['Periode' => '2026-Q3', 'Kabupaten_Kota' => 'Kota Bekasi', 'Bidang' => 'Humas', 'Target_Peserta' => '200', 'Realisasi_Peserta' => '210', 'Anggaran_Rencana' => 'Rp 55.000.000', 'Realisasi_Anggaran' => 'Rp 53.400.000'],
            ['Periode' => '2026-Q3', 'Kabupaten_Kota' => 'Kota Bekasi', 'Bidang' => 'Humas', 'Target_Peserta' => '200', 'Realisasi_Peserta' => '210', 'Anggaran_Rencana' => 'Rp 55.000.000', 'Realisasi_Anggaran' => 'Rp 53.400.000'],
            ['Periode' => '2026-Q4', 'Kabupaten_Kota' => 'Kabupaten Tasikmalaya', 'Bidang' => 'Binamuda', 'Target_Peserta' => '600', 'Realisasi_Peserta' => '625', 'Anggaran_Rencana' => 'Rp 140.000.000', 'Realisasi_Anggaran' => 'Rp 136.000.000'],
        ];

        $quality = $this->processingService->assessQuality($columns, $rows);

        $dataset = RenbangDataset::create([
            'name' => 'Sample Dataset Realisasi Kegiatan & Anggaran Kwarda Jabar',
            'category' => 'Kinerja & Anggaran',
            'description' => 'Dataset contoh (termasuk 1 duplikat dan 1 missing value) untuk uji fitur Validasi, Data Cleaning, Analitik, dan AI Assistant.',
            'source_type' => 'manual',
            'current_version' => 1,
            'status' => 'raw',
            'quality_score' => $quality['quality_score'],
            'row_count' => $quality['row_count'],
            'column_count' => $quality['column_count'],
            'duplicate_count' => $quality['duplicate_count'],
            'missing_count' => $quality['missing_count'],
            'data_dictionary' => $quality['data_dictionary'],
            'access_level' => 'internal',
            'created_by' => Auth::id(),
        ]);

        RenbangDatasetVersion::create([
            'dataset_id' => $dataset->id,
            'version_number' => 1,
            'columns' => $columns,
            'rows_json' => json_encode($rows, JSON_UNESCAPED_UNICODE),
            'quality_report' => $quality,
            'processing_log' => ['Sample dataset dibuat untuk simulasi Data Processing & Analytics.'],
            'change_notes' => 'Sample data awal v1',
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('renbang.datasets.show', $dataset)
            ->with('success', 'Sample dataset siap digunakan! Coba fitur Validasi & Pembersihan Data di bawah.');
    }

    /**
     * Detail Dataset: Quality Assessment, Data Processing, Analytics, Versioning & Preview Data.
     */
    public function show(RenbangDataset $dataset): View
    {
        $this->authorizeDatasetAccess($dataset);

        $dataset->load(['versions.creator', 'bidang', 'planningPeriod', 'program', 'creator', 'validator']);
        $latestVersion = $dataset->latestVersion();
        $columns = $latestVersion?->columns ?? [];
        $rows = $latestVersion?->rows ?? [];
        $qualityReport = $latestVersion?->quality_report ?? $this->processingService->assessQuality($columns, $rows);
        $analytics = $this->analyticsService->analyzeDataset($columns, $rows);

        return view('renbang.datasets.show', compact(
            'dataset',
            'latestVersion',
            'columns',
            'rows',
            'qualityReport',
            'analytics'
        ));
    }

    /**
     * Jalankan Data Processing (Cleaning, Standardization, Deduplication, Validation) -> Buat versi baru.
     */
    public function process(Request $request, RenbangDataset $dataset): RedirectResponse
    {
        $this->authorizeDatasetAccess($dataset);

        $validated = $request->validate([
            'remove_duplicates' => ['nullable', 'boolean'],
            'trim_whitespace' => ['nullable', 'boolean'],
            'standardize_numbers' => ['nullable', 'boolean'],
            'drop_empty_rows' => ['nullable', 'boolean'],
            'fill_missing_numeric_zero' => ['nullable', 'boolean'],
            'mark_status' => ['required', 'in:validated,cleaned,published'],
            'correction_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $latest = $dataset->latestVersion();
        $columns = $latest?->columns ?? [];
        $rows = $latest?->rows ?? [];

        $processed = $this->processingService->cleanAndStandardize($columns, $rows, [
            'remove_duplicates' => (bool) ($validated['remove_duplicates'] ?? false),
            'trim_whitespace' => (bool) ($validated['trim_whitespace'] ?? false),
            'standardize_numbers' => (bool) ($validated['standardize_numbers'] ?? false),
            'drop_empty_rows' => (bool) ($validated['drop_empty_rows'] ?? false),
            'fill_missing_numeric_zero' => (bool) ($validated['fill_missing_numeric_zero'] ?? false),
        ]);

        $qualityAfter = $this->processingService->assessQuality($processed['columns'], $processed['rows']);
        $nextVersion = $dataset->current_version + 1;

        RenbangDatasetVersion::create([
            'dataset_id' => $dataset->id,
            'version_number' => $nextVersion,
            'columns' => $processed['columns'],
            'rows_json' => json_encode($processed['rows'], JSON_UNESCAPED_UNICODE),
            'quality_report' => $qualityAfter,
            'processing_log' => $processed['processing_log'],
            'change_notes' => $validated['correction_notes'] ?: 'Data cleaning & validasi otomatis v'.$nextVersion,
            'created_by' => Auth::id(),
        ]);

        $dataset->update([
            'current_version' => $nextVersion,
            'status' => $validated['mark_status'],
            'quality_score' => $qualityAfter['quality_score'],
            'row_count' => $qualityAfter['row_count'],
            'column_count' => $qualityAfter['column_count'],
            'duplicate_count' => $qualityAfter['duplicate_count'],
            'missing_count' => $qualityAfter['missing_count'],
            'data_dictionary' => $qualityAfter['data_dictionary'],
            'correction_notes' => $validated['correction_notes'] ?? $dataset->correction_notes,
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        RenbangAuditLog::record(
            'dataset_processed',
            $dataset,
            'Dataset v'.$nextVersion.' diproses (Skor Kualitas: '.$qualityAfter['quality_score'].'%, Status: '.$validated['mark_status'].')'
        );

        return redirect()
            ->route('renbang.datasets.show', $dataset)
            ->with('success', 'Data Processing selesai! Versi baru v'.$nextVersion.' dibuat dengan skor kualitas '.$qualityAfter['quality_score'].'%.');
    }

    /**
     * Unduh data dataset bersih dalam format Excel (.xls).
     */
    public function exportExcel(RenbangDataset $dataset): StreamedResponse
    {
        $this->authorizeDatasetAccess($dataset);

        $latest = $dataset->latestVersion();
        $columns = $latest?->columns ?? [];
        $rows = $latest?->rows ?? [];

        $matrix = [];
        foreach ($rows as $r) {
            $line = [];
            foreach ($columns as $col) {
                $line[] = $r[$col] ?? '';
            }
            $matrix[] = $line;
        }

        return $this->spreadsheetService->downloadXmlSpreadsheet(
            'Dataset_'.Str::slug($dataset->name).'_v'.$dataset->current_version.'.xls',
            $dataset->code,
            $columns,
            $matrix
        );
    }

    /**
     * Hapus dataset.
     */
    public function destroy(RenbangDataset $dataset): RedirectResponse
    {
        $this->authorizeDatasetAccess($dataset);

        $name = $dataset->name;
        $dataset->delete();

        RenbangAuditLog::record('dataset_deleted', null, 'Dataset "'.$name.'" dihapus');

        return redirect()->route('renbang.datasets.index')->with('success', 'Dataset berhasil dihapus.');
    }

    protected function authorizeDatasetAccess(RenbangDataset $dataset): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->canAccessAllBidangs() || $dataset->created_by === $user->id) {
            return;
        }

        if (in_array($dataset->access_level, ['internal', 'public'], true)) {
            return;
        }

        if ($dataset->access_level === 'bidang' && $dataset->bidang_id && in_array($dataset->bidang_id, $user->accessibleBidangIds(), true)) {
            return;
        }

        abort(403, 'Anda tidak memiliki izin mengakses dataset ini.');
    }
}
