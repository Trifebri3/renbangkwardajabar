<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerencanaanBidangIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $pimpinan;

    protected User $bidangUser;

    protected Bidang $bidangBinamuda;

    protected Bidang $bidangOrgakum;

    protected PlanningPeriod $period;

    protected Program $programBinamuda;

    protected Program $programOrgakum;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $this->pimpinan = User::where('email', 'pimpinan@pramukajabar.id')->firstOrFail();
        $this->bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $this->bidangBinamuda = Bidang::where('code', 'BM')->firstOrFail();
        $this->bidangOrgakum = Bidang::where('code', 'ORG')->firstOrFail();
        $this->period = PlanningPeriod::where('is_active', true)->firstOrFail();

        // Ensure bidangUser only belongs to Binamuda
        $this->bidangUser->bidangs()->sync([$this->bidangBinamuda->id]);

        // Program for Binamuda
        $this->programBinamuda = Program::where('bidang_id', $this->bidangBinamuda->id)->firstOrFail();

        // Program for Orgakum
        $this->programOrgakum = Program::create([
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangOrgakum->id,
            'name' => 'Program Tata Kelola Organisasi & Gugus Depan Unggul',
            'description' => 'Program penguatan kelembagaan',
            'person_in_charge' => 'Kak Sekretaris Orgakum',
            'status' => 'draft',
        ]);
    }

    public function test_bidang_user_only_sees_their_assigned_bidang_in_matriks_dashboard(): void
    {
        $response = $this->actingAs($this->bidangUser)->get(route('perencanaan.dashboard'));

        $response->assertOk();
        // Should see their assigned bidang
        $response->assertSee($this->bidangBinamuda->name);
        // Must NOT see other bidangs in the matrix table
        $response->assertDontSee($this->bidangOrgakum->name);
    }

    public function test_bidang_user_only_sees_their_assigned_bidang_programs_in_program_index(): void
    {
        $response = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.index'));

        $response->assertOk();
        // Should see their own program
        $response->assertSee($this->programBinamuda->name);
        // Must NOT see programs belonging to other bidangs
        $response->assertDontSee($this->programOrgakum->name);
    }

    public function test_bidang_user_cannot_view_program_of_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.show', $this->programOrgakum));

        $response->assertForbidden();
    }

    public function test_bidang_user_cannot_update_program_of_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->put(route('perencanaan.program.update', $this->programOrgakum), [
            'name' => 'Hacked Program Name',
            'description' => 'Should be denied',
        ]);

        $response->assertForbidden();
    }

    public function test_bidang_user_cannot_delete_program_of_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->delete(route('perencanaan.program.destroy', $this->programOrgakum));

        $response->assertForbidden();
        $this->assertDatabaseHas('programs', ['id' => $this->programOrgakum->id]);
    }

    public function test_bidang_user_cannot_create_program_for_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangOrgakum->id,
            'name' => 'Program Ilegal Bidang Lain',
        ]);

        $response->assertForbidden();
    }

    public function test_bidang_user_can_create_program_for_their_own_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangBinamuda->id,
            'name' => 'Program Sah Binamuda 2026',
            'person_in_charge' => 'Kak PIC Binamuda',
        ]);

        $created = Program::where('name', 'Program Sah Binamuda 2026')->first();
        $this->assertNotNull($created);
        $response->assertRedirect(route('perencanaan.program.show', $created));
    }

    public function test_bidang_user_cannot_add_kegiatan_to_program_of_another_bidang(): void
    {
        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.kegiatan.store', $this->programOrgakum), [
            'name' => 'Kegiatan Liar',
            'anggaran_usulan' => 10000000,
        ]);

        $response->assertForbidden();
    }

    public function test_admin_and_pimpinan_can_access_all_bidangs_and_programs(): void
    {
        // Admin
        $this->actingAs($this->admin)->get(route('perencanaan.program.show', $this->programBinamuda))->assertOk();
        $this->actingAs($this->admin)->get(route('perencanaan.program.show', $this->programOrgakum))->assertOk();

        // Pimpinan
        $this->actingAs($this->pimpinan)->get(route('perencanaan.program.show', $this->programBinamuda))->assertOk();
        $this->actingAs($this->pimpinan)->get(route('perencanaan.program.show', $this->programOrgakum))->assertOk();
    }

    public function test_program_dual_budget_and_progress_calculation(): void
    {
        $prog = $this->programBinamuda;
        $kegiatan = $prog->kegiatans()->firstOrFail();

        $this->assertEquals(450000000, $kegiatan->anggaran_usulan);
        $this->assertEquals(400000000, $kegiatan->anggaran_nphd);
        $this->assertEquals(50000000, $kegiatan->selisih);

        $this->assertEquals(450000000, $prog->total_usulan);
        $this->assertEquals(400000000, $prog->total_nphd);
        $this->assertEquals(50000000, $prog->total_selisih);
        $this->assertEquals(100, $prog->progress_percentage);
    }
}
