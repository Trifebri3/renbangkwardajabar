<?php

namespace App\Http\Controllers\monev;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\KegiatanLaporanPhoto;
use App\Models\User;
use App\Services\ExcelSpreadsheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KegiatanLaporanController extends Controller
{
    /**
     * Tampilkan form pelaporan / realisasi kegiatan.
     */
    public function create(Kegiatan $kegiatan): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($kegiatan->program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melaporkan kegiatan bidang ini.');
        }

        // Load relasi
        $kegiatan->load(['program.bidang', 'program.planningPeriod', 'outputs', 'laporan.photos', 'lokasis']);

        $laporan = $kegiatan->laporan;

        return view('monev.lapor', compact('kegiatan', 'laporan'));
    }

    /**
     * Simpan atau perbarui laporan realisasi kegiatan.
     */
    public function store(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($kegiatan->program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengisi laporan kegiatan bidang ini.');
        }

        $validated = $request->validate([
            'realisasi_tanggal_mulai' => ['nullable', 'date'],
            'realisasi_tanggal_selesai' => ['nullable', 'date', 'after_or_equal:realisasi_tanggal_mulai'],
            'realisasi_waktu_deskripsi' => ['nullable', 'string', 'max:255'],
            'realisasi_tempat' => ['nullable', 'string', 'max:255'],
            'realisasi_anggaran' => ['required', 'numeric', 'min:0'],
            'sumber_anggaran_realisasi' => ['nullable', 'string', 'max:255'],
            'penjelasan_anggaran' => ['nullable', 'string', 'max:2000'],
            'realisasi_peserta' => ['nullable', 'integer', 'min:0'],
            'deskripsi_hasil' => ['nullable', 'string', 'max:3000'],
            'kendala_hambatan' => ['nullable', 'string', 'max:2000'],
            'solusi_tindak_lanjut' => ['nullable', 'string', 'max:2000'],
            'laporan_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'outputs' => ['nullable', 'array'],
            'outputs.*.id' => ['nullable', 'integer'],
            'outputs.*.realisasi' => ['nullable', 'numeric', 'min:0'],
            'outputs.*.keterangan' => ['nullable', 'string', 'max:500'],
            'compressed_photos' => ['nullable', 'array'],
            'compressed_photos.*' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'lokasis' => ['nullable', 'array'],
            'lokasis.*.id' => ['nullable', 'integer'],
            'lokasis.*.status_realisasi' => ['nullable', 'string', 'max:30'],
            'lokasis.*.realisasi_peserta' => ['nullable', 'integer', 'min:0'],
            'lokasis.*.realisasi_tempat' => ['nullable', 'string', 'max:255'],
            'lokasis.*.catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // 1. Proses data laporan utama
        $laporanData = [
            'kegiatan_id' => $kegiatan->id,
            'user_id' => $user->id,
            'status' => 'submitted',
            'realisasi_tanggal_mulai' => $validated['realisasi_tanggal_mulai'] ?? null,
            'realisasi_tanggal_selesai' => $validated['realisasi_tanggal_selesai'] ?? null,
            'realisasi_waktu_deskripsi' => $validated['realisasi_waktu_deskripsi'] ?? null,
            'realisasi_tempat' => $validated['realisasi_tempat'] ?? $kegiatan->tempat,
            'realisasi_anggaran' => $validated['realisasi_anggaran'],
            'sumber_anggaran_realisasi' => $validated['sumber_anggaran_realisasi'] ?? null,
            'penjelasan_anggaran' => $validated['penjelasan_anggaran'] ?? null,
            'realisasi_peserta' => $validated['realisasi_peserta'] ?? 0,
            'deskripsi_hasil' => $validated['deskripsi_hasil'] ?? null,
            'kendala_hambatan' => $validated['kendala_hambatan'] ?? null,
            'solusi_tindak_lanjut' => $validated['solusi_tindak_lanjut'] ?? null,
            'reported_at' => now(),
        ];

        // Format realisasi outputs array
        if (! empty($validated['outputs'])) {
            $laporanData['realisasi_output'] = $validated['outputs'];
        }

        // Handle LPJ document
        if ($request->boolean('delete_laporan_file')) {
            if ($kegiatan->laporan?->laporan_file && Storage::disk('public')->exists($kegiatan->laporan->laporan_file)) {
                Storage::disk('public')->delete($kegiatan->laporan->laporan_file);
            }
            $laporanData['laporan_file'] = null;
            $laporanData['laporan_original_name'] = null;
        } elseif ($request->hasFile('laporan_file')) {
            if ($kegiatan->laporan?->laporan_file && Storage::disk('public')->exists($kegiatan->laporan->laporan_file)) {
                Storage::disk('public')->delete($kegiatan->laporan->laporan_file);
            }
            $file = $request->file('laporan_file');
            $path = $file->store('monev/documents', 'public');
            $laporanData['laporan_file'] = $path;
            $laporanData['laporan_original_name'] = $file->getClientOriginalName();
        }

        // Update or create KegiatanLaporan
        $laporan = KegiatanLaporan::updateOrCreate(
            ['kegiatan_id' => $kegiatan->id],
            $laporanData
        );

        // 5. Update realisasi per titik lokasi kegiatan
        if ($request->filled('lokasis') && is_array($request->input('lokasis'))) {
            $kegiatan->load('lokasis');
            foreach ($request->input('lokasis') as $key => $locData) {
                $locId = $locData['id'] ?? (is_numeric($key) && $kegiatan->lokasis()->where('id', $key)->exists() ? $key : null);
                if ($locId) {
                    $loc = $kegiatan->lokasis()->find($locId);
                    if ($loc) {
                        $loc->update([
                            'status_realisasi' => $locData['status_realisasi'] ?? 'terlaksana',
                            'realisasi_peserta' => isset($locData['realisasi_peserta']) ? (int) $locData['realisasi_peserta'] : $loc->realisasi_peserta,
                            'realisasi_tempat' => $locData['realisasi_tempat'] ?? $loc->tempat,
                            'catatan' => $locData['catatan'] ?? null,
                        ]);
                    }
                }
            }
        }

        // 2. Simpan Foto Terkompresi (dari HTML5 Canvas / Base64 Data URL)
        if (! empty($validated['compressed_photos'])) {
            foreach ($validated['compressed_photos'] as $base64Data) {
                if (empty($base64Data) || ! str_contains($base64Data, ';base64,')) {
                    continue;
                }

                [$meta, $encodedData] = explode(';base64,', $base64Data);
                $decoded = base64_decode($encodedData);
                if ($decoded === false) {
                    continue;
                }

                $extension = str_contains($meta, 'png') ? 'png' : 'jpg';
                $filename = 'monev/photos/'.Str::uuid().'.'.$extension;

                Storage::disk('public')->put($filename, $decoded);

                KegiatanLaporanPhoto::create([
                    'kegiatan_laporan_id' => $laporan->id,
                    'photo_path' => $filename,
                    'caption' => null,
                ]);
            }
        }

        // 3. Simpan Foto Standar (jika diunggah via file input biasa)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photoFile) {
                $path = $photoFile->store('monev/photos', 'public');

                KegiatanLaporanPhoto::create([
                    'kegiatan_laporan_id' => $laporan->id,
                    'photo_path' => $path,
                    'caption' => null,
                ]);
            }
        }

        return redirect()->route('monev.kegiatan.show', $kegiatan)
            ->with('success', "Laporan realisasi kegiatan '{$kegiatan->name}' berhasil disimpan.");
    }

    /**
     * Tampilkan detail evaluasi & komparasi Perencanaan vs Realisasi.
     */
    public function show(Kegiatan $kegiatan): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce bidang isolation
        if (! $user->canAccessBidang($kegiatan->program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat laporan kegiatan bidang ini.');
        }

        $kegiatan->load([
            'program.bidang',
            'program.planningPeriod',
            'outputs',
            'lokasis',
            'laporan.photos',
            'laporan.user',
            'laporan.verifier',
        ]);

        $laporan = $kegiatan->laporan;

        return view('monev.show', compact('kegiatan', 'laporan'));
    }

    /**
     * Unduh berkas dokumen laporan LPJ.
     */
    public function downloadLaporan(KegiatanLaporan $laporan): StreamedResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->canAccessBidang($laporan->kegiatan->program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh dokumen laporan ini.');
        }

        if (! $laporan->hasLaporanFile()) {
            return back()->with('error', 'Dokumen laporan tidak ditemukan.');
        }

        $filename = $laporan->laporan_original_name ?: basename($laporan->laporan_file);

        return Storage::disk('public')->download($laporan->laporan_file, $filename);
    }

    /**
     * Hapus foto dokumentasi kegiatan.
     */
    public function destroyPhoto(KegiatanLaporanPhoto $photo): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $kegiatan = $photo->laporan->kegiatan;
        if (! $user->canAccessBidang($kegiatan->program->bidang_id)) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus foto dokumentasi ini.');
        }

        if (Storage::disk('public')->exists($photo->photo_path)) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    /**
     * Import data pelaporan monev & realisasi kegiatan dari berkas spreadsheet (.xlsx, .xls, .csv).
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
            return redirect()->back()->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
        }

        $allAccessibleKegiatans = Kegiatan::with(['program'])
            ->whereHas('program', fn ($q) => $q->whereIn('bidang_id', $allowedBidangIds))
            ->get();

        $importedCount = 0;
        $skippedCount = 0;

        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $kegiatanIdInput = trim((string) ($row[0] ?? ''));
            $kegiatanNameInput = trim((string) ($row[1] ?? ''));

            if (empty($kegiatanIdInput) && empty($kegiatanNameInput)) {
                continue;
            }

            // Cari kegiatan yang cocok
            $matchedKegiatan = null;
            if (! empty($kegiatanIdInput) && is_numeric($kegiatanIdInput)) {
                $matchedKegiatan = $allAccessibleKegiatans->firstWhere('id', (int) $kegiatanIdInput);
            }

            if (! $matchedKegiatan && ! empty($kegiatanNameInput)) {
                $matchedKegiatan = $allAccessibleKegiatans->first(function ($k) use ($kegiatanNameInput) {
                    return strcasecmp($k->name, $kegiatanNameInput) === 0
                        || str_contains(strtolower($k->name), strtolower($kegiatanNameInput))
                        || str_contains(strtolower($kegiatanNameInput), strtolower($k->name));
                });
            }

            if (! $matchedKegiatan) {
                $skippedCount++;

                continue;
            }

            $tglMulai = trim((string) ($row[2] ?? ''));
            $tglSelesai = trim((string) ($row[3] ?? ''));
            $waktuDesc = trim((string) ($row[4] ?? ''));
            $tempatRealisasi = trim((string) ($row[5] ?? ''));
            $realisasiAnggaran = $spreadsheetService->cleanNumber($row[6] ?? 0);
            $sumberAnggaran = trim((string) ($row[7] ?? ''));
            $realisasiPeserta = (int) $spreadsheetService->cleanNumber($row[8] ?? 0);
            $deskripsiHasil = trim((string) ($row[9] ?? ''));
            $kendala = trim((string) ($row[10] ?? ''));
            $solusi = trim((string) ($row[11] ?? ''));

            $validTglMulai = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglMulai) ? $tglMulai : null;
            $validTglSelesai = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglSelesai) ? $tglSelesai : null;

            KegiatanLaporan::updateOrCreate([
                'kegiatan_id' => $matchedKegiatan->id,
            ], [
                'user_id' => $user->id,
                'status' => 'submitted',
                'realisasi_tanggal_mulai' => $validTglMulai,
                'realisasi_tanggal_selesai' => $validTglSelesai,
                'realisasi_waktu_deskripsi' => $waktuDesc ?: null,
                'realisasi_tempat' => $tempatRealisasi ?: $matchedKegiatan->tempat,
                'realisasi_anggaran' => $realisasiAnggaran,
                'sumber_anggaran_realisasi' => $sumberAnggaran ?: 'Hibah NPHD Pemprov Jabar',
                'realisasi_peserta' => $realisasiPeserta,
                'deskripsi_hasil' => $deskripsiHasil ?: null,
                'kendala_hambatan' => $kendala ?: null,
                'solusi_tindak_lanjut' => $solusi ?: null,
                'reported_at' => now(),
            ]);

            $importedCount++;
        }

        $msg = "Berhasil mengimpor {$importedCount} data laporan realisasi kegiatan.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} baris dilewati karena kegiatan tidak ditemukan atau di luar hak akses bidang).";
        }

        return redirect()->route('monev.index')->with('success', $msg);
    }
}
