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
            $table->boolean('is_submission_open')->default(true)->after('is_active');
            $table->text('submission_notes')->nullable()->after('is_submission_open');
            $table->boolean('is_nphd_fiksasi_phase')->default(false)->after('submission_notes');
            $table->text('nphd_phase_notes')->nullable()->after('is_nphd_fiksasi_phase');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('planning_periods', function (Blueprint $table) {
            $table->dropColumn([
                'is_submission_open',
                'submission_notes',
                'is_nphd_fiksasi_phase',
                'nphd_phase_notes',
            ]);
        });
    }
};
