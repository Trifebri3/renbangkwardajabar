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
        // 1. Tambah fase monev ke planning_periods jika belum ada
        Schema::table('planning_periods', function (Blueprint $table) {
            if (! Schema::hasColumn('planning_periods', 'is_monev_open')) {
                $table->boolean('is_monev_open')->default(false)->after('target_phase_notes');
            }
            if (! Schema::hasColumn('planning_periods', 'monev_notes')) {
                $table->text('monev_notes')->nullable()->after('is_monev_open');
            }
        });

        // 2. Tabel Laporan Kegiatan (Realisasi & Evaluasi)
        Schema::create('kegiatan_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete()->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Status pelaporan
            $table->string('status', 30)->default('submitted'); // draft, submitted, terverifikasi

            // Realisasi Waktu & Jadwal
            $table->date('realisasi_tanggal_mulai')->nullable();
            $table->date('realisasi_tanggal_selesai')->nullable();
            $table->string('realisasi_waktu_deskripsi')->nullable();

            // Realisasi Tempat / Lokasi
            $table->string('realisasi_tempat')->nullable();

            // Realisasi Anggaran & Penyerapan
            $table->decimal('realisasi_anggaran', 15, 2)->default(0);
            $table->string('sumber_anggaran_realisasi')->nullable();
            $table->text('penjelasan_anggaran')->nullable();

            // Realisasi Peserta Aktual
            $table->unsignedInteger('realisasi_peserta')->default(0);

            // Realisasi Capaian Indikator Output & Evaluasi Naratif
            $table->json('realisasi_output')->nullable();
            $table->text('deskripsi_hasil')->nullable();
            $table->text('kendala_hambatan')->nullable();
            $table->text('solusi_tindak_lanjut')->nullable();

            // Dokumen Berkas Laporan Resmi (Opsional PDF/Word)
            $table->string('laporan_file')->nullable();
            $table->string('laporan_original_name')->nullable();

            // Audit timestamp
            $table->timestamp('reported_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });

        // 3. Tabel Foto Dokumentasi Pelaksanaan Kegiatan (Bisa banyak)
        Schema::create('kegiatan_laporan_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_laporan_id')->constrained('kegiatan_laporans')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_laporan_photos');
        Schema::dropIfExists('kegiatan_laporans');

        Schema::table('planning_periods', function (Blueprint $table) {
            if (Schema::hasColumn('planning_periods', 'monev_notes')) {
                $table->dropColumn('monev_notes');
            }
            if (Schema::hasColumn('planning_periods', 'is_monev_open')) {
                $table->dropColumn('is_monev_open');
            }
        });
    }
};
