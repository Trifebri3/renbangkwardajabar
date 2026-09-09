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
        Schema::table('planning_periods', function (Blueprint $table) {
            $table->boolean('is_target_fiksasi_phase')->default(false)->after('nphd_phase_notes');
            $table->text('target_phase_notes')->nullable()->after('is_target_fiksasi_phase');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('planning_periods', function (Blueprint $table) {
            $table->dropColumn([
                'is_target_fiksasi_phase',
                'target_phase_notes',
            ]);
        });
    }
};
