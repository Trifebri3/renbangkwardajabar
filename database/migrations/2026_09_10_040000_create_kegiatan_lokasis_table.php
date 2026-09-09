<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kegiatan_lokasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();

            // Data Wilayah Titik Lokasi
            $table->string('kabupaten_id', 10)->nullable();
            $table->string('kabupaten_nama', 100)->nullable();
            $table->string('kecamatan_id', 10)->nullable();
            $table->string('kecamatan_nama', 100)->nullable();
            $table->string('kelurahan_id', 15)->nullable();
            $table->string('kelurahan_nama', 100)->nullable();
            $table->string('detail_lokasi', 255)->nullable();
            $table->string('tempat', 255)->nullable(); // String lengkap nama tempat

            // Target & Status Titik
            $table->unsignedInteger('target_peserta')->default(0);
            $table->boolean('is_primary')->default(false);

            // Kolom Monev & Realisasi Per Titik
            $table->string('status_realisasi', 30)->default('terlaksana'); // terlaksana, penyesuaian, batal, tertunda
            $table->unsignedInteger('realisasi_peserta')->default(0);
            $table->string('realisasi_tempat', 255)->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index(['kegiatan_id', 'kabupaten_id']);
        });

        // Migrasi otomatis data lokasi eksisting dari tabel kegiatans
        $kegiatans = DB::table('kegiatans')->get();
        foreach ($kegiatans as $keg) {
            if (! empty($keg->kabupaten_nama) || ! empty($keg->tempat) || ! empty($keg->detail_lokasi)) {
                DB::table('kegiatan_lokasis')->insert([
                    'kegiatan_id' => $keg->id,
                    'kabupaten_id' => $keg->kabupaten_id,
                    'kabupaten_nama' => $keg->kabupaten_nama,
                    'kecamatan_id' => $keg->kecamatan_id,
                    'kecamatan_nama' => $keg->kecamatan_nama,
                    'kelurahan_id' => $keg->kelurahan_id,
                    'kelurahan_nama' => $keg->kelurahan_nama,
                    'detail_lokasi' => $keg->detail_lokasi,
                    'tempat' => $keg->tempat,
                    'target_peserta' => $keg->target_peserta ?? 0,
                    'is_primary' => true,
                    'status_realisasi' => 'terlaksana',
                    'realisasi_peserta' => $keg->target_peserta ?? 0,
                    'realisasi_tempat' => $keg->tempat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_lokasis');
    }
};
