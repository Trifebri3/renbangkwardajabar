<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PerencanaanSlugTokenTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $this->bidang = Bidang::create([
            'name' => 'Bidang Binawasa',
            'code' => 'BW',
            'is_active' => true,
        ]);

        $this->periode = PlanningPeriod::create([
            'name' => 'Renja 2026',
            'start_year' => 2026,
            'end_year' => 2026,
            'is_active' => true,
        ]);
    }

    public function test_program_automatically_receives_slug_with_hash_token(): void
    {
        $program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Pelatihan Tingkat Lanjutan Pembina Penegak',
        ]);

        $this->assertNotEmpty($program->slug);
        $this->assertStringContainsString('pelatihan-tingkat-lanjutan-pembina-penegak', $program->slug);
        // Ensure slug ends with hyphen and 6-char token
        $this->assertMatchesRegularExpression('/-[a-z0-9]{6}$/', $program->slug);
    }

    public function test_accessing_program_by_numerical_id_redirects_to_canonical_slug_url(): void
    {
        $program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Kursus Pelatih Pembina Tingkat Dasar',
        ]);

        // Access via numerical ID: /perencanaan/program/{id}
        $response = $this->actingAs($this->admin)->get("/perencanaan/program/{$program->id}");

        // Must redirect 301 to the canonical slug URL
        $response->assertStatus(301);
        $response->assertRedirect(route('perencanaan.program.show', $program));
        $this->assertStringContainsString("/perencanaan/program/{$program->slug}", $response->headers->get('Location'));
    }

    public function test_accessing_program_by_slug_returns_ok(): void
    {
        $program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Gladi Pemimpin Satuan Penegak',
        ]);

        $response = $this->actingAs($this->admin)->get("/perencanaan/program/{$program->slug}");

        $response->assertOk();
        $response->assertSee('Gladi Pemimpin Satuan Penegak');
    }

    public function test_kegiatan_automatically_receives_slug_with_hash_token_and_resolves(): void
    {
        $program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Induk',
        ]);

        $kegiatan = Kegiatan::create([
            'program_id' => $program->id,
            'name' => 'Kemah Bersama Daerah 2026',
            'anggaran_usulan' => 15000000,
        ]);

        $this->assertNotEmpty($kegiatan->slug);
        $this->assertStringContainsString('kemah-bersama-daerah-2026', $kegiatan->slug);
        $this->assertMatchesRegularExpression('/-[a-z0-9]{6}$/', $kegiatan->slug);

        // Update using slug
        $this->actingAs($this->admin)->put("/perencanaan/kegiatan/{$kegiatan->slug}", [
            'name' => 'Kemah Bersama Daerah 2026 Revisi',
            'anggaran_usulan' => 20000000,
        ])->assertRedirect(route('perencanaan.program.show', $program));

        $kegiatan->refresh();
        $this->assertEquals('Kemah Bersama Daerah 2026 Revisi', $kegiatan->name);
        $this->assertEquals(20000000, $kegiatan->anggaran_usulan);
    }

    public function test_null_slug_model_self_heals_and_generates_route_without_exception(): void
    {
        // Manually create program with raw DB query having null slug
        $progId = DB::table('programs')->insertGetId([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Tanpa Slug Awal',
            'slug' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $prog = Program::find($progId);
        $this->assertNotNull($prog);

        // Generating route must not throw UrlGenerationException
        $url = route('perencanaan.program.show', $prog);
        $this->assertNotEmpty($url);

        // Accessing show route should work
        $res = $this->actingAs($this->admin)->get($url);
        $res->assertOk();
    }
}
