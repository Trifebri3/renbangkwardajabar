<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenbangEvaluation extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'planning_period_id',
        'program_id',
        'kegiatan_id',
        'target_capaian',
        'realisasi_capaian',
        'efektivitas_score',
        'efisiensi_anggaran_score',
        'kesesuaian_pelaksanaan',
        'capaian_indikator',
        'kendala',
        'faktor_pendukung',
        'temuan',
        'rekomendasi',
        'status',
        'ai_assisted',
        'evaluated_by',
        'approved_by',
        'approved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_capaian' => 'decimal:2',
            'realisasi_capaian' => 'decimal:2',
            'efektivitas_score' => 'decimal:2',
            'efisiensi_anggaran_score' => 'decimal:2',
            'ai_assisted' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function planningPeriod(): BelongsTo
    {
        return $this->belongsTo(PlanningPeriod::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
