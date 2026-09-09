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

class PerencanaanNphdFiksasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $renbang;

    protected User $bidangUser;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

    protected Program $programA;

    protected Program $programB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $this->renbang = User::where('email', 'renbang@pramukajabar.id')->firstOrFail();
        $this->bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $this->periode = PlanningPeriod::where('name', 'Renja 2026')->firstOrFail();

        $this->bidang = Bidang::firstOrCreate(
            ['code' => 'BW'],
            ['name' => 'Bidang Bina Wasa', 'is_active' => true]
        );
        $this->bidangUser->bidangs()->sync([$this->bidang->id]);

        // Program A: Has 1 kegiatan needing NPHD (anggaran_nphd = 0, not situasional)
        $this->programA = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program A Belum Fiksasi NPHD',
            'person_in_charge' => 'Kak Pembina A',
        ]);
        Kegiatan::create([
            'program_id' => $this->programA->id,
            'name' => 'Kegiatan A1 Usulan Awal',
            'anggaran_usulan' => 20000000,
            'anggaran_nphd' => 0,
            'is_situasional' => false,
        ]);

        // Program B: Has 1 kegiatan with NPHD filled + 1 situasional kegiatan (both satisfied)
        $this->programB = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program B Sudah Fiksasi NPHD',
            'person_in_charge' => 'Kak Pembina B',
        ]);
        Kegiatan::create([
            'program_id' => $this->programB->id,
            'name' => 'Kegiatan B1 Dengan NPHD',
            'anggaran_usulan' => 30000000,
            'anggaran_nphd' => 25000000,
            'is_situasional' => false,
        ]);
        Kegiatan::create([
            'program_id' => $this->programB->id,
            'name' => 'Kegiatan B2 Situasional',
            'anggaran_usulan' => 10000000,
            'anggaran_nphd' => 0,
            'is_situasional' => true,
        ]);
    }

    public function test_admin_and_renbang_can_toggle_nphd_phase(): void
    {
        $this->assertFalse($this->periode->fresh()->isNphdPhaseActive());

        // Renbang activates NPHD phase
        $res = $this->actingAs($this->renbang)->patch(route('perencanaan.periode.toggle-nphd', $this->periode));
        $res->assertRedirect();
        $this->assertTrue($this->periode->fresh()->isNphdPhaseActive());

        // Admin deactivates NPHD phase
        $res2 = $this->actingAs($this->admin)->patch(route('perencanaan.periode.toggle-nphd', $this->periode));
        $res2->assertRedirect();
        $this->assertFalse($this->periode->fresh()->isNphdPhaseActive());
    }

    public function test_bidang_user_cannot_toggle_nphd_phase(): void
    {
        $res = $this->actingAs($this->bidangUser)->patch(route('perencanaan.periode.toggle-nphd', $this->periode));
        $res->assertForbidden();
    }

    public function test_program_index_displays_nphd_checklist_banner_when_phase_active(): void
    {
        $this->periode->update(['is_nphd_fiksasi_phase' => true]);

        $res = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.index', [
            'period_id' => $this->periode->id,
        ]));

        $res->assertOk();
        $res->assertSee('Fase Wajib Update NPHD &amp; Fiksasi', false);
        $res->assertSee('Perlu Update');
        $res->assertSee('Program A Belum Fiksasi NPHD');
        $res->assertSee('Program B Sudah Fiksasi NPHD');
    }

    public function test_filter_nphd_filters_programs_correctly(): void
    {
        $this->periode->update(['is_nphd_fiksasi_phase' => true]);

        // Filter: need_update
        $resNeedUpdate = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.index', [
            'period_id' => $this->periode->id,
            'filter_nphd' => 'need_update',
        ]));
        $resNeedUpdate->assertOk();
        $resNeedUpdate->assertSee('Program A Belum Fiksasi NPHD');
        $resNeedUpdate->assertDontSee('Program B Sudah Fiksasi NPHD');

        // Filter: completed
        $resCompleted = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.index', [
            'period_id' => $this->periode->id,
            'filter_nphd' => 'completed',
        ]));
        $resCompleted->assertOk();
        $resCompleted->assertSee('Program B Sudah Fiksasi NPHD');
        $resCompleted->assertDontSee('Program A Belum Fiksasi NPHD');
    }

    public function test_program_show_displays_checklist_and_badges_during_nphd_phase(): void
    {
        $this->periode->update(['is_nphd_fiksasi_phase' => true]);

        // Show program A (needs update)
        $resA = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.show', $this->programA));
        $resA->assertOk();
        $resA->assertSee('Fase Fiksasi NPHD Aktif');
        $resA->assertSee('1 dari 1 Kegiatan Memerlukan Fiksasi Anggaran NPHD');
        $resA->assertSee('Wajib Update NPHD');
        $resA->assertSee('Isi NPHD Sekarang');

        // Show program B (completed)
        $resB = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.show', $this->programB));
        $resB->assertOk();
        $resB->assertSee('Fiksasi NPHD Selesai');
        $resB->assertSee('Lengkap (100%)');
        $resB->assertSee('NPHD Terfiksasi: Rp 25.000.000');
        $resB->assertSee('Bebas NPHD');
    }
}
