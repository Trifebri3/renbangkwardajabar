<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerencanaanRekapTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $pimpinan;

    protected User $renbang;

    protected User $bidangUser;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

    protected Program $program;

    protected Kegiatan $kegiatan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $this->pimpinan = User::where('email', 'pimpinan@pramukajabar.id')->firstOrFail();
        $this->renbang = User::where('email', 'renbang@pramukajabar.id')->firstOrFail();
        $this->bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $this->periode = PlanningPeriod::where('name', 'Renja 2026')->firstOrFail();

        $this->bidang = Bidang::firstOrCreate(
            ['code' => 'BW'],
            ['name' => 'Bidang Bina Wasa', 'is_active' => true]
        );

        $this->program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Pengembangan Tenaga Pendidik Kepramukaan',
            'person_in_charge' => 'Kak H. Ahmad Dahlan',
            'catatan_review' => 'Prioritaskan pelatihan berlisensi nasional',
        ]);

        $this->kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Kursus Pelatih Pembina Tingkat Lanjutan',
            'bulan_pelaksanaan' => 'Agustus 2026',
            'tempat' => 'Pusdiklatda Jawa Barat',
            'target_peserta' => 60,
            'anggaran_usulan' => 45000000,
            'anggaran_nphd' => 35000000,
            'keterangan_anggaran' => 'Didukung iuran mandiri peserta',
            'is_situasional' => false,
        ]);

        $this->kegiatan->outputs()->create([
            'indikator' => 'Pelatih Lulus KPL Berlisensi',
            'target' => 50,
            'satuan' => 'Orang',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('perencanaan.rekap.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_pimpinan_renbang_and_admin_can_access_rekap_page(): void
    {
        // Pimpinan can access
        $pimpinanRes = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index'));
        $pimpinanRes->assertOk();
        $pimpinanRes->assertSee('Readonly Pimpinan');

        // Renbang can access
        $renbangRes = $this->actingAs($this->renbang)->get(route('perencanaan.rekap.index'));
        $renbangRes->assertOk();
        $renbangRes->assertSee('Rekapitulasi Perencanaan');

        // Admin can access
        $adminRes = $this->actingAs($this->admin)->get(route('perencanaan.rekap.index'));
        $adminRes->assertOk();
        $adminRes->assertSee('Rekapitulasi Perencanaan');
    }

    public function test_pengurus_bidang_is_forbidden_from_rekap_page(): void
    {
        // Bidang role does not have perencanaan.rekap.view permission
        $response = $this->actingAs($this->bidangUser)->get(route('perencanaan.rekap.index'));
        $response->assertForbidden();
    }

    public function test_rekap_displays_complete_matrix_columns_and_information(): void
    {
        $response = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index', ['period_id' => $this->periode->id]));

        $response->assertOk();

        // Bidang
        $response->assertSee($this->bidang->name);
        // Program & PIC
        $response->assertSee('Pengembangan Tenaga Pendidik Kepramukaan');
        $response->assertSee('Kak H. Ahmad Dahlan');
        // Kegiatan, Waktu & Lokasi
        $response->assertSee('Kursus Pelatih Pembina Tingkat Lanjutan');
        $response->assertSee('Agustus 2026');
        $response->assertSee('Pusdiklatda Jawa Barat');
        // Peserta & Output
        $response->assertSee('60 Orang');
        $response->assertSee('Pelatih Lulus KPL Berlisensi');
        // Anggaran
        $response->assertSee('Rp 45.000.000');
        $response->assertSee('NPHD: Rp 35.000.000');
        // Catatan Review & Keterangan
        $response->assertSee('Prioritaskan pelatihan berlisensi nasional');
        $response->assertSee('Didukung iuran mandiri peserta');
    }

    public function test_rekap_filters_by_bidang(): void
    {
        $otherBidang = Bidang::create(['name' => 'Bidang Organisasi Hukum', 'code' => 'ORG', 'is_active' => true]);
        $otherProgram = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $otherBidang->id,
            'name' => 'Sosialisasi Anggaran Dasar Pramuka',
        ]);

        // Filter by first bidang
        $res = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index', [
            'period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
        ]));

        $res->assertOk();
        $res->assertSee('Pengembangan Tenaga Pendidik Kepramukaan');
        $res->assertDontSee('Sosialisasi Anggaran Dasar Pramuka');
    }

    public function test_rekap_displays_situasional_kegiatan_with_proper_badge_and_anggaran(): void
    {
        $situasionalKegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Apel Siaga Bencana Gempa',
            'tempat' => 'Kabupaten Cianjur',
            'target_peserta' => 120,
            'anggaran_usulan' => 18000000,
            'anggaran_nphd' => 0,
            'is_situasional' => true,
        ]);

        $res = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index', [
            'period_id' => $this->periode->id,
            'kategori' => 'situasional',
        ]));

        $res->assertOk();
        $res->assertSee('Apel Siaga Bencana Gempa');
        $res->assertSee('SITUASIONAL / KONDISIONAL');
        $res->assertSee('Rp 18.000.000');
        $res->assertDontSee('Kursus Pelatih Pembina Tingkat Lanjutan');
    }

    public function test_print_template_can_be_accessed_by_authorized_roles(): void
    {
        // Pimpinan
        $resPimpinan = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.print', ['period_id' => $this->periode->id]));
        $resPimpinan->assertOk();
        $resPimpinan->assertSee('Template Format PDF');
        $resPimpinan->assertSee('Kwartir Daerah Jawa Barat');
        $resPimpinan->assertSee('Badan Perencanaan dan Pengembangan (Renbang)');
        $resPimpinan->assertSee('Matriks Rekapitulasi Rencana Program dan Anggaran Kegiatan');
        $resPimpinan->assertSee('Mengetahui,');
        $resPimpinan->assertSee('Memeriksa dan Menyetujui,');

        // Renbang
        $resRenbang = $this->actingAs($this->renbang)->get(route('perencanaan.rekap.print', ['period_id' => $this->periode->id]));
        $resRenbang->assertOk();

        // Admin
        $resAdmin = $this->actingAs($this->admin)->get(route('perencanaan.rekap.print', ['period_id' => $this->periode->id]));
        $resAdmin->assertOk();

        // Pengurus bidang must be forbidden (403)
        $resBidang = $this->actingAs($this->bidangUser)->get(route('perencanaan.rekap.print', ['period_id' => $this->periode->id]));
        $resBidang->assertForbidden();
    }

    public function test_rekap_is_paginated_and_preserves_query_parameters(): void
    {
        $initialCount = Program::where('planning_period_id', $this->periode->id)->count();
        // Create 12 more programs so total is more than 10 per page
        for ($i = 1; $i <= 12; $i++) {
            Program::create([
                'planning_period_id' => $this->periode->id,
                'bidang_id' => $this->bidang->id,
                'name' => "Program Tambahan Ke-$i",
            ]);
        }
        $totalCount = $initialCount + 12;

        // Access page 1
        $resPage1 = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index', [
            'period_id' => $this->periode->id,
        ]));
        $resPage1->assertOk();
        $this->assertEquals(1, $resPage1->viewData('programs')->currentPage());
        $this->assertEquals(10, $resPage1->viewData('programs')->perPage());
        $this->assertEquals($totalCount, $resPage1->viewData('programs')->total());
        $resPage1->assertSee('Program Kerja Terdaftar');

        // Access page 2
        $resPage2 = $this->actingAs($this->pimpinan)->get(route('perencanaan.rekap.index', [
            'period_id' => $this->periode->id,
            'page' => 2,
        ]));
        $resPage2->assertOk();
        $this->assertEquals(2, $resPage2->viewData('programs')->currentPage());
        $this->assertCount($totalCount - 10, $resPage2->viewData('programs')->items());
        $resPage2->assertSee('Program Kerja Terdaftar');
    }
}
