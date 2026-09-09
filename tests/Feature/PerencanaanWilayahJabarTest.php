<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerencanaanWilayahJabarTest extends TestCase
{
    use RefreshDatabase;

    protected User $bidangUser;

    protected Bidang $bidang;

    protected PlanningPeriod $periode;

    protected Program $program;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->bidangUser = User::where('email', 'bidang@pramukajabar.id')->firstOrFail();
        $this->periode = PlanningPeriod::where('name', 'Renja 2026')->firstOrFail();

        $this->bidang = Bidang::firstOrCreate(
            ['code' => 'ORG'],
            ['name' => 'Bidang Organisasi dan Hukum', 'is_active' => true]
        );
        $this->bidangUser->bidangs()->sync([$this->bidang->id]);

        $this->program = Program::create([
            'planning_period_id' => $this->periode->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Wilayah Test',
            'person_in_charge' => 'Kak PIC',
        ]);
    }

    public function test_can_fetch_kabupaten_jawa_barat(): void
    {
        $response = $this->actingAs($this->bidangUser)
            ->getJson(route('perencanaan.wilayah.kabupaten'));

        $response->assertOk();
        $data = $response->json();

        $this->assertCount(27, $data);
        $this->assertContains('Kota Bandung', array_column($data, 'nama'));
        $this->assertContains('Kabupaten Bogor', array_column($data, 'nama'));
    }

    public function test_can_fetch_kecamatan_in_jawa_barat(): void
    {
        // 3273 is Kota Bandung
        $response = $this->actingAs($this->bidangUser)
            ->getJson(route('perencanaan.wilayah.kecamatan', '3273'));

        $response->assertOk();
        $data = $response->json();

        $this->assertNotEmpty($data);
        $this->assertContains('Bandung Wetan', array_column($data, 'nama'));
        $this->assertContains('Coblong', array_column($data, 'nama'));
    }

    public function test_rejects_or_empties_non_jawa_barat_kecamatan(): void
    {
        // 3101 is Kepulauan Seribu (DKI Jakarta)
        $response = $this->actingAs($this->bidangUser)
            ->getJson(route('perencanaan.wilayah.kecamatan', '3101'));

        $response->assertOk();
        $this->assertEmpty($response->json());
    }

    public function test_can_fetch_kelurahan_in_jawa_barat(): void
    {
        // 327309 is Bandung Wetan
        $response = $this->actingAs($this->bidangUser)
            ->getJson(route('perencanaan.wilayah.kelurahan', '327309'));

        $response->assertOk();
        $data = $response->json();

        $this->assertNotEmpty($data);
        $this->assertContains('Cihapit', array_column($data, 'nama'));
        $this->assertContains('Citarum', array_column($data, 'nama'));
    }

    public function test_can_create_kegiatan_with_kabupaten_only(): void
    {
        $response = $this->actingAs($this->bidangUser)
            ->post(route('perencanaan.kegiatan.store', $this->program), [
                'name' => 'Kegiatan Tingkat Kabupaten',
                'bulan_pelaksanaan' => 'Agustus 2026',
                'kabupaten_id' => '3273',
                'kabupaten_nama' => 'Kota Bandung',
                'anggaran_usulan' => 15000000,
                'anggaran_nphd' => 15000000,
            ]);

        $response->assertRedirect(route('perencanaan.program.show', $this->program));

        $this->assertDatabaseHas('kegiatans', [
            'program_id' => $this->program->id,
            'name' => 'Kegiatan Tingkat Kabupaten',
            'kabupaten_id' => '3273',
            'kabupaten_nama' => 'Kota Bandung',
            'tempat' => 'Kota Bandung, Jawa Barat',
        ]);
    }

    public function test_can_create_kegiatan_with_full_detail_kelurahan_and_venue(): void
    {
        $response = $this->actingAs($this->bidangUser)
            ->post(route('perencanaan.kegiatan.store', $this->program), [
                'name' => 'Rapat Kerja Daerah',
                'bulan_pelaksanaan' => 'September 2026',
                'detail_lokasi' => 'Gedung Sate',
                'kabupaten_id' => '3273',
                'kabupaten_nama' => 'Kota Bandung',
                'kecamatan_id' => '327309',
                'kecamatan_nama' => 'Bandung Wetan',
                'kelurahan_id' => '3273091003',
                'kelurahan_nama' => 'Citarum',
                'anggaran_usulan' => 25000000,
                'anggaran_nphd' => 20000000,
            ]);

        $response->assertRedirect(route('perencanaan.program.show', $this->program));

        $this->assertDatabaseHas('kegiatans', [
            'program_id' => $this->program->id,
            'name' => 'Rapat Kerja Daerah',
            'detail_lokasi' => 'Gedung Sate',
            'kabupaten_nama' => 'Kota Bandung',
            'kecamatan_nama' => 'Bandung Wetan',
            'kelurahan_nama' => 'Citarum',
            'tempat' => 'Gedung Sate, Kel. Citarum, Kec. Bandung Wetan, Kota Bandung, Jawa Barat',
        ]);
    }

    public function test_can_update_kegiatan_wilayah(): void
    {
        $kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Kemah Bersama',
            'anggaran_usulan' => 10000000,
            'anggaran_nphd' => 10000000,
            'tempat' => 'Tempat Lama',
        ]);

        $response = $this->actingAs($this->bidangUser)
            ->put(route('perencanaan.kegiatan.update', $kegiatan), [
                'name' => 'Kemah Bersama Update',
                'detail_lokasi' => 'Buper Kiarapayung',
                'kabupaten_id' => '3211',
                'kabupaten_nama' => 'Kabupaten Sumedang',
                'kecamatan_id' => '321115',
                'kecamatan_nama' => 'Sukasari',
                'kelurahan_id' => '3211152001',
                'kelurahan_nama' => 'Sindangsari',
                'anggaran_usulan' => 12000000,
                'anggaran_nphd' => 10000000,
            ]);

        $response->assertRedirect(route('perencanaan.program.show', $this->program));

        $kegiatan->refresh();
        $this->assertEquals('Kabupaten Sumedang', $kegiatan->kabupaten_nama);
        $this->assertEquals('Buper Kiarapayung, Kel. Sindangsari, Kec. Sukasari, Kabupaten Sumedang, Jawa Barat', $kegiatan->tempat);
    }
}
