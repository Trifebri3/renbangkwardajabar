<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class KegiatanLaporanPhoto extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kegiatan_laporan_id',
        'photo_path',
        'caption',
    ];

    /**
     * Laporan kegiatan pemilik foto.
     */
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(KegiatanLaporan::class, 'kegiatan_laporan_id');
    }

    /**
     * URL publik foto untuk preview.
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->photo_path);
    }
}
