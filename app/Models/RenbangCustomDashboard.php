<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RenbangCustomDashboard extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'dataset_id',
        'widgets',
        'filters',
        'visibility',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'widgets' => 'array',
            'filters' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (RenbangCustomDashboard $dashboard): void {
            if (empty($dashboard->slug)) {
                $dashboard->slug = Str::slug($dashboard->title).'-'.strtolower(Str::random(6));
            }
        });
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(RenbangDataset::class, 'dataset_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
