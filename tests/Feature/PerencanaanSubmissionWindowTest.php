<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerencanaanSubmissionWindowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $renbang;

    protected User $bidangUser;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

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
    }

    public function test_admin_and_renbang_can_toggle_submission_window(): void
    {
        // Initially submission is open (true)
        $this->assertTrue($this->periode->fresh()->isSubmissionOpen());

        // Renbang toggles submission window to closed
        $response = $this->actingAs($this->renbang)->patch(route('perencanaan.periode.toggle-submission', $this->periode));
        $response->assertRedirect();
        $this->assertFalse($this->periode->fresh()->isSubmissionOpen());

        // Admin toggles submission window back to open
        $response2 = $this->actingAs($this->admin)->patch(route('perencanaan.periode.toggle-submission', $this->periode));
        $response2->assertRedirect();
        $this->assertTrue($this->periode->fresh()->isSubmissionOpen());
    }

    public function test_bidang_user_cannot_toggle_submission_window(): void
    {
        $response = $this->actingAs($this->bidangUser)->patch(route('perencanaan.periode.toggle-submission', $this->periode));
        $response->assertForbidden();
    }

    public function test_bidang_user_can_create_program_when_submission_is_open(): void
    {
        $this->periode->update(['is_submission_open' => true]);

        // Can access create form
        $createRes = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.create', ['period_id' => $this->periode->id]));
        $createRes->assertOk();

        // Can store program
        $storeRes = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Saat Jendela Dibuka',
            'person_in_charge' => 'Kak Penanggung Jawab',
        ]);
        $storeRes->assertRedirect();

        $this->assertDatabaseHas('programs', [
            'name' => 'Program Saat Jendela Dibuka',
            'planning_period_id' => $this->periode->id,
        ]);
    }

    public function test_bidang_user_is_blocked_from_creating_program_when_submission_is_closed(): void
    {
        $this->periode->update([
            'is_submission_open' => false,
            'submission_notes' => 'Pengajuan program Renja 2026 telah ditutup pada 31 Desember.',
        ]);

        // Attempting to access create form should be redirected to index with error flash
        $createRes = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.create', ['period_id' => $this->periode->id]));
        $createRes->assertRedirect(route('perencanaan.program.index'));
        $createRes->assertSessionHas('error');

        // Attempting to post new program should be redirected with error flash and not saved
        $storeRes = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Yang Seharusnya Ditolak',
        ]);
        $storeRes->assertRedirect(route('perencanaan.program.index'));
        $storeRes->assertSessionHas('error');

        $this->assertDatabaseMissing('programs', [
            'name' => 'Program Yang Seharusnya Ditolak',
        ]);
    }

    public function test_admin_and_renbang_can_override_closed_submission_window(): void
    {
        $this->periode->update(['is_submission_open' => false]);

        // Admin can still access create form
        $createRes = $this->actingAs($this->admin)->get(route('perencanaan.program.create', ['period_id' => $this->periode->id]));
        $createRes->assertOk();

        // Renbang can still store program
        $storeRes = $this->actingAs($this->renbang)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Khusus Dibuat Renbang Saat Ditutup',
        ]);
        $storeRes->assertRedirect();

        $this->assertDatabaseHas('programs', [
            'name' => 'Program Khusus Dibuat Renbang Saat Ditutup',
        ]);
    }
}
