<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanOutput;
use App\Models\Permission;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GranularCrudPermissionTest extends TestCase
{
    use RefreshDatabase;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

    protected Program $program;

    protected Kegiatan $kegiatan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->bidang = Bidang::create([
            'name' => 'Bidang Bina Muda',
            'code' => 'BM',
            'is_active' => true,
        ]);

        $this->periode = PlanningPeriod::create([
            'name' => 'Renja 2026',
            'start_year' => 2026,
            'end_year' => 2026,
            'status' => 'aktif',
            'is_active' => true,
        ]);

        $this->program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Pengembangan Karakter',
            'status' => 'aktif',
        ]);

        $this->kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Kemah Bakti Jabar',
            'anggaran_usulan' => 20000000,
            'anggaran_nphd' => 15000000,
            'is_situasional' => false,
        ]);
    }

    public function test_user_with_view_only_permission_can_view_but_cannot_create_edit_or_delete(): void
    {
        // Setup user B with view-only permissions
        $viewOnlyRole = Role::create([
            'name' => 'Viewer Perencanaan',
            'slug' => 'viewer-perencanaan',
            'is_system' => false,
        ]);
        $viewOnlyRole->permissions()->sync(
            Permission::whereIn('slug', [
                'perencanaan.view',
                'perencanaan.program.view',
                'perencanaan.kegiatan.view',
            ])->pluck('id')
        );

        $userB = User::factory()->create();
        $userB->roles()->attach($viewOnlyRole);
        $userB->bidangs()->attach($this->bidang);

        // 1. Can view index and show
        $this->actingAs($userB)->get(route('perencanaan.program.index'))->assertOk();
        $showResponse = $this->actingAs($userB)->get(route('perencanaan.program.show', $this->program));
        $showResponse->assertOk();

        // Check action buttons are HIDDEN in UI
        $showResponse->assertDontSee('Ubah Identitas Program');
        $showResponse->assertDontSee('+ Tambah Kegiatan Baru');
        $showResponse->assertDontSee('Ubah Kegiatan');

        // 2. Cannot access create form or store program (403)
        $this->actingAs($userB)->get(route('perencanaan.program.create'))->assertForbidden();
        $this->actingAs($userB)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Ilegal',
        ])->assertForbidden();

        // 3. Cannot update program (403)
        $this->actingAs($userB)->put(route('perencanaan.program.update', $this->program), [
            'name' => 'Program Diubah Ilegal',
        ])->assertForbidden();

        // 4. Cannot delete program (403)
        $this->actingAs($userB)->delete(route('perencanaan.program.destroy', $this->program))->assertForbidden();

        // 5. Cannot create, update or delete kegiatan (403)
        $this->actingAs($userB)->post(route('perencanaan.kegiatan.store', $this->program), [
            'name' => 'Kegiatan Ilegal',
            'anggaran_usulan' => 1000000,
        ])->assertForbidden();

        $this->actingAs($userB)->put(route('perencanaan.kegiatan.update', $this->kegiatan), [
            'name' => 'Kegiatan Diubah Ilegal',
            'anggaran_usulan' => 1000000,
        ])->assertForbidden();

        $this->actingAs($userB)->delete(route('perencanaan.kegiatan.destroy', $this->kegiatan))->assertForbidden();
    }

    public function test_user_with_edit_only_permission_can_edit_but_cannot_create_or_delete(): void
    {
        // Setup user A with edit-only permissions
        $editOnlyRole = Role::create([
            'name' => 'Editor Perencanaan',
            'slug' => 'editor-perencanaan',
            'is_system' => false,
        ]);
        $editOnlyRole->permissions()->sync(
            Permission::whereIn('slug', [
                'perencanaan.view',
                'perencanaan.program.view',
                'perencanaan.program.edit',
                'perencanaan.kegiatan.view',
                'perencanaan.kegiatan.edit',
            ])->pluck('id')
        );

        $userA = User::factory()->create();
        $userA->roles()->attach($editOnlyRole);
        $userA->bidangs()->attach($this->bidang);

        // 1. Can view and edit buttons are visible
        $showResponse = $this->actingAs($userA)->get(route('perencanaan.program.show', $this->program));
        $showResponse->assertOk();
        $showResponse->assertSee('Ubah Identitas Program');
        $showResponse->assertSee('Ubah Kegiatan');

        // Create & Delete buttons should be HIDDEN
        $showResponse->assertDontSee('+ Tambah Kegiatan Baru');

        // 2. Can update program
        $this->actingAs($userA)->put(route('perencanaan.program.update', $this->program), [
            'name' => 'Program Resmi Diubah',
        ])->assertRedirect(route('perencanaan.program.show', $this->program));
        $this->assertEquals('Program Resmi Diubah', $this->program->fresh()->name);

        // 3. Can update kegiatan
        $this->actingAs($userA)->put(route('perencanaan.kegiatan.update', $this->kegiatan), [
            'name' => 'Kemah Bakti Jabar Diperbarui',
            'anggaran_usulan' => 25000000,
        ])->assertRedirect(route('perencanaan.program.show', $this->program));
        $this->assertEquals('Kemah Bakti Jabar Diperbarui', $this->kegiatan->fresh()->name);

        // 4. Cannot create program (403) or delete program (403)
        $this->actingAs($userA)->get(route('perencanaan.program.create'))->assertForbidden();
        $this->actingAs($userA)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Baru Ilegal',
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('perencanaan.program.destroy', $this->program))->assertForbidden();

        // 5. Cannot create kegiatan (403) or delete kegiatan (403)
        $this->actingAs($userA)->post(route('perencanaan.kegiatan.store', $this->program), [
            'name' => 'Kegiatan Baru Ilegal',
            'anggaran_usulan' => 1000000,
        ])->assertForbidden();
        $this->actingAs($userA)->delete(route('perencanaan.kegiatan.destroy', $this->kegiatan))->assertForbidden();
    }

    public function test_situasional_kegiatan_has_no_nphd_and_labeled_anggaran(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        // Store situasional kegiatan
        $this->actingAs($admin)->post(route('perencanaan.kegiatan.store', $this->program), [
            'name' => 'Apel Siaga Bencana',
            'is_situasional' => '1',
            'anggaran_usulan' => 12000000,
            'anggaran_nphd' => 10000000, // Even if passed, controller must zero it out
        ])->assertRedirect(route('perencanaan.program.show', $this->program));

        $kegiatan = Kegiatan::where('name', 'Apel Siaga Bencana')->firstOrFail();
        $this->assertTrue($kegiatan->is_situasional);
        $this->assertEquals(0, $kegiatan->anggaran_nphd);

        // In show view, check that badge is rendered and Anggaran is displayed
        $response = $this->actingAs($admin)->get(route('perencanaan.program.show', $this->program));
        $response->assertOk();
        $response->assertSee('Situasional / Kondisional');
        $response->assertSee('Anggaran');
    }

    public function test_user_with_roles_view_only_cannot_create_or_delete_role(): void
    {
        $roleViewRole = Role::create([
            'name' => 'Auditor Roles',
            'slug' => 'auditor-roles',
            'is_system' => false,
        ]);
        $roleViewRole->permissions()->sync(
            Permission::whereIn('slug', ['roles.view'])->pluck('id')
        );

        $user = User::factory()->create();
        $user->roles()->attach($roleViewRole);

        // Can view index
        $response = $this->actingAs($user)->get(route('admin.roles.index'));
        $response->assertOk();
        $response->assertDontSee('+ Tambah Role Baru');

        // Cannot create
        $this->actingAs($user)->get(route('admin.roles.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.roles.store'), [
            'name' => 'Role Baru Tanpa Izin',
        ])->assertForbidden();

        // Cannot delete
        $customRole = Role::create(['name' => 'Test Target', 'slug' => 'test-target']);
        $this->actingAs($user)->delete(route('admin.roles.destroy', $customRole))->assertForbidden();
    }

    public function test_user_with_users_view_only_cannot_create_or_delete_user(): void
    {
        $userViewRole = Role::create([
            'name' => 'Auditor Users',
            'slug' => 'auditor-users',
            'is_system' => false,
        ]);
        $userViewRole->permissions()->sync(
            Permission::whereIn('slug', ['users.view'])->pluck('id')
        );

        $user = User::factory()->create();
        $user->roles()->attach($userViewRole);

        // Can view index
        $response = $this->actingAs($user)->get(route('admin.users.index'));
        $response->assertOk();
        $response->assertDontSee('+ Tambah Pengguna');

        // Cannot create
        $this->actingAs($user)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [
            'name' => 'User Baru Tanpa Izin',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'roles' => [$userViewRole->id],
        ])->assertForbidden();

        // Cannot delete
        $targetUser = User::factory()->create();
        $this->actingAs($user)->delete(route('admin.users.destroy', $targetUser))->assertForbidden();
    }

    public function test_target_output_can_be_created_updated_and_deleted(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        // 1. Create Output
        $this->actingAs($admin)->post(route('perencanaan.output.store', $this->kegiatan), [
            'indikator' => 'Peserta Terdaftar',
            'target' => 150,
            'satuan' => 'Orang',
            'keterangan' => 'Kwarcab se-Jabar',
        ])->assertRedirect(route('perencanaan.program.show', $this->program));

        $output = KegiatanOutput::where('indikator', 'Peserta Terdaftar')->firstOrFail();
        $this->assertEquals(150, $output->target);
        $this->assertEquals('Orang', $output->satuan);

        // View shows the output and buttons
        $response = $this->actingAs($admin)->get(route('perencanaan.program.show', $this->program));
        $response->assertSee('Peserta Terdaftar');
        $response->assertSee('Target: 150 Orang');
        $response->assertSee('Ubah');
        $response->assertSee('Hapus');

        // 2. Update Output
        $this->actingAs($admin)->put(route('perencanaan.output.update', $output), [
            'indikator' => 'Peserta Terdaftar Final',
            'target' => 200,
            'satuan' => 'Peserta',
            'keterangan' => 'Revisi kuota',
        ])->assertRedirect(route('perencanaan.program.show', $this->program));

        $output->refresh();
        $this->assertEquals('Peserta Terdaftar Final', $output->indikator);
        $this->assertEquals(200, $output->target);
        $this->assertEquals('Peserta', $output->satuan);
        $this->assertEquals('Revisi kuota', $output->keterangan);

        // 3. Delete Output
        $this->actingAs($admin)->delete(route('perencanaan.output.destroy', $output))
            ->assertRedirect(route('perencanaan.program.show', $this->program));

        $this->assertDatabaseMissing('kegiatan_outputs', ['id' => $output->id]);
    }
}
