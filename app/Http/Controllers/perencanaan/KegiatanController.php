<?php

namespace App\Http\Controllers\perencanaan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanOutcome;
use App\Models\KegiatanOutput;
use App\Models\Program;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KegiatanController extends Controller
{
    /**
     * Store a new kegiatan under a program.
     */
    public function store(Request $request, Program $program): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'rencana_pelaksanaan' => ['nullable', 'string', 'max:255'],
            'bulan_pelaksanaan' => ['nullable', 'string', 'max:100'],
            'tempat' => ['nullable', 'string', 'max:255'],
            'kabupaten_id' => ['nullable', 'string', 'max:10'],
            'kabupaten_nama' => ['nullable', 'string', 'max:100'],
            'kecamatan_id' => ['nullable', 'string', 'max:10'],
            'kecamatan_nama' => ['nullable', 'string', 'max:100'],
            'kelurahan_id' => ['nullable', 'string', 'max:15'],
            'kelurahan_nama' => ['nullable', 'string', 'max:100'],
            'detail_lokasi' => ['nullable', 'string', 'max:255'],
            'target_peserta' => ['nullable', 'integer', 'min:0'],
            'anggaran_usulan' => ['required', 'numeric', 'min:0'],
            'anggaran_nphd' => ['nullable', 'numeric', 'min:0'],
            'keterangan_anggaran' => ['nullable', 'string', 'max:1000'],
            'is_situasional' => ['nullable', 'boolean'],
            'tor_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'lokasis' => ['nullable', 'array'],
            'lokasis.*.kabupaten_id' => ['nullable', 'string', 'max:10'],
            'lokasis.*.kabupaten_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.kecamatan_id' => ['nullable', 'string', 'max:10'],
            'lokasis.*.kecamatan_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.kelurahan_id' => ['nullable', 'string', 'max:15'],
            'lokasis.*.kelurahan_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.detail_lokasi' => ['nullable', 'string', 'max:255'],
            'lokasis.*.tempat' => ['nullable', 'string', 'max:255'],
            'lokasis.*.target_peserta' => ['nullable', 'integer', 'min:0'],
            'lokasis.*.is_primary' => ['nullable', 'boolean'],
        ]);

        $validated['target_peserta'] = $validated['target_peserta'] ?? 0;
        $validated['is_situasional'] = $request->boolean('is_situasional');
        $validated['anggaran_nphd'] = $validated['is_situasional'] ? 0 : ($validated['anggaran_nphd'] ?? 0);

        if (empty($validated['tempat']) && ! empty($validated['kabupaten_nama'])) {
            $parts = [];
            if (! empty($validated['detail_lokasi'])) {
                $parts[] = $validated['detail_lokasi'];
            }
            if (! empty($validated['kelurahan_nama'])) {
                $parts[] = 'Kel. '.$validated['kelurahan_nama'];
            }
            if (! empty($validated['kecamatan_nama'])) {
                $parts[] = 'Kec. '.$validated['kecamatan_nama'];
            }
            $parts[] = $validated['kabupaten_nama'];
            $parts[] = 'Jawa Barat';
            $validated['tempat'] = implode(', ', $parts);
        }

        if ($request->hasFile('tor_file')) {
            $file = $request->file('tor_file');
            $path = $file->store('tor_documents/kegiatans', 'public');
            $validated['tor_file'] = $path;
            $validated['tor_original_name'] = $file->getClientOriginalName();
        }

        $kegiatan = $program->kegiatans()->create($validated);

        // Sinkronisasi multi-lokasi
        if ($request->filled('lokasis') && is_array($request->input('lokasis'))) {
            $kegiatan->syncLokasis($request->input('lokasis'));
        } else {
            $kegiatan->syncLokasis([[
                'kabupaten_id' => $validated['kabupaten_id'] ?? null,
                'kabupaten_nama' => $validated['kabupaten_nama'] ?? null,
                'kecamatan_id' => $validated['kecamatan_id'] ?? null,
                'kecamatan_nama' => $validated['kecamatan_nama'] ?? null,
                'kelurahan_id' => $validated['kelurahan_id'] ?? null,
                'kelurahan_nama' => $validated['kelurahan_nama'] ?? null,
                'detail_lokasi' => $validated['detail_lokasi'] ?? null,
                'tempat' => $validated['tempat'] ?? null,
                'target_peserta' => $validated['target_peserta'] ?? 0,
                'is_primary' => true,
            ]]);
        }

        // Optional quick output indicator from the same form
        if ($request->filled('output_indikator')) {
            $kegiatan->outputs()->create([
                'indikator' => $request->input('output_indikator'),
                'target' => $request->input('output_target', 1),
                'satuan' => $request->input('output_satuan', 'Kegiatan'),
                'keterangan' => $request->input('output_keterangan'),
            ]);
        }

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', "Kegiatan '{$validated['name']}' berhasil ditambahkan.");
    }

    /**
     * Update the specified kegiatan.
     */
    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $program = $kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'rencana_pelaksanaan' => ['nullable', 'string', 'max:255'],
            'bulan_pelaksanaan' => ['nullable', 'string', 'max:100'],
            'tempat' => ['nullable', 'string', 'max:255'],
            'kabupaten_id' => ['nullable', 'string', 'max:10'],
            'kabupaten_nama' => ['nullable', 'string', 'max:100'],
            'kecamatan_id' => ['nullable', 'string', 'max:10'],
            'kecamatan_nama' => ['nullable', 'string', 'max:100'],
            'kelurahan_id' => ['nullable', 'string', 'max:15'],
            'kelurahan_nama' => ['nullable', 'string', 'max:100'],
            'detail_lokasi' => ['nullable', 'string', 'max:255'],
            'is_situasional' => ['nullable', 'boolean'],
            'target_peserta' => ['nullable', 'integer', 'min:0'],
            'anggaran_usulan' => ['required', 'numeric', 'min:0'],
            'anggaran_nphd' => ['nullable', 'numeric', 'min:0'],
            'keterangan_anggaran' => ['nullable', 'string', 'max:1000'],
            'tor_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'lokasis' => ['nullable', 'array'],
            'lokasis.*.kabupaten_id' => ['nullable', 'string', 'max:10'],
            'lokasis.*.kabupaten_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.kecamatan_id' => ['nullable', 'string', 'max:10'],
            'lokasis.*.kecamatan_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.kelurahan_id' => ['nullable', 'string', 'max:15'],
            'lokasis.*.kelurahan_nama' => ['nullable', 'string', 'max:100'],
            'lokasis.*.detail_lokasi' => ['nullable', 'string', 'max:255'],
            'lokasis.*.tempat' => ['nullable', 'string', 'max:255'],
            'lokasis.*.target_peserta' => ['nullable', 'integer', 'min:0'],
            'lokasis.*.is_primary' => ['nullable', 'boolean'],
        ]);

        $validated['target_peserta'] = $validated['target_peserta'] ?? 0;
        $validated['is_situasional'] = $request->boolean('is_situasional');
        $validated['anggaran_nphd'] = $validated['is_situasional'] ? 0 : ($validated['anggaran_nphd'] ?? 0);

        if (empty($validated['tempat']) && ! empty($validated['kabupaten_nama'])) {
            $parts = [];
            if (! empty($validated['detail_lokasi'])) {
                $parts[] = $validated['detail_lokasi'];
            }
            if (! empty($validated['kelurahan_nama'])) {
                $parts[] = 'Kel. '.$validated['kelurahan_nama'];
            }
            if (! empty($validated['kecamatan_nama'])) {
                $parts[] = 'Kec. '.$validated['kecamatan_nama'];
            }
            $parts[] = $validated['kabupaten_nama'];
            $parts[] = 'Jawa Barat';
            $validated['tempat'] = implode(', ', $parts);
        }

        if ($request->boolean('delete_tor')) {
            if ($kegiatan->tor_file && Storage::disk('public')->exists($kegiatan->tor_file)) {
                Storage::disk('public')->delete($kegiatan->tor_file);
            }
            $validated['tor_file'] = null;
            $validated['tor_original_name'] = null;
        } elseif ($request->hasFile('tor_file')) {
            if ($kegiatan->tor_file && Storage::disk('public')->exists($kegiatan->tor_file)) {
                Storage::disk('public')->delete($kegiatan->tor_file);
            }
            $file = $request->file('tor_file');
            $path = $file->store('tor_documents/kegiatans', 'public');
            $validated['tor_file'] = $path;
            $validated['tor_original_name'] = $file->getClientOriginalName();
        }

        $kegiatan->update($validated);

        // Sinkronisasi multi-lokasi
        if ($request->filled('lokasis') && is_array($request->input('lokasis'))) {
            $kegiatan->syncLokasis($request->input('lokasis'));
        } elseif (! empty($validated['kabupaten_nama']) || ! empty($validated['tempat'])) {
            $kegiatan->syncLokasis([[
                'kabupaten_id' => $validated['kabupaten_id'] ?? null,
                'kabupaten_nama' => $validated['kabupaten_nama'] ?? null,
                'kecamatan_id' => $validated['kecamatan_id'] ?? null,
                'kecamatan_nama' => $validated['kecamatan_nama'] ?? null,
                'kelurahan_id' => $validated['kelurahan_id'] ?? null,
                'kelurahan_nama' => $validated['kelurahan_nama'] ?? null,
                'detail_lokasi' => $validated['detail_lokasi'] ?? null,
                'tempat' => $validated['tempat'] ?? null,
                'target_peserta' => $validated['target_peserta'] ?? 0,
                'is_primary' => true,
            ]]);
        }

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', "Kegiatan '{$kegiatan->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified kegiatan.
     */
    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $program = $kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        if ($kegiatan->tor_file && Storage::disk('public')->exists($kegiatan->tor_file)) {
            Storage::disk('public')->delete($kegiatan->tor_file);
        }

        $name = $kegiatan->name;
        $kegiatan->delete();

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', "Kegiatan '{$name}' berhasil dihapus.");
    }

    /**
     * Download optional TOR/Proposal document for a kegiatan.
     */
    public function downloadTor(Kegiatan $kegiatan): StreamedResponse|RedirectResponse
    {
        $program = $kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        if (! $kegiatan->tor_file || ! Storage::disk('public')->exists($kegiatan->tor_file)) {
            return redirect()->route('perencanaan.program.show', $program)
                ->with('error', 'Dokumen TOR/Proposal kegiatan tidak ditemukan atau belum dilampirkan.');
        }

        $filename = $kegiatan->tor_original_name ?: basename($kegiatan->tor_file);

        return Storage::disk('public')->download($kegiatan->tor_file, $filename);
    }

    /**
     * Store an output indicator for a kegiatan.
     */
    public function storeOutput(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $program = $kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $validated = $request->validate([
            'indikator' => ['required', 'string', 'max:255'],
            'target' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $kegiatan->outputs()->create($validated);

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Indikator output kegiatan berhasil ditambahkan.');
    }

    /**
     * Update an output indicator.
     */
    public function updateOutput(Request $request, KegiatanOutput $output): RedirectResponse
    {
        $program = $output->kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $validated = $request->validate([
            'indikator' => ['required', 'string', 'max:255'],
            'target' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['required', 'string', 'max:50'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $output->update($validated);

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Target capaian berhasil diperbarui.');
    }

    /**
     * Delete an output indicator.
     */
    public function destroyOutput(KegiatanOutput $output): RedirectResponse
    {
        $program = $output->kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $output->delete();

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Indikator output berhasil dihapus.');
    }

    /**
     * Store an outcome indicator for a kegiatan.
     */
    public function storeOutcome(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $program = $kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $validated = $request->validate([
            'deskripsi' => ['required', 'string', 'max:500'],
            'indikator' => ['required', 'string', 'max:255'],
            'baseline' => ['nullable', 'numeric', 'min:0'],
            'target' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['baseline'] = $validated['baseline'] ?? 0;

        $kegiatan->outcomes()->create($validated);

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Indikator outcome kegiatan berhasil ditambahkan.');
    }

    /**
     * Delete an outcome indicator.
     */
    public function destroyOutcome(KegiatanOutcome $outcome): RedirectResponse
    {
        $program = $outcome->kegiatan->program;

        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses ke bidang ini.');
        }

        $outcome->delete();

        return redirect()->route('perencanaan.program.show', $program)
            ->with('success', 'Indikator outcome berhasil dihapus.');
    }

    /**
     * Unduh template file Excel untuk input Kegiatan & Anggaran.
     */
    public function downloadTemplate(ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        $headers = [
            'Nama Program',
            'Nama Kegiatan',
            'Bulan / Waktu Pelaksanaan',
            'Kabupaten / Kota (Jawa Barat)',
            'Detail Lokasi / Tempat',
            'Target Peserta (Orang)',
            'Anggaran Usulan (Rp)',
            'Anggaran NPHD (Rp)',
            'Keterangan Anggaran',
            'Indikator Output',
            'Target Output',
            'Satuan Output',
        ];

        $sampleRows = [
            [
                'Penyelenggaraan Jambore Daerah Jawa Barat 2026',
                'Jambore Daerah Penggalang Jabar 2026',
                'Juni 2026',
                'Kabupaten Sumedang',
                'Bumi Perkemahan Kiara Payung, Sukasari',
                2000,
                120000000,
                100000000,
                'Alokasi konsumsi, tenda, materi pelatihan, dan logistik perkemahan',
                'Jumlah peserta terdidik Penggalang yang mengikuti Jamda',
                2000,
                'Orang',
            ],
            [
                'Penyelenggaraan Jambore Daerah Jawa Barat 2026',
                'Rapat Koordinasi Pimpinan Kontingen Cabang se-Jawa Barat',
                'April 2026',
                'Kota Bandung',
                'Gedung Kwarda Jawa Barat, Jl. Cikutra',
                54,
                15000000,
                15000000,
                'Akomodasi dan konsumsi utusan 27 Kwarcab se-Jabar',
                'Jumlah Kwarcab yang hadir rapat koordinasi',
                27,
                'Kwarcab',
            ],
            [
                'Peningkatan Mutu dan Akreditasi Pelatih Pembina Pramuka',
                'Kursus Pembina Pramuka Mahir Lanjutan (KML) Golongan Siaga',
                'Juli 2026',
                'Kabupaten Garut',
                'Pusdiklatcab Garut',
                80,
                45000000,
                40000000,
                'Honor narasumber, kit peserta, dan sertifikasi Kwarda',
                'Jumlah pembina yang lulus sertifikasi KML',
                80,
                'Pembina',
            ],
        ];

        $columnFormats = [
            5 => 'number',
            6 => 'currency',
            7 => 'currency',
            10 => 'number',
        ];

        return $spreadsheetService->downloadXmlSpreadsheet(
            'Template_Input_Kegiatan_Kwarda_Jabar.xls',
            'Template Kegiatan',
            $headers,
            $sampleRows,
            $columnFormats
        );
    }

    /**
     * Export rincian data kegiatan dan alokasi anggaran ke format spreadsheet Excel.
     */
    public function exportExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $allowedBidangIds = $user->accessibleBidangIds();

        $query = Kegiatan::with(['program.bidang', 'outputs', 'laporan', 'lokasis']);

        if ($programId = $request->input('program_id')) {
            $targetProg = Program::find($programId);
            if ($targetProg && in_array((int) $targetProg->bidang_id, $allowedBidangIds, true)) {
                $query->where('program_id', $programId);
            }
        }
        if ($bidangId = $request->input('bidang_id')) {
            if (in_array((int) $bidangId, $allowedBidangIds, true)) {
                $query->whereHas('program', fn ($q) => $q->where('bidang_id', $bidangId));
            }
        }
        if ($periodId = $request->input('period_id')) {
            $query->whereHas('program', fn ($q) => $q->where('planning_period_id', $periodId));
        }
        if ($kabupatenId = $request->input('kabupaten_id')) {
            $query->where(function ($q) use ($kabupatenId) {
                $q->where('kabupaten_id', $kabupatenId)
                    ->orWhereHas('lokasis', fn ($lq) => $lq->where('kabupaten_id', $kabupatenId));
            });
        }

        $kegiatans = $query->orderBy('program_id')->orderBy('id')->get();

        $headers = [
            'No',
            'Bidang Pelaksana',
            'Nama Program',
            'Nama Kegiatan',
            'Waktu / Bulan',
            'Kabupaten / Kota',
            'Detail Lokasi / Tempat',
            'Target Peserta',
            'Anggaran Usulan',
            'Anggaran NPHD',
            'Keterangan Anggaran',
            'Indikator Capaian Output',
            'Status Pelaporan Monev',
        ];

        $rows = [];
        $no = 1;
        foreach ($kegiatans as $k) {
            $outputStr = $k->outputs->map(fn ($o) => "{$o->indikator}: {$o->target} {$o->satuan}")->implode('; ');
            $statusMonev = $k->laporan ? 'SUDAH LAPOR' : 'BELUM LAPOR';

            $kabupatenDisplay = $k->lokasis->isNotEmpty()
                ? $k->lokasis->pluck('kabupaten_nama')->filter()->unique()->implode(', ')
                : ($k->kabupaten_nama ?: '-');

            $tempatDisplay = $k->lokasis->isNotEmpty()
                ? $k->lokasis->map(fn ($l) => $l->label_ringkas)->implode('; ')
                : ($k->tempat ?: '-');

            $rows[] = [
                $no++,
                $k->program?->bidang?->name ?? '-',
                $k->program?->name ?? '-',
                $k->name,
                $k->bulan_pelaksanaan ?: ($k->rencana_pelaksanaan ?: '-'),
                $kabupatenDisplay,
                $tempatDisplay,
                (int) $k->target_peserta,
                (float) $k->anggaran_usulan,
                (float) $k->anggaran_nphd,
                $k->keterangan_anggaran ?: '-',
                $outputStr ?: '-',
                $statusMonev,
            ];
        }

        $columnFormats = [
            7 => 'number',
            8 => 'currency',
            9 => 'currency',
        ];

        $filename = $request->filled('program_id')
            ? 'Rincian_Kegiatan_Program_'.($kegiatans->first()?->program?->id ?? 'Data').'.xls'
            : 'Rekap_Seluruh_Kegiatan_Kwarda_Jabar.xls';

        return $spreadsheetService->downloadXmlSpreadsheet(
            $filename,
            'Rincian Kegiatan',
            $headers,
            $rows,
            $columnFormats
        );
    }

    /**
     * Import data kegiatan dan rincian anggaran dari berkas spreadsheet (.xlsx, .xls, .csv).
     */
    public function importExcel(Request $request, ExcelSpreadsheetService $spreadsheetService): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'],
            'program_id' => ['nullable', 'integer'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $allowedBidangIds = $user->accessibleBidangIds();

        $rawRows = $spreadsheetService->parseUploadedFile($request->file('file'));

        if (count($rawRows) < 2) {
            return redirect()->back()->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
        }

        $contextProgram = null;
        if ($request->filled('program_id')) {
            $contextProgram = Program::find($request->input('program_id'));
            if ($contextProgram && ! $user->canAccessBidang($contextProgram->bidang_id)) {
                abort(403, 'Anda tidak memiliki hak akses ke program bidang ini.');
            }
        }

        $allAccessiblePrograms = Program::with('bidang')
            ->whereIn('bidang_id', $allowedBidangIds)
            ->get();

        $importedCount = 0;
        $skippedCount = 0;

        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $kegiatanName = trim((string) ($row[1] ?? ''));

            // Jika row 1 kosong, cek apakah program ada di row 0
            if (empty($kegiatanName) && ! empty($row[0])) {
                $kegiatanName = trim((string) $row[0]);
            }

            if (empty($kegiatanName)) {
                continue;
            }

            // 1. Tentukan Program
            $targetProgram = $contextProgram;
            if (! $targetProgram) {
                $progName = trim((string) ($row[0] ?? ''));
                if (! empty($progName)) {
                    $targetProgram = $allAccessiblePrograms->first(function ($p) use ($progName) {
                        return strcasecmp($p->name, $progName) === 0
                            || str_contains(strtolower($p->name), strtolower($progName))
                            || str_contains(strtolower($progName), strtolower($p->name));
                    });
                }
            }

            // Fallback ke program pertama yang dapat diakses jika belum ditemukan
            if (! $targetProgram) {
                $targetProgram = $allAccessiblePrograms->first();
            }

            if (! $targetProgram || ! $user->canAccessBidang($targetProgram->bidang_id)) {
                $skippedCount++;

                continue;
            }

            // 2. Waktu & Lokasi (Dukung multi-kabupaten jika dipisah koma/titik koma)
            $waktu = trim((string) ($row[2] ?? ''));
            $kabupatenInput = trim((string) ($row[3] ?? ''));
            $detailTempat = trim((string) ($row[4] ?? ''));

            $kabParts = preg_split('/[;,]/', $kabupatenInput, -1, PREG_SPLIT_NO_EMPTY);
            $lokasisToSync = [];
            $primaryKabId = null;
            $primaryKabNama = null;

            if (! empty($kabParts)) {
                foreach ($kabParts as $kIdx => $part) {
                    $cleanedPart = trim($part);
                    $kabMeta = $spreadsheetService->resolveKabupaten($cleanedPart);
                    $kId = $kabMeta ? $kabMeta['id'] : null;
                    $kNama = $kabMeta ? $kabMeta['nama'] : $cleanedPart;

                    if ($kIdx === 0) {
                        $primaryKabId = $kId;
                        $primaryKabNama = $kNama;
                    }

                    $lokasisToSync[] = [
                        'kabupaten_id' => $kId,
                        'kabupaten_nama' => $kNama,
                        'detail_lokasi' => $detailTempat ?: null,
                        'tempat' => $detailTempat ? "{$detailTempat}, {$kNama}" : $kNama,
                        'target_peserta' => (int) $spreadsheetService->cleanNumber($row[5] ?? 0),
                        'is_primary' => $kIdx === 0,
                    ];
                }
            } else {
                $lokasisToSync[] = [
                    'detail_lokasi' => $detailTempat ?: null,
                    'tempat' => $detailTempat ?: null,
                    'target_peserta' => (int) $spreadsheetService->cleanNumber($row[5] ?? 0),
                    'is_primary' => true,
                ];
            }

            $tempatLengkap = $detailTempat;
            if ($primaryKabNama && ! str_contains($detailTempat, $primaryKabNama)) {
                $tempatLengkap = $detailTempat ? "{$detailTempat}, {$primaryKabNama}" : $primaryKabNama;
            }

            // 3. Anggaran & Peserta
            $targetPeserta = (int) $spreadsheetService->cleanNumber($row[5] ?? 0);
            $anggaranUsulan = $spreadsheetService->cleanNumber($row[6] ?? 0);
            $anggaranNphd = $spreadsheetService->cleanNumber($row[7] ?? 0);
            $keterangan = trim((string) ($row[8] ?? ''));

            // 4. Buat / Perbarui Kegiatan
            $kegiatan = Kegiatan::updateOrCreate([
                'program_id' => $targetProgram->id,
                'name' => $kegiatanName,
            ], [
                'bulan_pelaksanaan' => $waktu ?: null,
                'rencana_pelaksanaan' => $waktu ?: null,
                'kabupaten_id' => $primaryKabId,
                'kabupaten_nama' => $primaryKabNama,
                'tempat' => $tempatLengkap ?: null,
                'detail_lokasi' => $detailTempat ?: null,
                'target_peserta' => $targetPeserta,
                'anggaran_usulan' => $anggaranUsulan,
                'anggaran_nphd' => $anggaranNphd,
                'keterangan_anggaran' => $keterangan ?: null,
                'is_situasional' => false,
            ]);

            // Sinkronisasi multi-lokasi
            $kegiatan->syncLokasis($lokasisToSync);

            // 5. Buat Indikator Output jika tersedia di berkas Excel
            $indikator = trim((string) ($row[9] ?? ''));
            if (! empty($indikator)) {
                $targetOutput = $spreadsheetService->cleanNumber($row[10] ?? 1);
                $satuanOutput = trim((string) ($row[11] ?? 'Kegiatan')) ?: 'Kegiatan';

                $kegiatan->outputs()->updateOrCreate([
                    'indikator' => $indikator,
                ], [
                    'target' => $targetOutput > 0 ? $targetOutput : 1,
                    'satuan' => $satuanOutput,
                ]);
            }

            $importedCount++;
        }

        $msg = "Berhasil mengimpor {$importedCount} data kegiatan dan alokasi anggaran.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} baris dilewati karena hak akses bidang).";
        }

        return redirect()->back()->with('success', $msg);
    }
}
