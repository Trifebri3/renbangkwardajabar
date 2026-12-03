<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenbangBudgetItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'program_id',
        'kegiatan_id',
        'komponen',
        'volume',
        'satuan',
        'harga_satuan',
        'total_anggaran',
        'kategori_belanja',
        'sumber_pendanaan',
        'keterangan',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'volume' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'total_anggaran' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (RenbangBudgetItem $item): void {
            $item->total_anggaran = round((float) $item->volume * (float) $item->harga_satuan, 2);
        });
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
}
