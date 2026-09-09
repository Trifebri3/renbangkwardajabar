<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\KegiatanOutput;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KegiatanMultiLokasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected Bidang $bidang;

    protected PlanningPeriod $period;

    protected Program $program;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->seed(RoleAndPermissionSeeder::class);

        $this->adminUser = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $this->bidang = Bidang::where('code', 'BW')->first()
            ?? Bidang::create(['name' => 'Bidang Binawasa', 'code' => 'BW', 'is_active' => true]);

        $this->period = PlanningPeriod::where('is_active', true)->first()
            ?? PlanningPeriod::create([
                'name' => 'Renja 2026',
                'start_year' => 2026,
                'end_year' => 2026,
                'status' => 'aktif',
                'is_active' => true,
                'is_submission_open' => true,
                'is_monev_open' => true,
            ]);

        $this->program = Program::create([
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Pelatihan Pembina Pramuka Tingkat Jawa Barat',
            'status' => 'disetujui',
        ]);
    }

    public function test_user_can_create_kegiatan_with_multiple_locations(): void
    {
        $payload = [
            'name' => 'Kursus Pembina Pramuka Mahir Tingkat Dasar (KMD) Serentak Tiga Wilayah',
            'deskripsi' => 'Pelatihan kepramukaan dasar terpusat di tiga titik representatif Jabar.',
            'bulan_pelaksanaan' => 'Maret',
            'rencana_pelaksanaan' => '10-15 Maret 2026',
            'target_peserta' => 350,
            'anggaran_usulan' => 75000000,
            'anggaran_nphd' => 60000000,
            'lokasis' => [
                [
                    'kabupaten_id' => '32.73',
                    'kabupaten_nama' => 'Kota Bandung',
                    'tempat' => 'Gedung Kwarda Jawa Barat, Jl. Cikutra',
                    'target_peserta' => 150,
                    'is_primary' => '1',
                    'catatan' => 'Zona Bandung Raya dan sekitarnya',
                ],
                [
                    'kabupaten_id' => '32.01',
                    'kabupaten_nama' => 'Kabupaten Bogor',
                    'tempat' => 'Bumi Perkemahan Cimandala, Sukaraja',
                    'target_peserta' => 100,
                    'is_primary' => '0',
                    'catatan' => 'Zona Bogor - Depok - Bekasi',
                ],
                [
                    'kabupaten_id' => '32.09',
                    'kabupaten_nama' => 'Kabupaten Cirebon',
                    'tempat' => 'Sanggar Pramuka Kwarcab Cirebon',
                    'target_peserta' => 100,
                    'is_primary' => '0',
                    'catatan' => 'Zona Ciayumajakuning',
                ],
            ],
            'outputs' => [
                [
                    'indikator' => 'Jumlah Pembina Lulus KMD',
                    'target' => 350,
                    'satuan' => 'Orang',
                ],
            ],
        ];

        $response = $this->actingAs($this->adminUser)
            ->post(route('perencanaan.kegiatan.store', $this->program), $payload);

        $response->assertRedirect(route('perencanaan.program.show', $this->program));

        $kegiatan = Kegiatan::where('program_id', $this->program->id)->first();
        $this->assertNotNull($kegiatan);
        $this->assertEquals('Kursus Pembina Pramuka Mahir Tingkat Dasar (KMD) Serentak Tiga Wilayah', $kegiatan->name);

        // Verify primary location synced to kegiatans columns
        $this->assertEquals('32.73', $kegiatan->kabupaten_id);
        $this->assertEquals('Kota Bandung', $kegiatan->kabupaten_nama);
        $this->assertEquals('Kota Bandung; Kabupaten Bogor; Kabupaten Cirebon', $kegiatan->tempat);

        // Verify all 3 location records in kegiatan_lokasis
        $this->assertEquals(3, $kegiatan->lokasis()->count());
        $this->assertTrue($kegiatan->is_multi_lokasi);
        $this->assertStringContainsString('Kota Bandung', $kegiatan->daftar_lokasi);
        $this->assertStringContainsString('Kabupaten Bogor', $kegiatan->daftar_lokasi);
        $this->assertStringContainsString('Kabupaten Cirebon', $kegiatan->daftar_lokasi);

        // Check primary flag and place
        $primaryLokasi = $kegiatan->lokasis()->where('is_primary', true)->first();
        $this->assertNotNull($primaryLokasi);
        $this->assertEquals('Kota Bandung', $primaryLokasi->kabupaten_nama);
        $this->assertEquals('Gedung Kwarda Jawa Barat, Jl. Cikutra', $primaryLokasi->tempat);
    }

    public function test_user_can_update_kegiatan_locations(): void
    {
        // Setup existing single-location kegiatan
        $kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Bimtek Pelatih Pembina',
            'bulan_pelaksanaan' => 'April',
            'rencana_pelaksanaan' => '20 April 2026',
            'tempat' => 'Bandung',
            'kabupaten_id' => '32.73',
            'kabupaten_nama' => 'Kota Bandung',
            'target_peserta' => 50,
            'anggaran_usulan' => 20000000,
            'anggaran_nphd' => 15000000,
        ]);
        $kegiatan->syncLokasis([
            [
                'kabupaten_id' => '32.73',
                'kabupaten_nama' => 'Kota Bandung',
                'tempat' => 'Bandung',
                'target_peserta' => 50,
                'is_primary' => true,
            ],
        ]);

        $this->assertEquals(1, $kegiatan->lokasis()->count());

        // Update to 2 locations
        $updatePayload = [
            'name' => 'Bimtek Pelatih Pembina Se-Jabar',
            'bulan_pelaksanaan' => 'April',
            'rencana_pelaksanaan' => '20-22 April 2026',
            'target_peserta' => 120,
            'anggaran_usulan' => 30000000,
            'anggaran_nphd' => 25000000,
            'lokasis' => [
                [
                    'kabupaten_id' => '32.11',
                    'kabupaten_nama' => 'Kabupaten Sumedang',
                    'tempat' => 'Kiarapayung Camp',
                    'target_peserta' => 70,
                    'is_primary' => '1',
                ],
                [
                    'kabupaten_id' => '32.04',
                    'kabupaten_nama' => 'Kabupaten Bandung',
                    'tempat' => 'Pusdiklatda Baleendah',
                    'target_peserta' => 50,
                    'is_primary' => '0',
                ],
            ],
        ];

        $response = $this->actingAs($this->adminUser)
            ->put(route('perencanaan.kegiatan.update', $kegiatan), $updatePayload);

        $response->assertRedirect(route('perencanaan.program.show', $this->program));

        $kegiatan->refresh();
        $this->assertEquals(2, $kegiatan->lokasis()->count());
        $this->assertEquals('32.11', $kegiatan->kabupaten_id);
        $this->assertEquals('Kabupaten Sumedang', $kegiatan->kabupaten_nama);
        $this->assertEquals('Kabupaten Sumedang; Kabupaten Bandung', $kegiatan->tempat);
        $this->assertEquals('Kiarapayung Camp', $kegiatan->lokasis()->where('is_primary', true)->first()->tempat);
    }

    public function test_monev_reporting_and_evaluasi_with_multi_locations(): void
    {
        $kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Orientasi Majelis Pembimbing Cabang',
            'bulan_pelaksanaan' => 'Mei',
            'rencana_pelaksanaan' => '12 Mei 2026',
            'tempat' => 'Hotel Mason Pine, Padalarang',
            'kabupaten_id' => '32.17',
            'kabupaten_nama' => 'Kabupaten Bandung Barat',
            'target_peserta' => 80,
            'anggaran_usulan' => 50000000,
            'anggaran_nphd' => 45000000,
        ]);

        $kegiatan->syncLokasis([
            [
                'kabupaten_id' => '32.17',
                'kabupaten_nama' => 'Kabupaten Bandung Barat',
                'tempat' => 'Hotel Mason Pine, Padalarang',
                'target_peserta' => 40,
                'is_primary' => true,
            ],
            [
                'kabupaten_id' => '32.74',
                'kabupaten_nama' => 'Kota Cirebon',
                'tempat' => 'Hotel Grage Cirebon',
                'target_peserta' => 40,
                'is_primary' => false,
            ],
        ]);

        $output = KegiatanOutput::create([
            'kegiatan_id' => $kegiatan->id,
            'indikator' => 'Peserta Mabicab Berorientasi',
            'target' => 80,
            'satuan' => 'Orang',
        ]);

        $lokasi1 = $kegiatan->lokasis()->where('kabupaten_id', '32.17')->first();
        $lokasi2 = $kegiatan->lokasis()->where('kabupaten_id', '32.74')->first();

        // Submit monev report with multi-location realisasi
        $reportPayload = [
            'waktu_mulai' => '2026-05-12',
            'waktu_selesai' => '2026-05-13',
            'realisasi_anggaran' => 42000000,
            'realisasi_peserta' => 78,
            'realisasi_tempat' => 'Mason Pine & Grage Cirebon',
            'kendala' => 'Tidak ada kendala berarti',
            'solusi' => 'Optimalisasi koordinasi virtual',
            'rekomendasi' => 'Pertahankan format desentralisasi',
            'outputs' => [
                $output->id => [
                    'realisasi' => 78,
                    'keterangan' => 'Capaian 97.5%',
                ],
            ],
            'lokasis' => [
                [
                    'id' => $lokasi1->id,
                    'status_realisasi' => 'terlaksana',
                    'realisasi_peserta' => 39,
                    'realisasi_tempat' => 'Hotel Mason Pine Ruang Ballroom A',
                    'catatan' => 'Berjalan lancar dan tertib',
                ],
                [
                    'id' => $lokasi2->id,
                    'status_realisasi' => 'penyesuaian',
                    'realisasi_peserta' => 39,
                    'realisasi_tempat' => 'Hotel Aston Cirebon (pindah tempat)',
                    'catatan' => 'Pindah venue karena kapasitas lebih memadai',
                ],
            ],
        ];

        $response = $this->actingAs($this->adminUser)
            ->post(route('monev.kegiatan.store', $kegiatan), $reportPayload);

        $response->assertRedirect(route('monev.kegiatan.show', $kegiatan));

        // Check report in DB
        $laporan = KegiatanLaporan::where('kegiatan_id', $kegiatan->id)->first();
        $this->assertNotNull($laporan);
        $this->assertEquals(42000000, $laporan->realisasi_anggaran);
        $this->assertEquals(78, $laporan->realisasi_peserta);

        // Check per-location realisasi in kegiatan_lokasis
        $lokasi1->refresh();
        $lokasi2->refresh();

        $this->assertEquals('terlaksana', $lokasi1->status_realisasi);
        $this->assertEquals(39, $lokasi1->realisasi_peserta);
        $this->assertEquals('Hotel Mason Pine Ruang Ballroom A', $lokasi1->realisasi_tempat);

        $this->assertEquals('penyesuaian', $lokasi2->status_realisasi);
        $this->assertEquals(39, $lokasi2->realisasi_peserta);
        $this->assertEquals('Hotel Aston Cirebon (pindah tempat)', $lokasi2->realisasi_tempat);

        // View Monev Show detail and verify evaluation matrix displays locations
        $detailResponse = $this->actingAs($this->adminUser)
            ->get(route('monev.kegiatan.show', $kegiatan));

        $detailResponse->assertOk();
        $detailResponse->assertSee('Kabupaten Bandung Barat');
        $detailResponse->assertSee('Kota Cirebon');
        $detailResponse->assertSee('Hotel Aston Cirebon (pindah tempat)');
        $detailResponse->assertSee('Penyesuaian');
    }

    public function test_executive_spatial_dashboard_aggregates_multi_location_activities(): void
    {
        $kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Kemah Bakti Multi Wilayah Jabar',
            'bulan_pelaksanaan' => 'Juni',
            'rencana_pelaksanaan' => '20 Juni 2026',
            'tempat' => 'Pangalengan & Kuningan',
            'kabupaten_id' => '32.04',
            'kabupaten_nama' => 'Kabupaten Bandung',
            'target_peserta' => 500,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 90000000,
        ]);

        $kegiatan->syncLokasis([
            [
                'kabupaten_id' => '32.04',
                'kabupaten_nama' => 'Kabupaten Bandung',
                'tempat' => 'Bumi Perkemahan Rancaupas',
                'target_peserta' => 250,
                'is_primary' => true,
            ],
            [
                'kabupaten_id' => '32.08',
                'kabupaten_nama' => 'Kabupaten Kuningan',
                'tempat' => 'Buper Palutungan',
                'target_peserta' => 250,
                'is_primary' => false,
            ],
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('eksekutif.index'));
        $response->assertOk();

        $kabupatenMapData = $response->viewData('kabupatenMapData');
        $this->assertIsArray($kabupatenMapData);

        // Both Kabupaten Bandung (3204) and Kabupaten Kuningan (3208) must have this activity in spatial aggregation
        $this->assertArrayHasKey('3204', $kabupatenMapData);
        $this->assertArrayHasKey('3208', $kabupatenMapData);

        $this->assertGreaterThanOrEqual(1, $kabupatenMapData['3204']['kegiatan_count']);
        $this->assertGreaterThanOrEqual(1, $kabupatenMapData['3208']['kegiatan_count']);

        // Check if kegiatan id is present in list of items for both kabupaten
        $bandungKegiatanIds = collect($kabupatenMapData['3204']['kegiatans'])->pluck('id')->all();
        $kuninganKegiatanIds = collect($kabupatenMapData['3208']['kegiatans'])->pluck('id')->all();

        $this->assertContains($kegiatan->id, $bandungKegiatanIds);
        $this->assertContains($kegiatan->id, $kuninganKegiatanIds);
    }

    public function test_kegiatan_excel_export_includes_multi_locations(): void
    {
        $kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Lomba Tingkat IV Regu Pramuka Penggalang',
            'bulan_pelaksanaan' => 'Juli',
            'rencana_pelaksanaan' => '1-5 Juli 2026',
            'tempat' => 'Kiarapayung & Cibubur',
            'kabupaten_id' => '32.11',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'target_peserta' => 400,
            'anggaran_usulan' => 120000000,
            'anggaran_nphd' => 100000000,
        ]);

        $kegiatan->syncLokasis([
            [
                'kabupaten_id' => '32.11',
                'kabupaten_nama' => 'Kabupaten Sumedang',
                'tempat' => 'Buper Kiarapayung Jatinangor',
                'target_peserta' => 200,
                'is_primary' => true,
            ],
            [
                'kabupaten_id' => '32.75',
                'kabupaten_nama' => 'Kota Bekasi',
                'tempat' => 'Gedung Kwarda Korwil Bekasi',
                'target_peserta' => 200,
                'is_primary' => false,
            ],
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('perencanaan.kegiatan.export-excel'));
        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Rekap_Seluruh_Kegiatan_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }
}
