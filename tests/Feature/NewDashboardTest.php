<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewDashboardTest extends TestCase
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
            'is_active' => true,
            'is_submission_open' => true,
            'is_nphd_fiksasi_phase' => true,
            'is_target_fiksasi_phase' => true,
            'is_monev_open' => true,
        ]);

        // 5. Program & Kegiatan
        $this->programA = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidangA->id,
            'user_id' => $this->bidangUserA->id,
            'name' => 'Pengembangan Gugus Depan Unggul',
            'slug' => 'pengembangan-gugus-depan-unggul-bm',
        ]);

        $this->kegiatanA = Kegiatan::create([
            'program_id' => $this->programA->id,
            'name' => 'Kemah Riset Pramuka Jabar 2026',
            'slug' => 'kemah-riset-pramuka-jabar-2026-km1',
            'anggaran_usulan' => 150000000,
            'anggaran_nphd' => 120000000,
            'target_peserta' => 500,
            'rencana_pelaksanaan' => 'Juni 2026',
            'bulan_pelaksanaan' => 'Juni 2026',
            'tempat' => 'Buper Kiara Payung',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'is_situasional' => false,
        ]);

        // Buat Laporan untuk Kegiatan A
        KegiatanLaporan::create([
            'kegiatan_id' => $this->kegiatanA->id,
            'user_id' => $this->bidangUserA->id,
            'status' => 'terlaksana',
            'realisasi_tanggal_mulai' => '2026-06-10',
            'realisasi_tanggal_selesai' => '2026-06-14',
            'realisasi_waktu_deskripsi' => '10-14 Juni 2026',
            'realisasi_tempat' => 'Buper Kiara Payung, Sumedang',
            'realisasi_anggaran' => 115000000,
            'realisasi_peserta' => 485,
            'deskripsi_hasil' => 'Kegiatan riset terlaksana sukses dengan 485 peserta pramuka penegak.',
            'kendala_hambatan' => 'Cuaca hujan di hari ke-3.',
            'solusi_tindak_lanjut' => 'Penyesuaian jadwal ruangan tertutup.',
            'reported_at' => now(),
        ]);
    }

    public function test_guest_cannot_access_new_dashboard(): void
    {
        $response = $this->get(route('new-dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_new_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('new-dashboard'));

        $response->assertStatus(200);
        $response->assertSee('NEW DASHBOARD');
        $response->assertSee('BARU');
        $response->assertSee('PERENCANAAN');
        $response->assertSee('MONITORING');
        $response->assertSee('EVALUASI LAPORAN');
        $response->assertSee('tab=perencanaan');
        $response->assertSee('Kemah Riset Pramuka Jabar 2026');
        $response->assertSee('Export PDF Laporan');
    }

    public function test_user_can_access_perencanaan_monitoring_and_evaluasi_tabs(): void
    {
        // Tab Perencanaan
        $responsePerencanaan = $this->actingAs($this->adminUser)->get(route('new-dashboard', ['tab' => 'perencanaan']));
        $responsePerencanaan->assertStatus(200);
        $responsePerencanaan->assertSee('Daftar Program &amp; Kegiatan Terencana', false);
        $responsePerencanaan->assertSee('Kemah Riset Pramuka Jabar 2026');
        $responsePerencanaan->assertSee('Pengembangan Gugus Depan Unggul');

        // Tab Monitoring
        $responseMonitoring = $this->actingAs($this->adminUser)->get(route('new-dashboard', ['tab' => 'monitoring']));
        $responseMonitoring->assertStatus(200);
        $responseMonitoring->assertSee('Kemah Riset Pramuka Jabar 2026');

        // Tab Evaluasi Laporan
        $responseEvaluasi = $this->actingAs($this->adminUser)->get(route('new-dashboard', ['tab' => 'evaluasi']));
        $responseEvaluasi->assertStatus(200);
        $responseEvaluasi->assertSee('Kegiatan riset terlaksana sukses');
        $responseEvaluasi->assertSee('Cuaca hujan di hari ke-3.');
    }

    public function test_user_can_search_kegiatan_in_new_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('new-dashboard', ['search' => 'Kemah Riset']));

        $response->assertStatus(200);
        $response->assertSee('Kemah Riset Pramuka Jabar 2026');

        $responseNotFound = $this->actingAs($this->adminUser)->get(route('new-dashboard', ['search' => 'KegiatanTidakAda999']));
        $responseNotFound->assertStatus(200);
        $responseNotFound->assertDontSee('Kemah Riset Pramuka Jabar 2026');
    }

    public function test_user_can_export_pdf_view_for_all_types(): void
    {
        // Export PDF Perencanaan
        $responsePerencanaan = $this->actingAs($this->adminUser)->get(route('new-dashboard.export-pdf', ['type' => 'perencanaan']));
        $responsePerencanaan->assertStatus(200);
        $responsePerencanaan->assertSee('LAPORAN PERENCANAAN PROGRAM KERJA DAN ANGGARAN');
        $responsePerencanaan->assertSee('Kwartir Daerah Jawa Barat');
        $responsePerencanaan->assertSee('Kemah Riset Pramuka Jabar 2026');

        // Export PDF Evaluasi
        $responseEvaluasi = $this->actingAs($this->adminUser)->get(route('new-dashboard.export-pdf', ['type' => 'evaluasi']));
        $responseEvaluasi->assertStatus(200);
        $responseEvaluasi->assertSee('LAPORAN EVALUASI REALISASI PROGRAM DAN KEGIATAN');
        $responseEvaluasi->assertSee('Kwartir Daerah Jawa Barat');
        $responseEvaluasi->assertSee('Kemah Riset Pramuka Jabar 2026');
        $responseEvaluasi->assertSee('Cuaca hujan di hari ke-3.');

        // Export PDF Monitoring
        $responseMonitoring = $this->actingAs($this->adminUser)->get(route('new-dashboard.export-pdf', ['type' => 'monitoring']));
        $responseMonitoring->assertStatus(200);
        $responseMonitoring->assertSee('LAPORAN MONITORING PELAKSANAAN DAN PENYERAPAN ANGGARAN');
        $responseMonitoring->assertSee('Kwartir Daerah Jawa Barat');
        $responseMonitoring->assertSee('Kemah Riset Pramuka Jabar 2026');
    }

    public function test_bidang_user_isolation_in_new_dashboard(): void
    {
        // User Bidang A dapat melihat kegiatannya
        $responseUserA = $this->actingAs($this->bidangUserA)->get(route('new-dashboard'));
        $responseUserA->assertStatus(200);
        $responseUserA->assertSee('Kemah Riset Pramuka Jabar 2026');

        // User Bidang B tidak melihat kegiatan Bidang A
        $responseUserB = $this->actingAs($this->bidangUserB)->get(route('new-dashboard'));
        $responseUserB->assertStatus(200);
        $responseUserB->assertDontSee('Kemah Riset Pramuka Jabar 2026');
    }
}
