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
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->string('kabupaten_id', 10)->nullable()->after('tempat');
            $table->string('kabupaten_nama', 100)->nullable()->after('kabupaten_id');
            $table->string('kecamatan_id', 10)->nullable()->after('kabupaten_nama');
            $table->string('kecamatan_nama', 100)->nullable()->after('kecamatan_id');
            $table->string('kelurahan_id', 15)->nullable()->after('kecamatan_nama');
            $table->string('kelurahan_nama', 100)->nullable()->after('kelurahan_id');
            $table->string('detail_lokasi', 255)->nullable()->after('kelurahan_nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn([
                'kabupaten_id',
                'kabupaten_nama',
                'kecamatan_id',
                'kecamatan_nama',
                'kelurahan_id',
                'kelurahan_nama',
                'detail_lokasi',
            ]);
        });
    }
};
