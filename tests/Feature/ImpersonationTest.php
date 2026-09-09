<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpersonationTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected User $bidangUser;

    protected User $regularUser;

    protected Bidang $bidangA;

    protected Bidang $bidangB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);

        $this->adminUser = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $this->bidangA = Bidang::firstOrCreate(
            ['code' => 'BM'],
            ['name' => 'Bidang Binamuda', 'is_active' => true]
        );

        $this->bidangB = Bidang::firstOrCreate(
            ['code' => 'BW'],
            ['name' => 'Bidang Binawasa', 'is_active' => true]
        );

        $bidangRole = Role::where('slug', 'pengurus-bidang')->firstOrFail();

        $this->bidangUser = User::factory()->create([
            'name' => 'Pengurus Binamuda User',
            'email' => 'binamuda.test@pramukajabar.id',
        ]);
        $this->bidangUser->roles()->attach($bidangRole);
        $this->bidangUser->bidangs()->attach($this->bidangA);

        $this->regularUser = User::factory()->create([
            'name' => 'Pengguna Biasa',
            'email' => 'regular@pramukajabar.id',
        ]);
        $this->regularUser->roles()->attach($bidangRole);
        $this->regularUser->bidangs()->attach($this->bidangB);
    }

    public function test_admin_can_impersonate_bidang_user(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.impersonate', $this->bidangUser));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->bidangUser);
        $this->assertEquals($this->adminUser->id, session('impersonator_id'));

        // Impersonated user can only access Bidang A, not Bidang B
        $this->assertTrue(auth()->user()->canAccessBidang($this->bidangA->id));
        $this->assertFalse(auth()->user()->canAccessBidang($this->bidangB->id));
    }

    public function test_non_admin_cannot_impersonate_others(): void
    {
        $response = $this->actingAs($this->regularUser)
            ->post(route('admin.impersonate', $this->bidangUser));

        $response->assertForbidden();
        $this->assertAuthenticatedAs($this->regularUser);
        $this->assertFalse(session()->has('impersonator_id'));
    }

    public function test_user_can_leave_impersonation_session(): void
    {
        // Start impersonation
        $this->actingAs($this->adminUser)
            ->post(route('admin.impersonate', $this->bidangUser));

        $this->assertAuthenticatedAs($this->bidangUser);
        $this->assertTrue(session()->has('impersonator_id'));

        // Leave impersonation
        $response = $this->post(route('admin.impersonate.leave'));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertAuthenticatedAs($this->adminUser);
        $this->assertFalse(session()->has('impersonator_id'));
    }

    public function test_users_index_displays_bidang_and_impersonate_button(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Bidang Penugasan');
        $response->assertSee('Impersonate');
        $response->assertSee($this->bidangUser->name);
        $response->assertSee($this->bidangA->name);
    }
}
