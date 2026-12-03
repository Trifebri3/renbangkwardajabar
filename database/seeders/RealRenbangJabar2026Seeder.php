<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\KegiatanLaporanPhoto;
use App\Models\KegiatanLokasi;
use App\Models\KegiatanOutcome;
use App\Models\KegiatanOutput;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangBudgetItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RealRenbangJabar2026Seeder extends Seeder
{
    /**
     * Referensi 27 Kabupaten/Kota Provinsi Jawa Barat untuk pemetaan lokasi & peta eksekutif.
     *
     * @var array<string, array{id: string, nama: string}>
     */
    private const KABUPATEN_MAP = [
        'Kab. Bogor' => ['id' => '3201', 'nama' => 'Kabupaten Bogor'],
        'Kab. Sukabumi' => ['id' => '3202', 'nama' => 'Kabupaten Sukabumi'],
        'Kab. Cianjur' => ['id' => '3203', 'nama' => 'Kabupaten Cianjur'],
        'Kab. Bandung' => ['id' => '3204', 'nama' => 'Kabupaten Bandung'],
        'Kab. Garut' => ['id' => '3205', 'nama' => 'Kabupaten Garut'],
        'Kab. Tasikmalaya' => ['id' => '3206', 'nama' => 'Kabupaten Tasikmalaya'],
        'Kab. Ciamis' => ['id' => '3207', 'nama' => 'Kabupaten Ciamis'],
        'Kab. Kuningan' => ['id' => '3208', 'nama' => 'Kabupaten Kuningan'],
        'Kab. Cirebon' => ['id' => '3209', 'nama' => 'Kabupaten Cirebon'],
        'Kab. Majalengka' => ['id' => '3210', 'nama' => 'Kabupaten Majalengka'],
        'Kab. Sumedang' => ['id' => '3211', 'nama' => 'Kabupaten Sumedang'],
        'Kab. Indramayu' => ['id' => '3212', 'nama' => 'Kabupaten Indramayu'],
        'Kab. Subang' => ['id' => '3213', 'nama' => 'Kabupaten Subang'],
        'Kab. Purwakarta' => ['id' => '3214', 'nama' => 'Kabupaten Purwakarta'],
        'Kab. Karawang' => ['id' => '3215', 'nama' => 'Kabupaten Karawang'],
        'Kab. Bekasi' => ['id' => '3216', 'nama' => 'Kabupaten Bekasi'],
        'Kab. Bandung Barat' => ['id' => '3217', 'nama' => 'Kabupaten Bandung Barat'],
        'Kab. Pangandaran' => ['id' => '3218', 'nama' => 'Kabupaten Pangandaran'],
        'Kota Bogor' => ['id' => '3271', 'nama' => 'Kota Bogor'],
        'Kota Sukabumi' => ['id' => '3272', 'nama' => 'Kota Sukabumi'],
        'Kota Bandung' => ['id' => '3273', 'nama' => 'Kota Bandung'],
        'Kota Cirebon' => ['id' => '3274', 'nama' => 'Kota Cirebon'],
        'Kota Bekasi' => ['id' => '3275', 'nama' => 'Kota Bekasi'],
        'Kota Depok' => ['id' => '3276', 'nama' => 'Kota Depok'],
        'Kota Cimahi' => ['id' => '3277', 'nama' => 'Kota Cimahi'],
        'Kota Tasikmalaya' => ['id' => '3278', 'nama' => 'Kota Tasikmalaya'],
        'Kota Banjar' => ['id' => '3279', 'nama' => 'Kota Banjar'],
    ];

    /**
     * Seed 100% data NPHD resmi Kwarda Gerakan Pramuka Jawa Barat Tahun Anggaran 2026
     * berdasarkan NPHD Nomor 1360/KU.03.11.02/Bidyanmud / 02/09.00/2026 tanggal 17 April 2026
     * dengan total hibah tepat Rp 5.000.000.000,00 (Lima Miliar Rupiah).
     */
    public function run(): void
    {
        // 1. Bersihkan data lama perencanaan, lokasi, RAB & laporan terkait secara aman
        Schema::disableForeignKeyConstraints();
        KegiatanLaporanPhoto::truncate();
        KegiatanLaporan::truncate();
        KegiatanOutcome::truncate();
        KegiatanOutput::truncate();
        KegiatanLokasi::truncate();
        if (Schema::hasTable('renbang_budget_items')) {
            RenbangBudgetItem::truncate();
        }
        Kegiatan::truncate();
        Program::truncate();
        Schema::enableForeignKeyConstraints();

        // 2. Dapatkan & perbarui Periode Perencanaan Renja 2026 (Aktif) dengan metadata NPHD resmi
        $renja2026 = PlanningPeriod::firstOrCreate(
            ['name' => 'Renja 2026'],
            [
                'start_year' => 2026,
                'end_year' => 2026,
                'status' => 'aktif',
                'is_active' => true,
                'is_submission_open' => true,
                'is_nphd_fiksasi_phase' => true,
                'is_target_fiksasi_phase' => true,
                'is_monev_open' => true,
            ]
        );
        $renja2026->update([
            'description' => 'Rencana Kerja Kwarda Gerakan Pramuka Jawa Barat TA 2026 — NPHD No. 1360/KU.03.11.02/Bidyanmud / 02/09.00/2026 tanggal 17 April 2026 (Total Hibah Rp 5.000.000.000)',
            'nphd_phase_notes' => 'NPHD Hibah Uang TA 2026 Pemprov Jabar (Dispora) & Kwarda Jabar No. 1360/KU.03.11.02/Bidyanmud / 02/09.00/2026 tgl 17 April 2026 sebesar Rp 5.000.000.000,00 (Bank BJB Rek. 0000000112233, Batas LPJ 10 Januari 2027).',
            'is_active' => true,
            'is_submission_open' => true,
            'is_nphd_fiksasi_phase' => true,
            'is_target_fiksasi_phase' => true,
            'is_monev_open' => true,
        ]);

        // 3. Siapkan 14 Bidang / Satuan Organisasi Resmi Kwarda Jabar (mempertahankan kode & akun eksisting)
        $bidangList = [
            'ORG' => [
                'name' => 'Organisasi Kelembagaan',
                'description' => 'I. Organisasi — Penguatan tata kelola organisasi, peringatan Hari Pramuka, Rakerda, tanda penghargaan, dan pembekalan pengurus 2025-2030.',
            ],
            'LITBANG' => [
                'name' => 'Pusat Penelitian dan Pengembangan Daerah (Puslitbangda)',
                'description' => 'II. Puslitbangda — Akreditasi gugus depan, akselerasi penelitian kwartir, dan pengembangan lembaga penelitian kwartir.',
            ],
            'RENBANG' => [
                'name' => 'Bidang Perencanaan dan Pengembangan (Renbang)',
                'description' => 'III. Perencanaan dan Pengembangan — Penyusunan program kerja, sinkronisasi, asistensi Kwarcab, Road Map 2025-2030, dan evaluasi program kerja.',
            ],
            'BM' => [
                'name' => 'Pembinaan Anggota Muda dan Dewan Kerja Daerah',
                'description' => 'IV. Pembinaan Anggota Muda & XVI. Partisipasi — Kapasitas Dewan Kerja, Penegak/Pandega, Jambore Nasional, dan JOTA-JOTI.',
            ],
            'BW' => [
                'name' => 'Bidang Pembinaan Anggota Dewasa (BINAWASA)',
                'description' => 'V. Pembinaan Anggota Dewasa — Penyegaran pelatih, lembaga pendidikan, Bimbel Beasiswa Garuda Sarjana, Pamong Saka, dan Gelang Ajar.',
            ],
            'MITRA' => [
                'name' => 'Kerjasama dan Kemitraan',
                'description' => 'VI. Kerjasama dan Kemitraan — Evaluasi & peningkatan kemitraan, program kerjasama, dan penjajagan kerjasama langsung.',
            ],
            'ABM' => [
                'name' => 'Bidang Pengabdian Masyarakat, Tanggap Bencana, dan Lingkungan Hidup',
                'description' => 'VII. Pengabdian Masyarakat — Bantuan sosial kemasyarakatan (GEMBBIRA), aksi Pramuka Peduli (GAUL), dan tanggap bencana (SIGAP).',
            ],
            'KOMDIGI' => [
                'name' => 'Kehumasan, Komunikasi dan Digital (KOMDIGI)',
                'description' => 'VIII. Kehumasan, Pusdatin & Satuan Kegiatan Keprotokolan — Citra gerakan pramuka, penguatan kehumasan, Super Apps & pendataan anggota, serta protokol.',
            ],
            'SAKASAKO' => [
                'name' => 'Satuan Karya, Satuan Komunitas dan Gugus Darma',
                'description' => 'IX. Satuan Karya, Satuan Komunitas dan Gugus Darma — Penguatan kelembagaan Satuan Karya Pramuka se-Jawa Barat.',
            ],
            'MENSPRIT' => [
                'name' => 'Bidang Mental Spiritual dan Budaya',
                'description' => 'X. Mental dan Spiritual — Pembelian & penyaluran hewan qurban serta peringatan hari besar keagamaan tingkat provinsi.',
            ],
            'WASBANG' => [
                'name' => 'Bidang Wawasan Kebangsaan dan Bela Negara',
                'description' => 'XI. Wawasan Kebangsaan dan Bela Negara — Pendidikan wawasan kebangsaan, cinta tanah air, dan bela negara.',
            ],
            'SARPRAS' => [
                'name' => 'Aset dan Sarana Prasarana',
                'description' => 'XII. Sarana dan Prasarana — Pengadaan sarana prasarana, alat kerja kantor, serta perlengkapan digital dan audio.',
            ],
            'EKRAF' => [
                'name' => 'Bidang Kewirausahaan, Koperasi dan Ekonomi Kreatif',
                'description' => 'XIII. Aset dan Usaha — Peningkatan usaha kwartir, pengembangan web store, serta pelatihan & pembentukan koperasi Kwarcab se-Jawa Barat.',
            ],
            'SEKR' => [
                'name' => 'Sekretariat Kwarda',
                'description' => 'XIV. Kesekretariatan & XV. Keuangan — Kerumahtanggaan, operasional kantor, perjalanan dinas, pajak/kendaraan, gaji/tunjangan staf, LPK, dan Audit KAP.',
            ],
        ];

        $bidangModels = [];
        foreach ($bidangList as $code => $data) {
            $bidangModels[$code] = Bidang::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_active' => true,
                ]
            );
        }

        // Hubungkan user bidang@pramukajabar.id ke semua bidang aktif bila tersedia
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->first();
        if ($bidangUser) {
            $bidangUser->bidangs()->sync(array_values(array_map(fn (Bidang $b): int => $b->id, $bidangModels)));
        }

        $adminUser = User::where('email', 'admin@pramukajabar.id')->first() ?? User::first();
        $hasBudgetItemsTable = Schema::hasTable('renbang_budget_items');

        // 4. Input Program, Kegiatan, Multi-Lokasi & Rincian RAB Resmi NPHD TA 2026 (Total Tepat Rp 5.000.000.000)
        $kegiatansByKey = [];

        foreach ($this->nphd2026Dataset() as $programData) {
            $program = Program::create([
                'planning_period_id' => $renja2026->id,
                'bidang_id' => $bidangModels[$programData['bidang']]->id,
                'name' => $programData['name'],
                'description' => $programData['description'],
                'person_in_charge' => $programData['pic'],
                'status' => 'disetujui',
                'catatan_review' => $programData['catatan_review'],
                'approved_at' => now(),
                'approved_by' => $adminUser?->id,
            ]);

            foreach ($programData['kegiatans'] as $kegData) {
                $primaryKabKey = $kegData['kabupaten'] ?? 'Kota Bandung';
                $primaryKab = self::KABUPATEN_MAP[$primaryKabKey] ?? self::KABUPATEN_MAP['Kota Bandung'];

                $kegiatan = Kegiatan::create([
                    'program_id' => $program->id,
                    'name' => $kegData['name'],
                    'rencana_pelaksanaan' => $kegData['rencana_pelaksanaan'],
                    'bulan_pelaksanaan' => $kegData['bulan_pelaksanaan'],
                    'tempat' => $kegData['tempat'],
                    'kabupaten_id' => $primaryKab['id'],
                    'kabupaten_nama' => $primaryKab['nama'],
                    'detail_lokasi' => $kegData['detail_lokasi'],
                    'target_peserta' => $kegData['target_peserta'],
                    'anggaran_usulan' => $kegData['anggaran_nphd'],
                    'anggaran_nphd' => $kegData['anggaran_nphd'],
                    'keterangan_anggaran' => $kegData['keterangan_anggaran'],
                ]);

                // Sinkronisasi titik lokasi (termasuk multi-lokasi untuk Peta Eksekutif Jawa Barat)
                $lokasiKeys = $kegData['multi_lokasi'] ?? [$primaryKabKey];
                $lokasiItems = [];
                $perLokasiTarget = max(1, (int) floor($kegData['target_peserta'] / max(1, count($lokasiKeys))));

                foreach (array_values($lokasiKeys) as $idx => $kabKey) {
                    $kab = self::KABUPATEN_MAP[$kabKey] ?? $primaryKab;
                    $lokasiItems[] = [
                        'kabupaten_id' => $kab['id'],
                        'kabupaten_nama' => $kab['nama'],
                        'detail_lokasi' => $idx === 0 ? $kegData['detail_lokasi'] : ('Kwarcab '.$kab['nama']),
                        'tempat' => count($lokasiKeys) === 1 ? $kegData['tempat'] : ($kab['nama'].', Jawa Barat'),
                        'target_peserta' => $idx === 0 && count($lokasiKeys) === 1 ? $kegData['target_peserta'] : $perLokasiTarget,
                        'is_primary' => $idx === 0,
                        'status_realisasi' => 'terlaksana',
                        'realisasi_peserta' => 0,
                    ];
                }
                $kegiatan->syncLokasis($lokasiItems);

                // Simpan rincian komponen RAB NPHD ke renbang_budget_items
                if ($hasBudgetItemsTable) {
                    $rabItems = $kegData['rab'] ?? [
                        [
                            'komponen' => $kegData['name'],
                            'volume' => 1,
                            'satuan' => 'Paket',
                            'harga_satuan' => $kegData['anggaran_nphd'],
                            'total_anggaran' => $kegData['anggaran_nphd'],
                            'kategori_belanja' => $kegData['kategori_belanja'] ?? 'Program & Kegiatan',
                            'keterangan' => $kegData['keterangan_anggaran'],
                        ],
                    ];

                    foreach ($rabItems as $rab) {
                        RenbangBudgetItem::create([
                            'program_id' => $program->id,
                            'kegiatan_id' => $kegiatan->id,
                            'komponen' => $rab['komponen'],
                            'volume' => $rab['volume'] ?? 1,
                            'satuan' => $rab['satuan'] ?? 'Paket',
                            'harga_satuan' => $rab['harga_satuan'] ?? $rab['total_anggaran'],
                            'total_anggaran' => $rab['total_anggaran'],
                            'kategori_belanja' => $rab['kategori_belanja'] ?? ($kegData['kategori_belanja'] ?? 'Program & Kegiatan'),
                            'sumber_pendanaan' => 'Hibah NPHD Pemprov Jabar TA 2026',
                            'keterangan' => $rab['keterangan'] ?? null,
                            'created_by' => $adminUser?->id,
                        ]);
                    }
                }

                if (! empty($kegData['key'])) {
                    $kegiatansByKey[$kegData['key']] = $kegiatan;
                }
            }
        }

        // 5. Tambahkan Laporan Monev Realistis untuk Kegiatan yang Sudah Berjalan (mengacu pagu NPHD baru)
        $this->seedSampleMonevReports($kegiatansByKey, $adminUser);
    }

    /**
     * Dataset resmi NPHD Tahun Anggaran 2026 (Bagian I s.d. XVI — Total Tepat Rp 5.000.000.000).
     *
     * @return list<array<string, mixed>>
     */
    private function nphd2026Dataset(): array
    {
        return [
            // ================= I. ORGANISASI — Rp 479.997.500 =================
            [
                'bidang' => 'ORG',
                'name' => 'I. Organisasi — Tata Kelola Kelembagaan, Peringatan Hari Pramuka, Rakerda & Penghargaan',
                'description' => 'Pelaksanaan Peringatan Hari Pramuka, Rapat Kerja Daerah, Pemberian Tanda Penghargaan Gerakan Pramuka, dan Pembekalan Pengurus Kwarda Masa Bakti 2025-2030.',
                'pic' => 'Waka Bidang Organisasi / Baim Setiawan / Tatan Munandar, S.Pd., M.M.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian I (Organisasi) sebesar Rp 479.997.500 meliputi 4 kegiatan utama termasuk Pembekalan Pengurus Kwarda Masa Bakti 2025-2030.',
                'kegiatans' => [
                    [
                        'key' => 'org_hari_pramuka',
                        'name' => 'Peringatan Hari Pramuka Tingkat Provinsi Jawa Barat Tahun 2026',
                        'rencana_pelaksanaan' => 'Agustus - September 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Gedung Pakuan & TMP Cikutra, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gedung Pakuan Rumah Dinas Gubernur Jawa Barat & TMP Cikutra',
                        'target_peserta' => 3000,
                        'anggaran_nphd' => 180000000,
                        'keterangan_anggaran' => 'NPHD I.A Rp 180.000.000: Persiapan Rp 10.200.000, Ziarah/Tumpeng Rp 8.625.000, Resepsi Peringatan (incl. stimulan 27 Kwarcab @ Rp 2 jt) Rp 161.175.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Peringatan Hari Pramuka (40 org, undangan, spanduk, baligo)', 'total_anggaran' => 10200000],
                            ['komponen' => '2. Ziarah, Tabur Bunga dan Tumpeng (TMP Cikutra, 3 tumpeng, 50 pasukan)', 'total_anggaran' => 8625000],
                            ['komponen' => '3. Pelaksanaan Resepsi Peringatan (3.000 org, panggung, sound, gamelan, stimulan 27 Kwarcab)', 'total_anggaran' => 161175000],
                        ],
                    ],
                    [
                        'key' => 'org_rakerda',
                        'name' => 'Rapat Kerja Daerah (Rakerda) Gerakan Pramuka Jawa Barat Tahun 2026',
                        'rencana_pelaksanaan' => 'Mei 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Aula Utama Gedung Kwarda Jawa Barat, Jl. Cikutra No. 276 A Bandung',
                        'target_peserta' => 399,
                        'anggaran_nphd' => 100000000,
                        'keterangan_anggaran' => 'NPHD I.B Rp 100.000.000: Persiapan (34 org) Rp 7.525.000, Pelaksanaan (399 org, kit, konsumsi, narasumber) Rp 92.475.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Rapat Kerja Daerah (34 org)', 'total_anggaran' => 7525000],
                            ['komponen' => '2. Pelaksanaan Rapat Kerja Daerah (399 org, kit kegiatan, konsumsi, narasumber)', 'total_anggaran' => 92475000],
                        ],
                    ],
                    [
                        'key' => 'org_penghargaan',
                        'name' => 'Tanda Penghargaan Gerakan Pramuka Tingkat Daerah & Nasional',
                        'rencana_pelaksanaan' => 'Januari s.d. Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Sekretariat Kwarda Jabar & Kwarnas',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jabar dan Kwarnas Jakarta',
                        'target_peserta' => 1000,
                        'anggaran_nphd' => 150000000,
                        'keterangan_anggaran' => 'NPHD I.C Rp 150.000.000: Persiapan Rp 1.800.000, Pengadaan 1.000 pkt Lencana Pancawarsa & Piagam/Map Rp 135.000.000, Sidang Nasional Rp 6.600.000, Sidang Daerah Rp 6.600.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Tanda Penghargaan (10 org)', 'total_anggaran' => 1800000],
                            ['komponen' => '2. Pengadaan Lencana Pancawarsa, Piagam & Map Khusus (1.000 pkt)', 'volume' => 1000, 'satuan' => 'Paket', 'harga_satuan' => 135000, 'total_anggaran' => 135000000, 'kategori_belanja' => 'Pengadaan Barang'],
                            ['komponen' => '3. Sidang Penetapan Penghargaan Nasional (10 org)', 'total_anggaran' => 6600000],
                            ['komponen' => '4. Sidang Penetapan Penghargaan Daerah (10 org)', 'total_anggaran' => 6600000],
                        ],
                    ],
                    [
                        'key' => 'org_pembekalan',
                        'name' => 'Kegiatan Pembekalan Pengurus Kwarda Masa Bakti 2025-2030',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Hotel / Gedung Pertemuan Kota Bandung (125 pax fullday)',
                        'target_peserta' => 125,
                        'anggaran_nphd' => 49997500,
                        'keterangan_anggaran' => 'NPHD I.D Rp 49.997.500: Rapat Persiapan (17 org) Rp 3.272.500, Pelaksanaan (paket meeting fullday 125 pax, 3 narasumber, 108 peserta, 17 panitia) Rp 46.725.000.',
                        'rab' => [
                            ['komponen' => '1. Rapat Persiapan Pembekalan Pengurus (17 org)', 'total_anggaran' => 3272500],
                            ['komponen' => '2. Pelaksanaan Pembekalan Pengurus Kwarda Masa Bakti 2025-2030 (125 pax)', 'total_anggaran' => 46725000],
                        ],
                    ],
                ],
            ],

            // ================= II. PUSLITBANGDA — Rp 415.000.000 =================
            [
                'bidang' => 'LITBANG',
                'name' => 'II. Puslitbangda — Penguatan Kelembagaan Kwartir & Gugus Depan Melalui Akreditasi',
                'description' => 'Persiapan tim penguji, penyusunan instrumen seleksi, pelaksanaan seleksi calon asesor, dan bimtek asesor akreditasi gugus depan se-Jawa Barat.',
                'pic' => 'Kak Yomanius Untung (Kapuslitbangda)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian II.A sebesar Rp 200.000.000.',
                'kegiatans' => [
                    [
                        'key' => 'litbang_akreditasi',
                        'name' => 'Penguatan Kelembagaan Kwartir dan Gugus Depan Melalui Akreditasi (Bimtek Asesor)',
                        'rencana_pelaksanaan' => 'Juni - Agustus 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Kota Bandung & Wilayah Jawa Barat',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Puslitbangda Kwarda Jawa Barat & Lokasi Bimtek Fullboard (165 peserta)',
                        'target_peserta' => 205,
                        'anggaran_nphd' => 200000000,
                        'keterangan_anggaran' => 'NPHD II.A Rp 200.000.000: Persiapan Tim Penguji Rp 7.700.000, Instrumen Seleksi Rp 7.700.000, Seleksi Calon Asesor Rp 8.200.000, Bimtek 165 org fullboard Rp 176.400.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Tim Penguji Asesor Akreditasi Gugus Depan (40 org)', 'total_anggaran' => 7700000],
                            ['komponen' => '2. Penyusunan Instrumen Seleksi Calon Asesor (40 org)', 'total_anggaran' => 7700000],
                            ['komponen' => '3. Pelaksanaan Seleksi Calon Asesor (40 org)', 'total_anggaran' => 8200000],
                            ['komponen' => '4. Bimtek Asesor Akreditasi Gugus Depan (165 org fullboard, seminar kit, pin asesor)', 'total_anggaran' => 176400000],
                        ],
                    ],
                ],
            ],
            [
                'bidang' => 'LITBANG',
                'name' => 'II. Puslitbangda — Pengembangan Penelitian & Lembaga Penelitian Kwartir',
                'description' => 'Akselerasi program Puslitbangda dengan Puslitbangnas, Monev Akreditasi Gugus Depan, dan pengembangan lembaga penelitian kwartir.',
                'pic' => 'Kak Yomanius Untung (Kapuslitbangda)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian II.B (Rp 75.000.000) dan II.C (Rp 140.000.000), total Rp 215.000.000.',
                'kegiatans' => [
                    [
                        'key' => 'litbang_penelitian',
                        'name' => 'Program Pengembangan Penelitian Kwartir (Akselerasi Puslitbangda & Monev Akreditasi)',
                        'rencana_pelaksanaan' => 'Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Kabupaten Bandung, Kwarcab se-Jawa Barat & Kwarnas Jakarta',
                        'kabupaten' => 'Kab. Bandung',
                        'detail_lokasi' => 'Kantor Kwarcab Wilayah Jawa Barat & Puslitbangnas Jakarta',
                        'target_peserta' => 105,
                        'anggaran_nphd' => 75000000,
                        'keterangan_anggaran' => 'NPHD II.B Rp 75.000.000: Akselerasi dengan Puslitbangnas (Pleno RTL & Kwarnas) Rp 25.000.000, Monev Akreditasi Gudep (85 org + SSD 500GB + transport 32 org) Rp 50.000.000.',
                        'rab' => [
                            ['komponen' => '1. Akselerasi Program Puslitbangda dengan Puslitbangnas (Pleno RTL 20 org & Kwarnas)', 'total_anggaran' => 25000000],
                            ['komponen' => '2. Monev Akreditasi Gugus Depan (85 org fullday, seminar kit, SSD 500GB, transport 32 org)', 'total_anggaran' => 50000000],
                        ],
                    ],
                    [
                        'key' => 'litbang_lembaga',
                        'name' => 'Program Pengembangan Lembaga Penelitian Kwartir Daerah Jawa Barat',
                        'rencana_pelaksanaan' => 'September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Puslitbangda Kwarda Jawa Barat (150 org meeting fullday + 30 panitia)',
                        'target_peserta' => 180,
                        'anggaran_nphd' => 140000000,
                        'keterangan_anggaran' => 'NPHD II.C Rp 140.000.000: Persiapan (30 org) Rp 5.775.000, Pelaksanaan (150 org meeting fullday, seminar kit, 3 narasumber) Rp 134.225.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Pengembangan Lembaga Penelitian Kwartir (30 org)', 'total_anggaran' => 5775000],
                            ['komponen' => '2. Pelaksanaan Pengembangan Lembaga Penelitian Kwartir (150 org fullday, kit, narasumber)', 'total_anggaran' => 134225000],
                        ],
                    ],
                ],
            ],

            // ================= III. PERENCANAAN DAN PENGEMBANGAN — Rp 100.000.000 =================
            [
                'bidang' => 'RENBANG',
                'name' => 'III.A Perencanaan dan Pengembangan Program Kwarda Jawa Barat',
                'description' => 'Penyusunan rancangan program kerja, forum sinkronisasi lintas bidang/BKOP, koordinasi asistensi perencanaan ke Kwarcab, dan penyusunan Road Map Rencana Kerja 2025-2030.',
                'pic' => 'Waka Bidang Perencanaan dan Pengembangan (RENBANG)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian III.A sebesar Rp 50.000.000 (termasuk Jasa Pengolahan Data & Analisis serta Jasa Layout & Desain Roadmap).',
                'kegiatans' => [
                    [
                        'key' => 'renbang_rancangan',
                        'name' => 'Program Penyusunan Rancangan Program Kerja Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'April - Mei 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gedung Kwarda Jawa Barat (40 peserta)',
                        'target_peserta' => 40,
                        'anggaran_nphd' => 12250000,
                        'keterangan_anggaran' => 'NPHD III.A.1 Rp 12.250.000 untuk penyusunan rancangan program kerja (40 org).',
                    ],
                    [
                        'key' => 'renbang_sinkronisasi',
                        'name' => 'Forum Sinkronisasi Program Kerja Bidang, Badan Kelengkapan dan Organisasi Pendukung',
                        'rencana_pelaksanaan' => 'Mei - Juni 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Aula Kwarda Jawa Barat (40 peserta lintas bidang & BKOP)',
                        'target_peserta' => 40,
                        'anggaran_nphd' => 9011000,
                        'keterangan_anggaran' => 'NPHD III.A.2 Rp 9.011.000 untuk forum sinkronisasi program kerja (40 org).',
                    ],
                    [
                        'key' => 'renbang_asistensi',
                        'name' => 'Koordinasi dan Asistensi Perencanaan Ke Kwartir Cabang (3 Lokasi)',
                        'rencana_pelaksanaan' => 'Juni - Agustus 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => '3 Lokasi Regional Kwarcab se-Jawa Barat (Bandung, Cirebon, Bogor)',
                        'kabupaten' => 'Kota Bandung',
                        'multi_lokasi' => ['Kota Bandung', 'Kota Cirebon', 'Kota Bogor'],
                        'detail_lokasi' => 'Koordinasi & asistensi perencanaan di 3 wilayah korwil Kwarcab (30 org x 4 kl + perjalanan dinas)',
                        'target_peserta' => 120,
                        'anggaran_nphd' => 18964000,
                        'keterangan_anggaran' => 'NPHD III.A.3 Rp 18.964.000 untuk koordinasi & asistensi perencanaan ke 3 lokasi Kwarcab.',
                    ],
                    [
                        'key' => 'renbang_roadmap',
                        'name' => 'Penyusunan Road Map Rencana Kerja Kwarda Jawa Barat Tahun 2025-2030',
                        'rencana_pelaksanaan' => 'Juli - September 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gedung Kwarda Jawa Barat (30 org x 3 kl + cetak 13 paket dokumen final)',
                        'target_peserta' => 30,
                        'anggaran_nphd' => 9775000,
                        'keterangan_anggaran' => 'NPHD III.A.4 Rp 9.775.000: Jasa Pengolahan Data & Analisis Rp 2.000.000, Jasa Layout & Desain Roadmap Rp 2.000.000, Cetak Final 13 pkt Rp 1.950.000, Konsumsi rapat Rp 3.825.000.',
                        'rab' => [
                            ['komponen' => 'Jasa Pengolahan Data dan Analisis Road Map 2025-2030', 'total_anggaran' => 2000000, 'kategori_belanja' => 'Jasa Konsultansi & Data'],
                            ['komponen' => 'Jasa Layout dan Desain Dokumen Road Map 2025-2030', 'total_anggaran' => 2000000, 'kategori_belanja' => 'Jasa Desain & Layout'],
                            ['komponen' => 'Cetak Dokumen Final Road Map (13 paket)', 'volume' => 13, 'satuan' => 'Paket', 'harga_satuan' => 150000, 'total_anggaran' => 1950000, 'kategori_belanja' => 'Percetakan & Penggandaan'],
                            ['komponen' => 'Rapat Penyusunan & Pembahasan Road Map (30 org x 3 kl)', 'total_anggaran' => 3825000, 'kategori_belanja' => 'Rapat & Konsumsi'],
                        ],
                    ],
                ],
            ],
            [
                'bidang' => 'RENBANG',
                'name' => 'III.B Evaluasi Program Kerja Kwarda Jawa Barat Tahun 2025-2030',
                'description' => 'Pelaksanaan evaluasi tengah tahun, pleno evaluasi akhir tahun, serta penyusunan dan penyajian laporan evaluasi berbasis dashboard & layout profesional.',
                'pic' => 'Waka Bidang Perencanaan dan Pengembangan (RENBANG)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian III.B sebesar Rp 50.000.000 (termasuk Jasa Pengelolaan Data & Dashboard serta Jasa Layout & Desain Laporan).',
                'kegiatans' => [
                    [
                        'key' => 'renbang_eval_tengah',
                        'name' => 'Rapat Evaluasi Program Kerja Tengah Tahun Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Aula Kwarda Jawa Barat (60 peserta)',
                        'target_peserta' => 60,
                        'anggaran_nphd' => 8000000,
                        'keterangan_anggaran' => 'NPHD III.B.1 Rp 8.000.000 untuk rapat evaluasi tengah tahun (60 org).',
                    ],
                    [
                        'key' => 'renbang_eval_akhir',
                        'name' => 'Evaluasi Akhir Tahun (Pleno) Program Kerja Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'November 2026',
                        'bulan_pelaksanaan' => 'November',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Aula Kwarda Jawa Barat (60 peserta)',
                        'target_peserta' => 60,
                        'anggaran_nphd' => 9300000,
                        'keterangan_anggaran' => 'NPHD III.B.2 Rp 9.300.000 untuk pleno evaluasi akhir tahun (60 org).',
                    ],
                    [
                        'key' => 'renbang_laporan_eval',
                        'name' => 'Penyusunan dan Penyajian Laporan Evaluasi Program Kerja Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Oktober - Desember 2026',
                        'bulan_pelaksanaan' => 'Desember',
                        'tempat' => 'Kota Bandung & Sampling 4 Lokasi Kwarcab',
                        'kabupaten' => 'Kota Bandung',
                        'multi_lokasi' => ['Kota Bandung', 'Kab. Garut', 'Kab. Sukabumi', 'Kab. Cirebon'],
                        'detail_lokasi' => 'Sekretariat Kwarda Jabar + Sampling Evaluasi di 4 Lokasi Kwarcab (60 org)',
                        'target_peserta' => 60,
                        'anggaran_nphd' => 32700000,
                        'keterangan_anggaran' => 'NPHD III.B.3 Rp 32.700.000: Jasa Pengelolaan Data & Dashboard Rp 2.000.000, Jasa Layout & Desain Laporan Rp 2.000.000, Cetak 14 pkt, Sampling Perjalanan Dinas 4 lokasi & rapat 60 org Rp 28.700.000.',
                        'rab' => [
                            ['komponen' => 'Jasa Pengelolaan Data dan Dashboard Evaluasi', 'total_anggaran' => 2000000, 'kategori_belanja' => 'Jasa Konsultansi & Data'],
                            ['komponen' => 'Jasa Layout dan Desain Laporan Evaluasi', 'total_anggaran' => 2000000, 'kategori_belanja' => 'Jasa Desain & Layout'],
                            ['komponen' => 'Cetak Laporan Final (14 pkt), Sampling Perjalanan Dinas 4 Lokasi & Rapat Evaluasi (60 org)', 'total_anggaran' => 28700000, 'kategori_belanja' => 'Operasional & Perjalanan Dinas'],
                        ],
                    ],
                ],
            ],

            // ================= IV. PEMBINAAN ANGGOTA MUDA — Rp 125.000.000 =================
            [
                'bidang' => 'BM',
                'name' => 'IV. Pembinaan Anggota Muda — Kapasitas Kelembagaan Dewan Kerja & Penegak Pandega',
                'description' => 'Penguatan kapasitas kelembagaan dan SDM Dewan Kerja (Kegiatan I & II) serta program kepramukaan golongan Penegak dan Pandega.',
                'pic' => 'Waka Bidang Pembinaan Anggota Muda / H.R. Yana Suryatna, S.Ip., M.Si.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian IV sebesar Rp 125.000.000.',
                'kegiatans' => [
                    [
                        'key' => 'bm_dkd_1',
                        'name' => 'Program Penguatan dan Peningkatan Kapasitas Kelembagaan dan SDM Dewan Kerja (Kegiatan I / KPDK)',
                        'rencana_pelaksanaan' => 'Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Pusdiklatcab Sukabumi, Kabupaten Sukabumi',
                        'kabupaten' => 'Kab. Sukabumi',
                        'detail_lokasi' => 'Pusdiklatcab Sukabumi (125 peserta + 40 panitia/pelatih/instruktur)',
                        'target_peserta' => 165,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD IV.A Rp 50.000.000 (kit kegiatan 125 org, 40 panitia/pelatih/instruktur).',
                    ],
                    [
                        'key' => 'bm_dkd_2',
                        'name' => 'Program Penguatan dan Peningkatan Kapasitas Kelembagaan dan SDM Dewan Kerja (Kegiatan II / PPIM)',
                        'rencana_pelaksanaan' => 'September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Bumi Perkemahan Kiarapayung, Kabupaten Sumedang',
                        'kabupaten' => 'Kab. Sumedang',
                        'detail_lokasi' => 'Bumi Perkemahan Kiarapayung Jatinangor (145 peserta + 35 panitia/instruktur)',
                        'target_peserta' => 180,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD IV.B Rp 50.000.000 (kit kegiatan 145 org, 35 panitia/instruktur/pimpinan).',
                    ],
                    [
                        'key' => 'bm_td',
                        'name' => 'Program Kepramukaan Golongan Penegak dan Pandega (Sidang Paripurna Daerah)',
                        'rencana_pelaksanaan' => 'Mei 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Aula Kwarda Jawa Barat (80 org peserta + 23 panitia)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 25000000,
                        'keterangan_anggaran' => 'NPHD IV.C Rp 25.000.000 (80 org kit kegiatan, 77 org pelaksanaan, 23 panitia).',
                    ],
                ],
            ],

            // ================= V. PEMBINAAN ANGGOTA DEWASA — Rp 349.999.800 =================
            [
                'bidang' => 'BW',
                'name' => 'V. Pembinaan Anggota Dewasa — Penyegaran Pelatih, Diklat, Beasiswa Garuda, Saka & Gelang Ajar',
                'description' => 'Standardisasi mutu tenaga pendidik kepramukaan dewasa, bimbel Beasiswa Garuda Sarjana, pengembangan Pamong Saka, dan Gelang Ajar Pembina Pancawaluya Ngajatidiri.',
                'pic' => 'Waka Bidang Binawasa (Kak Firman Oktora, Kak Ari, Kak Hamid, Kak Asrul)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian V sebesar Rp 349.999.800.',
                'kegiatans' => [
                    [
                        'key' => 'bw_pelatih',
                        'name' => 'Kegiatan Penyegaran Pelatih & Penyusunan Modul Pancawaluya',
                        'rencana_pelaksanaan' => 'Juni 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (20 org, penggandaan 80 modul)',
                        'target_peserta' => 20,
                        'anggaran_nphd' => 50824800,
                        'keterangan_anggaran' => 'NPHD V.A Rp 50.824.800: Persiapan Rp 3.850.000, Pembahasan Rp 6.600.000, Review Rp 13.524.800, Finalisasi Rp 4.700.000, Penyusunan & Penggandaan Modul Rp 22.150.000.',
                        'rab' => [
                            ['komponen' => '1. Rapat Persiapan Penyegaran Pelatih', 'total_anggaran' => 3850000],
                            ['komponen' => '2. Pembahasan Materi & Kurikulum', 'total_anggaran' => 6600000],
                            ['komponen' => '3. Review Pedoman & Modul', 'total_anggaran' => 13524800],
                            ['komponen' => '4. Finalisasi Modul Penyegaran Pelatih', 'total_anggaran' => 4700000],
                            ['komponen' => '5. Penyusunan dan Penggandaan Modul (20 org, 80 modul)', 'total_anggaran' => 22150000],
                        ],
                    ],
                    [
                        'key' => 'bw_lembaga',
                        'name' => 'Program Penguatan dan Pengembangan Lembaga Pendidikan (Pelatihan Pengelolaan Diklat)',
                        'rencana_pelaksanaan' => 'Juni 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Pusdiklatda Jatinangor, Kabupaten Sumedang',
                        'kabupaten' => 'Kab. Sumedang',
                        'detail_lokasi' => 'Pusdiklatda Jatinangor (69 peserta)',
                        'target_peserta' => 69,
                        'anggaran_nphd' => 100000000,
                        'keterangan_anggaran' => 'NPHD V.B Rp 100.000.000: Persiapan Rp 2.887.500, Pelatihan Pengelolaan Diklat (69 org) Rp 97.112.500.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Penguatan Lembaga Pendidikan', 'total_anggaran' => 2887500],
                            ['komponen' => '2. Pelatihan Pengelolaan Diklat (69 org)', 'total_anggaran' => 97112500],
                        ],
                    ],
                    [
                        'key' => 'bw_garuda',
                        'name' => 'Kursus (Bimbel) Calon Peserta Beasiswa Garuda Sarjana',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jabar (27 peserta TOEFL/IQ, 54 PIC Kwarcab se-Jabar, 300 zoom)',
                        'target_peserta' => 300,
                        'anggaran_nphd' => 100000000,
                        'keterangan_anggaran' => 'NPHD V.C Rp 100.000.000: Persiapan Rp 1.445.000, Sosialisasi Hybrid Rp 10.950.000, Pelaksanaan Rp 81.440.000, Finalisasi Pemberkasan Rp 6.165.000.',
                        'rab' => [
                            ['komponen' => '1. Rapat Persiapan Bimbel Beasiswa Garuda Sarjana', 'total_anggaran' => 1445000],
                            ['komponen' => '2. Sosialisasi Program (Hybrid)', 'total_anggaran' => 10950000],
                            ['komponen' => '3. Pelaksanaan Kursus Bimbel (27 peserta TOEFL/IQ, 54 PIC Kwarcab, 300 zoom)', 'total_anggaran' => 81440000],
                            ['komponen' => '4. Finalisasi Pemberkasan Peserta Terpusat', 'total_anggaran' => 6165000],
                        ],
                    ],
                    [
                        'key' => 'bw_saka',
                        'name' => 'Program Pengembangan Anggota Dewasa Satuan Karya Pramuka',
                        'rencana_pelaksanaan' => 'Oktober 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => 'Bumi Perkemahan Jatinangor, Kabupaten Sumedang',
                        'kabupaten' => 'Kab. Sumedang',
                        'detail_lokasi' => 'Buper Jatinangor (65 peserta perwakilan Kwarcab se-Jawa Barat)',
                        'target_peserta' => 65,
                        'anggaran_nphd' => 49175000,
                        'keterangan_anggaran' => 'NPHD V.D Rp 49.175.000: Persiapan Rp 962.500, Pelaksanaan (65 org) Rp 48.212.500.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Pengembangan Anggota Dewasa Saka', 'total_anggaran' => 962500],
                            ['komponen' => '2. Pelaksanaan Pengembangan Anggota Dewasa Saka (65 org)', 'total_anggaran' => 48212500],
                        ],
                    ],
                    [
                        'key' => 'bw_gelang_ajar',
                        'name' => 'Gelang Ajar Pembina Pramuka Pancawaluya Ngajatidiri',
                        'rencana_pelaksanaan' => 'Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Bumi Perkemahan Jatinangor, Kabupaten Sumedang',
                        'kabupaten' => 'Kab. Sumedang',
                        'detail_lokasi' => 'Buper Jatinangor (54 Pembina Pramuka + 20 panitia)',
                        'target_peserta' => 74,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD V.E Rp 50.000.000: Rapat Persiapan Rp 3.850.000, Pelaksanaan (54 peserta + 20 panitia) Rp 46.150.000.',
                        'rab' => [
                            ['komponen' => '1. Rapat Persiapan Gelang Ajar Pembina', 'total_anggaran' => 3850000],
                            ['komponen' => '2. Pelaksanaan Gelang Ajar Pembina Pramuka (54 peserta + 20 panitia)', 'total_anggaran' => 46150000],
                        ],
                    ],
                ],
            ],

            // ================= VI. KERJASAMA DAN KEMITRAAN — Rp 100.000.000 =================
            [
                'bidang' => 'MITRA',
                'name' => 'VI. Kerjasama dan Kemitraan — Evaluasi, Program Kerjasama & Kerjasama Langsung',
                'description' => 'Evaluasi dan peningkatan kemitraan strategis, verifikasi kerjasama pendidikan/Japres, dan perjalanan dinas penjajagan kerjasama langsung.',
                'pic' => 'Waka Bidang Kerjasama / Kak Embun Pragnyamartha',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VI sebesar Rp 100.000.000 (A: Rp 67.075.000, B: Rp 18.975.000, C: Rp 13.950.000).',
                'kegiatans' => [
                    [
                        'key' => 'mitra_eval',
                        'name' => 'Program Evaluasi dan Peningkatan Kerjasama',
                        'rencana_pelaksanaan' => 'Oktober 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => 'Kota Bogor',
                        'kabupaten' => 'Kota Bogor',
                        'detail_lokasi' => 'Kota Bogor (60 org fullboard)',
                        'target_peserta' => 60,
                        'anggaran_nphd' => 67075000,
                        'keterangan_anggaran' => 'NPHD VI.A Rp 67.075.000: Persiapan Rp 1.925.000, Pelaksanaan (60 org fullboard) Rp 65.150.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Evaluasi & Peningkatan Kerjasama', 'total_anggaran' => 1925000],
                            ['komponen' => '2. Pelaksanaan Evaluasi & Peningkatan Kerjasama (60 org fullboard)', 'total_anggaran' => 65150000],
                        ],
                    ],
                    [
                        'key' => 'mitra_kerjasama',
                        'name' => 'Program Kerjasama (Verifikasi Jalur Prestasi & Mitra Strategis)',
                        'rencana_pelaksanaan' => 'Juni 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (tim verifikasi 15 org & mitra)',
                        'target_peserta' => 500,
                        'anggaran_nphd' => 18975000,
                        'keterangan_anggaran' => 'NPHD VI.B Rp 18.975.000: Persiapan Rp 3.075.000, Pelaksanaan (15 org tim) Rp 15.900.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Program Kerjasama', 'total_anggaran' => 3075000],
                            ['komponen' => '2. Pelaksanaan Program Kerjasama (15 org tim)', 'total_anggaran' => 15900000],
                        ],
                    ],
                    [
                        'key' => 'mitra_langsung',
                        'name' => 'Kegiatan Kerjasama Langsung (Penjajagan Mitra Wilayah Jabar & DKI Jakarta)',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Wilayah 101-150 KM (Cirebon, Bekasi, Karawang) & DKI Jakarta',
                        'kabupaten' => 'Kab. Cirebon',
                        'multi_lokasi' => ['Kab. Cirebon', 'Kab. Bekasi', 'Kab. Karawang'],
                        'detail_lokasi' => 'Perjalanan dinas 10 org ke lokasi mitra 101-150 KM & DKI Jakarta',
                        'target_peserta' => 10,
                        'anggaran_nphd' => 13950000,
                        'keterangan_anggaran' => 'NPHD VI.C Rp 13.950.000: Perjalanan dinas 10 org penjajagan kerjasama langsung.',
                    ],
                ],
            ],

            // ================= VII. PENGABDIAN MASYARAKAT — Rp 1.350.000.000 =================
            [
                'bidang' => 'ABM',
                'name' => 'VII.A Program Bantuan Sosial Kemasyarakatan (GEMBBIRA)',
                'description' => 'Budidaya ikan lele kolam terpal (11 Kwarcab), pengadaan domba Garut & pakan (10 Kwarcab), pengadaan ayam petelur, kandang & bibit sayur/buah (13 Kwarcab), serta monitoring bidang Abdimas.',
                'pic' => 'Waka Bidang Abdimas / Anne Hermadianne Adnan, S.Sos., M.A.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VII.A sebesar Rp 873.588.200.',
                'kegiatans' => [
                    [
                        'key' => 'abm_lele',
                        'name' => 'Budidaya Ikan Lele di Kolam Terpal (11 Kwarcab)',
                        'rencana_pelaksanaan' => 'Mei - Oktober 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => '11 Kwarcab (Ciamis, Banjar, Kab. Tasikmalaya, Kab. Bekasi, Karawang, Depok, Subang, Indramayu, Kab. Cirebon, Kota Cirebon, Kota Bekasi)',
                        'kabupaten' => 'Kab. Ciamis',
                        'multi_lokasi' => ['Kab. Ciamis', 'Kota Banjar', 'Kab. Tasikmalaya', 'Kab. Bekasi', 'Kab. Karawang', 'Kota Depok', 'Kab. Subang', 'Kab. Indramayu', 'Kab. Cirebon', 'Kota Cirebon', 'Kota Bekasi'],
                        'detail_lokasi' => 'Kelompok budidaya ikan lele kolam terpal di 11 Kwarcab Jawa Barat',
                        'target_peserta' => 110,
                        'anggaran_nphd' => 184621000,
                        'keterangan_anggaran' => 'NPHD VII.A.1 Rp 184.621.000 untuk bantuan budidaya lele kolam terpal di 11 Kwarcab.',
                    ],
                    [
                        'key' => 'abm_domba',
                        'name' => 'Pengadaan Domba Garut dan Pakan (10 Kwarcab)',
                        'rencana_pelaksanaan' => 'Mei - Oktober 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => '10 Kwarcab (Garut, Cianjur, Majalengka, Indramayu, Pangandaran, KBB, Kab. Bandung, Kab. Bogor, Sumedang, Purwakarta)',
                        'kabupaten' => 'Kab. Garut',
                        'multi_lokasi' => ['Kab. Garut', 'Kab. Cianjur', 'Kab. Majalengka', 'Kab. Indramayu', 'Kab. Pangandaran', 'Kab. Bandung Barat', 'Kab. Bandung', 'Kab. Bogor', 'Kab. Sumedang', 'Kab. Purwakarta'],
                        'detail_lokasi' => 'Kelompok peternak binaan Pramuka di 10 Kwarcab Jawa Barat',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 287494200,
                        'keterangan_anggaran' => 'NPHD VII.A.2 Rp 287.494.200: Pengadaan Domba Garut & Pakan Rp 216.674.000, Bimtek Kelompok Rp 44.250.000, Perjalanan Dinas Verifikasi/Monitoring Rp 26.570.200.',
                        'rab' => [
                            ['komponen' => '2.0 Pengadaan Domba Garut dan Pakan (10 Kwarcab)', 'total_anggaran' => 216674000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '2.1 Bimtek Kelompok Penerima Domba Garut', 'total_anggaran' => 44250000, 'kategori_belanja' => 'Bimbingan Teknis'],
                            ['komponen' => '2.2 Perjalanan Dinas Verifikasi dan Monitoring', 'total_anggaran' => 26570200, 'kategori_belanja' => 'Perjalanan Dinas'],
                        ],
                    ],
                    [
                        'key' => 'abm_ayam_bibit',
                        'name' => 'Pengadaan Ayam Petelur, Kandang & Bibit Tanaman Sayur/Buah (13 Kwarcab)',
                        'rencana_pelaksanaan' => 'Mei - Oktober 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => '13 Kwarcab (Majalengka, Kota Tasik, Kota Sukabumi, Kab. Bandung, Kota Bogor, Kota Bandung, Cimahi, Ciamis, Subang, Kab. Tasik, Kab. Sukabumi, Kuningan, Sumedang)',
                        'kabupaten' => 'Kab. Majalengka',
                        'multi_lokasi' => ['Kab. Majalengka', 'Kota Tasikmalaya', 'Kota Sukabumi', 'Kab. Bandung', 'Kota Bogor', 'Kota Bandung', 'Kota Cimahi', 'Kab. Ciamis', 'Kab. Subang', 'Kab. Tasikmalaya', 'Kab. Sukabumi', 'Kab. Kuningan', 'Kab. Sumedang'],
                        'detail_lokasi' => 'Sentra pangan keluarga Pramuka di 13 Kwarcab se-Jawa Barat',
                        'target_peserta' => 130,
                        'anggaran_nphd' => 350833700,
                        'keterangan_anggaran' => 'NPHD VII.A.3 Rp 350.833.700: Bibit Ayam Rp 92.131.000, Kandang Rp 57.122.000, Bibit Sayur Rp 88.075.000, Bibit Buah Rp 5.850.000, Media Pendukung Rp 81.822.000, Perjalanan Dinas Rp 25.833.700.',
                        'rab' => [
                            ['komponen' => '3.1 Pengadaan Bibit Ayam Petelur', 'total_anggaran' => 92131000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '3.2 Pengadaan Kandang Ayam', 'total_anggaran' => 57122000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '3.3a Pengadaan Bibit Tanaman Sayur', 'total_anggaran' => 88075000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '3.3b Pengadaan Bibit Tanaman Buah', 'total_anggaran' => 5850000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '3.4 Media Pendukung Budidaya', 'total_anggaran' => 81822000, 'kategori_belanja' => 'Bantuan Sosial & Pengadaan'],
                            ['komponen' => '3.5 Perjalanan Dinas Distribusi & Monitoring', 'total_anggaran' => 25833700, 'kategori_belanja' => 'Perjalanan Dinas'],
                        ],
                    ],
                    [
                        'key' => 'abm_monitoring',
                        'name' => 'Monitoring Bidang Abdimas Kebencanaan dan Lingkungan Hidup 2026',
                        'rencana_pelaksanaan' => 'Juli, September, Desember 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Lokasi Penerima Bantuan Sosial se-Jawa Barat',
                        'kabupaten' => 'Kab. Indramayu',
                        'multi_lokasi' => ['Kab. Indramayu', 'Kab. Garut', 'Kab. Ciamis', 'Kab. Bekasi'],
                        'detail_lokasi' => 'Kunjungan monitoring dan evaluasi lapangan Bidang Abdimas se-Jawa Barat',
                        'target_peserta' => 40,
                        'anggaran_nphd' => 50639300,
                        'keterangan_anggaran' => 'NPHD VII.A.4 Rp 50.639.300 untuk monitoring berkala bidang Abdimas, kebencanaan & lingkungan hidup.',
                    ],
                ],
            ],
            [
                'bidang' => 'ABM',
                'name' => 'VII.B Program Penguatan Aksi Pramuka Peduli',
                'description' => 'Bakti sosial terpadu (pengobatan gratis, karya bakti hari raya/Nataru, donor darah), aksi peduli lingkungan (penanaman pohon, bersih sungai, anti sampah plastik), dan peduli kesehatan.',
                'pic' => 'Waka Bidang Abdimas / Anne Hermadianne Adnan, S.Sos., M.A.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VII.B sebesar Rp 219.278.600.',
                'kegiatans' => [
                    [
                        'key' => 'abm_baksos',
                        'name' => 'Bakti Sosial Terpadu Pramuka Peduli (Pengobatan Gratis, Karya Bakti & Donor Darah)',
                        'rencana_pelaksanaan' => 'Agustus - Desember 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Kota Bandung, Kab. Indramayu & Garut Selatan',
                        'kabupaten' => 'Kota Bandung',
                        'multi_lokasi' => ['Kota Bandung', 'Kab. Indramayu', 'Kab. Garut'],
                        'detail_lokasi' => 'Posko Baksos Terpadu Pramuka Peduli (Bandung, Indramayu, Garut Selatan)',
                        'target_peserta' => 300,
                        'anggaran_nphd' => 68189000,
                        'keterangan_anggaran' => 'NPHD VII.B.1 Rp 68.189.000: Pengobatan Gratis Rp 24.939.000, Karya Bakti Hari Raya/Nataru Rp 33.012.000, Donor Darah Serentak Rp 10.238.000.',
                        'rab' => [
                            ['komponen' => '1.1 Pengobatan Gratis (Kota Bandung, Kab. Indramayu, Garut Selatan)', 'total_anggaran' => 24939000],
                            ['komponen' => '1.2 Karya Bakti Pada Hari Raya / Nataru', 'total_anggaran' => 33012000],
                            ['komponen' => '1.3 Donor Darah Serentak Kota Bandung', 'total_anggaran' => 10238000],
                        ],
                    ],
                    [
                        'key' => 'abm_lingkungan',
                        'name' => 'Aksi Pramuka Peduli Lingkungan (Penanaman Pohon, Bersih Sungai & Anti Sampah Plastik)',
                        'rencana_pelaksanaan' => 'Agustus - Oktober 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Kab. Bandung, Kab. Bandung Barat, Kab. Cirebon & Kab. Bekasi',
                        'kabupaten' => 'Kab. Bandung',
                        'multi_lokasi' => ['Kab. Bandung', 'Kab. Bandung Barat', 'Kab. Cirebon', 'Kab. Bekasi'],
                        'detail_lokasi' => 'DAS Citarum Hulu, KBB, Kab. Cirebon & Kab. Bekasi (550 peserta)',
                        'target_peserta' => 550,
                        'anggaran_nphd' => 104211900,
                        'keterangan_anggaran' => 'NPHD VII.B.2 Rp 104.211.900: Penanaman Pohon (250 org) Rp 39.821.200, Aksi Bersih Sungai (100 org) Rp 33.169.000, Kampanye Anti Sampah Plastik (50 org x 4 kl) Rp 31.221.700.',
                        'rab' => [
                            ['komponen' => '2.1 Penanaman Pohon (Kab. Bandung/KBB, 250 org)', 'total_anggaran' => 39821200],
                            ['komponen' => '2.2 Aksi Bersih Sungai (Kab. Bandung/Cirebon/Bekasi, 100 org)', 'total_anggaran' => 33169000],
                            ['komponen' => '2.3 Kampanye Anti Sampah Plastik & Edukasi Pengelolaan Sampah (50 org x 4 kl)', 'total_anggaran' => 31221700],
                        ],
                    ],
                    [
                        'key' => 'abm_kesehatan',
                        'name' => 'Pramuka Peduli Kesehatan (Kampanye Gizi, Stunting, PHBS & Aksi Peduli Disabilitas)',
                        'rencana_pelaksanaan' => 'Agustus - September 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'KBB, Kab. Bandung, Karawang & Kab. Bekasi',
                        'kabupaten' => 'Kab. Bekasi',
                        'multi_lokasi' => ['Kab. Bandung Barat', 'Kab. Bandung', 'Kab. Karawang', 'Kab. Bekasi'],
                        'detail_lokasi' => 'KBB, Kab. Bandung, Karawang & Kab. Bekasi (200 peserta kampanye + aksi disabilitas)',
                        'target_peserta' => 220,
                        'anggaran_nphd' => 46877700,
                        'keterangan_anggaran' => 'NPHD VII.B.3 Rp 46.877.700: Kampanye Gizi, Stunting & PHBS (50 org x 4 kl) Rp 31.877.700, Aksi Peduli Disabilitas Rp 15.000.000.',
                        'rab' => [
                            ['komponen' => '3.1 Kampanye Gizi, Stunting & PHBS (KBB/Kab. Bandung/Karawang/Kab. Bekasi, 50 org x 4 kl)', 'total_anggaran' => 31877700],
                            ['komponen' => '3.2 Aksi Peduli Disabilitas', 'total_anggaran' => 15000000],
                        ],
                    ],
                ],
            ],
            [
                'bidang' => 'ABM',
                'name' => 'VII.C Program Tanggap Bencana Tahun 2026 (Pramuka SIGAP)',
                'description' => 'Pengurangan risiko bencana, sekolah aman bencana, desa siaga, pelatihan rescue dasar, pendataan Jabar Scout Rescue, pengadaan APD/peralatan rescue, dan operasi tanggap darurat.',
                'pic' => 'Waka Bidang Abdimas / Anne Hermadianne Adnan, S.Sos., M.A.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VII.C sebesar Rp 257.133.200 (7 sub-kegiatan tanggap bencana).',
                'kegiatans' => [
                    [
                        'key' => 'abm_prb',
                        'name' => 'Kampanye Pengurangan Risiko Bencana (PRB)',
                        'rencana_pelaksanaan' => 'Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Kab. Bogor, Kab. Sukabumi & Kab. Bandung',
                        'kabupaten' => 'Kab. Bogor',
                        'multi_lokasi' => ['Kab. Bogor', 'Kab. Sukabumi', 'Kab. Bandung'],
                        'detail_lokasi' => 'Wilayah rawan bencana Kab. Bogor, Kab. Sukabumi & Kab. Bandung (55 peserta x 3 kl)',
                        'target_peserta' => 165,
                        'anggaran_nphd' => 37532500,
                        'keterangan_anggaran' => 'NPHD VII.C.1 Rp 37.532.500 (55 peserta x 3 kl di Bogor, Sukabumi & Kab. Bandung).',
                    ],
                    [
                        'key' => 'abm_sab',
                        'name' => 'Sosialisasi dan Edukasi Sekolah Aman Bencana',
                        'rencana_pelaksanaan' => 'Juli - Agustus 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Garut Selatan & Tasikmalaya Selatan',
                        'kabupaten' => 'Kab. Garut',
                        'multi_lokasi' => ['Kab. Garut', 'Kab. Tasikmalaya'],
                        'detail_lokasi' => 'Sekolah rawan bencana Garut Selatan & Tasikmalaya Selatan (50 peserta x 2 kl)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 30502000,
                        'keterangan_anggaran' => 'NPHD VII.C.2 Rp 30.502.000 (50 peserta x 2 kl di Garut Selatan & Tasikmalaya Selatan).',
                    ],
                    [
                        'key' => 'abm_desa_siaga',
                        'name' => 'Pembinaan Penguatan Desa Siaga Berbasis Gugus Depan',
                        'rencana_pelaksanaan' => 'Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Garut Selatan & Cianjur Selatan',
                        'kabupaten' => 'Kab. Cianjur',
                        'multi_lokasi' => ['Kab. Garut', 'Kab. Cianjur'],
                        'detail_lokasi' => 'Desa siaga berbasis gugus depan Garut Selatan & Cianjur Selatan (50 peserta x 2 kl)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 36137500,
                        'keterangan_anggaran' => 'NPHD VII.C.3 Rp 36.137.500 (50 peserta x 2 kl di Garut Selatan & Cianjur Selatan).',
                    ],
                    [
                        'key' => 'abm_rescue_dasar',
                        'name' => 'Pelatihan Pertolongan Pertama dan Evakuasi Dasar / Rescue Dasar',
                        'rencana_pelaksanaan' => 'Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Kab. Bandung & Kab. Bandung Barat',
                        'kabupaten' => 'Kab. Bandung Barat',
                        'multi_lokasi' => ['Kab. Bandung', 'Kab. Bandung Barat'],
                        'detail_lokasi' => 'Lokasi pelatihan Rescue Dasar Kab. Bandung & KBB (50 peserta x 2 kl)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 37161200,
                        'keterangan_anggaran' => 'NPHD VII.C.4 Rp 37.161.200 (50 peserta x 2 kl di Kab. Bandung & KBB).',
                    ],
                    [
                        'key' => 'abm_pendataan_relawan',
                        'name' => 'Pendataan Relawan / Jabar Scout Rescue',
                        'rencana_pelaksanaan' => 'September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung (50 peserta x 2 kl)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 14120000,
                        'keterangan_anggaran' => 'NPHD VII.C.5 Rp 14.120.000 (pendataan relawan Jabar Scout Rescue 50 peserta x 2 kl).',
                    ],
                    [
                        'key' => 'abm_pengadaan_rescue',
                        'name' => 'Pengadaan dan Penyiapan Peralatan Rescue, APD & Logistik Siaga',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gudang Logistik & Posko Rescue Kwarda Jawa Barat',
                        'target_peserta' => 50,
                        'anggaran_nphd' => 29520000,
                        'keterangan_anggaran' => 'NPHD VII.C.6 Rp 29.520.000: APD Rescue Rp 11.250.000, Peralatan Evakuasi Dasar Rp 10.170.000, Paket Logistik Siaga Rp 8.100.000.',
                        'rab' => [
                            ['komponen' => '6.1 Pengadaan APD Rescue', 'total_anggaran' => 11250000, 'kategori_belanja' => 'Pengadaan Barang'],
                            ['komponen' => '6.2 Pengadaan Peralatan Evakuasi Dasar', 'total_anggaran' => 10170000, 'kategori_belanja' => 'Pengadaan Barang'],
                            ['komponen' => '6.3 Paket Logistik Siaga Bencana', 'total_anggaran' => 8100000, 'kategori_belanja' => 'Pengadaan Barang'],
                        ],
                    ],
                    [
                        'key' => 'abm_tanggap_darurat',
                        'name' => 'Kegiatan Tanggap Darurat Bencana (Dukungan Evakuasi Lapangan & Support Dapur Umum)',
                        'rencana_pelaksanaan' => 'Mei - Desember 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Wilayah Terdampak Bencana di Jawa Barat (Bandung Raya & Sekitarnya)',
                        'kabupaten' => 'Kab. Bandung',
                        'multi_lokasi' => ['Kab. Bandung', 'Kab. Bandung Barat'],
                        'detail_lokasi' => 'Posko Tanggap Darurat Bencana & Dapur Umum Lapangan Jawa Barat',
                        'target_peserta' => 150,
                        'anggaran_nphd' => 72160000,
                        'keterangan_anggaran' => 'NPHD VII.C.7 Rp 72.160.000: Dukungan Evakuasi Lapangan Rp 30.688.000, Support Dapur Umum Rp 41.472.000.',
                        'rab' => [
                            ['komponen' => '7.1 Dukungan Evakuasi Lapangan', 'total_anggaran' => 30688000],
                            ['komponen' => '7.2 Support Dapur Umum Lapangan', 'total_anggaran' => 41472000],
                        ],
                    ],
                ],
            ],

            // ================= VIII. KEHUMASAN, PUSDATIN & SATGIAT PROTOKOL — Rp 450.000.000 =================
            [
                'bidang' => 'KOMDIGI',
                'name' => 'VIII.A-B Kehumasan — Membangun Citra & Penguatan Kehumasan Gerakan Pramuka Jawa Barat',
                'description' => 'Program Pramuka Bicara, Pramuka Bercerita, Media Gathering, Press Release, Operasional Update Berita/Medsos, Alat Pendukung Kehumasan, dan Penguatan Kehumasan.',
                'pic' => 'Waka Bidang Kehumasan & Digital (KOMDIGI)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VIII.A (Rp 202.075.000) dan VIII.B (Rp 100.007.500), total Rp 302.082.500.',
                'kegiatans' => [
                    [
                        'key' => 'komdigi_bicara',
                        'name' => 'Pramuka Bicara (Podcast & Talkshow Tokoh Gerakan Pramuka)',
                        'rencana_pelaksanaan' => 'Mei - November 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Studio Kwarda Jabar, Kota Bandung & Kota Bogor',
                        'kabupaten' => 'Kota Bandung',
                        'multi_lokasi' => ['Kota Bandung', 'Kota Bogor'],
                        'detail_lokasi' => 'Studio Kreatif Kwarda Jawa Barat',
                        'target_peserta' => 40,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD VIII.A.1 Rp 50.000.000 untuk produksi program Pramuka Bicara.',
                    ],
                    [
                        'key' => 'komdigi_bercerita',
                        'name' => 'Pramuka Bercerita (Konten Kreatif & Storytelling Kepramukaan)',
                        'rencana_pelaksanaan' => 'Agustus - Oktober 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kota Bandung & Wilayah Jawa Barat',
                        'kabupaten' => 'Kab. Cianjur',
                        'detail_lokasi' => 'Workshop & produksi Pramuka Bercerita (70 peserta)',
                        'target_peserta' => 70,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD VIII.A.2 Rp 50.000.000 untuk program Pramuka Bercerita (70 org).',
                    ],
                    [
                        'key' => 'komdigi_gathering',
                        'name' => 'Media Gathering Kehumasan Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Desember 2026',
                        'bulan_pelaksanaan' => 'Desember',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gedung Kwarda Jawa Barat (42 peserta media & jurnalis)',
                        'target_peserta' => 42,
                        'anggaran_nphd' => 27700000,
                        'keterangan_anggaran' => 'NPHD VIII.A.3 Rp 27.700.000 untuk Media Gathering (42 org).',
                    ],
                    [
                        'key' => 'komdigi_press',
                        'name' => 'Press Release Giat Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Mei - Desember 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Gedung Kwarda Jawa Barat (30 org x 5 kl)',
                        'target_peserta' => 150,
                        'anggaran_nphd' => 24375000,
                        'keterangan_anggaran' => 'NPHD VIII.A.4 Rp 24.375.000 untuk Press Release kegiatan Kwarda (30 org x 5 kl).',
                    ],
                    [
                        'key' => 'komdigi_medsos',
                        'name' => 'Operasional Update Berita dan Media Sosial Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Mei - Desember 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Ruang Redaksi & Medsos Kwarda Jawa Barat',
                        'target_peserta' => 27,
                        'anggaran_nphd' => 12500000,
                        'keterangan_anggaran' => 'NPHD VIII.A.5 Rp 12.500.000 untuk operasional update berita dan media sosial.',
                    ],
                    [
                        'key' => 'komdigi_alat',
                        'name' => 'Pengadaan Alat Pendukung Kehumasan',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Studio & Bidang Kehumasan Kwarda Jawa Barat',
                        'target_peserta' => 15,
                        'anggaran_nphd' => 37500000,
                        'keterangan_anggaran' => 'NPHD VIII.A.6 Rp 37.500.000 untuk pengadaan alat pendukung kehumasan.',
                        'kategori_belanja' => 'Pengadaan Barang',
                    ],
                    [
                        'key' => 'komdigi_penguatan',
                        'name' => 'Penguatan Kehumasan Gerakan Pramuka Jawa Barat',
                        'rencana_pelaksanaan' => 'November 2026',
                        'bulan_pelaksanaan' => 'November',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Hotel / Pusat Pelatihan Kota Bandung (100 org fullboard)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 100007500,
                        'keterangan_anggaran' => 'NPHD VIII.B Rp 100.007.500: Persiapan Rp 3.657.500, Pelaksanaan (100 org fullboard) Rp 96.350.000.',
                        'rab' => [
                            ['komponen' => '1. Persiapan Penguatan Kehumasan', 'total_anggaran' => 3657500],
                            ['komponen' => '2. Pelaksanaan Penguatan Kehumasan Gerakan Pramuka Jabar (100 org fullboard)', 'total_anggaran' => 96350000],
                        ],
                    ],
                ],
            ],
            [
                'bidang' => 'KOMDIGI',
                'name' => 'VIII.C-D Pusat Data dan Informasi (PUSDATIN) & Satuan Kegiatan Keprotokolan',
                'description' => 'Upgrading Super Apps Coding & AI, Pendataan Anggota Pramuka di 8 kab/kota, serta Peningkatan Kapasitas SDM Satgiat Protokol.',
                'pic' => 'Irfan Paturohman (Kapusdatin) / Irma Yuliawantini, S.STP., M.AP. (Kasatgiat Protokol)',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian VIII.C PUSDATIN (Rp 96.362.500) dan VIII.D Satgiat Protokol (Rp 51.555.000), total Rp 147.917.500.',
                'kegiatans' => [
                    [
                        'key' => 'pusdatin_superapps',
                        'name' => 'Upgrading Super Apps Coding & AI (PUSDATIN)',
                        'rencana_pelaksanaan' => 'Agustus - September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Pusdatin Kwarda Jawa Barat (67 org fullboard)',
                        'target_peserta' => 67,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD VIII.C.1 Rp 50.000.000 untuk Upgrading Super Apps Coding & AI (67 org fullboard).',
                    ],
                    [
                        'key' => 'pusdatin_pendataan',
                        'name' => 'Pendataan Anggota Pramuka Jawa Barat (PUSDATIN)',
                        'rencana_pelaksanaan' => 'Juli - Oktober 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => '8 Kab/Kota (Ciamis, Sumedang, Kota Cirebon, Kab. Bogor, Pangandaran, Subang, Kuningan, Kab. Bandung)',
                        'kabupaten' => 'Kota Bandung',
                        'multi_lokasi' => ['Kab. Ciamis', 'Kab. Sumedang', 'Kota Cirebon', 'Kab. Bogor', 'Kab. Pangandaran', 'Kab. Subang', 'Kab. Kuningan', 'Kab. Bandung'],
                        'detail_lokasi' => 'Pusdatin Kwarda Jabar (70 org) & asistensi pendataan ke 8 Kwarcab',
                        'target_peserta' => 70,
                        'anggaran_nphd' => 46362500,
                        'keterangan_anggaran' => 'NPHD VIII.C.2 Rp 46.362.500 (70 org + perjalanan dinas pendataan ke 8 kab/kota).',
                    ],
                    [
                        'key' => 'satgiat_protokol',
                        'name' => 'Program Peningkatan Kapasitas SDM Satuan Kegiatan Keprotokolan (Satgiat Protokol)',
                        'rencana_pelaksanaan' => 'Oktober 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => 'Kabupaten Bandung Barat & Kota Bandung',
                        'kabupaten' => 'Kab. Bandung Barat',
                        'detail_lokasi' => 'Lembang KBB / Kota Bandung (70 org fullboard)',
                        'target_peserta' => 70,
                        'anggaran_nphd' => 51555000,
                        'keterangan_anggaran' => 'NPHD VIII (Satgiat Protokol) Rp 51.555.000 untuk peningkatan kapasitas SDM 70 org fullboard.',
                    ],
                ],
            ],

            // ================= IX. SATUAN KARYA, SAKO & GUGUS DARMA — Rp 49.999.500 =================
            [
                'bidang' => 'SAKASAKO',
                'name' => 'IX. Satuan Karya, Satuan Komunitas dan Gugus Darma',
                'description' => 'Penguatan kelembagaan Satuan Karya Pramuka, koordinasi instansi pengampu Saka, Sako, dan Gugus Darma se-Jawa Barat.',
                'pic' => 'Waka Bidang Saka Sako / Drs. M. Syachrul Koswara, MM',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian IX sebesar Rp 49.999.500.',
                'kegiatans' => [
                    [
                        'key' => 'saka_kelembagaan',
                        'name' => 'Program Kelembagaan Satuan Karya Pramuka se-Jawa Barat',
                        'rencana_pelaksanaan' => 'Juni 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Kota Bandung (100 org fullboard pimpinan Saka, Sako & Gugus Darma)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 49999500,
                        'keterangan_anggaran' => 'NPHD IX.A Rp 49.999.500: Rapat Persiapan Rp 637.500, Pelaksanaan (100 org fullboard) Rp 49.362.000.',
                        'rab' => [
                            ['komponen' => '1. Rapat Persiapan Kelembagaan Satuan Karya Pramuka', 'total_anggaran' => 637500],
                            ['komponen' => '2. Pelaksanaan Program Kelembagaan Satuan Karya Pramuka (100 org fullboard)', 'total_anggaran' => 49362000],
                        ],
                    ],
                ],
            ],

            // ================= X. MENTAL DAN SPIRITUAL — Rp 180.000.000 =================
            [
                'bidang' => 'MENSPRIT',
                'name' => 'X. Mental dan Spiritual — Ibadah Qurban & Peringatan Hari Besar Keagamaan',
                'description' => 'Pembelian & penyaluran hewan qurban (2 ekor sapi & 10 ekor domba) serta penyelenggaraan Peringatan Hari Besar Keagamaan tingkat Provinsi Jawa Barat.',
                'pic' => 'Waka Bidang Mental Spiritual / Dr. Hj. Sri Nurhayati, M.Si.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian X sebesar Rp 180.000.000 (Qurban Rp 103.500.000 + PHBK Rp 76.500.000).',
                'kegiatans' => [
                    [
                        'key' => 'mensprit_qurban',
                        'name' => 'Pembelian dan Penyaluran Hewan Qurban (2 Ekor Sapi & 10 Ekor Domba)',
                        'rencana_pelaksanaan' => 'Mei 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Kwarda Jabar, Buper Kiarapayung & 10 Kwarcab se-Jawa Barat',
                        'kabupaten' => 'Kab. Garut',
                        'multi_lokasi' => ['Kota Bandung', 'Kab. Sumedang', 'Kab. Garut', 'Kab. Purwakarta', 'Kab. Bogor', 'Kab. Bandung', 'Kab. Majalengka', 'Kab. Ciamis', 'Kab. Tasikmalaya', 'Kab. Bandung Barat'],
                        'detail_lokasi' => 'Sekretariat Kwarda Jabar, Kiarapayung & 10 Kwarcab penerima hewan qurban',
                        'target_peserta' => 1500,
                        'anggaran_nphd' => 103500000,
                        'keterangan_anggaran' => 'NPHD X.A Rp 103.500.000 (2 ekor sapi + pemeliharaan, 10 ekor domba + pemeliharaan).',
                    ],
                    [
                        'key' => 'mensprit_phbk',
                        'name' => 'Peringatan Hari Besar Keagamaan Tingkat Provinsi Jawa Barat',
                        'rencana_pelaksanaan' => 'September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kota Bandung / Kabupaten Bandung',
                        'kabupaten' => 'Kab. Bandung',
                        'detail_lokasi' => 'Gedung Pertemuan Bandung (150 org peserta & panitia, 135 kaos/scraft, dewan juri & juara 1-3 provinsi)',
                        'target_peserta' => 150,
                        'anggaran_nphd' => 76500000,
                        'keterangan_anggaran' => 'NPHD X.B Rp 76.500.000 (150 org peserta/panitia, 135 kaos/scraft, sewa gedung, dewan juri, uang pembinaan juara 1-3 TK Provinsi).',
                    ],
                ],
            ],

            // ================= XI. WAWASAN KEBANGSAAN DAN BELA NEGARA — Rp 100.000.000 =================
            [
                'bidang' => 'WASBANG',
                'name' => 'XI. Wawasan Kebangsaan dan Bela Negara',
                'description' => 'Pelaksanaan pendidikan wawasan kebangsaan dan bela negara bagi anggota Pramuka se-Jawa Barat bekerja sama dengan Kwarcab dan KCD Disdik.',
                'pic' => 'Waka Bidang Wawasan Kebangsaan dan Bela Negara',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XI sebesar Rp 100.000.000.',
                'kegiatans' => [
                    [
                        'key' => 'wasbang_utama',
                        'name' => 'Kegiatan Wawasan Kebangsaan dan Bela Negara (Patriot Pancawaluya)',
                        'rencana_pelaksanaan' => 'Juli - Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Bumi Perkemahan Kiarapayung, Kabupaten Sumedang',
                        'kabupaten' => 'Kab. Sumedang',
                        'detail_lokasi' => 'Buper H. Mashudi Kiarapayung Jatinangor (perwakilan 27 Kwarcab & KCD Disdik)',
                        'target_peserta' => 100,
                        'anggaran_nphd' => 100000000,
                        'keterangan_anggaran' => 'NPHD XI.A Rp 100.000.000: Persiapan Panitia Rp 4.620.000, Rakor Kwarcab & KCD Disdik Rp 6.320.000, Pelaksanaan Rp 84.660.000, Evaluasi Rp 4.400.000.',
                        'rab' => [
                            ['komponen' => 'a. Rapat Persiapan Panitia', 'total_anggaran' => 4620000],
                            ['komponen' => 'b. Rapat Koordinasi Kwarcab & KCD Disdik', 'total_anggaran' => 6320000],
                            ['komponen' => 'c. Pelaksanaan Kegiatan Wawasan Kebangsaan & Bela Negara', 'total_anggaran' => 84660000],
                            ['komponen' => 'd. Evaluasi Kegiatan', 'total_anggaran' => 4400000],
                        ],
                    ],
                ],
            ],

            // ================= XII. SARANA DAN PRASARANA — Rp 50.000.000 =================
            [
                'bidang' => 'SARPRAS',
                'name' => 'XII. Sarana dan Prasarana — Pengadaan Fasilitas Kerja, Digital & Audio Kwarda',
                'description' => 'Pengadaan sarana prasarana kantor/aset, pengadaan alat kerja kantor, serta pengadaan perlengkapan digital dan audio pendukung.',
                'pic' => 'Waka Bidang Aset & Sarpras / H. Asep Supriatna, S.IP., S.AN., M.M.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XII sebesar Rp 50.000.000 (A: Rp 18.000.000, B: Rp 23.500.000, C: Rp 8.500.000).',
                'kegiatans' => [
                    [
                        'key' => 'sarpras_utama',
                        'name' => 'Program Pengadaan Sarana Prasarana Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Juli - Desember 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Kantor Kwarda Jabar & Kompleks Buper Kiarapayung',
                        'target_peserta' => 30,
                        'anggaran_nphd' => 18000000,
                        'keterangan_anggaran' => 'NPHD XII.A Rp 18.000.000 untuk program pengadaan sarana prasarana.',
                        'kategori_belanja' => 'Pengadaan Barang',
                    ],
                    [
                        'key' => 'sarpras_alat_kerja',
                        'name' => 'Pengadaan Alat Kerja Kantor Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 15,
                        'anggaran_nphd' => 23500000,
                        'keterangan_anggaran' => 'NPHD XII.B Rp 23.500.000 untuk pengadaan alat kerja kantor.',
                        'kategori_belanja' => 'Pengadaan Barang',
                    ],
                    [
                        'key' => 'sarpras_digital',
                        'name' => 'Pengadaan Perlengkapan Digital dan Audio Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Juni - Juli 2026',
                        'bulan_pelaksanaan' => 'Juli',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 15,
                        'anggaran_nphd' => 8500000,
                        'keterangan_anggaran' => 'NPHD XII.C Rp 8.500.000 untuk pengadaan perlengkapan digital dan audio.',
                        'kategori_belanja' => 'Pengadaan Barang',
                    ],
                ],
            ],

            // ================= XIII. ASET DAN USAHA — Rp 80.000.000 =================
            [
                'bidang' => 'EKRAF',
                'name' => 'XIII. Aset dan Usaha — Peningkatan Usaha Kwartir & Koperasi Kwarcab se-Jawa Barat',
                'description' => 'Pengembangan usaha kwartir & web store digital serta pelatihan calon pengurus dan pembentukan koperasi di Kwartir Cabang se-Jawa Barat.',
                'pic' => 'Waka Bidang Aset & Usaha / Uum Umuludin / Syarif Muhoyidin, M.Pd.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XIII sebesar Rp 80.000.000 (A: Rp 38.777.000, B: Rp 41.223.000).',
                'kegiatans' => [
                    [
                        'key' => 'ekraf_usaha',
                        'name' => 'Program Peningkatan Usaha Kwartir (Pengembangan Web Store & Ekonomi Digital)',
                        'rencana_pelaksanaan' => 'September 2026',
                        'bulan_pelaksanaan' => 'September',
                        'tempat' => 'Kabupaten Karawang & Kota Bandung',
                        'kabupaten' => 'Kab. Karawang',
                        'multi_lokasi' => ['Kab. Karawang', 'Kota Bandung'],
                        'detail_lokasi' => 'Sentra Wirausaha Pramuka (64 peserta + pengembangan web store Rp 20 jt)',
                        'target_peserta' => 64,
                        'anggaran_nphd' => 38777000,
                        'keterangan_anggaran' => 'NPHD XIII.A Rp 38.777.000 (64 org + pengembangan web store Rp 20.000.000).',
                        'rab' => [
                            ['komponen' => 'Pengembangan Web Store Kwarda Jawa Barat', 'total_anggaran' => 20000000, 'kategori_belanja' => 'Pengembangan Sistem IT'],
                            ['komponen' => 'Kegiatan Peningkatan Usaha Kwartir (64 org)', 'total_anggaran' => 18777000],
                        ],
                    ],
                    [
                        'key' => 'ekraf_koperasi',
                        'name' => 'Pelatihan Calon Pengurus Koperasi dan Pembentukan Koperasi di Kwartir Cabang se-Jawa Barat',
                        'rencana_pelaksanaan' => 'November 2026',
                        'bulan_pelaksanaan' => 'November',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (64 peserta x 2 kl)',
                        'target_peserta' => 128,
                        'anggaran_nphd' => 41223000,
                        'keterangan_anggaran' => 'NPHD XIII.B Rp 41.223.000 untuk pelatihan calon pengurus & pembentukan koperasi Kwarcab (64 org x 2 kl).',
                    ],
                ],
            ],

            // ================= XIV. KESEKRETARIATAN — Rp 625.398.244 =================
            [
                'bidang' => 'SEKR',
                'name' => 'XIV. Kesekretariatan — Kerumahtanggaan, Operasional Kantor, Perjalanan Dinas & Pemeliharaan',
                'description' => 'Dukungan layanan kerumahtanggaan gedung, penunjang operasional kantor, perjalanan dinas, makan minum non kegiatan, pajak kendaraan/PBB, dan pemeliharaan kendaraan operasional.',
                'pic' => 'Sekretaris Kwarda Jawa Barat',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XIV (Kesekretariatan) sebesar Rp 625.398.244 (6 pos anggaran termasuk pemeliharaan kendaraan Rp 58.000.000).',
                'kegiatans' => [
                    [
                        'key' => 'sekr_rt',
                        'name' => 'Kerumahtanggaan Kwarda (Listrik, Telepon, Internet, Server, Zoom & Kebersihan)',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Januari',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat, Jl. Cikutra No. 276 A Bandung',
                        'target_peserta' => 50,
                        'anggaran_nphd' => 131800000,
                        'keterangan_anggaran' => 'NPHD XIV.A Rp 131.800.000 untuk biaya kerumahtanggaan kantor Kwarda selama 12 bulan.',
                        'kategori_belanja' => 'Operasional Kantor',
                    ],
                    [
                        'key' => 'sekr_ops',
                        'name' => 'Penunjang Operasional Kantor (ATK, Piala/Cinderamata & Perlengkapan Habis Pakai)',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Februari',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 50,
                        'anggaran_nphd' => 43837744,
                        'keterangan_anggaran' => 'NPHD XIV.B Rp 43.837.744: ATK Rp 15.800.000, Piala & Cinderamata Rp 9.500.000, Perlengkapan Habis Pakai & Penunjang Rp 18.537.744.',
                        'kategori_belanja' => 'Operasional Kantor',
                        'rab' => [
                            ['komponen' => '1. Alat Tulis Kantor (ATK)', 'total_anggaran' => 15800000, 'kategori_belanja' => 'Operasional Kantor'],
                            ['komponen' => '2. Piala dan Cinderamata', 'total_anggaran' => 9500000, 'kategori_belanja' => 'Operasional Kantor'],
                            ['komponen' => '3. Perlengkapan Habis Pakai dan Penunjang', 'total_anggaran' => 18537744, 'kategori_belanja' => 'Operasional Kantor'],
                        ],
                    ],
                    [
                        'key' => 'sekr_perjadin',
                        'name' => 'Perjalanan Dinas Pimpinan & Andalan Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Maret',
                        'tempat' => '27 Kabupaten / Kota se-Jawa Barat & Nasional',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Kunjungan kerja & pembinaan ke 27 Kwarcab se-Jawa Barat',
                        'target_peserta' => 60,
                        'anggaran_nphd' => 231795000,
                        'keterangan_anggaran' => 'NPHD XIV.C Rp 231.795.000 untuk perjalanan dinas pimpinan, andalan & staf Kwarda.',
                        'kategori_belanja' => 'Perjalanan Dinas',
                    ],
                    [
                        'key' => 'sekr_mamin',
                        'name' => 'Makan dan Minum Non Kegiatan, Rapat Pimpinan, Rapat Bidang & Paripurna',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'April',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 120,
                        'anggaran_nphd' => 86982500,
                        'keterangan_anggaran' => 'NPHD XIV.D Rp 86.982.500 untuk konsumsi tamu, rapat pimpinan, rapat bidang/BKOP, paripurna & lembur.',
                        'kategori_belanja' => 'Rapat & Konsumsi',
                    ],
                    [
                        'key' => 'sekr_pajak',
                        'name' => 'Pajak Kendaraan Operasional dan PBB Kantor Kwarda',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Mei',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 20,
                        'anggaran_nphd' => 72983000,
                        'keterangan_anggaran' => 'NPHD XIV.E Rp 72.983.000 untuk pembayaran pajak kendaraan operasional dan PBB.',
                        'kategori_belanja' => 'Pajak & Retribusi',
                    ],
                    [
                        'key' => 'sekr_pemeliharaan',
                        'name' => 'Pemeliharaan Kendaraan Operasional Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Juni',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Armada Kendaraan Operasional Kwarda Jawa Barat',
                        'target_peserta' => 20,
                        'anggaran_nphd' => 58000000,
                        'keterangan_anggaran' => 'NPHD XIV.F Rp 58.000.000 untuk servis berkala & pemeliharaan armada kendaraan operasional.',
                        'kategori_belanja' => 'Pemeliharaan Aset',
                    ],
                ],
            ],

            // ================= XV. KEUANGAN — Rp 484.604.956 =================
            [
                'bidang' => 'SEKR',
                'name' => 'XV. Keuangan — Gaji & Tunjangan Karyawan, LPK dan Audit Eksternal KAP',
                'description' => 'Pembayaran gaji dan tunjangan staf pelaksana Kwarda (BPJS Kesehatan, BPJS Ketenagakerjaan, THR, Gaji ke-13), pemeriksaan internal LPK, serta audit eksternal Kantor Akuntan Publik.',
                'pic' => 'Bendahara & Sekretariat Kwarda Jawa Barat',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XV (Keuangan) sebesar Rp 484.604.956.',
                'kegiatans' => [
                    [
                        'key' => 'keu_gaji',
                        'name' => 'Gaji Karyawan / Staf Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Januari',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (12 bulan)',
                        'target_peserta' => 25,
                        'anggaran_nphd' => 320880000,
                        'keterangan_anggaran' => 'NPHD XV.A Rp 320.880.000 untuk gaji pokok karyawan/staf Kwarda TA 2026.',
                        'kategori_belanja' => 'Belanja Pegawai',
                    ],
                    [
                        'key' => 'keu_tunjangan',
                        'name' => 'Tunjangan Karyawan / Staf Kwarda (BPJS Kesehatan, BPJS Ketenagakerjaan, THR & Gaji ke-13)',
                        'rencana_pelaksanaan' => 'Januari - Desember 2026',
                        'bulan_pelaksanaan' => 'Maret',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 25,
                        'anggaran_nphd' => 83724956,
                        'keterangan_anggaran' => 'NPHD XV.B Rp 83.724.956 untuk BPJS Kesehatan, BPJS Ketenagakerjaan, THR & Gaji ke-13 staf Kwarda.',
                        'kategori_belanja' => 'Belanja Pegawai',
                    ],
                    [
                        'key' => 'keu_lpk',
                        'name' => 'Pemeriksaan Lembaga Pemeriksa Keuangan (LPK) Kwarda Jawa Barat',
                        'rencana_pelaksanaan' => 'Oktober - Desember 2026',
                        'bulan_pelaksanaan' => 'November',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
                        'target_peserta' => 15,
                        'anggaran_nphd' => 40000000,
                        'keterangan_anggaran' => 'NPHD XV.C Rp 40.000.000 untuk pemeriksaan keuangan internal oleh LPK Kwarda.',
                        'kategori_belanja' => 'Pengawasan & Audit',
                    ],
                    [
                        'key' => 'keu_kap',
                        'name' => 'Audit Eksternal Kantor Akuntan Publik (KAP)',
                        'rencana_pelaksanaan' => 'Desember 2026 - Januari 2027',
                        'bulan_pelaksanaan' => 'Desember',
                        'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (LPJ maksimal 10 Januari 2027)',
                        'target_peserta' => 10,
                        'anggaran_nphd' => 40000000,
                        'keterangan_anggaran' => 'NPHD XV.D Rp 40.000.000 untuk audit independen laporan pertanggungjawaban hibah oleh KAP.',
                        'kategori_belanja' => 'Pengawasan & Audit',
                    ],
                ],
            ],

            // ================= XVI. PARTISIPASI — Rp 60.000.000 =================
            [
                'bidang' => 'BM',
                'name' => 'XVI. Partisipasi Pada Kegiatan Nasional (Jambore Nasional & JOTA-JOTI)',
                'description' => 'Keikutsertaan Kontingen Daerah Jawa Barat pada Jambore Nasional 2026 serta partisipasi kegiatan nasional lainnya (JOTA dan JOTI).',
                'pic' => 'Waka Bidang Pembinaan Anggota Muda / H.R. Yana Suryatna, S.Ip., M.Si.',
                'catatan_review' => 'Sesuai NPHD 2026 Bagian XVI sebesar Rp 60.000.000 (Jambore Nasional Rp 50.000.000 + JOTA-JOTI Rp 10.000.000).',
                'kegiatans' => [
                    [
                        'key' => 'part_jamnas',
                        'name' => 'Partisipasi Jambore Nasional Tahun 2026',
                        'rencana_pelaksanaan' => 'Agustus 2026',
                        'bulan_pelaksanaan' => 'Agustus',
                        'tempat' => 'Buperta Cibubur / Perbatasan Kabupaten Bogor',
                        'kabupaten' => 'Kab. Bogor',
                        'detail_lokasi' => 'Bumi Perkemahan Pramuka Cibubur (12 org kontingen + 4 tim pendukung)',
                        'target_peserta' => 16,
                        'anggaran_nphd' => 50000000,
                        'keterangan_anggaran' => 'NPHD XVI.A Rp 50.000.000 untuk partisipasi kontingen Jambore Nasional (12 org kontingen + 4 tim pendukung).',
                    ],
                    [
                        'key' => 'part_jotajoti',
                        'name' => 'Program Partisipasi Pada Kegiatan Nasional Lainnya (JOTA dan JOTI)',
                        'rencana_pelaksanaan' => 'Oktober 2026',
                        'bulan_pelaksanaan' => 'Oktober',
                        'tempat' => 'Stasiun Induk Kwarda Jabar, Kota Bandung',
                        'kabupaten' => 'Kota Bandung',
                        'detail_lokasi' => 'Pusat Komunikasi & Stasiun Radio Kwarda Jawa Barat (10 org)',
                        'target_peserta' => 10,
                        'anggaran_nphd' => 10000000,
                        'keterangan_anggaran' => 'NPHD XVI.B Rp 10.000.000 untuk partisipasi kegiatan nasional JOTA dan JOTI (10 org).',
                    ],
                ],
            ],
        ];
    }

    /**
     * Tambahkan laporan realisasi Monev realistis untuk kegiatan yang telah berjalan.
     *
     * @param  array<string, Kegiatan>  $kegiatansByKey
     */
    private function seedSampleMonevReports(array $kegiatansByKey, ?User $adminUser): void
    {
        $reportedList = [
            [
                'key' => 'org_rakerda',
                'realisasi_anggaran' => 95000000,
                'realisasi_peserta' => 399,
                'realisasi_tempat' => 'Aula Utama Gedung Kwarda Jawa Barat',
                'deskripsi_hasil' => 'Rakerda 2026 berjalan sukses dihadiri pimpinan, andalan, dan perwakilan 27 Kwarcab se-Jawa Barat. Seluruh materi kerja dan arah kebijakan tahun 2026 disepakati secara aklamasi.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&auto=format&fit=crop&q=80', 'caption' => 'Suasana Pembukaan Rakerda Gerakan Pramuka Jabar 2026'],
                    ['url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&auto=format&fit=crop&q=80', 'caption' => 'Sidang Pleno Komisi Rakerda Kwarda Jabar'],
                ],
            ],
            [
                'key' => 'mensprit_qurban',
                'realisasi_anggaran' => 101250000,
                'realisasi_peserta' => 1480,
                'realisasi_tempat' => 'Sekretariat Kwarda, Buper Kiara Payung dan 10 Kwarcab',
                'deskripsi_hasil' => 'Telah disembelih 2 ekor sapi dan 10 ekor domba berkualitas sehat. Seluruh paket daging telah didistribusikan secara amanah kepada warga dhuafa di 10 kabupaten/kota.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=800&auto=format&fit=crop&q=80', 'caption' => 'Penyerahan Hewan Qurban Sapi Kwarda Jabar'],
                    ['url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&auto=format&fit=crop&q=80', 'caption' => 'Penyaluran Paket Daging Qurban kepada Masyarakat Kurang Mampu'],
                ],
            ],
            [
                'key' => 'bw_pelatih',
                'realisasi_anggaran' => 49500000,
                'realisasi_peserta' => 20,
                'realisasi_tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                'deskripsi_hasil' => 'Penyegaran pelatih menghasilkan draf final modul kurikulum Pancawaluya Ngajati Diri sebanyak 80 modul siap distribusi untuk KMD/KML di 27 Kwarcab.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pemaparan Modul Pancawaluya oleh Tim Pengembang Binawasa'],
                ],
            ],
            [
                'key' => 'sarpras_alat_kerja',
                'realisasi_anggaran' => 22900000,
                'realisasi_peserta' => 15,
                'realisasi_tempat' => 'Gedung Kwarda Jawa Barat',
                'deskripsi_hasil' => 'Pengadaan alat kerja kantor Kwarda Jawa Barat telah diterima 100% lengkap sesuai spesifikasi NPHD XII.B dengan berita acara serah terima.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pemeriksaan dan Uji Fungsi Alat Kerja Kantor Kwarda'],
                ],
            ],
            [
                'key' => 'abm_tanggap_darurat',
                'realisasi_anggaran' => 68500000,
                'realisasi_peserta' => 150,
                'realisasi_tempat' => 'Baleendah & Dayeuhkolot, Kabupaten Bandung',
                'deskripsi_hasil' => 'Tim Jabar Scout Rescue mendirikan posko evakuasi lapangan dan dapur umum melayani lebih dari 1.500 porsi makanan siap saji bagi warga terdampak banjir.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=800&auto=format&fit=crop&q=80', 'caption' => 'Aksi Relawan Pramuka Jabar di Dapur Umum Bencana'],
                    ['url' => 'https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pendistribusian Bantuan Makanan Siap Saji Pramuka Peduli'],
                ],
            ],
            [
                'key' => 'mitra_kerjasama',
                'realisasi_anggaran' => 18500000,
                'realisasi_peserta' => 500,
                'realisasi_tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                'deskripsi_hasil' => 'Proses seleksi dan verifikasi berkas portofolio 500 calon peserta Jalur Prestasi Pramuka berjalan lancar dan diterbitkan rekomendasi resmi Kwarda Jabar ke kampus mitra.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&auto=format&fit=crop&q=80', 'caption' => 'Verifikasi Berkas Calon Mahasiswa Jalur Prestasi Pramuka'],
                ],
            ],
            [
                'key' => 'bm_td',
                'realisasi_anggaran' => 24200000,
                'realisasi_peserta' => 100,
                'realisasi_tempat' => 'Aula Gedung Kwarda Jawa Barat',
                'deskripsi_hasil' => 'Sidang Paripurna Daerah dihadiri perwakilan Dewan Kerja Cabang se-Jawa Barat menyusun rekomendasi kebijakan dan agenda strategis pembinaan Penegak dan Pandega tahun 2026.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&auto=format&fit=crop&q=80', 'caption' => 'Suasana Sidang Paripurna Daerah DKD Jawa Barat 2026'],
                ],
            ],
        ];

        foreach ($reportedList as $rep) {
            $kegiatan = $kegiatansByKey[$rep['key']] ?? null;
            if (! $kegiatan) {
                continue;
            }

            $laporan = KegiatanLaporan::create([
                'kegiatan_id' => $kegiatan->id,
                'user_id' => $adminUser?->id ?? 1,
                'status' => 'submitted',
                'realisasi_tanggal_mulai' => now()->subDays(rand(10, 60)),
                'realisasi_tanggal_selesai' => now()->subDays(rand(2, 9)),
                'realisasi_waktu_deskripsi' => $kegiatan->rencana_pelaksanaan,
                'realisasi_tempat' => $rep['realisasi_tempat'],
                'realisasi_anggaran' => $rep['realisasi_anggaran'],
                'sumber_anggaran_realisasi' => 'Hibah NPHD Pemprov Jabar TA 2026',
                'penjelasan_anggaran' => 'Pengeluaran sesuai bukti kuitansi riil dan SPJ terverifikasi bendahara.',
                'realisasi_peserta' => $rep['realisasi_peserta'],
                'deskripsi_hasil' => $rep['deskripsi_hasil'],
                'kendala_hambatan' => 'Secara umum kegiatan terlaksana dengan baik, kendala teknis cuaca dan mobilitas dapat diatasi oleh panitia pelaksana.',
                'solusi_tindak_lanjut' => 'Melanjutkan koordinasi berkala dengan Kwarcab dan stakeholder terkait.',
                'reported_at' => now()->subDays(rand(1, 15)),
            ]);

            foreach ($rep['photos'] as $photo) {
                KegiatanLaporanPhoto::create([
                    'kegiatan_laporan_id' => $laporan->id,
                    'photo_path' => $photo['url'],
                    'caption' => $photo['caption'],
                ]);
            }
        }
    }
}
