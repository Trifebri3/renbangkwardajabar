<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_admin_can_view_roles_index(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.roles.index'));

        $response->assertOk();
        $response->assertSee('Role &amp; Hak Akses', false);
        $response->assertSee('Administrator');
    }

    public function test_admin_can_create_custom_role_with_arbitrary_name_and_permissions(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $perm1 = Permission::where('slug', 'perencanaan.view')->firstOrFail();
        $perm2 = Permission::where('slug', 'perencanaan.program.edit')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.roles.store'), [
            'name' => 'Koordinator Wilayah 1 Jawa Barat',
            'description' => 'Role kustom untuk koordinator wilayah',
            'permissions' => [$perm1->id, $perm2->id],
        ]);

        $response->assertRedirect(route('admin.roles.index'));

        $role = Role::where('name', 'Koordinator Wilayah 1 Jawa Barat')->first();
        $this->assertNotNull($role);
        $this->assertTrue($role->hasPermission('perencanaan.view'));
        $this->assertTrue($role->hasPermission('perencanaan.program.edit'));
        $this->assertFalse($role->hasPermission('roles.view'));
    }

    public function test_admin_can_update_role_and_permissions(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $role = Role::create([
            'name' => 'Auditor Sementara',
            'slug' => 'auditor-sementara',
            'description' => 'Untuk audit',
            'is_system' => false,
        ]);

        $perm = Permission::where('slug', 'perencanaan.bidang.edit')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.roles.update', $role), [
            'name' => 'Auditor Utama Kwarda',
            'description' => 'Auditor internal resmi',
            'permissions' => [$perm->id],
        ]);

        $response->assertRedirect(route('admin.roles.index'));

        $role->refresh();
        $this->assertEquals('Auditor Utama Kwarda', $role->name);
        $this->assertTrue($role->hasPermission('perencanaan.bidang.edit'));
    }

    public function test_system_admin_role_cannot_be_deleted(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->delete(route('admin.roles.destroy', $adminRole));

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', ['id' => $adminRole->id]);
    }

    public function test_non_admin_cannot_access_roles_management(): void
    {
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($bidangUser)->get(route('admin.roles.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_edit_role_page(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $role = Role::firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.roles.edit', $role));

        $response->assertOk();
        $response->assertViewHas('currentPermissionIds');
        $response->assertSee($role->name);
    }
}
