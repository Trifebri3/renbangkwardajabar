<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\KegiatanLaporanPhoto;
use App\Models\KegiatanOutcome;
use App\Models\KegiatanOutput;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RealRenbangJabar2026Seeder extends Seeder
{
    /**
     * Seed 100% data perencanaan resmi Kwarda Jawa Barat berdasarkan dokumen asli.
     */
    public function run(): void
    {
        // 1. Bersihkan data lama perencanaan & laporan terkait
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        KegiatanLaporanPhoto::truncate();
        KegiatanLaporan::truncate();
        KegiatanOutcome::truncate();
        KegiatanOutput::truncate();
        Kegiatan::truncate();
        Program::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Dapatkan Periode Perencanaan Renja 2026 (Aktif)
        $renja2026 = PlanningPeriod::firstOrCreate(
            ['name' => 'Renja 2026'],
            [
                'start_year' => 2026,
                'end_year' => 2026,
                'status' => 'aktif',
                'description' => 'Rencana Kerja Kwarda Gerakan Pramuka Jawa Barat Tahun Anggaran 2026',
                'is_active' => true,
                'is_submission_open' => true,
                'is_nphd_fiksasi_phase' => true,
                'is_target_fiksasi_phase' => true,
                'is_monev_open' => true,
            ]
        );
        $renja2026->update([
            'is_active' => true,
            'is_monev_open' => true,
            'is_nphd_fiksasi_phase' => true,
            'is_target_fiksasi_phase' => true,
        ]);

        // 3. Update & Siapkan 13 Bidang / Satuan Organisasi Resmi Kwarda Jabar
        $bidangList = [
            'ORG' => [
                'name' => 'Organisasi Kelembagaan',
                'code' => 'ORG',
                'description' => 'Penguatan tata kelola organisasi, kelembagaan kwartir, dan tanda penghargaan Gerakan Pramuka.',
            ],
            'LITBANG' => [
                'name' => 'Pusat Penelitian dan Pengembangan Daerah (Puslitbangda)',
                'code' => 'LITBANG',
                'description' => 'Penelitian, pengkajian strategis kepramukaan, dan akreditasi gugus depan se-Jawa Barat.',
            ],
            'BM' => [
                'name' => 'Pembinaan Anggota Muda dan Dewan Kerja Daerah',
                'code' => 'BM',
                'description' => 'Pembinaan karakter, kecakapan, dan kepemimpinan pramuka penegak dan pandega.',
            ],
            'BW' => [
                'name' => 'Bidang Pembinaan Anggota Dewasa (BINAWASA)',
                'code' => 'BW',
                'description' => 'Pengembangan kapasitas pelatih, pembina, pamong saka, dan tenaga pendidik kepramukaan.',
            ],
            'MITRA' => [
                'name' => 'Kerjasama dan Kemitraan',
                'code' => 'MITRA',
                'description' => 'Pengembangan kemitraan strategis dengan instansi pemerintah, swasta, dan perguruan tinggi.',
            ],
            'KOMDIGI' => [
                'name' => 'Kehumasan, Komunikasi dan Digital (KOMDIGI)',
                'code' => 'KOMDIGI',
                'description' => 'Publikasi media, transformasi digital, sistem informasi pusdatin, dan keprotokolan.',
            ],
            'SAKASAKO' => [
                'name' => 'Satuan Karya, Satuan Komunitas dan Gugus Darma',
                'code' => 'SAKASAKO',
                'description' => 'Pembinaan dan sinergi bersama pimpinan instansi pengampu Saka, Sako, dan Gugus Darma.',
            ],
            'MENSPRIT' => [
                'name' => 'Bidang Mental Spiritual dan Budaya',
                'code' => 'MENSPRIT',
                'description' => 'Penguatan nilai-nilai keagamaan, toleransi, spiritualitas, dan pelestarian seni budaya sunda.',
            ],
            'WASBANG' => [
                'name' => 'Bidang Wawasan Kebangsaan dan Bela Negara',
                'code' => 'WASBANG',
                'description' => 'Pendidikan wawasan kebangsaan, cinta tanah air, dan kaderisasi Patriot Pancawaluya.',
            ],
            'SARPRAS' => [
                'name' => 'Aset dan Sarana Prasarana',
                'code' => 'SARPRAS',
                'description' => 'Pengelolaan, pengamanan, pemeliharaan aset kwartir, bumi perkemahan, dan fasilitas pendukung.',
            ],
            'EKRAF' => [
                'name' => 'Bidang Kewirausahaan, Koperasi dan Ekonomi Kreatif',
                'code' => 'EKRAF',
                'description' => 'Pengembangan unit usaha kwartir, koperasi pramuka, dan ekosistem ekonomi digital pramuka.',
            ],
            'SEKR' => [
                'name' => 'Sekretariat Kwarda',
                'code' => 'SEKR',
                'description' => 'Pengelolaan administrasi umum, kerumahtanggaan, kepegawaian, keuangan, dan pengawasan operasional.',
            ],
            'ABM' => [
                'name' => 'Bidang Pengabdian Masyarakat, Tanggap Bencana, dan Lingkungan Hidup',
                'code' => 'ABM',
                'description' => 'Aksi bakti masyarakat (GEMBBIRA), pelestarian lingkungan (GAUL), dan tanggap darurat bencana (SIGAP).',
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

        // Hubungkan user bidang@pramukajabar.id ke semua bidang agar mudah menguji modul bidang
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->first();
        if ($bidangUser) {
            $bidangUser->bidangs()->sync(array_values(array_map(fn ($b) => $b->id, $bidangModels)));
        }

        $adminUser = User::where('email', 'admin@pramukajabar.id')->first() ?? User::first();

        // 4. Input Program & Kegiatan Real dari Dokumen

        // ================= 1. ORGANISASI KELEMBAGAAN =================
        $progOrg = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['ORG']->id,
            'name' => 'Penguatan Tata Kelola Organisasi, Kelembagaan Kwartir dan Sistem Penghargaan',
            'description' => 'Optimalisasi manajemen organisasi kwartir, pelaksanaan rakerda, peringatan hari pramuka, dan pemberian tanda penghargaan menuju Kwarda Tergiat se-Indonesia.',
            'person_in_charge' => 'Baim Setiawan / Tatan Munandar, S.Pd., M.M. / Nanang Permana, MH.',
            'status' => 'disetujui',
            'catatan_review' => '1. Telah disampaikan oleh Waka Bidang Organisasi bahwa program kegiatannya terdiri dari Peringatan Hari Pramuka di Wilayah Bandung Raya, Rapat Kerja Daerah yang telah dilaksanakan, dan Pemberian tanda penghargaan Gerakan Pramuka. 2. Kegiatan Pembekalan Pengurus Kwarda baru (Outbond) selama 1 hari akan dilaksanakan antara bulan Juni/Juli akan menjadi atensi penting. 3. Kegiatan kelembagaan agar difokuskan dalam mencapai target Pramuka tergiat se-Indonesia sehingga perlu kolaborasi dengan bidang lainnya.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegOrg1 = Kegiatan::create([
            'program_id' => $progOrg->id,
            'name' => 'Peringatan Hari Pramuka Ke-65 Tingkat Provinsi Jawa Barat',
            'rencana_pelaksanaan' => 'Bulan September 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Gedung Pakuan Rumah Dinas Gubernur, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Gedung Pakuan Rumah Dinas Gubernur Jawa Barat',
            'target_peserta' => 3000,
            'anggaran_usulan' => 180000000,
            'anggaran_nphd' => 180000000,
            'keterangan_anggaran' => 'Alokasi Peringatan Hari Pramuka sebesar Rp 180.000.000.',
        ]);

        $kegOrg2 = Kegiatan::create([
            'program_id' => $progOrg->id,
            'name' => 'Rapat Kerja Daerah (Rakerda) Gerakan Pramuka Jawa Barat Tahun 2026',
            'rencana_pelaksanaan' => '21 Mei 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => 'Sekretariat Kwartir Daerah Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Aula Utama Gedung Kwarda Jawa Barat, Jl. Cikutra No. 276 A Bandung',
            'target_peserta' => 399,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 100000000,
            'keterangan_anggaran' => 'Alokasi Rapat Kerja Daerah sebesar Rp 100.000.000.',
        ]);

        $kegOrg3 = Kegiatan::create([
            'program_id' => $progOrg->id,
            'name' => 'Pemberian Tanda Penghargaan Gerakan Pramuka Tingkat Daerah & Nasional',
            'rencana_pelaksanaan' => 'Januari s.d. Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Kwartir Daerah dan Kwartir Nasional, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jabar dan Kwarnas Jakarta',
            'target_peserta' => 1000,
            'anggaran_usulan' => 150000000,
            'anggaran_nphd' => 150000000,
            'keterangan_anggaran' => 'Alokasi Tanda Penghargaan Gerakan Pramuka sebesar Rp 150.000.000.',
        ]);

        // ================= 2. PUSLITBANGDA =================
        $progLitbangA = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['LITBANG']->id,
            'name' => 'Kelembagaan Kwartir dan Gugus Depan melalui Akreditasi Gugusdepan',
            'description' => 'Penyusunan tim penguji, seleksi calon asesor, penyusunan instrumen dan pelaksanaan bimbingan teknis asesor akreditasi gudep.',
            'person_in_charge' => 'Kak Yomanius Untung (Kapuslitbangda)',
            'status' => 'disetujui',
            'catatan_review' => 'Perlu atensi penilaian akreditasi Gudep dengan bimtek asesor yang perlu dikuatkan. Koordinasi dengan Legislator yang ada di Jabar untuk bersinergi membangun Kwarda Jabar.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegLitbang1 = Kegiatan::create([
            'program_id' => $progLitbangA->id,
            'name' => 'Bimbingan Teknis (Bimtek) Asesor Akreditasi Gugusdepan Se-Jawa Barat',
            'rencana_pelaksanaan' => 'Juni - Agustus 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Persiapan di Bandung, pelaksanaan Bimtek Se-Jawa Barat',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Puslitbangda Kwarda Jawa Barat & Lokasi Bimtek Regional',
            'target_peserta' => 205,
            'anggaran_usulan' => 200000000,
            'anggaran_nphd' => 200000000,
            'keterangan_anggaran' => 'Alokasi Program A: 200 Juta (Persiapan 40 orang dan Bimtek 165 orang).',
        ]);

        $progLitbangB = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['LITBANG']->id,
            'name' => 'Pengembangan Penelitian dan Monev Kwartir Terpadu',
            'description' => 'Akselerasi program Puslitbangda dengan Puslitbangnas serta monitoring dan evaluasi akreditasi gugusdepan di kwarcab.',
            'person_in_charge' => 'Kak Yomanius Untung (Kapuslitbangda)',
            'status' => 'disetujui',
            'catatan_review' => 'Pengembangan lembaga penelitian kwartir dan sinergi riset pemuda Jabar.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegLitbang2 = Kegiatan::create([
            'program_id' => $progLitbangB->id,
            'name' => 'Akselerasi Puslitbangda dan Monitoring Evaluasi Akreditasi Gugusdepan di Kwarcab',
            'rencana_pelaksanaan' => 'Bulan Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Jakarta dan Kwarcab di Jawa Barat',
            'kabupaten_id' => '3204',
            'kabupaten_nama' => 'Kabupaten Bandung',
            'detail_lokasi' => 'Kantor Kwarcab di wilayah Jawa Barat dan Puslitbangnas Jakarta',
            'target_peserta' => 105,
            'anggaran_usulan' => 75000000,
            'anggaran_nphd' => 75000000,
            'keterangan_anggaran' => 'Alokasi Program B: 75 Juta (20 orang tim kwarda dan 85 orang peserta monev se-Jabar).',
        ]);

        $kegLitbang3 = Kegiatan::create([
            'program_id' => $progLitbangB->id,
            'name' => 'Pengembangan Lembaga Penelitian Kwartir Daerah Jawa Barat',
            'rencana_pelaksanaan' => 'Bulan September 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Puslitbangda Kwarda Jawa Barat',
            'target_peserta' => 180,
            'anggaran_usulan' => 140000000,
            'anggaran_nphd' => 140000000,
            'keterangan_anggaran' => 'Alokasi Program C: 140 Juta (30 orang panitia persiapan dan 150 orang pelaksanaan).',
        ]);

        // ================= 3. BINA MUDA & DKD =================
        $progBinaMuda = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['BM']->id,
            'name' => 'Pemberdayaan dan Peningkatan Kapasitas Dewan Kerja & Pramuka Penegak Pandega',
            'description' => 'Penguatan soft skill, hard skill di gugus depan, pembentukan instruktur muda, partisipasi Jambore Nasional, dan Jambore On The Air/Internet.',
            'person_in_charge' => 'H.R. Yana Suryatna, S.Ip., M.Si.',
            'status' => 'disetujui',
            'catatan_review' => 'Catatan pedoman Pancawaluya menjadi fokus binamuda dalam sosialisasi dan internalisasi. Before-after kegiatan harus tersaji sesuai rencana. Penguatan DKD di gudep/ranting/cabang.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegBM1 = Kegiatan::create([
            'program_id' => $progBinaMuda->id,
            'name' => 'Kursus Pengelola Dewan Kerja (KPDK) Tingkat Daerah Jawa Barat',
            'rencana_pelaksanaan' => 'Minggu Ke-1 Bulan Juli 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Sukabumi, Kabupaten Sukabumi',
            'kabupaten_id' => '3202',
            'kabupaten_nama' => 'Kabupaten Sukabumi',
            'detail_lokasi' => 'Pusdiklatcab Sukabumi',
            'target_peserta' => 85,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Alokasi KPDK sebesar Rp 50.000.000.',
        ]);

        $kegBM2 = Kegiatan::create([
            'program_id' => $progBinaMuda->id,
            'name' => 'Pendidikan dan Pelatihan Instruktur Muda (PPIM) Jawa Barat',
            'rencana_pelaksanaan' => 'Minggu Ke-4 Bulan September 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Bumi Perkemahan Kiarapayung, Jatinangor',
            'kabupaten_id' => '3211',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'detail_lokasi' => 'Bumi Perkemahan Kiarapayung Jatinangor',
            'target_peserta' => 108,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Alokasi PPIM sebesar Rp 50.000.000.',
        ]);

        $kegBM3 = Kegiatan::create([
            'program_id' => $progBinaMuda->id,
            'name' => 'Sidang Paripurna Daerah (Sidparda) Jawa Barat Tahun 2026',
            'rencana_pelaksanaan' => '16 Mei 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Aula Kwarda Jawa Barat',
            'target_peserta' => 75,
            'anggaran_usulan' => 25000000,
            'anggaran_nphd' => 25000000,
            'keterangan_anggaran' => 'Alokasi Sidparda sebesar Rp 25.000.000.',
        ]);

        $kegBM4 = Kegiatan::create([
            'program_id' => $progBinaMuda->id,
            'name' => 'Partisipasi Kontingen Daerah Jawa Barat pada Jambore Nasional 2026',
            'rencana_pelaksanaan' => '13 - 21 Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Buperta Cibubur, Jakarta / Perbatasan Bogor',
            'kabupaten_id' => '3201',
            'kabupaten_nama' => 'Kabupaten Bogor',
            'detail_lokasi' => 'Bumi Perkemahan Pramuka Cibubur',
            'target_peserta' => 12,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Alokasi Kontingen Daerah Jambore Nasional sebesar Rp 50.000.000.',
        ]);

        $kegBM5 = Kegiatan::create([
            'program_id' => $progBinaMuda->id,
            'name' => 'Penyelenggaraan Jambore On The Air & Jambore On The Internet (JOTA-JOTI) 2026',
            'rencana_pelaksanaan' => '17 - 19 Oktober 2026',
            'bulan_pelaksanaan' => 'Oktober',
            'tempat' => 'Stasiun Induk Kwarda Jabar, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Pusat Komunikasi & Stasiun Radio Kwarda Jawa Barat',
            'target_peserta' => 15,
            'anggaran_usulan' => 10000000,
            'anggaran_nphd' => 10000000,
            'keterangan_anggaran' => 'Alokasi JOTA-JOTI sebesar Rp 10.000.000.',
        ]);

        // ================= 4. BINAWASA =================
        $progBinawasa = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['BW']->id,
            'name' => 'Standardisasi, Sertifikasi dan Peningkatan Mutu Tenaga Pendidik Kepramukaan Dewasa',
            'description' => 'Penyegaran pelatih Pramuka Pancawaluya Ngajati Diri, bimbel beasiswa garuda sarjana, kursus pamong saka, dan gelang ajar pembina se-Jawa Barat.',
            'person_in_charge' => 'Wakabinawasa (Kak Firman Oktora, Kak Ari, Kak Hamid, Kak Asrul)',
            'status' => 'disetujui',
            'catatan_review' => 'Pedoman Pramuka Pancawaluya harus melibatkan bidang lainnya. Rencana tindak lanjut pelatih agar bermanfaat di Kwarcab melalui KMD/KML. Pendataan SDM pelatihan terkoordinasi Pusdatin BNBA.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegBW1 = Kegiatan::create([
            'program_id' => $progBinawasa->id,
            'name' => 'Penyegaran Pelatih & Penyusunan Pedoman Pramuka Pancawaluya Ngajati Diri',
            'rencana_pelaksanaan' => '13 - 15 Juni 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jabar',
            'target_peserta' => 20,
            'anggaran_usulan' => 50824800,
            'anggaran_nphd' => 50824800,
            'keterangan_anggaran' => 'Rapat persiapan, pembahasan, review, pemaparan, dan penyusunan modul Rp 50.824.800.',
        ]);

        $kegBW2 = Kegiatan::create([
            'program_id' => $progBinawasa->id,
            'name' => 'Penguatan dan Pengembangan Lembaga Pendidikan (PUP Pramuka Pancawaluya Ngajati Diri)',
            'rencana_pelaksanaan' => '19 - 22 Juni 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Bumi Perkemahan Jatinangor, Kabupaten Sumedang',
            'kabupaten_id' => '3211',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'detail_lokasi' => 'Pusdiklatda Jatinangor',
            'target_peserta' => 69,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 100000000,
            'keterangan_anggaran' => 'Alokasi penguatan lembaga pendidikan Pusdiklatda Rp 100.000.000.',
        ]);

        $kegBW3 = Kegiatan::create([
            'program_id' => $progBinawasa->id,
            'name' => 'Kursus (Bimbel) Calon Peserta Beasiswa Garuda Sarjana Pramuka Jabar',
            'rencana_pelaksanaan' => '20 - 24 Juni 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jabar (54 PIC Kwarcab, target 200 Penegak)',
            'target_peserta' => 254,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 100000000,
            'keterangan_anggaran' => 'Bimbel seleksi masuk perguruan tinggi dan beasiswa sarjana Rp 100.000.000.',
        ]);

        $kegBW4 = Kegiatan::create([
            'program_id' => $progBinawasa->id,
            'name' => 'Program Pengembangan Anggota Dewasa Pamong Satuan Karya Pramuka (Saka)',
            'rencana_pelaksanaan' => '21 - 25 Oktober 2026',
            'bulan_pelaksanaan' => 'Oktober',
            'tempat' => 'Bumi Perkemahan Jatinangor, Kabupaten Sumedang',
            'kabupaten_id' => '3211',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'detail_lokasi' => 'Buper Jatinangor (Pamong Saka perwakilan tiap Kwarcab se-Jawa Barat)',
            'target_peserta' => 54,
            'anggaran_usulan' => 49175000,
            'anggaran_nphd' => 49175000,
            'keterangan_anggaran' => 'Kursus pamong saka se-Jawa Barat Rp 49.175.000.',
        ]);

        $kegBW5 = Kegiatan::create([
            'program_id' => $progBinawasa->id,
            'name' => 'Gelang Ajar Pembina Pramuka Berbasis Nilai-Nilai Pancawaluya Ngajatidiri',
            'rencana_pelaksanaan' => '1 - 3 Juli 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Bumi Perkemahan Jatinangor, Kabupaten Sumedang',
            'kabupaten_id' => '3211',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'detail_lokasi' => 'Buper Jatinangor (54 Pembina Pramuka utusan Kwarcab se-Jabar)',
            'target_peserta' => 54,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Gelang ajar pembina pramuka Rp 50.000.000.',
        ]);

        // ================= 5. KERJASAMA DAN KEMITRAAN =================
        $progKerjasama = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['MITRA']->id,
            'name' => 'Perluasan Kerjasama Strategis, Jalur Prestasi dan Penjajagan Kemitraan Baru',
            'description' => 'Evaluasi peningkatan mitra, verifikasi peserta jalur prestasi pramuka ke jenjang pendidikan tinggi, serta penjajagan kampus dan swasta.',
            'person_in_charge' => 'Sekretaris Bidang / Kak Embun Pragnyamartha',
            'status' => 'disetujui',
            'catatan_review' => 'Target mitra kerjasama agar didetilkan before-afternya. Pemanfaatan Buper dan aset kantor kwarda menjadi perhatian untuk kejelasan pemanfaatan bersama mitra.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegMitra1 = Kegiatan::create([
            'program_id' => $progKerjasama->id,
            'name' => 'Evaluasi dan Peningkatan Kemitraan Strategis Kwarda Jawa Barat',
            'rencana_pelaksanaan' => 'Minggu Ke-3 Oktober 2026',
            'bulan_pelaksanaan' => 'Oktober',
            'tempat' => 'Kota Bogor',
            'kabupaten_id' => '3271',
            'kabupaten_nama' => 'Kota Bogor',
            'detail_lokasi' => 'Hotel Salak The Heritage / Hotel Grand Savero Bogor',
            'target_peserta' => 60,
            'anggaran_usulan' => 67100000,
            'anggaran_nphd' => 67100000,
            'keterangan_anggaran' => 'Alokasi Evaluasi & Peningkatan Kerjasama Rp 67.100.000.',
        ]);

        $kegMitra2 = Kegiatan::create([
            'program_id' => $progKerjasama->id,
            'name' => 'Program Kerjasama Verifikasi Peserta Jalur Prestasi (Japres) Pramuka',
            'rencana_pelaksanaan' => '1 Juni s.d. 30 Juni 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 500,
            'anggaran_usulan' => 18975000,
            'anggaran_nphd' => 18975000,
            'keterangan_anggaran' => 'Verifikasi portofolio dan sertifikasi kejuaraan peserta Japres Rp 18.975.000.',
        ]);

        $kegMitra3 = Kegiatan::create([
            'program_id' => $progKerjasama->id,
            'name' => 'Kegiatan Kerjasama Langsung dan Penjajagan Mitra Baru (Kampus & Industri)',
            'rencana_pelaksanaan' => 'Bulan Juni dan Juli 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Tersebar se-Jawa Barat (Cirebon, Bekasi, Karawang)',
            'kabupaten_id' => '3209',
            'kabupaten_nama' => 'Kabupaten Cirebon',
            'detail_lokasi' => 'Kampus Mitra dan Sentra Industri Terkait',
            'target_peserta' => 7,
            'anggaran_usulan' => 13925000,
            'anggaran_nphd' => 13925000,
            'keterangan_anggaran' => 'Penjajagan 5 kampus dan 2 korporasi swasta Rp 13.925.000.',
        ]);

        // ================= 6. KOMDIGI =================
        $progKomdigi = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['KOMDIGI']->id,
            'name' => 'Penguatan Ekosistem Komunikasi Digital, Pusdatin, Media dan Keprotokolan',
            'description' => 'Media gathering, update berita & medsos kwarcab, podcast Pramuka Bicara, pendataan anggota BNBA, dan protokol daerah.',
            'person_in_charge' => 'Irfan Paturohman (Kapusdatin) / Irma Yuliawantini, S.STP., M.AP. (Kasatgiat Protokol)',
            'status' => 'disetujui',
            'catatan_review' => 'Pendataan anggota pramuka BNBA by medsos perlu ada dan tersaji di Kwarda. Penguatan website/kanal resmi Kwarda. Peningkatan satuan protokol kwarcab.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegKomdigi1 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Media Gathering dan Siaran Pers Kegiatan Kwarda Jawa Barat',
            'rencana_pelaksanaan' => 'Bulan Desember 2026',
            'bulan_pelaksanaan' => 'Desember',
            'tempat' => 'Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Gedung Kwarda Jawa Barat',
            'target_peserta' => 42,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Media gathering jurnalis dan press release Rp 50.000.000.',
        ]);

        $kegKomdigi2 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Update Berita dan Pendampingan Penguatan Media Sosial Kwarcab',
            'rencana_pelaksanaan' => 'Agustus - Desember 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Wilayah di Jawa Barat yang membutuhkan pendampingan (Cianjur)',
            'kabupaten_id' => '3203',
            'kabupaten_nama' => 'Kabupaten Cianjur',
            'detail_lokasi' => 'Pusat Informasi & Humas Kwarcab Cianjur',
            'target_peserta' => 54,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Pendampingan admin medsos 27 kwarcab Rp 50.000.000.',
        ]);

        $kegKomdigi3 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Lokakarya Penguatan Kehumasan Gerakan Pramuka Se-Jawa Barat',
            'rencana_pelaksanaan' => 'Bulan November 2026',
            'bulan_pelaksanaan' => 'November',
            'tempat' => 'Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jabar (Perwakilan Kwarcab @3 orang + Panitia)',
            'target_peserta' => 90,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Pelatihan kehumasan terpadu Rp 50.000.000.',
        ]);

        $kegKomdigi4 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Produksi Podcast "Pramuka Bicara" Bersama Tokoh & Komunitas',
            'rencana_pelaksanaan' => 'Bulan September 2026 (1 bulan 2x)',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Studio Podcast Kwarda Jabar, Kota Bandung & Bogor',
            'kabupaten_id' => '3271',
            'kabupaten_nama' => 'Kota Bogor',
            'detail_lokasi' => 'Studio Kreatif Kwarda & Lokasi Studio Bogor',
            'target_peserta' => 40,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 50000000,
            'keterangan_anggaran' => 'Produksi siaran audio visual dan podcast Rp 50.000.000.',
        ]);

        $kegKomdigi5 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Pusat Data Informasi dan Pendataan Anggota Pramuka (BNBA)',
            'rencana_pelaksanaan' => 'Tahun 2026',
            'bulan_pelaksanaan' => 'Oktober',
            'tempat' => 'Pusdatin Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Gedung Kwarda Jawa Barat (70 peserta Pusdatin Kwarcab)',
            'target_peserta' => 70,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 100000000,
            'keterangan_anggaran' => 'Sistem database kependudukan pramuka Jabar Rp 100.000.000.',
        ]);

        $kegKomdigi6 = Kegiatan::create([
            'program_id' => $progKomdigi->id,
            'name' => 'Pengembangan Kelembagaan Satuan Kegiatan Keprotokolan Kwarcab Se-Jabar',
            'rencana_pelaksanaan' => 'Bulan Oktober 2026',
            'bulan_pelaksanaan' => 'Oktober',
            'tempat' => 'Bandung dan Kabupaten Bandung Barat',
            'kabupaten_id' => '3217',
            'kabupaten_nama' => 'Kabupaten Bandung Barat',
            'detail_lokasi' => 'Hotel Mason Pine / Lembang KBB (2 orang per kwarcab)',
            'target_peserta' => 54,
            'anggaran_usulan' => 51555000,
            'anggaran_nphd' => 51555000,
            'keterangan_anggaran' => 'Bimtek keprotokolan dan tata upacara resmi Rp 51.555.000.',
        ]);

        // ================= 7. SAKA, SAKO & GUGUS DARMA =================
        $progSaka = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['SAKASAKO']->id,
            'name' => 'Pembinaan, Koordinasi Instansi Pengampu Saka, Sako dan Gugus Darma',
            'description' => 'Rakor pimpinan instansi pengampu Saka tingkat daerah, bimtek kesakaan, dan penguatan peran Gugus Darma termasuk di lembaga pemasyarakatan.',
            'person_in_charge' => 'Wakil Ketua Bidang Saka Sako / Drs. M. Syachrul Koswara, MM',
            'status' => 'disetujui',
            'catatan_review' => 'Perhatian pada Gugus Darma di LP dan program ticket to life yang berprestasi internasional. Pendataan pemutakhiran pengurus/anggota Saka by name by address by medsos terkoordinasi Pusdatin.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegSaka1 = Kegiatan::create([
            'program_id' => $progSaka->id,
            'name' => 'Rakor Kwarda dengan Instansi Pengampu Saka, Sako, Gugus Darma dan Bimtek Kesakaan',
            'rencana_pelaksanaan' => 'Minggu Ke-IV Bulan Juni 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Aula Gedung Kwarda Jawa Barat (54 Pimpinan Saka/Sako/Gusdar + 27 Andalan Sakoma)',
            'target_peserta' => 81,
            'anggaran_usulan' => 49500000,
            'anggaran_nphd' => 49500000,
            'keterangan_anggaran' => 'Rakor lintas pimpinan dinas/instansi pengampu saka Rp 49.500.000.',
        ]);

        // ================= 8. MENTAL SPIRITUAL DAN BUDAYA =================
        $progMensprit = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['MENSPRIT']->id,
            'name' => 'Penguatan Nilai-Nilai Keagamaan, Kepedulian Sosial & Pelestarian Budaya',
            'description' => 'Penyelenggaraan ibadah qurban, peringatan hari besar islam, sinkronisasi kemah moderasi beragama, dan penguatan budaya luhur sunda.',
            'person_in_charge' => 'Dr. Hj. Sri Nurhayati, M.Si.',
            'status' => 'disetujui',
            'catatan_review' => 'PHBI Maulid Nabi di Soreang disinkronkan dengan bidang lainnya. Rencana kemah moderasi pelibatan 10.000 siswa dikoordinasikan. Pengembangan budaya dikaitkan Pancawaluya.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegMensprit1 = Kegiatan::create([
            'program_id' => $progMensprit->id,
            'name' => 'Semarak Hari Raya Idul Qurban: Pembelian dan Penyaluran Hewan Qurban (2 Sapi & 10 Domba)',
            'rencana_pelaksanaan' => '27 s.d. 31 Mei 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => 'Kwarda Jabar, Kiarapayung & 10 Kwarcab (Garut, Purwakarta, Bogor, Bandung, Majalengka, Ciamis, Tasik, KBB, Cianjur, Sukabumi)',
            'kabupaten_id' => '3205',
            'kabupaten_nama' => 'Kabupaten Garut',
            'detail_lokasi' => 'Sekretariat Kwarda, Buper Kiarapayung dan 10 Kwarcab se-Jabar',
            'target_peserta' => 1500,
            'anggaran_usulan' => 103500000,
            'anggaran_nphd' => 103500000,
            'keterangan_anggaran' => 'Total Rp 103.500.000 (50 Juta 2 Sapi, 40 Juta 10 Domba, Biaya Operasional Penyembelihan Sapi Rp 7.5 Jt, Domba Rp 6 Jt).',
        ]);

        // ================= 9. WAWASAN KEBANGSAAN DAN BELA NEGARA =================
        $progWasbang = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['WASBANG']->id,
            'name' => 'Kaderisasi Kepemimpinan dan Pembentukan Patriot Pancawaluya Jawa Barat',
            'description' => 'Pendidikan kepemimpinan wawasan kebangsaan, bela negara, serta pembekalan kewirausahaan bagi generasi muda pramuka.',
            'person_in_charge' => 'Waka Wasbang dan Bela Negara',
            'status' => 'disetujui',
            'catatan_review' => 'Perbaikan TOR agar tidak ada biaya kontribusi peserta. RTL alumni diberikan tanaman hidroponik/ternak sinergi dengan Abdimas. Internalisasi nilai-nilai pancawaluya.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegWasbang1 = Kegiatan::create([
            'program_id' => $progWasbang->id,
            'name' => 'Pendidikan dan Pembentukan Kader Patriot Pancawaluya Jawa Barat',
            'rencana_pelaksanaan' => 'Bulan Juli - Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Bumi Perkemahan Letjen (Purn) Mashudi Kiarapayung Jatinangor',
            'kabupaten_id' => '3211',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'detail_lokasi' => 'Buper H. Mashudi Kiarapayung Jatinangor (3 orang per Kwarcab utusan 27 Kwarcab)',
            'target_peserta' => 81,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 100000000,
            'keterangan_anggaran' => 'Pendidikan Patriot Pancawaluya Rp 100.000.000.',
        ]);

        // ================= 10. ASET DAN SARANA PRASARANA =================
        $progSarpras = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['SARPRAS']->id,
            'name' => 'Pengamanan Aset, Penataan Sarana dan Modernisasi Fasilitas Kerja Kwarda',
            'description' => 'Inventarisasi fisik labelisasi aset, pemasangan CCTV, serta pengadaan sarana laptop, smartphone, kamera, sound system dan hardisk.',
            'person_in_charge' => 'Waka Bidang Aset / H. Asep Supriatna, S.IP, S.AN, MM',
            'status' => 'disetujui',
            'catatan_review' => 'Pengelolaan aset kantor dan Buper Kiarapayung jadi prioritas. SOP peminjaman kendaraan dan Hotel Bumi Kitri diperjelas. Pengaturan SPTJM aset yang digunakan bidang.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegSarpras1 = Kegiatan::create([
            'program_id' => $progSarpras->id,
            'name' => 'Program Pengamanan Aset (Inventarisasi Fisik, Labelisasi & Pemasangan CCTV)',
            'rencana_pelaksanaan' => 'TW 3 - TW 4 (Juli - Desember 2026)',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Kantor Kwarda Jabar dan Kompleks Buper Kiarapayung',
            'target_peserta' => 30,
            'anggaran_usulan' => 18000000,
            'anggaran_nphd' => 18000000,
            'keterangan_anggaran' => 'Pengamanan dan inventarisasi aset Rp 18.000.000.',
        ]);

        $kegSarpras2 = Kegiatan::create([
            'program_id' => $progSarpras->id,
            'name' => 'Program Pengadaan Sarana Kerja (Laptop Core i5, Smartphone, Lensa, Sound & Hardisk)',
            'rencana_pelaksanaan' => 'TW 2 - TW 3 (Juni - Juli 2026)',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 15,
            'anggaran_usulan' => 32000000,
            'anggaran_nphd' => 32000000,
            'keterangan_anggaran' => 'Pengadaan peralatan kerja dan elektronik pendukung Rp 32.000.000.',
        ]);

        // ================= 11. KEWIRAUSAHAAN, KOPERASI & EKRAF =================
        $progEkraf = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['EKRAF']->id,
            'name' => 'Peningkatan Usaha Kwartir, Ekosistem Ekonomi Digital dan Pemberdayaan Koperasi',
            'description' => 'Pengembangan web store/marketplace pramuka jabar, standardisasi kedai atribut pramuka, dan pembentukan koperasi di kwarcab se-Jawa Barat.',
            'person_in_charge' => 'Uum Umuludin / Syarif Muhoyidin, M.Pd.',
            'status' => 'disetujui',
            'catatan_review' => 'Platform e-commerce Kwarda disusun bisnis prosesnya matang. Pengadaan alat pramuka terstandar kwarnas jadi bisnis utama. Aktivasi koperasi libatkan andalan jadi pilot project.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegEkraf1 = Kegiatan::create([
            'program_id' => $progEkraf->id,
            'name' => 'Program Peningkatan Usaha Kwartir (Pengembangan Marketplace Ekonomi Digital Jabar)',
            'rencana_pelaksanaan' => '10 September 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Kwarcab Se-Jawa Barat (Pusat Sentra Karawang & Bandung)',
            'kabupaten_id' => '3215',
            'kabupaten_nama' => 'Kabupaten Karawang',
            'detail_lokasi' => 'Sentra Wirausaha Pramuka Karawang & Bandung',
            'target_peserta' => 54,
            'anggaran_usulan' => 38777000,
            'anggaran_nphd' => 38777000,
            'keterangan_anggaran' => 'Pengembangan ekosistem ekonomi digital pramuka Rp 38.777.000.',
        ]);

        $kegEkraf2 = Kegiatan::create([
            'program_id' => $progEkraf->id,
            'name' => 'Pelatihan Calon Pengurus Koperasi dan Pembentukan Koperasi Kwarcab Se-Jabar',
            'rencana_pelaksanaan' => '12 November 2026',
            'bulan_pelaksanaan' => 'November',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat (Andalan & Calon Pengurus Koperasi Kwarcab)',
            'target_peserta' => 54,
            'anggaran_usulan' => 41223000,
            'anggaran_nphd' => 41223000,
            'keterangan_anggaran' => 'Pelatihan koperasi dan rekrutmen pengurus Rp 41.223.000.',
        ]);

        // ================= 12. SEKRETARIAT KWARDA =================
        $progSekretariat = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['SEKR']->id,
            'name' => 'Layanan Kerumahtanggaan, Penunjang Operasional Perkantoran dan Manajemen SDM',
            'description' => 'Operasional kantor, listrik, internet, perjalanan dinas pimpinan, rapat koordinasi, pajak kendaraan, gaji dan tunjangan staf pelaksana.',
            'person_in_charge' => 'Sekretaris Kwarda Jawa Barat',
            'status' => 'disetujui',
            'catatan_review' => 'Pengusulan personel administratif tahun 2027. Juknis pengelolaan keuangan disesuaikan kondisi. Mitigasi potensi risiko terpusat di sekretariat.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegSekr1 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Biaya Kerumahtanggaan Kwarda (Listrik, Telepon, Internet, Server, Zoom, Kebersihan)',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'Januari',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 50,
            'anggaran_usulan' => 131800000,
            'anggaran_nphd' => 131800000,
            'keterangan_anggaran' => 'Listrik/Telp 48jt, Internet/Aplikasi 27jt, Server 9.4jt, Zoom/Hosting 15jt, Kebersihan/Dapur 32.4jt. Total Rp 131.800.000.',
        ]);

        $kegSekr2 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Penunjang Operasional Kantor (ATK, Cinderamata, Perlengkapan Habis Pakai)',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'Februari',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 50,
            'anggaran_usulan' => 43837744,
            'anggaran_nphd' => 43837744,
            'keterangan_anggaran' => 'ATK 15.8jt, Piala/Cinderamata 9.5jt, Perlengkapan habis pakai 18.5jt. Total Rp 43.837.744.',
        ]);

        $kegSekr3 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Perjalanan Dinas Non Kegiatan Pimpinan & Andalan Kwarda Jabar',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'Maret',
            'tempat' => '27 Kabupaten / Kota se-Jawa Barat',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Kunjungan kerja ke kwarcab se-Jawa Barat',
            'target_peserta' => 60,
            'anggaran_usulan' => 231795000,
            'anggaran_nphd' => 231795000,
            'keterangan_anggaran' => 'Perjalanan dinas pimpinan dan monitoring kwarcab Rp 231.795.000.',
        ]);

        $kegSekr4 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Makan Minum Non Kegiatan, Rapat Pimpinan, Rapat Bidang & Paripurna Andalan',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'April',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 120,
            'anggaran_usulan' => 86982500,
            'anggaran_nphd' => 86982500,
            'keterangan_anggaran' => 'Konsumsi tamu/pimpinan 18jt, rapat pimpinan 9jt, rapat bidang/BKOP 44.6jt, paripurna 7.4jt, pleno DKD 3.5jt, lembur 4.3jt. Total Rp 86.982.500.',
        ]);

        $kegSekr5 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Pemeliharaan Armada Kendaraan Operasional, Pajak dan PBB Kantor',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 20,
            'anggaran_usulan' => 126983000,
            'anggaran_nphd' => 126983000,
            'keterangan_anggaran' => 'Pajak kendaraan & PBB Rp 72.983.000, pemeliharaan kendaraan operasional Rp 54.000.000. Total Rp 126.983.000.',
        ]);

        $kegSekr6 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Gaji Pokok dan Tunjangan Staf Pelaksana Kwarda Jawa Barat',
            'rencana_pelaksanaan' => 'Januari - Desember 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 25,
            'anggaran_usulan' => 404604956,
            'anggaran_nphd' => 404604956,
            'keterangan_anggaran' => 'Gaji karyawan Rp 320.880.000, tunjangan karyawan Rp 83.724.956. Total Rp 404.604.956.',
        ]);

        $kegSekr7 = Kegiatan::create([
            'program_id' => $progSekretariat->id,
            'name' => 'Lembaga Pemeriksa Keuangan (LPK) & Audit Eksternal Kantor Akuntan Publik (KAP)',
            'rencana_pelaksanaan' => 'Bulan Oktober - Desember 2026',
            'bulan_pelaksanaan' => 'November',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Sekretariat Kwarda Jawa Barat',
            'target_peserta' => 20,
            'anggaran_usulan' => 80000000,
            'anggaran_nphd' => 80000000,
            'keterangan_anggaran' => 'LPK internal Rp 40.000.000, audit eksternal KAP independen Rp 40.000.000. Total Rp 80.000.000.',
        ]);

        // ================= 13. ABDIMAS, TANGGAP BENCANA & LINGKUNGAN HIDUP =================
        $progAbdimas1 = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['ABM']->id,
            'name' => 'Program Bantuan Sosial Kemasyarakatan (GEMBBIRA: Gerakan Menanam & Beternak Bersama Insan Pramuka)',
            'description' => 'Budidaya lele kolam terpal di 11 kab/kota, penyebaran bibit domba di 10 kab/kota, dan bibit hortikultura/ayam ternak di 13 kab/kota.',
            'person_in_charge' => 'Sekretaris Bidang / Anne Hermadianne Adnan, S.Sos., M.A.',
            'status' => 'disetujui',
            'catatan_review' => 'Perlu pengaturan pedoman teknis/juknis. Pelibatan DKD dalam tim kerja (SK Ka Kwarda). Mekanisme pengadaan barang/jasa akuntabel.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegAbm1 = Kegiatan::create([
            'program_id' => $progAbdimas1->id,
            'name' => 'GEMBBIRA: Budidaya Lele di Kolam Terpal bagi Anggota Pramuka di 11 Kab/Kota',
            'rencana_pelaksanaan' => 'Mei - Oktober 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => '11 Kab/Kota (KBB, Kab. Bandung, Tasik, Ciamis, Bekasi, Karawang, Subang, Cirebon, Purwakarta, Indramayu, Banjar)',
            'kabupaten_id' => '3217',
            'kabupaten_nama' => 'Kabupaten Bandung Barat',
            'detail_lokasi' => 'Sentra budidaya perikanan kelompok pramuka 11 kab/kota',
            'target_peserta' => 110,
            'anggaran_usulan' => 145530000,
            'anggaran_nphd' => 145530000,
            'keterangan_anggaran' => 'Bantuan terpal dan benih lele di 11 kab/kota Rp 145.530.000.',
        ]);

        $kegAbm2 = Kegiatan::create([
            'program_id' => $progAbdimas1->id,
            'name' => 'GEMBBIRA: Penyaluran Paket Bibit Ternak Domba Produktif untuk 10 Kelompok Pramuka',
            'rencana_pelaksanaan' => 'Mei - Oktober 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => '10 Kab/Kota (Garut, Cianjur, Majalengka, Indramayu, Pangandaran, KBB, Bandung, Bogor, Sumedang, Purwakarta)',
            'kabupaten_id' => '3210',
            'kabupaten_nama' => 'Kabupaten Majalengka',
            'detail_lokasi' => 'Kelompok peternakan binaan pramuka di 10 kabupaten',
            'target_peserta' => 100,
            'anggaran_usulan' => 274024000,
            'anggaran_nphd' => 274024000,
            'keterangan_anggaran' => 'Penyaluran bibit domba unggul Rp 274.024.000.',
        ]);

        $kegAbm3 = Kegiatan::create([
            'program_id' => $progAbdimas1->id,
            'name' => 'GEMBBIRA: Pembagian Bibit Hortikultura dan Ternak Unggas Ayam bagi Keluarga Pramuka',
            'rencana_pelaksanaan' => 'Mei - Oktober 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => '13 Wilayah (Sumedang, Majalengka, Kota Tasik, Kota Sukabumi, Bandung, Kota Bogor, Kota Bandung, Cimahi, Ciamis, Subang, Tasik, Sukabumi, Kuningan)',
            'kabupaten_id' => '3208',
            'kabupaten_nama' => 'Kabupaten Kuningan',
            'detail_lokasi' => 'Pekarangan pangan lestari keluarga pramuka di 13 kab/kota',
            'target_peserta' => 130,
            'anggaran_usulan' => 325000000,
            'anggaran_nphd' => 325000000,
            'keterangan_anggaran' => 'Paket bibit sayuran, buah dan ayam petelur/pedaging Rp 325.000.000.',
        ]);

        $kegAbm4 = Kegiatan::create([
            'program_id' => $progAbdimas1->id,
            'name' => 'Monitoring Berkala (3 Kali) ke Lokasi Penerima Paket Bantuan Sosial Produktif',
            'rencana_pelaksanaan' => 'Juli, September, Desember 2026',
            'bulan_pelaksanaan' => 'September',
            'tempat' => 'Tersebar di lokasi penerima bansos se-Jawa Barat',
            'kabupaten_id' => '3212',
            'kabupaten_nama' => 'Kabupaten Indramayu',
            'detail_lokasi' => 'Kunjungan tim verifikasi lapangan Kwarda Jabar',
            'target_peserta' => 40,
            'anggaran_usulan' => 145444300,
            'anggaran_nphd' => 145444300,
            'keterangan_anggaran' => 'Monev pendampingan kelompok penerima bansos Rp 145.444.300.',
        ]);

        $progAbdimas2 = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['ABM']->id,
            'name' => 'Penguatan Aksi Pramuka Peduli Lingkungan & Kemanusiaan (Pramuka GAUL)',
            'description' => 'Bakti sosial terpadu pengobatan gratis, penanaman pohon, pembersihan sungai, dan kampanye peduli stunting/disabilitas.',
            'person_in_charge' => 'Sekretaris Bidang / Anne Hermadianne Adnan, S.Sos., M.A.',
            'status' => 'disetujui',
            'catatan_review' => 'Penguatan aksi relawan kepedulian lingkungan hidup dan bakti kesehatan terpadu.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegAbm5 = Kegiatan::create([
            'program_id' => $progAbdimas2->id,
            'name' => 'Bakti Sosial Terpadu Pramuka Peduli (Pengobatan Gratis, Sembako, Santunan & Donor Darah)',
            'rencana_pelaksanaan' => 'Bulan Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Kota Bandung, Kabupaten Indramayu, dan Kabupaten Garut',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Posko Baksos Terpadu Pramuka Jabar (Bandung, Indramayu, Garut)',
            'target_peserta' => 280,
            'anggaran_usulan' => 63178000,
            'anggaran_nphd' => 63178000,
            'keterangan_anggaran' => 'Baksos kesehatan dan santunan kemanusiaan Rp 63.178.000.',
        ]);

        $kegAbm6 = Kegiatan::create([
            'program_id' => $progAbdimas2->id,
            'name' => 'Pramuka GAUL: Aksi Konservasi Pohon, Pembersihan Daerah Aliran Sungai & Kampanye Lingkungan',
            'rencana_pelaksanaan' => 'Bulan Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Kabupaten Bandung Barat, Kabupaten Bandung, Cirebon, Bekasi, Bogor',
            'kabupaten_id' => '3204',
            'kabupaten_nama' => 'Kabupaten Bandung',
            'detail_lokasi' => 'Daerah Aliran Sungai Citarum Hulu dan Wilayah Kritis',
            'target_peserta' => 350,
            'anggaran_usulan' => 107723700,
            'anggaran_nphd' => 107723700,
            'keterangan_anggaran' => 'Bibit pohon pelindung, kantong daur ulang dan peralatan konservasi Rp 107.723.700.',
        ]);

        $kegAbm7 = Kegiatan::create([
            'program_id' => $progAbdimas2->id,
            'name' => 'Pramuka Peduli Kesehatan (Kampanye Gizi, Penurunan Stunting, PHBS & Aksi Peduli Disabilitas)',
            'rencana_pelaksanaan' => 'Bulan Agustus 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Kab. Bandung Barat, Kab. Bandung, Karawang, Kab. Bekasi',
            'kabupaten_id' => '3216',
            'kabupaten_nama' => 'Kabupaten Bekasi',
            'detail_lokasi' => 'Posyandu binaan pramuka dan SLB rujukan daerah',
            'target_peserta' => 70,
            'anggaran_usulan' => 39100000,
            'anggaran_nphd' => 39100000,
            'keterangan_anggaran' => 'Penyuluhan gizi seimbang dan alat bantu disabilitas Rp 39.100.000.',
        ]);

        $progAbdimas3 = Program::create([
            'planning_period_id' => $renja2026->id,
            'bidang_id' => $bidangModels['ABM']->id,
            'name' => 'Pramuka SIGAP: Kesiapsiagaan, Mitigasi Risiko dan Aksi Tanggap Darurat Bencana',
            'description' => 'Edukasi sekolah aman bencana, desa siaga, diklat rescue, pengadaan perlengkapan rescue APD siaga kit, dan operasional tanggap bencana.',
            'person_in_charge' => 'Sekretaris Bidang / Anne Hermadianne Adnan, S.Sos., M.A.',
            'status' => 'disetujui',
            'catatan_review' => 'Kesiapsiagaan posko darurat bencana dan kapasitas relawan rescue kwarda jabar.',
            'approved_at' => now(),
            'approved_by' => $adminUser?->id,
        ]);

        $kegAbm8 = Kegiatan::create([
            'program_id' => $progAbdimas3->id,
            'name' => 'Sosialisasi Kesiapsiagaan Bencana (Roadshow Sekolah Aman Bencana & Pembentukan Desa Siaga)',
            'rencana_pelaksanaan' => 'Bulan Juli - September 2026',
            'bulan_pelaksanaan' => 'Juli',
            'tempat' => 'Kota Bandung, Kabupaten Bogor, dan Kabupaten Sukabumi',
            'kabupaten_id' => '3201',
            'kabupaten_nama' => 'Kabupaten Bogor',
            'detail_lokasi' => 'Sekolah rawan bencana dan desa tangguh bencana',
            'target_peserta' => 150,
            'anggaran_usulan' => 99220000,
            'anggaran_nphd' => 99220000,
            'keterangan_anggaran' => 'Simulasi evakuasi mandiri dan modul kesiapsiagaan Rp 99.220.000.',
        ]);

        $kegAbm9 = Kegiatan::create([
            'program_id' => $progAbdimas3->id,
            'name' => 'Peningkatan Kapasitas Relawan & Latihan Gabungan Jabar Scout Rescue',
            'rencana_pelaksanaan' => 'Bulan Juli - September 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'tempat' => 'Kabupaten Garut, Kabupaten Tasikmalaya, dan Kota Bandung',
            'kabupaten_id' => '3206',
            'kabupaten_nama' => 'Kabupaten Tasikmalaya',
            'detail_lokasi' => 'Pusat Pelatihan SAR Gabungan Tasikmalaya & Garut',
            'target_peserta' => 100,
            'anggaran_usulan' => 57772000,
            'anggaran_nphd' => 57772000,
            'keterangan_anggaran' => 'Diklat water rescue, vertical rescue dan medical first responder Rp 57.772.000.',
        ]);

        $kegAbm10 = Kegiatan::create([
            'program_id' => $progAbdimas3->id,
            'name' => 'Pengadaan dan Penyiapan Peralatan Rescue, APD dan Logistik Siaga (Pramuka Siaga KIT)',
            'rencana_pelaksanaan' => 'Bulan Juni - Juli 2026',
            'bulan_pelaksanaan' => 'Juni',
            'tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'detail_lokasi' => 'Gudang Logistik & Posko Rescue Kwarda Jawa Barat',
            'target_peserta' => 50,
            'anggaran_usulan' => 29520000,
            'anggaran_nphd' => 29520000,
            'keterangan_anggaran' => 'Pengadaan helm SAR, pelampung, tandu lipat dan survival kit Rp 29.520.000.',
        ]);

        $kegAbm11 = Kegiatan::create([
            'program_id' => $progAbdimas3->id,
            'name' => 'Operasional Aksi Tanggap Darurat Bencana dan Pelayanan Dapur Umum Lapangan',
            'rencana_pelaksanaan' => 'Mei - Desember 2026',
            'bulan_pelaksanaan' => 'Mei',
            'tempat' => 'Kabupaten Bandung dan Kabupaten Bandung Barat',
            'kabupaten_id' => '3204',
            'kabupaten_nama' => 'Kabupaten Bandung',
            'detail_lokasi' => 'Wilayah Terdampak Bencana Banjir/Longsor Bandung Raya',
            'target_peserta' => 150,
            'anggaran_usulan' => 63448000,
            'anggaran_nphd' => 63448000,
            'keterangan_anggaran' => 'Dukungan evakuasi cepat dan bahan natura dapur umum Rp 63.448.000.',
        ]);

        // 5. Tambahkan Laporan Monev Realistis & Foto Dokumentasi untuk Kegiatan yang Sudah Dilaksanakan
        // Misalnya Rakerda (kegOrg2), Idul Qurban (kegMensprit1), Baksos Terpadu (kegAbm5), Sarpras Pengadaan (kegSarpras2)
        $reportedList = [
            [
                'kegiatan' => $kegOrg2,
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
                'kegiatan' => $kegMensprit1,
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
                'kegiatan' => $kegBW1,
                'realisasi_anggaran' => 49500000,
                'realisasi_peserta' => 20,
                'realisasi_tempat' => 'Sekretariat Kwarda Jawa Barat, Kota Bandung',
                'deskripsi_hasil' => 'Penyegaran pelatih menghasilkan draf final modul kurikulum Pancawaluya Ngajati Diri yang siap diujicobakan pada jenjang KMD dan KML di 27 Kwarcab.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pemaparan Modul Pancawaluya oleh Tim Pengembang Binawasa'],
                ],
            ],
            [
                'kegiatan' => $kegSarpras2,
                'realisasi_anggaran' => 31500000,
                'realisasi_peserta' => 15,
                'realisasi_tempat' => 'Gedung Kwarda Jawa Barat',
                'deskripsi_hasil' => 'Pengadaan laptop kerja Core i5, ponsel pintar operasional, lensa dokumentasi, hardisk eksternal, dan portable sound system telah diterima 100% lengkap dengan berita acara serah terima.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pemeriksaan dan Uji Fungsi Perangkat Elektronik Kerja'],
                ],
            ],
            [
                'kegiatan' => $kegAbm11,
                'realisasi_anggaran' => 61200000,
                'realisasi_peserta' => 150,
                'realisasi_tempat' => 'Baleendah & Dayeuhkolot, Kabupaten Bandung',
                'deskripsi_hasil' => 'Tim Jabar Scout Rescue mendirikan posko siaga dan dapur umum selama 5 hari melayani lebih dari 1.500 porsi makanan siap saji bagi warga terdampak banjir luapan sungai.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=800&auto=format&fit=crop&q=80', 'caption' => 'Aksi Relawan Pramuka Jabar di Dapur Umum Bencana'],
                    ['url' => 'https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=800&auto=format&fit=crop&q=80', 'caption' => 'Pendistribusian Bantuan Makanan Siap Saji Pramuka Peduli'],
                ],
            ],
            [
                'kegiatan' => $kegMitra2,
                'realisasi_anggaran' => 18500000,
                'realisasi_peserta' => 500,
                'realisasi_tempat' => 'Gedung Kwarda Jawa Barat, Kota Bandung',
                'deskripsi_hasil' => 'Proses seleksi dan verifikasi berkas portofolio 500 calon peserta Jalur Prestasi Pramuka berjalan lancar dan diterbitkan rekomendasi resmi Kwarda Jabar ke kampus mitra.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&auto=format&fit=crop&q=80', 'caption' => 'Verifikasi Berkas Calon Mahasiswa Jalur Prestasi Pramuka'],
                ],
            ],
            [
                'kegiatan' => $kegBM3,
                'realisasi_anggaran' => 24200000,
                'realisasi_peserta' => 75,
                'realisasi_tempat' => 'Aula Gedung Kwarda Jawa Barat',
                'deskripsi_hasil' => 'Sidang Paripurna Daerah dihadiri 75 pengurus Dewan Kerja Cabang se-Jawa Barat menyusun rekomendasi kebijakan dan agenda strategis pembinaan penegak/pandega tahun 2026.',
                'photos' => [
                    ['url' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&auto=format&fit=crop&q=80', 'caption' => 'Suasana Sidang Paripurna Daerah DKD Jawa Barat 2026'],
                ],
            ],
        ];

        foreach ($reportedList as $rep) {
            $laporan = KegiatanLaporan::create([
                'kegiatan_id' => $rep['kegiatan']->id,
                'user_id' => $adminUser?->id ?? 1,
                'status' => 'submitted',
                'realisasi_tanggal_mulai' => now()->subDays(rand(10, 60)),
                'realisasi_tanggal_selesai' => now()->subDays(rand(2, 9)),
                'realisasi_waktu_deskripsi' => $rep['kegiatan']->rencana_pelaksanaan,
                'realisasi_tempat' => $rep['realisasi_tempat'],
                'realisasi_anggaran' => $rep['realisasi_anggaran'],
                'sumber_anggaran_realisasi' => 'Hibah NPHD Pemprov Jabar',
                'penjelasan_anggaran' => 'Pengeluaran sesuai bukti kuitansi riil dan SPJ terverifikasi bendahara.',
                'realisasi_peserta' => $rep['realisasi_peserta'],
                'deskripsi_hasil' => $rep['deskripsi_hasil'],
                'kendala_hambatan' => 'Secara umum kegiatan terlaksana dengan baik, kendala teknis cuaca dan mobilitas dapat diatasi oleh panitia pelaksana.',
                'solusi_tindak_lanjut' => 'Melanjutkan koordinasi berkala dengan Kwarcab dan stakeholder terkait.',
                'reported_at' => now()->subDays(rand(1, 15)),
            ]);

            foreach ($rep['photos'] as $idx => $photo) {
                // Simpan URL eksternal atau dummy path
                KegiatanLaporanPhoto::create([
                    'kegiatan_laporan_id' => $laporan->id,
                    'photo_path' => $photo['url'],
                    'caption' => $photo['caption'],
                ]);
            }
        }
    }
}
