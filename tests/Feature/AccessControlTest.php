<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::where('email', 'renbang@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Staf Bidang Renbang');
    }

    public function test_user_with_perencanaan_permission_can_access_perencanaan_dashboard(): void
    {
        $renbangUser = User::where('email', 'renbang@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($renbangUser)->get(route('perencanaan.dashboard'));

        $response->assertOk();
        $response->assertSee('Ringkasan Perencanaan Per Bidang');
    }

    public function test_bidang_user_cannot_access_periode_management(): void
    {
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($bidangUser)->get(route('perencanaan.periode.index'));

        $response->assertForbidden();
    }

    public function test_bidang_user_cannot_access_bidang_management(): void
    {
        $bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();

        $response = $this->actingAs($bidangUser)->get(route('perencanaan.bidang.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_all_modules(): void
    {
        $admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('perencanaan.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('perencanaan.periode.index'))->assertOk();
        $this->actingAs($admin)->get(route('perencanaan.bidang.index'))->assertOk();
        $this->actingAs($admin)->get(route('perencanaan.program.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }
}
