<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\KegiatanOutput;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MonevPelaporanTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected User $bidangUserA;

    protected User $bidangUserB;

    protected Bidang $bidangA;

    protected Bidang $bidangB;

    protected PlanningPeriod $periode;

    protected Program $programA;

    protected Kegiatan $kegiatanA;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // 1. Roles
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'admin']);
        $bidangRole = Role::create(['name' => 'Pengurus Bidang', 'slug' => 'pengurus-bidang']);

        // 2. Bidang
        $this->bidangA = Bidang::create(['name' => 'Bidang Binamuda', 'code' => 'BM', 'is_active' => true]);
        $this->bidangB = Bidang::create(['name' => 'Bidang Orgakum', 'code' => 'ORG', 'is_active' => true]);

        // 3. Users
        $this->adminUser = User::factory()->create(['name' => 'Admin Renbang', 'email' => 'admin@test.com']);
        $this->adminUser->roles()->attach($adminRole);

        $this->bidangUserA = User::factory()->create(['name' => 'User Bidang A', 'email' => 'bidanga@test.com']);
        $this->bidangUserA->roles()->attach($bidangRole);
        $this->bidangUserA->bidangs()->attach($this->bidangA);

        $this->bidangUserB = User::factory()->create(['name' => 'User Bidang B', 'email' => 'bidangb@test.com']);
        $this->bidangUserB->roles()->attach($bidangRole);
        $this->bidangUserB->bidangs()->attach($this->bidangB);

        // 4. Planning Period
        $this->periode = PlanningPeriod::create([
            'name' => 'Renja 2026',
            'start_year' => 2026,
            'end_year' => 2026,
            'status' => 'aktif',
            'is_active' => true,
            'is_submission_open' => true,
            'is_monev_open' => false,
        ]);

        // 5. Program & Kegiatan
        $this->programA = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidangA->id,
            'name' => 'Program Pengembangan Pemuda',
            'status' => 'disetujui',
        ]);

        $this->kegiatanA = Kegiatan::create([
            'program_id' => $this->programA->id,
            'name' => 'Raimuna Daerah Jabar 2026',
            'bulan_pelaksanaan' => 'Agustus',
            'rencana_pelaksanaan' => '14-17 Agustus 2026',
            'tempat' => 'Buper Kiarapayung, Jatinangor, Sumedang',
            'target_peserta' => 3000,
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 80000000,
            'is_situasional' => false,
        ]);

        KegiatanOutput::create([
            'kegiatan_id' => $this->kegiatanA->id,
            'indikator' => 'Jumlah Pramuka Penegak Terlatih',
            'target' => 3000,
            'satuan' => 'Orang',
        ]);
    }

    public function test_authenticated_user_can_view_monev_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('monev.index'));
        $response->assertOk();
        $response->assertSee('Monitoring &amp; Evaluasi Pelaksanaan', false);
        $response->assertSee('Raimuna Daerah Jabar 2026');
        $response->assertSee('Wajib Lapor');
    }

    public function test_admin_can_toggle_monev_phase(): void
    {
        $this->assertFalse($this->periode->fresh()->isMonevOpen());

        $response = $this->actingAs($this->adminUser)
            ->patch(route('perencanaan.periode.toggle-monev', $this->periode));

        $response->assertRedirect();
        $this->assertTrue($this->periode->fresh()->isMonevOpen());
    }

    public function test_bidang_user_can_access_lapor_form_for_own_kegiatan(): void
    {
        $response = $this->actingAs($this->bidangUserA)
            ->get(route('monev.kegiatan.lapor', $this->kegiatanA));

        $response->assertOk();
        $response->assertSee('Raimuna Daerah Jabar 2026');
        $response->assertSee('Realisasi Penyerapan Anggaran');
    }

    public function test_bidang_user_cannot_access_lapor_form_of_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUserB)
            ->get(route('monev.kegiatan.lapor', $this->kegiatanA));

        $response->assertForbidden();
    }

    public function test_bidang_can_submit_realisasi_report(): void
    {
        $output = $this->kegiatanA->outputs->first();

        // 1x1 dummy png pixel encoded in base64
        $dummyBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        $payload = [
            'realisasi_tanggal_mulai' => '2026-08-14',
            'realisasi_tanggal_selesai' => '2026-08-17',
            'realisasi_waktu_deskripsi' => 'Terlaksana sesuai jadwal 4 hari',
            'realisasi_tempat' => 'Buper Kiarapayung, Jatinangor',
            'realisasi_anggaran' => 95000000,
            'sumber_anggaran_realisasi' => 'NPHD Pemprov Jabar',
            'penjelasan_anggaran' => 'Efisiensi biaya logistik sebesar Rp 5.000.000',
            'realisasi_peserta' => 3120,
            'deskripsi_hasil' => 'Kegiatan berlangsung sangat sukses dan aman',
            'kendala_hambatan' => 'Cuaca berangin di malam hari',
            'solusi_tindak_lanjut' => 'Penambahan pasak tenda komando',
            'outputs' => [
                0 => [
                    'id' => $output->id,
                    'realisasi' => 3120,
                    'keterangan' => 'Melampaui target awal',
                ],
            ],
            'compressed_photos' => [$dummyBase64],
        ];

        $response = $this->actingAs($this->bidangUserA)
            ->post(route('monev.kegiatan.store', $this->kegiatanA), $payload);

        $response->assertRedirect(route('monev.kegiatan.show', $this->kegiatanA));

        $this->assertDatabaseHas('kegiatan_laporans', [
            'kegiatan_id' => $this->kegiatanA->id,
            'realisasi_anggaran' => 95000000,
            'realisasi_peserta' => 3120,
            'status' => 'submitted',
        ]);

        $this->assertDatabaseHas('kegiatan_laporan_photos', [
            'caption' => null,
        ]);

        $laporan = KegiatanLaporan::where('kegiatan_id', $this->kegiatanA->id)->first();
        $this->assertNotNull($laporan);
        $this->assertEquals(95.0, $laporan->persentase_penyerapan_usulan);
        $this->assertEquals(5000000, $laporan->sisa_efisiensi_anggaran);
        $this->assertEquals(104.0, $laporan->persentase_peserta);
        $this->assertCount(1, $laporan->photos);
    }

    public function test_user_can_view_evaluation_show_page(): void
    {
        KegiatanLaporan::create([
            'kegiatan_id' => $this->kegiatanA->id,
            'user_id' => $this->bidangUserA->id,
            'realisasi_anggaran' => 90000000,
            'realisasi_peserta' => 3000,
            'realisasi_tempat' => 'Buper Kiarapayung',
            'deskripsi_hasil' => 'Hasil sangat memuaskan',
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($this->bidangUserA)
            ->get(route('monev.kegiatan.show', $this->kegiatanA));

        $response->assertOk();
        $response->assertSee('Evaluasi &amp; Komparasi Realisasi Kegiatan', false);
        $response->assertSee('Telah Selesai Dilaporkan');
        $response->assertSee('90%');
        $response->assertSee('Hasil sangat memuaskan');
    }

    public function test_user_can_upload_and_download_lpj_file(): void
    {
        $fakeFile = UploadedFile::fake()->create('lpj_kegiatan.pdf', 500, 'application/pdf');

        $payload = [
            'realisasi_anggaran' => 80000000,
            'realisasi_peserta' => 2500,
            'laporan_file' => $fakeFile,
        ];

        $this->actingAs($this->bidangUserA)
            ->post(route('monev.kegiatan.store', $this->kegiatanA), $payload);

        $laporan = KegiatanLaporan::where('kegiatan_id', $this->kegiatanA->id)->first();
        $this->assertNotNull($laporan->laporan_file);
        $this->assertTrue(Storage::disk('public')->exists($laporan->laporan_file));

        $downloadResponse = $this->actingAs($this->bidangUserA)
            ->get(route('monev.laporan.download', $laporan));

        $downloadResponse->assertOk();
    }
}
