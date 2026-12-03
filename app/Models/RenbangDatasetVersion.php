<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenbangDatasetVersion extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'dataset_id',
        'version_number',
        'columns',
        'rows_json',
        'quality_report',
        'processing_log',
        'change_notes',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'columns' => 'array',
            'quality_report' => 'array',
            'processing_log' => 'array',
        ];
    }

    /**
     * Ambil baris data sebagai array PHP.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRowsAttribute(): array
    {
        if (empty($this->rows_json)) {
            return [];
        }

        $decoded = json_decode($this->rows_json, true);

        return is_array($decoded) ? $decoded : [];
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
