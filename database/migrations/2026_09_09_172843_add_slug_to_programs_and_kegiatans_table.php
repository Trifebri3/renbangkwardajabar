<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        Schema::table('kegiatans', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Backfill existing programs
        foreach (DB::table('programs')->get() as $p) {
            $base = Str::slug($p->name) ?: 'program';
            $base = substr($base, 0, 180);
            $token = strtolower(Str::random(6));
            DB::table('programs')->where('id', $p->id)->update([
                'slug' => "{$base}-{$token}",
            ]);
        }

        // Backfill existing kegiatans
        foreach (DB::table('kegiatans')->get() as $k) {
            $base = Str::slug($k->name) ?: 'kegiatan';
            $base = substr($base, 0, 180);
            $token = strtolower(Str::random(6));
            DB::table('kegiatans')->where('id', $k->id)->update([
                'slug' => "{$base}-{$token}",
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('kegiatans', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
