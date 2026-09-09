<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerencanaanTorProposalTest extends TestCase
{
    use RefreshDatabase;

    protected User $bidangUser;

    protected User $otherBidangUser;

    protected Bidang $bidangBinamuda;

    protected Bidang $bidangOrgakum;

    protected PlanningPeriod $period;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        Storage::fake('public');

        $this->bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();
        $this->otherBidangUser = User::factory()->create();
        $this->otherBidangUser->assignRole('pengurus-bidang');

        $this->bidangBinamuda = Bidang::where('code', 'BM')->firstOrFail();
        $this->bidangOrgakum = Bidang::where('code', 'ORG')->firstOrFail();
        $this->period = PlanningPeriod::where('is_active', true)->firstOrFail();

        $this->bidangUser->bidangs()->sync([$this->bidangBinamuda->id]);
        $this->otherBidangUser->bidangs()->sync([$this->bidangOrgakum->id]);
    }

    public function test_program_can_be_created_without_tor_as_it_is_optional(): void
    {
        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangBinamuda->id,
            'name' => 'Program Tanpa TOR',
            'person_in_charge' => 'Kak Pembina',
        ]);

        $program = Program::where('name', 'Program Tanpa TOR')->first();
        $this->assertNotNull($program);
        $this->assertNull($program->tor_file);
        $this->assertNull($program->tor_original_name);
        $this->assertFalse($program->hasTor());
        $response->assertRedirect(route('perencanaan.program.show', $program));
    }

    public function test_program_can_be_created_with_optional_tor_file(): void
    {
        $file = UploadedFile::fake()->create('Proposal_Kerja_2026.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangBinamuda->id,
            'name' => 'Program Dengan TOR',
            'person_in_charge' => 'Kak Pembina',
            'tor_file' => $file,
        ]);

        $program = Program::where('name', 'Program Dengan TOR')->firstOrFail();
        $this->assertNotNull($program->tor_file);
        $this->assertEquals('Proposal_Kerja_2026.pdf', $program->tor_original_name);
        $this->assertTrue($program->hasTor());

        Storage::disk('public')->assertExists($program->tor_file);
        $response->assertRedirect(route('perencanaan.program.show', $program));
    }

    public function test_program_tor_can_be_downloaded_and_is_isolated_per_bidang(): void
    {
        $file = UploadedFile::fake()->create('TOR_Binamuda.docx', 500, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $this->actingAs($this->bidangUser)->post(route('perencanaan.program.store'), [
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangBinamuda->id,
            'name' => 'Program Unduh TOR',
            'tor_file' => $file,
        ]);

        $program = Program::where('name', 'Program Unduh TOR')->firstOrFail();

        // Own bidang can download
        $downloadResponse = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.tor.download', $program));
        $downloadResponse->assertOk();

        // Foreign bidang user cannot download
        $forbiddenResponse = $this->actingAs($this->otherBidangUser)->get(route('perencanaan.program.tor.download', $program));
        $forbiddenResponse->assertForbidden();
    }

    public function test_program_tor_can_be_deleted_via_update(): void
    {
        $file = UploadedFile::fake()->create('Proposal_Awal.pdf', 300, 'application/pdf');

        $program = Program::create([
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidangBinamuda->id,
            'name' => 'Program Uji Hapus TOR',
            'tor_file' => $file->store('tor_documents/programs', 'public'),
            'tor_original_name' => 'Proposal_Awal.pdf',
        ]);

        $this->assertTrue($program->hasTor());
        Storage::disk('public')->assertExists($program->tor_file);

        // Delete TOR
        $this->actingAs($this->bidangUser)->put(route('perencanaan.program.update', $program), [
            'name' => 'Program Uji Hapus TOR',
            'delete_tor' => '1',
        ]);

        $program->refresh();
        $this->assertFalse($program->hasTor());
        $this->assertNull($program->tor_file);
    }

    public function test_kegiatan_can_be_created_with_and_without_optional_tor(): void
    {
        $program = Program::where('bidang_id', $this->bidangBinamuda->id)->firstOrFail();

        // 1. Kegiatan without TOR
        $resp1 = $this->actingAs($this->bidangUser)->post(route('perencanaan.kegiatan.store', $program), [
            'name' => 'Kegiatan Tanpa TOR',
            'anggaran_usulan' => 10000000,
        ]);
        $resp1->assertRedirect(route('perencanaan.program.show', $program));

        $keg1 = Kegiatan::where('name', 'Kegiatan Tanpa TOR')->firstOrFail();
        $this->assertFalse($keg1->hasTor());

        // 2. Kegiatan with TOR
        $kegFile = UploadedFile::fake()->create('TOR_Kegiatan_Lomba.pdf', 800, 'application/pdf');
        $resp2 = $this->actingAs($this->bidangUser)->post(route('perencanaan.kegiatan.store', $program), [
            'name' => 'Kegiatan Dengan TOR',
            'anggaran_usulan' => 25000000,
            'tor_file' => $kegFile,
        ]);
        $resp2->assertRedirect(route('perencanaan.program.show', $program));

        $keg2 = Kegiatan::where('name', 'Kegiatan Dengan TOR')->firstOrFail();
        $this->assertTrue($keg2->hasTor());
        $this->assertEquals('TOR_Kegiatan_Lomba.pdf', $keg2->tor_original_name);
        Storage::disk('public')->assertExists($keg2->tor_file);

        // Download kegiatan TOR
        $dl = $this->actingAs($this->bidangUser)->get(route('perencanaan.kegiatan.tor.download', $keg2));
        $dl->assertOk();

        // Foreign bidang user forbidden
        $forbidden = $this->actingAs($this->otherBidangUser)->get(route('perencanaan.kegiatan.tor.download', $keg2));
        $forbidden->assertForbidden();
    }

    public function test_kegiatan_can_be_marked_as_situasional_and_kondisional(): void
    {
        $program = Program::where('bidang_id', $this->bidangBinamuda->id)->firstOrFail();

        $response = $this->actingAs($this->bidangUser)->post(route('perencanaan.kegiatan.store', $program), [
            'name' => 'Bantuan Pramuka Peduli Bencana',
            'is_situasional' => '1',
            'anggaran_usulan' => 15000000,
            'anggaran_nphd' => 10000000,
        ]);

        $response->assertRedirect(route('perencanaan.program.show', $program));

        $kegiatan = Kegiatan::where('name', 'Bantuan Pramuka Peduli Bencana')->firstOrFail();
        $this->assertTrue($kegiatan->is_situasional);
        $this->assertEquals(0, $kegiatan->anggaran_nphd);

        // Verify page renders the badge / mark
        $showResponse = $this->actingAs($this->bidangUser)->get(route('perencanaan.program.show', $program));
        $showResponse->assertOk();
        $showResponse->assertSee('Situasional / Kondisional');
    }

    public function test_kegiatan_situasional_status_can_be_updated(): void
    {
        $program = Program::where('bidang_id', $this->bidangBinamuda->id)->firstOrFail();

        $kegiatan = Kegiatan::create([
            'program_id' => $program->id,
            'name' => 'Kegiatan Rutin Tahunan',
            'is_situasional' => false,
            'anggaran_usulan' => 5000000,
            'anggaran_nphd' => 5000000,
        ]);

        $this->assertFalse($kegiatan->is_situasional);

        // Update to situasional (NPHD should become 0)
        $this->actingAs($this->bidangUser)->put(route('perencanaan.kegiatan.update', $kegiatan), [
            'name' => 'Kegiatan Rutin Tahunan',
            'is_situasional' => '1',
            'anggaran_usulan' => 5000000,
            'anggaran_nphd' => 5000000,
        ]);

        $kegiatan->refresh();
        $this->assertTrue($kegiatan->is_situasional);
        $this->assertEquals(0, $kegiatan->anggaran_nphd);
    }
}
