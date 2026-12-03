<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RenbangRoadmap extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'template_type',
        'template_id',
        'planning_period_id',
        'start_year',
        'end_year',
        'status',
        'executive_summary',
        'closing_notes',
        'page_settings',
        'branding',
        'sections',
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
            'start_year' => 'integer',
            'end_year' => 'integer',
            'page_settings' => 'array',
            'branding' => 'array',
            'sections' => 'array',
            'ai_assisted' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (RenbangRoadmap $roadmap): void {
            if (empty($roadmap->slug)) {
                $roadmap->slug = Str::slug($roadmap->title).'-'.strtolower(Str::random(6));
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(RenbangRoadmapItem::class, 'roadmap_id')->orderBy('year')->orderBy('sort_order');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(RenbangTemplate::class, 'template_id');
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
