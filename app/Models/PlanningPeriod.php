<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanningPeriod extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'start_year',
        'end_year',
        'status',
        'description',
        'is_active',
        'is_submission_open',
        'submission_notes',
        'is_nphd_fiksasi_phase',
        'nphd_phase_notes',
        'is_target_fiksasi_phase',
        'target_phase_notes',
        'is_monev_open',
        'monev_notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_active' => 'boolean',
            'is_submission_open' => 'boolean',
            'is_nphd_fiksasi_phase' => 'boolean',
            'is_target_fiksasi_phase' => 'boolean',
            'is_monev_open' => 'boolean',
        ];
    }

    /**
     * Cek apakah jendela pengajuan program pada periode ini sedang dibuka.
     */
    public function isSubmissionOpen(): bool
    {
        return (bool) $this->is_submission_open;
    }

    /**
     * Cek apakah fase wajib update NPHD & fiksasi anggaran sedang aktif.
     */
    public function isNphdPhaseActive(): bool
    {
        return (bool) $this->is_nphd_fiksasi_phase;
    }

    /**
     * Cek apakah fase wajib update target capaian (output) sedang aktif.
     */
    public function isTargetPhaseActive(): bool
    {
        return (bool) $this->is_target_fiksasi_phase;
    }

    /**
     * Cek apakah fase monitoring dan evaluasi (pelaporan kegiatan) sedang aktif.
     */
    public function isMonevOpen(): bool
    {
        return (bool) $this->is_monev_open;
    }

    /**
     * Get all programs registered under this planning period.
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Scope a query to only include active periods.
     *
     * @param  Builder<PlanningPeriod>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}
