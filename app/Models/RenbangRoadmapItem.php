<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenbangRoadmapItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'roadmap_id',
        'program_id',
        'phase',
        'year',
        'quarter',
        'strategic_program',
        'milestone',
        'indicator',
        'target_value',
        'pic',
        'priority',
        'status',
        'progress_percent',
        'notes',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'progress_percent' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function roadmap(): BelongsTo
    {
        return $this->belongsTo(RenbangRoadmap::class, 'roadmap_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
