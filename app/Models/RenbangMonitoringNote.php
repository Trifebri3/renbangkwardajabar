<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenbangMonitoringNote extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'program_id',
        'kegiatan_id',
        'user_id',
        'status_keterlambatan',
        'progres_persen',
        'catatan',
        'tindak_lanjut',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'progres_persen' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
