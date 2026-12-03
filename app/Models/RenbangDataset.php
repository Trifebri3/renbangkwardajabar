<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RenbangDataset extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'category',
        'description',
        'planning_period_id',
        'bidang_id',
        'program_id',
        'kegiatan_id',
        'source_type',
        'file_path',
        'original_filename',
        'current_version',
        'status',
        'quality_score',
        'row_count',
        'column_count',
        'duplicate_count',
        'missing_count',
        'metadata',
        'data_dictionary',
        'access_level',
        'correction_notes',
        'created_by',
        'validated_by',
        'validated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_version' => 'integer',
            'quality_score' => 'decimal:2',
            'row_count' => 'integer',
            'column_count' => 'integer',
            'duplicate_count' => 'integer',
            'missing_count' => 'integer',
            'metadata' => 'array',
            'data_dictionary' => 'array',
            'validated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (RenbangDataset $dataset): void {
            if (empty($dataset->code)) {
                $dataset->code = 'DS-'.strtoupper(Str::random(6));
            }
        });
    }

    public function versions(): HasMany
    {
        return $this->hasMany(RenbangDatasetVersion::class, 'dataset_id')->orderByDesc('version_number');
    }

    public function latestVersion(): ?RenbangDatasetVersion
    {
        if ($this->relationLoaded('versions')) {
            return $this->versions->first();
        }

        return $this->versions()->first();
    }

    public function planningPeriod(): BelongsTo
    {
        return $this->belongsTo(PlanningPeriod::class);
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
