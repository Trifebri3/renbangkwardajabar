<?php

namespace App\Http\Controllers\eksekutif;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\Permission;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExecutiveDashboardController extends Controller
{
    /**
     * Koordinat pusat dan nama baku 27 Kabupaten / Kota di Jawa Barat.
     */
    protected array $jabarCoordinates = [
        '3201' => ['id' => '3201', 'nama' => 'Kabupaten Bogor', 'lat' => -6.5944, 'lng' => 106.7892],
        '3202' => ['id' => '3202', 'nama' => 'Kabupaten Sukabumi', 'lat' => -6.9277, 'lng' => 106.9299],
        '3203' => ['id' => '3203', 'nama' => 'Kabupaten Cianjur', 'lat' => -6.8222, 'lng' => 107.1394],
        '3204' => ['id' => '3204', 'nama' => 'Kabupaten Bandung', 'lat' => -7.0253, 'lng' => 107.5197],
        '3205' => ['id' => '3205', 'nama' => 'Kabupaten Garut', 'lat' => -7.2279, 'lng' => 107.9087],
        '3206' => ['id' => '3206', 'nama' => 'Kabupaten Tasikmalaya', 'lat' => -7.3582, 'lng' => 108.1105],
        '3207' => ['id' => '3207', 'nama' => 'Kabupaten Ciamis', 'lat' => -7.3256, 'lng' => 108.3533],
        '3208' => ['id' => '3208', 'nama' => 'Kabupaten Kuningan', 'lat' => -6.9764, 'lng' => 108.4831],
        '3209' => ['id' => '3209', 'nama' => 'Kabupaten Cirebon', 'lat' => -6.7645, 'lng' => 108.4789],
        '3210' => ['id' => '3210', 'nama' => 'Kabupaten Majalengka', 'lat' => -6.8361, 'lng' => 108.2275],
        '3211' => ['id' => '3211', 'nama' => 'Kabupaten Sumedang', 'lat' => -6.8586, 'lng' => 107.9266],
        '3212' => ['id' => '3212', 'nama' => 'Kabupaten Indramayu', 'lat' => -6.3264, 'lng' => 108.3200],
        '3213' => ['id' => '3213', 'nama' => 'Kabupaten Subang', 'lat' => -6.5585, 'lng' => 107.7597],
        '3214' => ['id' => '3214', 'nama' => 'Kabupaten Purwakarta', 'lat' => -6.5569, 'lng' => 107.4433],
        '3215' => ['id' => '3215', 'nama' => 'Kabupaten Karawang', 'lat' => -6.3073, 'lng' => 107.3019],
        '3216' => ['id' => '3216', 'nama' => 'Kabupaten Bekasi', 'lat' => -6.2383, 'lng' => 107.1405],
        '3217' => ['id' => '3217', 'nama' => 'Kabupaten Bandung Barat', 'lat' => -6.8294, 'lng' => 107.4975],
        '3218' => ['id' => '3218', 'nama' => 'Kabupaten Pangandaran', 'lat' => -7.7009, 'lng' => 108.4947],
        '3271' => ['id' => '3271', 'nama' => 'Kota Bogor', 'lat' => -6.5971, 'lng' => 106.8060],
        '3272' => ['id' => '3272', 'nama' => 'Kota Sukabumi', 'lat' => -6.9237, 'lng' => 106.9287],
        '3273' => ['id' => '3273', 'nama' => 'Kota Bandung', 'lat' => -6.9175, 'lng' => 107.6191],
        '3274' => ['id' => '3274', 'nama' => 'Kota Cirebon', 'lat' => -6.7320, 'lng' => 108.5523],
        '3275' => ['id' => '3275', 'nama' => 'Kota Bekasi', 'lat' => -6.2383, 'lng' => 106.9756],
        '3276' => ['id' => '3276', 'nama' => 'Kota Depok', 'lat' => -6.4025, 'lng' => 106.7942],
        '3277' => ['id' => '3277', 'nama' => 'Kota Cimahi', 'lat' => -6.8723, 'lng' => 107.5420],
        '3278' => ['id' => '3278', 'nama' => 'Kota Tasikmalaya', 'lat' => -7.3274, 'lng' => 108.2207],
        '3279' => ['id' => '3279', 'nama' => 'Kota Banjar', 'lat' => -7.3742, 'lng' => 108.5367],
    ];

    /**
     * Tampilkan Dashboard Eksekutif & Peta Jawa Barat.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Dapatkan periode aktif
        $periods = PlanningPeriod::orderBy('start_year', 'desc')->get();
        $selectedPeriodId = $request->query('period_id', $periods->where('is_active', true)->first()?->id ?? $periods->first()?->id);
        $activePeriod = $periods->firstWhere('id', (int) $selectedPeriodId) ?? $periods->first();

        // 2. Filter-filter
        $allBidangs = Bidang::where('is_active', true)->get();
        $selectedBidangId = $request->query('bidang_id');
        $selectedKabupatenId = $request->query('kabupaten_id');
        $selectedRealisasi = $request->query('status_realisasi'); // 'sudah_lapor', 'belum_lapor', or null (semua)

        // 3. Query Kegiatan Dasar
        $kegiatansQuery = Kegiatan::with(['program.bidang', 'program.planningPeriod', 'laporan.photos', 'outputs', 'lokasis'])
            ->whereHas('program', function ($q) use ($activePeriod) {
                if ($activePeriod) {
                    $q->where('planning_period_id', $activePeriod->id);
                }
            });

        if ($selectedBidangId) {
            $kegiatansQuery->whereHas('program', fn ($q) => $q->where('bidang_id', (int) $selectedBidangId));
        }

        if ($selectedKabupatenId) {
            $kegiatansQuery->where(function ($q) use ($selectedKabupatenId) {
                $q->where('kabupaten_id', $selectedKabupatenId)
                    ->orWhereHas('lokasis', fn ($lq) => $lq->where('kabupaten_id', $selectedKabupatenId));
            });
        }

        if ($selectedRealisasi === 'sudah_lapor') {
            $kegiatansQuery->whereHas('laporan');
        } elseif ($selectedRealisasi === 'belum_lapor') {
            $kegiatansQuery->whereDoesntHave('laporan');
        }

        $allKegiatans = $kegiatansQuery->get();

        // 4. Hitung Agregat Finansial & Operasional
        $totalKegiatan = $allKegiatans->count();
        $reportedKegiatans = $allKegiatans->filter(fn ($k) => $k->laporan !== null);
        $totalSudahLapor = $reportedKegiatans->count();
        $totalBelumLapor = $totalKegiatan - $totalSudahLapor;
        $persenLapor = $totalKegiatan > 0 ? round(($totalSudahLapor / $totalKegiatan) * 100, 1) : 0;

        $totalUsulanAnggaran = (float) $allKegiatans->sum('anggaran_usulan');
        $totalNphdAnggaran = (float) $allKegiatans->sum('anggaran_nphd');
        $totalRealisasiAnggaran = (float) $reportedKegiatans->sum(fn ($k) => (float) $k->laporan->realisasi_anggaran);
        $persenPenyerapanUsulan = $totalUsulanAnggaran > 0 ? round(($totalRealisasiAnggaran / $totalUsulanAnggaran) * 100, 1) : 0;
        $totalSisaEfisiensi = $totalUsulanAnggaran - $totalRealisasiAnggaran;

        $totalTargetPeserta = (int) $allKegiatans->sum('target_peserta');
        $totalRealisasiPeserta = (int) $reportedKegiatans->sum(fn ($k) => (int) $k->laporan->realisasi_peserta);
        $persenPeserta = $totalTargetPeserta > 0 ? round(($totalRealisasiPeserta / $totalTargetPeserta) * 100, 1) : 0;

        // 5. Indikator Kinerja Kwarda (IKK) & Penentuan Status Sunda (LUMPAT / LEMPANG / NGORONDANG)
        // Skor IKK = 40% Pelaporan + 40% Penyerapan + 20% Peserta
        $skorIkk = round(
            ($persenLapor * 0.4) +
            (min($persenPenyerapanUsulan, 100) * 0.4) +
            (min($persenPeserta, 100) * 0.2),
            1
        );

        $ikkStatus = $this->determineSundaStatus($skorIkk);
        $penyerapanStatus = $this->determineSundaStatus($persenPenyerapanUsulan);
        $pesertaStatus = $this->determineSundaStatus($persenPeserta);

        // 6. Matriks Kinerja per Bidang dengan Status Sunda
        $bidangPerformances = $allBidangs->map(function ($b) use ($activePeriod) {
            $progs = Program::where('bidang_id', $b->id)
                ->when($activePeriod, fn ($q) => $q->where('planning_period_id', $activePeriod->id))
                ->with(['kegiatans.laporan', 'kegiatans.lokasis'])
                ->get();

            $kegs = $progs->flatMap->kegiatans;
            $count = $kegs->count();
            $reported = $kegs->filter(fn ($k) => $k->laporan !== null)->count();
            $usulan = (float) $kegs->sum('anggaran_usulan');
            $realisasi = (float) $kegs->filter(fn ($k) => $k->laporan !== null)->sum(fn ($k) => (float) $k->laporan->realisasi_anggaran);

            $persenLapor = $count > 0 ? round(($reported / $count) * 100) : 0;
            $persenSerap = $usulan > 0 ? round(($realisasi / $usulan) * 100, 1) : 0;

            // Skor Bidang
            $skorBidang = round(($persenLapor * 0.5) + (min($persenSerap, 100) * 0.5), 1);
            $sundaStatus = $this->determineSundaStatus($skorBidang);

            return [
                'bidang' => $b,
                'kegiatans_count' => $count,
                'reported_count' => $reported,
                'pending_count' => $count - $reported,
                'progress_percent' => $persenLapor,
                'usulan' => $usulan,
                'realisasi' => $realisasi,
                'penyerapan_percent' => $persenSerap,
                'skor' => $skorBidang,
                'status' => $sundaStatus,
            ];
        });

        // 7. Agregasi Spasial 27 Kabupaten/Kota Jawa Barat
        $kabupatenMapData = [];
        foreach ($this->jabarCoordinates as $kabId => $meta) {
            $cleanMeta = strtolower(str_replace(['Kabupaten ', 'Kota '], '', $meta['nama']));

            $kegsInKab = $allKegiatans->filter(function ($k) use ($kabId, $cleanMeta) {
                $kKabClean = str_replace('.', '', (string) $k->kabupaten_id);
                if ($k->kabupaten_id === $kabId || $kKabClean === $kabId || ($k->kabupaten_nama && str_contains(strtolower($k->kabupaten_nama), $cleanMeta))) {
                    return true;
                }

                return $k->lokasis->contains(function ($loc) use ($kabId, $cleanMeta) {
                    $locKabClean = str_replace('.', '', (string) $loc->kabupaten_id);

                    return $loc->kabupaten_id === $kabId ||
                        $locKabClean === $kabId ||
                        ($loc->kabupaten_nama && str_contains(strtolower($loc->kabupaten_nama), $cleanMeta));
                });
            });

            $kabCount = $kegsInKab->count();
            $kabReported = $kegsInKab->filter(fn ($k) => $k->laporan !== null)->count();
            $kabUsulan = (float) $kegsInKab->sum('anggaran_usulan');
            $kabNphd = (float) $kegsInKab->sum('anggaran_nphd');
            $kabRealisasi = (float) $kegsInKab->filter(fn ($k) => $k->laporan !== null)->sum(fn ($k) => (float) $k->laporan->realisasi_anggaran);
            $kabTargetPeserta = (int) $kegsInKab->sum('target_peserta');
            $kabRealisasiPeserta = (int) $kegsInKab->filter(fn ($k) => $k->laporan !== null)->sum(fn ($k) => (int) $k->laporan->realisasi_peserta);

            $persenSerapan = $kabUsulan > 0 ? round(($kabRealisasi / $kabUsulan) * 100, 1) : 0.0;
            $persenLapor = $kabCount > 0 ? round(($kabReported / $kabCount) * 100, 1) : 0.0;
            $persenPeserta = $kabTargetPeserta > 0 ? round(($kabRealisasiPeserta / $kabTargetPeserta) * 100, 1) : 0.0;
            $kabSkor = (int) round($persenSerapan > 0 ? ($persenSerapan * 0.6 + $persenLapor * 0.4) : $persenLapor);
            $kabStatus = $kabCount > 0 ? $this->determineSundaStatus($kabSkor) : null;

            $kabupatenMapData[$kabId] = [
                'id' => $kabId,
                'nama' => $meta['nama'],
                'lat' => $meta['lat'],
                'lng' => $meta['lng'],
                'kegiatan_count' => $kabCount,
                'reported_count' => $kabReported,
                'pending_count' => $kabCount - $kabReported,
                'usulan' => $kabUsulan,
                'nphd' => $kabNphd,
                'realisasi' => $kabRealisasi,
                'sisa_anggaran' => max(0, $kabUsulan - $kabRealisasi),
                'target_peserta' => $kabTargetPeserta,
                'realisasi_peserta' => $kabRealisasiPeserta,
                'persen_serapan' => $persenSerapan,
                'persen_lapor' => $persenLapor,
                'persen_peserta' => $persenPeserta,
                'skor' => $kabSkor,
                'status' => $kabStatus,
                'kegiatans' => $kegsInKab->map(fn ($k) => [
                    'id' => $k->id,
                    'name' => $k->name,
                    'bidang_id' => $k->program->bidang_id,
                    'bidang' => $k->program->bidang->code,
                    'bidang_name' => $k->program->bidang->name,
                    'tempat' => $k->tempat,
                    'is_multi_lokasi' => $k->is_multi_lokasi,
                    'daftar_lokasi' => $k->daftar_lokasi,
                    'lokasis' => $k->lokasis->map(fn ($l) => [
                        'kabupaten_id' => $l->kabupaten_id,
                        'kabupaten_nama' => $l->kabupaten_nama,
                        'label' => $l->label_ringkas,
                        'tempat' => $l->tempat,
                    ])->values()->all(),
                    'target_peserta' => (int) $k->target_peserta,
                    'realisasi_peserta' => $k->laporan ? (int) $k->laporan->realisasi_peserta : 0,
                    'usulan' => (float) $k->anggaran_usulan,
                    'nphd' => (float) $k->anggaran_nphd,
                    'realisasi' => $k->laporan ? (float) $k->laporan->realisasi_anggaran : null,
                    'is_reported' => $k->laporan !== null,
                    'url' => route('monev.kegiatan.show', $k),
                    'photos' => $k->laporan ? $k->laporan->photos->map(fn ($p) => [
                        'id' => $p->id,
                        'url' => $p->url,
                        'caption' => $p->caption ?? 'Dokumentasi Kegiatan',
                    ])->values()->all() : [],
                ])->values()->all(),
            ];
        }

        // 8. Pengaturan Hak Akses (Semua Role & Role dengan permission)
        $allRoles = Role::orderBy('name')->get();
        $permission = Permission::where('slug', 'dashboard.eksekutif.view')->first();
        $allowedRoleIds = $permission ? $permission->roles()->pluck('roles.id')->toArray() : [];

        $sundaPerformanceSummary = [
            'lumpat' => collect($kabupatenMapData)->filter(fn ($k) => ($k['status']['code'] ?? '') === 'lumpat')->count(),
            'lempang' => collect($kabupatenMapData)->filter(fn ($k) => ($k['status']['code'] ?? '') === 'lempang')->count(),
            'ngorondang' => collect($kabupatenMapData)->filter(fn ($k) => ($k['status']['code'] ?? '') === 'ngorondang')->count(),
        ];

        return view('eksekutif.index', compact(
            'periods',
            'activePeriod',
            'allBidangs',
            'selectedPeriodId',
            'selectedBidangId',
            'selectedKabupatenId',
            'selectedRealisasi',
            'totalKegiatan',
            'totalSudahLapor',
            'totalBelumLapor',
            'persenLapor',
            'totalUsulanAnggaran',
            'totalNphdAnggaran',
            'totalRealisasiAnggaran',
            'persenPenyerapanUsulan',
            'totalSisaEfisiensi',
            'totalTargetPeserta',
            'totalRealisasiPeserta',
            'persenPeserta',
            'skorIkk',
            'ikkStatus',
            'penyerapanStatus',
            'pesertaStatus',
            'bidangPerformances',
            'kabupatenMapData',
            'sundaPerformanceSummary',
            'allRoles',
            'allowedRoleIds'
        ));
    }

    /**
     * Update peran/role mana saja yang memiliki hak akses melihat Dashboard Eksekutif.
     */
    public function updateAccess(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Enforce admin only
        if (! $user->hasRole('admin')) {
            abort(403, 'Hanya Administrator yang berwenang mengubah hak akses dashboard eksekutif.');
        }

        $validated = $request->validate([
            'role_ids' => ['nullable', 'array'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
        ]);

        $permission = Permission::firstOrCreate(
            ['slug' => 'dashboard.eksekutif.view'],
            [
                'name' => 'Akses Dashboard Eksekutif & Peta',
                'module' => 'Dashboard Utama',
                'description' => 'Melihat dashboard eksekutif rekapitulasi, peta Jawa Barat, dan indikator kinerja',
            ]
        );

        $selectedRoleIds = $validated['role_ids'] ?? [];

        // Pastikan role admin selalu memiliki hak akses
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole && ! in_array($adminRole->id, $selectedRoleIds, true)) {
            $selectedRoleIds[] = $adminRole->id;
        }

        $permission->roles()->sync($selectedRoleIds);

        return redirect()->route('eksekutif.index')
            ->with('success', 'Pengaturan hak akses Dashboard Eksekutif berhasil diperbarui.');
    }

    /**
     * Tentukan status indikator Sunda: LUMPAT, LEMPANG, atau NGORONDANG.
     */
    protected function determineSundaStatus(float $score): array
    {
        if ($score >= 80) {
            return [
                'code' => 'lumpat',
                'title' => 'LUMPAT',
                'subtitle' => 'Kinerja Sangat Cepat & Melaju Kencang',
                'badge_class' => 'bg-emerald-500 text-white shadow-emerald-500/30',
                'card_class' => 'from-emerald-900 to-teal-800 border-emerald-500/40',
                'anim_class' => 'anim-lumpat',
                'color' => '#10b981',
                'score' => $score,
                'gif' => asset('animasi/lumpat.gif'),
            ];
        }

        if ($score >= 50) {
            return [
                'code' => 'lempang',
                'title' => 'LEMPANG',
                'subtitle' => 'Kinerja Berjalan Stabil & Terkendali',
                'badge_class' => 'bg-amber-500 text-white shadow-amber-500/30',
                'card_class' => 'from-amber-900 to-yellow-800 border-amber-500/40',
                'anim_class' => 'anim-lempang',
                'color' => '#f59e0b',
                'score' => $score,
                'gif' => asset('animasi/lempang.gif'),
            ];
        }

        return [
            'code' => 'ngorondang',
            'title' => 'NGORONDANG',
            'subtitle' => 'Perlu Akselerasi & Dorongan Segera',
            'badge_class' => 'bg-rose-600 text-white shadow-rose-600/30',
            'card_class' => 'from-rose-950 to-red-900 border-rose-500/40',
            'anim_class' => 'anim-ngorondang',
            'color' => '#ef4444',
            'score' => $score,
            'gif' => asset('animasi/ngorondang.gif'),
        ];
    }
}
