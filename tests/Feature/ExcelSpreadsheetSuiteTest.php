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
use Tests\TestCase;

class ExcelSpreadsheetSuiteTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected PlanningPeriod $periode;

    protected Bidang $bidang;

    protected Program $program;

    protected Kegiatan $kegiatan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleAndPermissionSeeder::class);

        $this->admin = User::where('email', 'admin@pramukajabar.id')->firstOrFail();

        $this->periode = PlanningPeriod::firstOrCreate(
            ['name' => 'Renja 2026'],
            [
                'year' => 2026,
                'is_active' => true,
                'status' => 'open',
            ]
        );

        $this->bidang = Bidang::firstOrCreate(
            ['code' => 'ORG'],
            ['name' => 'Bidang Organisasi dan Hukum', 'is_active' => true]
        );

        $this->program = Program::firstOrCreate(
            [
                'planning_period_id' => $this->periode->id,
                'bidang_id' => $this->bidang->id,
                'name' => 'Program Pengembangan Kepemimpinan',
            ],
            [
                'code' => 'PRG-01',
                'target' => 'Meningkatkan kapasitas pengurus',
                'indikator' => 'Jumlah kader aktif',
                'prioritas' => 'tinggi',
            ]
        );

        $this->kegiatan = Kegiatan::firstOrCreate(
            [
                'program_id' => $this->program->id,
                'name' => 'Rapat Kerja Daerah Jabar',
            ],
            [
                'bulan_pelaksanaan' => 'Maret 2026',
                'tempat' => 'Kota Bandung',
                'kabupaten_id' => '32.73',
                'target_peserta' => 150,
                'anggaran_usulan' => 75000000,
                'anggaran_nphd' => 50000000,
                'keterangan_anggaran' => 'Hibah NPHD dan Kas',
            ]
        );
    }

    public function test_program_template_download(): void
    {
        $response = $this->actingAs($this->admin)->get(route('perencanaan.program.template'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Template_Input_Program_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_program_export_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('perencanaan.program.export-excel'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Rekap_Program_Perencanaan_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_program_import_excel_csv(): void
    {
        $csvContent = "Nama Program,Bidang,Tahun Anggaran,Penanggung Jawab,Deskripsi Program,Status\n";
        $csvContent .= "\"Program Tata Kelola Organisasi Terpadu\",\"Bidang Organisasi dan Hukum\",\"2026\",\"Kak Admin\",\"SOP Terlaksana\",\"submitted\"\n";

        $file = UploadedFile::fake()->createWithContent('program_import.csv', $csvContent);

        $response = $this->actingAs($this->admin)->post(route('perencanaan.program.import-excel'), [
            'file' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('programs', [
            'name' => 'Program Tata Kelola Organisasi Terpadu',
            'bidang_id' => $this->bidang->id,
        ]);
    }

    public function test_kegiatan_template_download(): void
    {
        $response = $this->actingAs($this->admin)->get(route('perencanaan.kegiatan.template'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Template_Input_Kegiatan_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_kegiatan_export_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('perencanaan.kegiatan.export-excel', [
            'program_id' => $this->program->id,
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Rincian_Kegiatan_Program', (string) $response->headers->get('content-disposition'));
    }

    public function test_kegiatan_import_excel_csv(): void
    {
        $csvContent = "Program,Nama Kegiatan,Bulan Pelaksanaan,Kabupaten/Kota,Tempat/Lokasi,Target Peserta,Anggaran Usulan,Anggaran NPHD,Keterangan Anggaran,Indikator Output,Target Output,Satuan Output\n";
        $csvContent .= "\"{$this->program->name}\",\"Bimtek Penyusunan Renja Digital\",\"April 2026\",\"Kota Bandung\",\"Gedung Pramuka\",\"60\",\"45000000\",\"30000000\",\"NPHD\",\"Dokumen Renja\",\"1\",\"Buku\"\n";

        $file = UploadedFile::fake()->createWithContent('kegiatan_import.csv', $csvContent);

        $response = $this->actingAs($this->admin)->post(route('perencanaan.kegiatan.import-excel'), [
            'program_id' => $this->program->id,
            'file' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('kegiatans', [
            'program_id' => $this->program->id,
            'name' => 'Bimtek Penyusunan Renja Digital',
            'target_peserta' => 60,
            'anggaran_usulan' => 45000000,
        ]);
    }

    public function test_rekap_export_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('perencanaan.rekap.export-excel'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Rekapitulasi_Perencanaan_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_monev_template_download(): void
    {
        $response = $this->actingAs($this->admin)->get(route('monev.template'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Template_Pelaporan_Monev_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_monev_export_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('monev.export-excel'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=utf-8');
        $this->assertStringContainsString('Rekapitulasi_Monev_Realisasi_Kwarda_Jabar', (string) $response->headers->get('content-disposition'));
    }

    public function test_monev_import_excel_csv(): void
    {
        $csvContent = "ID Kegiatan,Nama Kegiatan,Tanggal Mulai,Tanggal Selesai,Waktu Pelaksanaan,Tempat Realisasi,Realisasi Anggaran,Sumber Anggaran,Realisasi Peserta,Deskripsi Hasil,Kendala,Solusi\n";
        $csvContent .= "\"{$this->kegiatan->id}\",\"{$this->kegiatan->name}\",\"2026-03-10\",\"2026-03-12\",\"10-12 Maret 2026\",\"Gedung Pramuka Bandung\",\"48000000\",\"NPHD\",\"145\",\"Kegiatan berjalan lancar dan sukses\",\"Tidak ada\",\"Tingkatkan kehadiran\"\n";

        $file = UploadedFile::fake()->createWithContent('monev_import.csv', $csvContent);

        $response = $this->actingAs($this->admin)->post(route('monev.import-excel'), [
            'file' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('kegiatan_laporans', [
            'kegiatan_id' => $this->kegiatan->id,
            'realisasi_peserta' => 145,
            'realisasi_anggaran' => 48000000,
        ]);
    }
}
