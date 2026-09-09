<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\Permission;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExecutiveDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected User $staffUser;

    protected User $bidangUser;

    protected Role $adminRole;

    protected Role $staffRole;

    protected Role $bidangRole;

    protected Permission $execPermission;

    protected PlanningPeriod $period;

    protected Bidang $bidang;

    protected function setUp(): void
    {
        parent::setUp();

        // Permissions (created by migration, use firstOrCreate)
        $this->execPermission = Permission::firstOrCreate(
            ['slug' => 'dashboard.eksekutif.view'],
            [
                'name' => 'Akses Dashboard Eksekutif',
                'module' => 'Dashboard Utama',
            ]
        );

        // Roles
        $this->adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        $this->staffRole = Role::firstOrCreate(['slug' => 'staf-renbang'], ['name' => 'Staf Renbang']);
        $this->bidangRole = Role::firstOrCreate(['slug' => 'pengurus-bidang'], ['name' => 'Pengurus Bidang']);

        // Give permission to admin and staff
        $this->adminRole->permissions()->attach($this->execPermission);
        $this->staffRole->permissions()->attach($this->execPermission);

        // Users
        $this->adminUser = User::factory()->create();
        $this->adminUser->roles()->attach($this->adminRole);

        $this->staffUser = User::factory()->create();
        $this->staffUser->roles()->attach($this->staffRole);

        $this->bidangUser = User::factory()->create();
        $this->bidangUser->roles()->attach($this->bidangRole);

        // Period & Data
        $this->period = PlanningPeriod::create([
            'name' => 'Renja 2026',
            'slug' => 'renja-2026',
            'start_year' => 2026,
            'end_year' => 2026,
            'type' => 'annual',
            'is_active' => true,
        ]);

        $this->bidang = Bidang::create([
            'name' => 'Bidang Binamuda',
            'code' => 'BM',
            'is_active' => true,
        ]);

        $program = Program::create([
            'name' => 'Program Kepemudaan',
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidang->id,
            'user_id' => $this->adminUser->id,
        ]);

        $kegiatan = Kegiatan::create([
            'program_id' => $program->id,
            'name' => 'Kemah Bakti Jabar',
            'anggaran_usulan' => 100000000,
            'anggaran_nphd' => 90000000,
            'target_peserta' => 500,
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'tempat' => 'Bumi Perkemahan Kiara Payung',
        ]);

        KegiatanLaporan::create([
            'kegiatan_id' => $kegiatan->id,
            'user_id' => $this->adminUser->id,
            'realisasi_anggaran' => 85000000,
            'realisasi_peserta' => 480,
            'catatan_evaluasi' => 'Kegiatan terselenggara sukses.',
        ]);
    }

    public function test_unauthenticated_user_cannot_access_executive_dashboard(): void
    {
        $response = $this->get(route('eksekutif.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_without_permission_receives_forbidden(): void
    {
        $response = $this->actingAs($this->bidangUser)->get(route('eksekutif.index'));
        $response->assertStatus(403);
    }

    public function test_user_with_permission_can_view_executive_dashboard_with_sunda_indicators(): void
    {
        $response = $this->actingAs($this->staffUser)->get(route('eksekutif.index'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Eksekutif');
        $response->assertSee('Peta Jawa Barat');
        $response->assertSee('Indikator Kinerja Kwarda');

        // Check Sundanese indicator presence
        $response->assertSee('LUMPAT');
        $response->assertSee('LEMPANG');
        $response->assertSee('NGORONDANG');

        // Check West Java map presence
        $response->assertSee('jabarMap');
        $response->assertSee('Kota Bandung');
        $response->assertSee('Bumi Perkemahan Kiara Payung');
    }

    public function test_admin_can_update_role_access(): void
    {
        // Admin enables bidangRole
        $response = $this->actingAs($this->adminUser)->post(route('eksekutif.access.update'), [
            'role_ids' => [$this->adminRole->id, $this->bidangRole->id],
        ]);

        $response->assertRedirect(route('eksekutif.index'));
        $response->assertSessionHas('success');

        // Verify bidangRole now has the permission
        $this->assertTrue($this->bidangRole->fresh()->hasPermission('dashboard.eksekutif.view'));

        // Now bidangUser can access
        $bidangResponse = $this->actingAs($this->bidangUser)->get(route('eksekutif.index'));
        $bidangResponse->assertStatus(200);
    }

    public function test_non_admin_cannot_update_role_access(): void
    {
        $response = $this->actingAs($this->staffUser)->post(route('eksekutif.access.update'), [
            'role_ids' => [$this->adminRole->id],
        ]);

        $response->assertStatus(403);
    }

    public function test_pimpinan_user_is_automatically_redirected_to_executive_dashboard(): void
    {
        $pimpinanRole = Role::firstOrCreate(['slug' => 'pimpinan-kwarda'], ['name' => 'Pimpinan Kwarda']);
        $pimpinanRole->permissions()->attach($this->execPermission);

        $pimpinanUser = User::factory()->create();
        $pimpinanUser->roles()->attach($pimpinanRole);

        // Access /dashboard -> should redirect to /eksekutif
        $response = $this->actingAs($pimpinanUser)->get(route('dashboard'));
        $response->assertRedirect(route('eksekutif.index'));
    }

    public function test_executive_dashboard_includes_presentation_mode_and_animations(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('eksekutif.index'));

        $response->assertStatus(200);
        $response->assertSee('Mode Presentasi');
        $response->assertSee('Kartu Animasi');
        $response->assertSee('animasi/lumpat.gif');
        $response->assertSee('animasi/lempang.gif');
        $response->assertSee('animasi/ngorondang.gif');
    }
}
