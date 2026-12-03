<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Catatan & riwayat monitoring program/kegiatan
        Schema::create('renbang_monitoring_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_keterlambatan', 30)->default('tepat_waktu'); // tepat_waktu, perhatian, terlambat, selesai
            $table->unsignedTinyInteger('progres_persen')->default(0);
            $table->text('catatan');
            $table->text('tindak_lanjut')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['program_id', 'created_at']);
            $table->index(['kegiatan_id', 'created_at']);
        });

        // 2. Rincian komponen anggaran perencanaan (volume, satuan, harga satuan, sumber dana)
        Schema::create('renbang_budget_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->cascadeOnDelete();
            $table->string('komponen');
            $table->decimal('volume', 12, 2)->default(1);
            $table->string('satuan', 50)->default('Paket');
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total_anggaran', 15, 2)->default(0);
            $table->string('kategori_belanja', 100)->default('Operasional');
            $table->string('sumber_pendanaan', 120)->default('Hibah NPHD Pemprov Jabar');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['kegiatan_id', 'kategori_belanja']);
        });

        // 3. Template Library (Laporan & Roadmap)
        Schema::create('renbang_templates', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 30)->default('report'); // report, roadmap
            $table->string('category', 80)->default('Umum');
            $table->text('description')->nullable();
            $table->json('page_settings')->nullable();
            $table->json('branding')->nullable();
            $table->json('sections')->nullable();
            $table->boolean('is_system')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'category']);
        });

        // 4. Master Roadmap Organisasi & Program
        Schema::create('renbang_roadmaps', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('slug')->unique();
            $table->string('template_type', 60)->default('Strategic Roadmap');
            $table->foreignId('template_id')->nullable()->constrained('renbang_templates')->nullOnDelete();
            $table->foreignId('planning_period_id')->nullable()->constrained('planning_periods')->nullOnDelete();
            $table->unsignedSmallInteger('start_year')->default(2026);
            $table->unsignedSmallInteger('end_year')->default(2030);
            $table->string('status', 30)->default('draft'); // draft, review, approved
            $table->text('executive_summary')->nullable();
            $table->text('closing_notes')->nullable();
            $table->json('page_settings')->nullable();
            $table->json('branding')->nullable();
            $table->json('sections')->nullable();
            $table->boolean('ai_assisted')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        // 5. Tahapan, Fase, Target Tahunan, Indikator, & Milestone Roadmap
        Schema::create('renbang_roadmap_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('roadmap_id')->constrained('renbang_roadmaps')->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('phase', 100);
            $table->unsignedSmallInteger('year');
            $table->string('quarter', 20)->nullable(); // Q1, Q2, Q3, Q4, Tahunan
            $table->string('strategic_program');
            $table->string('milestone');
            $table->string('indicator')->nullable();
            $table->string('target_value')->nullable();
            $table->string('pic')->nullable();
            $table->string('priority', 20)->default('sedang'); // tinggi, sedang, rendah
            $table->string('status', 30)->default('rencana'); // rencana, berjalan, selesai, tertunda
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['roadmap_id', 'year', 'sort_order']);
        });

        // 6. Dataset Management
        Schema::create('renbang_datasets', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('code', 60)->unique();
            $table->string('category', 80)->default('Umum');
            $table->text('description')->nullable();
            $table->foreignId('planning_period_id')->nullable()->constrained('planning_periods')->nullOnDelete();
            $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->nullOnDelete();
            $table->string('source_type', 30)->default('manual'); // excel, csv, pdf, manual, system
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedInteger('current_version')->default(1);
            $table->string('status', 30)->default('raw'); // raw, validated, cleaned, published
            $table->decimal('quality_score', 5, 2)->default(0);
            $table->unsignedInteger('row_count')->default(0);
            $table->unsignedInteger('column_count')->default(0);
            $table->unsignedInteger('duplicate_count')->default(0);
            $table->unsignedInteger('missing_count')->default(0);
            $table->json('metadata')->nullable();
            $table->json('data_dictionary')->nullable();
            $table->string('access_level', 30)->default('internal'); // private, bidang, internal, public
            $table->text('correction_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
            $table->index(['bidang_id', 'planning_period_id']);
        });

        // 7. Dataset Versions & Snapshot Data
        Schema::create('renbang_dataset_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dataset_id')->constrained('renbang_datasets')->cascadeOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->json('columns')->nullable();
            $table->longText('rows_json')->nullable();
            $table->json('quality_report')->nullable();
            $table->json('processing_log')->nullable();
            $table->string('change_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['dataset_id', 'version_number']);
        });

        // 8. Custom Interactive Dashboards
        Schema::create('renbang_custom_dashboards', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('dataset_id')->nullable()->constrained('renbang_datasets')->nullOnDelete();
            $table->json('widgets')->nullable();
            $table->json('filters')->nullable();
            $table->string('visibility', 30)->default('internal'); // private, bidang, internal
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 9. Formulir Evaluasi Program & Kegiatan
        Schema::create('renbang_evaluations', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->foreignId('planning_period_id')->nullable()->constrained('planning_periods')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatans')->nullOnDelete();
            $table->decimal('target_capaian', 8, 2)->default(100);
            $table->decimal('realisasi_capaian', 8, 2)->default(0);
            $table->decimal('efektivitas_score', 5, 2)->default(0);
            $table->decimal('efisiensi_anggaran_score', 5, 2)->default(0);
            $table->string('kesesuaian_pelaksanaan', 40)->default('sesuai'); // sangat_sesuai, sesuai, cukup_sesuai, tidak_sesuai
            $table->text('capaian_indikator')->nullable();
            $table->text('kendala')->nullable();
            $table->text('faktor_pendukung')->nullable();
            $table->text('temuan')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->string('status', 30)->default('draft'); // draft, review, approved
            $table->boolean('ai_assisted')->default(false);
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['planning_period_id', 'status']);
        });

        // 10. Report Generator & Layout Studio Documents
        Schema::create('renbang_reports', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('slug')->unique();
            $table->string('report_type', 80)->default('Executive Summary Report');
            $table->foreignId('template_id')->nullable()->constrained('renbang_templates')->nullOnDelete();
            $table->foreignId('dataset_id')->nullable()->constrained('renbang_datasets')->nullOnDelete();
            $table->foreignId('planning_period_id')->nullable()->constrained('planning_periods')->nullOnDelete();
            $table->json('page_settings')->nullable();
            $table->json('branding')->nullable();
            $table->json('sections')->nullable();
            $table->json('data_sources')->nullable();
            $table->string('status', 30)->default('draft'); // draft, review, approved
            $table->boolean('ai_assisted')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'report_type']);
        });

        // 11. AI Provider Settings (di Settings aplikasi utama)
        Schema::create('ai_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('provider', 50)->default('gemini'); // gemini, openai_compatible
            $table->text('api_key_encrypted')->nullable();
            $table->string('model', 100)->default('gemini-2.5-flash');
            $table->string('endpoint_url')->nullable();
            $table->decimal('temperature', 3, 2)->default(0.30);
            $table->unsignedInteger('max_tokens')->default(2048);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_test_status', 30)->nullable();
            $table->text('last_test_message')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 12. AI Usage Monitoring Logs
        Schema::create('ai_usage_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('provider', 50)->default('gemini');
            $table->string('model', 100)->nullable();
            $table->string('feature', 60); // data_assistant, analytics_assistant, report_assistant, evaluation_assistant, roadmap_assistant, writing_assistant, connection_test
            $table->unsignedInteger('prompt_tokens')->default(0);
            $table->unsignedInteger('completion_tokens')->default(0);
            $table->string('status', 20)->default('success'); // success, error, fallback
            $table->text('error_message')->nullable();
            $table->unsignedInteger('duration_ms')->default(0);
            $table->timestamps();

            $table->index(['feature', 'created_at']);
        });

        // 13. Audit Trail RENBANG
        Schema::create('renbang_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('auditable_type', 120)->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('summary')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('renbang_audit_logs');
        Schema::dropIfExists('ai_usage_logs');
        Schema::dropIfExists('ai_settings');
        Schema::dropIfExists('renbang_reports');
        Schema::dropIfExists('renbang_evaluations');
        Schema::dropIfExists('renbang_custom_dashboards');
        Schema::dropIfExists('renbang_dataset_versions');
        Schema::dropIfExists('renbang_datasets');
        Schema::dropIfExists('renbang_roadmap_items');
        Schema::dropIfExists('renbang_roadmaps');
        Schema::dropIfExists('renbang_templates');
        Schema::dropIfExists('renbang_budget_items');
        Schema::dropIfExists('renbang_monitoring_notes');
    }
};
