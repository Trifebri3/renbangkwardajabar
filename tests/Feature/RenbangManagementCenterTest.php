<?php

namespace Tests\Feature;

use App\Models\AiSetting;
use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\KegiatanLaporan;
use App\Models\PlanningPeriod;
use App\Models\Program;
use App\Models\RenbangCustomDashboard;
use App\Models\RenbangDataset;
use App\Models\RenbangEvaluation;
use App\Models\RenbangReport;
use App\Models\RenbangRoadmap;
use App\Models\RenbangTemplate;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RenbangManagementCenterTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Bidang $bidang;

    protected PlanningPeriod $period;

    protected Program $program;

    protected Kegiatan $kegiatan;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        $this->admin = User::factory()->create(['email' => 'renbang-admin@test.com']);
        $this->admin->roles()->syncWithoutDetaching([$adminRole->id]);

        $this->bidang = Bidang::create([
            'name' => 'Bidang Binamuda',
            'code' => 'BM',
            'is_active' => true,
        ]);

        $this->period = PlanningPeriod::create([
            'name' => 'Renja 2026',
            'start_year' => 2026,
            'end_year' => 2026,
            'is_active' => true,
            'is_submission_open' => true,
            'is_nphd_fiksasi_phase' => true,
            'is_target_fiksasi_phase' => true,
            'is_monev_open' => true,
        ]);

        $this->program = Program::create([
            'planning_period_id' => $this->period->id,
            'bidang_id' => $this->bidang->id,
            'name' => 'Program Pembinaan Pramuka Unggul',
            'person_in_charge' => 'Waka Binamuda',
            'status' => 'disetujui',
        ]);

        $this->kegiatan = Kegiatan::create([
            'program_id' => $this->program->id,
            'name' => 'Jambore Daerah Jawa Barat 2026',
            'rencana_pelaksanaan' => 'Juli 2026',
            'bulan_pelaksanaan' => 'Juli 2026',
            'tempat' => 'Buper Kiara Payung',
            'kabupaten_nama' => 'Kabupaten Sumedang',
            'target_peserta' => 1000,
            'anggaran_usulan' => 250000000,
            'anggaran_nphd' => 220000000,
            'is_situasional' => false,
        ]);

        KegiatanLaporan::create([
            'kegiatan_id' => $this->kegiatan->id,
            'user_id' => $this->admin->id,
            'status' => 'terlaksana',
            'realisasi_anggaran' => 205000000,
            'realisasi_peserta' => 980,
            'deskripsi_hasil' => 'Jambore terlaksana dengan sangat baik.',
            'reported_at' => now(),
        ]);
    }

    public function test_guest_is_redirected_from_renbang_workspace(): void
    {
        $this->get(route('renbang.monitoring.index'))->assertRedirect(route('login'));
        $this->get(route('renbang.perencanaan.index'))->assertRedirect(route('login'));
        $this->get(route('renbang.evaluasi.index'))->assertRedirect(route('login'));
    }

    public function test_workspace_navigation_has_three_main_menus_and_monitoring_detail_works(): void
    {
        $res = $this->actingAs($this->admin)->get(route('renbang.monitoring.index'));

        $res->assertOk();
        $res->assertSee('RENBANG Center');
        $res->assertSee('MONITORING');
        $res->assertSee('PERENCANAAN');
        $res->assertSee('EVALUASI &amp; LAPORAN', false);
        $res->assertSee('Kembali ke Aplikasi Utama');
        $res->assertSee('Jambore Daerah Jawa Barat 2026');

        // Detail Monitoring Program & Kegiatan
        $this->actingAs($this->admin)
            ->get(route('renbang.monitoring.program.show', $this->program))
            ->assertOk()
            ->assertSee('Program Pembinaan Pramuka Unggul');

        $this->actingAs($this->admin)
            ->get(route('renbang.monitoring.kegiatan.show', $this->kegiatan))
            ->assertOk()
            ->assertSee('Jambore Daerah Jawa Barat 2026');

        // Tambah Catatan Monitoring & Audit Trail
        $this->actingAs($this->admin)
            ->post(route('renbang.monitoring.notes.store'), [
                'program_id' => $this->program->id,
                'kegiatan_id' => $this->kegiatan->id,
                'status_keterlambatan' => 'tepat_waktu',
                'progres_persen' => 95,
                'catatan' => 'Pelaksanaan berjalan sesuai jadwal.',
                'tindak_lanjut' => 'Finalisasi dokumen LPJ.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('renbang_monitoring_notes', [
            'kegiatan_id' => $this->kegiatan->id,
            'progres_persen' => 95,
        ]);

        $this->assertDatabaseHas('renbang_audit_logs', [
            'action' => 'monitoring_note_added',
        ]);
    }

    public function test_perencanaan_budget_items_and_roadmap_studio_lifecycle_with_pdf_and_docx(): void
    {
        $this->actingAs($this->admin)
            ->get(route('renbang.perencanaan.index'))
            ->assertOk()
            ->assertSee('Perencanaan &amp; Roadmap Strategis', false);

        // Tambah Komponen Anggaran (auto-calculate total_anggaran)
        $this->actingAs($this->admin)
            ->post(route('renbang.perencanaan.budget.store'), [
                'kegiatan_id' => $this->kegiatan->id,
                'komponen' => 'Konsumsi Peserta',
                'volume' => 1000,
                'satuan' => 'Orang',
                'harga_satuan' => 50000,
                'kategori_belanja' => 'Konsumsi & Akomodasi',
                'sumber_pendanaan' => 'Hibah NPHD Pemprov Jabar',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('renbang_budget_items', [
            'komponen' => 'Konsumsi Peserta',
            'total_anggaran' => 50000000.00,
        ]);

        // Buat Roadmap Baru
        $this->actingAs($this->admin)
            ->post(route('renbang.roadmaps.store'), [
                'title' => 'Roadmap Strategis Kwarda 2026-2030',
                'subtitle' => 'Peta Jalan Pembinaan',
                'template_type' => 'Strategic Roadmap',
                'planning_period_id' => $this->period->id,
                'start_year' => 2026,
                'end_year' => 2030,
                'auto_populate_programs' => 1,
            ])
            ->assertRedirect();

        $roadmap = RenbangRoadmap::firstOrFail();
        $this->assertGreaterThanOrEqual(1, $roadmap->items()->count());

        // Tambah Milestone
        $this->actingAs($this->admin)
            ->post(route('renbang.roadmaps.items.store', $roadmap), [
                'phase' => 'Fase 2 — Akselerasi',
                'year' => 2027,
                'quarter' => 'Q2',
                'strategic_program' => 'Digitalisasi Gugus Depan',
                'milestone' => 'Peluncuran Portal Data Kwarcab',
                'indicator' => 'Jumlah Kwarcab Terintegrasi',
                'target_value' => '27 Kwarcab',
                'pic' => 'Tim RENBANG',
                'priority' => 'tinggi',
                'status' => 'berjalan',
                'progress_percent' => 40,
            ])
            ->assertRedirect();

        // Update Layout & Save Template
        $this->actingAs($this->admin)
            ->put(route('renbang.roadmaps.layout.update', $roadmap), [
                'title' => 'Roadmap Strategis Kwarda 2026-2030 Final',
                'subtitle' => 'Versi Layout Kustom',
                'orientation' => 'landscape',
                'paper_size' => 'a4',
                'primary_color' => '#0F172A',
                'secondary_color' => '#0D9488',
                'show_page_numbers' => 1,
                'save_as_template' => 1,
                'template_name' => 'Template Roadmap Kwarda Custom',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('renbang_templates', [
            'name' => 'Template Roadmap Kwarda Custom',
            'type' => 'roadmap',
        ]);

        // Approve, Preview, Export PDF & Export DOCX
        $this->actingAs($this->admin)->post(route('renbang.roadmaps.approve', $roadmap))->assertRedirect();
        $this->assertSame('approved', $roadmap->fresh()->status);

        $this->actingAs($this->admin)->get(route('renbang.roadmaps.preview', $roadmap))->assertOk();

        $pdfRes = $this->actingAs($this->admin)->get(route('renbang.roadmaps.export-pdf', $roadmap));
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $pdfRes->getContent());

        $docxRes = $this->actingAs($this->admin)->get(route('renbang.roadmaps.export-docx', $roadmap));
        $docxRes->assertOk();
        $this->assertStringContainsString('wordprocessingml.document', (string) $docxRes->headers->get('Content-Type'));
    }

    public function test_dataset_upload_cleaning_versioning_analytics_and_custom_dashboard(): void
    {
        // Upload CSV dengan 1 duplikat dan 1 missing value
        $csvContent = "Kabupaten,Peserta,Anggaran\n"
            ."Kota Bandung,300,Rp 50.000.000\n"
            ."Kabupaten Garut,450,Rp 75.000.000\n"
            ."Kota Bekasi,,Rp 40.000.000\n"
            ."Kota Bandung,300,Rp 50.000.000\n"
            ."Kabupaten Sumedang,600,Rp 90.000.000\n";

        $file = UploadedFile::fake()->createWithContent('realisasi_jabar.csv', $csvContent);

        $this->actingAs($this->admin)
            ->post(route('renbang.datasets.store'), [
                'name' => 'Dataset Realisasi Jabar 2026',
                'category' => 'Kinerja & Anggaran',
                'access_level' => 'internal',
                'input_mode' => 'upload',
                'data_file' => $file,
            ])
            ->assertRedirect();

        $dataset = RenbangDataset::firstOrFail();
        $this->assertSame(5, $dataset->row_count);
        $this->assertSame(1, $dataset->duplicate_count);
        $this->assertSame(1, $dataset->missing_count);

        // Jalankan Data Processing (Cleaning + Versioning)
        $this->actingAs($this->admin)
            ->post(route('renbang.datasets.process', $dataset), [
                'remove_duplicates' => 1,
                'trim_whitespace' => 1,
                'standardize_numbers' => 1,
                'drop_empty_rows' => 1,
                'fill_missing_numeric_zero' => 1,
                'mark_status' => 'cleaned',
                'correction_notes' => 'Hapus duplikat & standarisasi Rupiah',
            ])
            ->assertRedirect();

        $dataset->refresh();
        $this->assertSame(2, $dataset->current_version);
        $this->assertSame(4, $dataset->row_count);
        $this->assertSame(0, $dataset->duplicate_count);
        $this->assertSame(0, $dataset->missing_count);
        $this->assertSame('cleaned', $dataset->status);

        // Lihat halaman Dataset & Analytics Studio + Export Excel
        $this->actingAs($this->admin)
            ->get(route('renbang.datasets.show', $dataset))
            ->assertOk()
            ->assertSee('Statistik Deskriptif Variabel Numerik')
            ->assertSee('Sebaran Geografis');

        $this->actingAs($this->admin)
            ->get(route('renbang.datasets.export-excel', $dataset))
            ->assertOk();

        // Buat Custom Dashboard dari Dataset
        $this->actingAs($this->admin)
            ->post(route('renbang.dashboards.store'), [
                'title' => 'Dashboard Analitik Jabar',
                'dataset_id' => $dataset->id,
                'visibility' => 'internal',
            ])
            ->assertRedirect();

        $dashboard = RenbangCustomDashboard::firstOrFail();
        $this->actingAs($this->admin)
            ->get(route('renbang.dashboards.show', $dashboard))
            ->assertOk()
            ->assertSee('Dashboard Analitik Jabar');

        $this->actingAs($this->admin)
            ->post(route('renbang.dashboards.widgets.store', $dashboard), [
                'type' => 'line',
                'title' => 'Tren Anggaran',
                'label_column' => 'Kabupaten',
                'metric_column' => 'Anggaran',
                'aggregation' => 'sum',
            ])
            ->assertRedirect();
    }

    public function test_evaluation_report_studio_template_library_and_exports(): void
    {
        // Evaluation Management
        $this->actingAs($this->admin)
            ->post(route('renbang.evaluasi.store'), [
                'title' => 'Evaluasi Semester I 2026',
                'planning_period_id' => $this->period->id,
                'program_id' => $this->program->id,
                'target_capaian' => 100,
                'realisasi_capaian' => 94,
                'efektivitas_score' => 92,
                'efisiensi_anggaran_score' => 93,
                'kesesuaian_pelaksanaan' => 'sangat_sesuai',
                'temuan' => 'Capaian peserta mencapai 98% dari target.',
                'rekomendasi' => 'Pertahankan koordinasi lintas Kwarcab.',
            ])
            ->assertRedirect();

        $eval = RenbangEvaluation::firstOrFail();
        $this->actingAs($this->admin)->post(route('renbang.evaluasi.approve', $eval))->assertRedirect();
        $this->assertSame('approved', $eval->fresh()->status);

        // Template Library & Create Report
        $this->actingAs($this->admin)->get(route('renbang.reports.index'))->assertOk()->assertSee('Template Library');
        $template = RenbangTemplate::where('type', 'report')->firstOrFail();

        $this->actingAs($this->admin)->post(route('renbang.templates.duplicate', $template))->assertRedirect();
        $this->assertDatabaseHas('renbang_templates', ['name' => $template->name.' (Salinan)']);

        $this->actingAs($this->admin)
            ->post(route('renbang.reports.store'), [
                'title' => 'Laporan Eksekutif RENBANG 2026',
                'subtitle' => 'Kwarda Jawa Barat',
                'report_type' => 'Executive Summary Report',
                'template_id' => $template->id,
                'planning_period_id' => $this->period->id,
            ])
            ->assertRedirect();

        $report = RenbangReport::firstOrFail();

        // Update Report Layout Studio
        $sections = [
            ['id' => 's1', 'type' => 'cover', 'title' => 'Sampul', 'content' => 'Laporan Resmi'],
            ['id' => 's2', 'type' => 'kpi_card', 'title' => 'KPI Utama', 'content' => ''],
            ['id' => 's3', 'type' => 'table', 'title' => 'Tabel Rekap', 'content' => 'Data aktual per bidang'],
            ['id' => 's4', 'type' => 'signature_block', 'title' => 'Pengesahan', 'content' => ''],
        ];

        $this->actingAs($this->admin)
            ->put(route('renbang.reports.update', $report), [
                'title' => 'Laporan Eksekutif RENBANG 2026 Revisi',
                'status' => 'review',
                'orientation' => 'portrait',
                'paper_size' => 'a4',
                'margin_top' => 15,
                'spacing' => 'normal',
                'sections_json' => json_encode($sections),
            ])
            ->assertRedirect();

        $this->actingAs($this->admin)->post(route('renbang.reports.approve', $report))->assertRedirect();
        $this->assertSame('approved', $report->fresh()->status);

        // Preview, Download PDF, DOCX, Excel
        $this->actingAs($this->admin)->get(route('renbang.reports.preview', $report))->assertOk();

        $pdf = $this->actingAs($this->admin)->get(route('renbang.reports.export-pdf', $report));
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $docx = $this->actingAs($this->admin)->get(route('renbang.reports.export-docx', $report));
        $docx->assertOk();

        $excel = $this->actingAs($this->admin)->get(route('renbang.reports.export-excel', $report));
        $excel->assertOk();
    }

    public function test_ai_settings_encryption_never_exposes_key_and_ai_assistant_works_with_gemini_mock(): void
    {
        $secretKey = 'AIzaSyTestSecretKeyNeverExpose999';

        $this->actingAs($this->admin)
            ->put(route('admin.ai-settings.update'), [
                'provider' => 'gemini',
                'model' => 'gemini-2.5-flash',
                'api_key' => $secretKey,
                'temperature' => 0.25,
                'max_tokens' => 2048,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $setting = AiSetting::current();
        $this->assertNotSame($secretKey, $setting->api_key_encrypted);
        $this->assertSame($secretKey, $setting->getDecryptedApiKey());

        // Pastikan raw API key TIDAK PERNAH tampil di halaman HTML
        $page = $this->actingAs($this->admin)->get(route('admin.ai-settings.index'));
        $page->assertOk();
        $page->assertDontSee($secretKey);

        // Mock Gemini API untuk Test Connection & AI Assistant
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Ringkasan aktual: Total realisasi Rp 205.000.000 dari 1 kegiatan terlapor.'],
                            ],
                        ],
                    ],
                ],
                'usageMetadata' => [
                    'promptTokenCount' => 120,
                    'candidatesTokenCount' => 45,
                ],
            ], 200),
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.ai-settings.test'))
            ->assertRedirect();

        $this->assertSame('success', $setting->fresh()->last_test_status);

        $aiRes = $this->actingAs($this->admin)
            ->postJson(route('renbang.ai.assist'), [
                'feature' => 'report_assistant',
                'instruction' => 'Buat ringkasan eksekutif dari data aktual.',
            ]);

        $aiRes->assertOk()
            ->assertJson([
                'ok' => true,
                'mode' => 'llm',
            ]);

        $this->assertStringContainsString('205.000.000', (string) $aiRes->json('content'));
        $this->assertDatabaseHas('ai_usage_logs', [
            'feature' => 'report_assistant',
            'status' => 'success',
            'prompt_tokens' => 120,
        ]);
    }
}
