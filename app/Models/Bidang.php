<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Users assigned to this bidang.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bidang_user');
    }

    /**
     * Programs owned by this bidang.
     */
    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Calculate planning progress metrics for a given planning period.
     *
     * @return array{
     *     has_program: bool,
     *     has_kegiatan: bool,
     *     has_anggaran: bool,
     *     has_output: bool,
     *     has_outcome: bool,
     *     total_program: int,
     *     total_kegiatan: int,
     *     total_usulan: float,
     *     total_nphd: float,
     *     selisih: float,
     *     progress_percent: int,
     *     status: string
     * }
     */
    public function calculateProgress(PlanningPeriod $period): array
    {
        $programs = $this->programs()
            ->where('planning_period_id', $period->id)
            ->with(['kegiatans.outputs', 'kegiatans.outcomes'])
            ->get();

        $totalProgram = $programs->count();
        $hasProgram = $totalProgram > 0;

        $totalKegiatan = 0;
        $totalUsulan = 0.0;
        $totalNphd = 0.0;
        $hasOutput = false;
        $hasOutcome = false;

        $primaryStatus = 'Belum Mengisi';

        if ($hasProgram) {
            $primaryStatus = 'Program Terdaftar';

            foreach ($programs as $prog) {
                foreach ($prog->kegiatans as $kegiatan) {
                    $totalKegiatan++;
                    $totalUsulan += (float) $kegiatan->anggaran_usulan;
                    $totalNphd += (float) $kegiatan->anggaran_nphd;

                    if ($kegiatan->outputs->isNotEmpty()) {
                        $hasOutput = true;
                    }
                    if ($kegiatan->outcomes->isNotEmpty()) {
                        $hasOutcome = true;
                    }
                }
            }

            if ($totalKegiatan > 0) {
                $primaryStatus = 'Sudah Diisi';
            }
        }

        $hasKegiatan = $totalKegiatan > 0;
        $hasAnggaran = $totalUsulan > 0;

        // Progress breakdown calculation (each step is 20%)
        $progress = 0;
        if ($hasProgram) {
            $progress += 20;
        }
        if ($hasKegiatan) {
            $progress += 20;
        }
        if ($hasAnggaran) {
            $progress += 20;
        }
        if ($hasOutput) {
            $progress += 20;
        }
        if ($hasOutcome) {
            $progress += 20;
        }

        return [
            'has_program' => $hasProgram,
            'has_kegiatan' => $hasKegiatan,
            'has_anggaran' => $hasAnggaran,
            'has_output' => $hasOutput,
            'has_outcome' => $hasOutcome,
            'total_program' => $totalProgram,
            'total_kegiatan' => $totalKegiatan,
            'total_usulan' => $totalUsulan,
            'total_nphd' => $totalNphd,
            'selisih' => $totalUsulan - $totalNphd,
            'progress_percent' => $progress,
            'status' => $primaryStatus,
        ];
    }
}
