<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RenbangReport extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'report_type',
        'template_id',
        'dataset_id',
        'planning_period_id',
        'page_settings',
        'branding',
        'sections',
        'data_sources',
        'status',
        'ai_assisted',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page_settings' => 'array',
            'branding' => 'array',
            'sections' => 'array',
            'data_sources' => 'array',
            'ai_assisted' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (RenbangReport $report): void {
            if (empty($report->slug)) {
                $report->slug = Str::slug($report->title).'-'.strtolower(Str::random(6));
            }
        });
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(RenbangTemplate::class, 'template_id');
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(RenbangDataset::class, 'dataset_id');
    }

    public function planningPeriod(): BelongsTo
    {
        return $this->belongsTo(PlanningPeriod::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
