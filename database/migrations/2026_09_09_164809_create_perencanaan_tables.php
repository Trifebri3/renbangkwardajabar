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
        Schema::create('planning_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('start_year');
            $table->integer('end_year');
            $table->string('status')->default('aktif'); // aktif, draft, selesai, arsip
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('bidangs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('bidang_user', function (Blueprint $table) {
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['bidang_id', 'user_id']);
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planning_period_id')->constrained('planning_periods')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('person_in_charge')->nullable();
            $table->string('status')->default('draft'); // draft, dalam_pengisian, diajukan, review, revisi, disetujui, dikunci
            $table->text('catatan_review')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('name');
            $table->string('rencana_pelaksanaan')->nullable();
            $table->string('bulan_pelaksanaan')->nullable();
            $table->string('tempat')->nullable();
            $table->integer('target_peserta')->default(0);
            $table->decimal('anggaran_usulan', 15, 2)->default(0);
            $table->decimal('anggaran_nphd', 15, 2)->default(0);
            $table->text('keterangan_anggaran')->nullable();
            $table->timestamps();
        });

        Schema::create('kegiatan_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->string('indikator');
            $table->decimal('target', 12, 2)->default(1);
            $table->string('satuan')->default('Kegiatan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kegiatan_outcomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->string('deskripsi');
            $table->string('indikator');
            $table->decimal('baseline', 12, 2)->default(0);
            $table->decimal('target', 12, 2)->default(100);
            $table->string('satuan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_outcomes');
        Schema::dropIfExists('kegiatan_outputs');
        Schema::dropIfExists('kegiatans');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('bidang_user');
        Schema::dropIfExists('bidangs');
        Schema::dropIfExists('planning_periods');
    }
};
