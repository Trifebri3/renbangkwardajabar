<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_admin_can_view_users_list(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Daftar Pengguna');
        $response->assertSee('admin@pramukajabar.id');
    }

    public function test_admin_can_create_user_and_assign_roles_and_bidang(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $role = Role::where('slug', 'pengurus-bidang')->firstOrFail();
        $bidang = Bidang::firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@pramukajabar.id',
            'password' => 'Password123!',
            'roles' => [$role->id],
            'bidangs' => [$bidang->id],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'budi@pramukajabar.id')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('pengurus-bidang'));
        $this->assertTrue($user->hasPermission('perencanaan.view'));
        $this->assertTrue($user->canAccessBidang($bidang));
    }

    public function test_admin_can_update_user(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();
        $user = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();
        $newRole = Role::where('slug', 'pimpinan-kwarda')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Pengurus Bidang Diperbarui',
            'email' => 'bidang_baru@pramukajabar.id',
            'roles' => [$newRole->id],
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user->refresh();
        $this->assertEquals('Pengurus Bidang Diperbarui', $user->name);
        $this->assertTrue($user->hasRole('pimpinan-kwarda'));
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
