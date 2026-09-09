<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanLokasi extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kegiatan_id',
        'kabupaten_id',
        'kabupaten_nama',
        'kecamatan_id',
        'kecamatan_nama',
        'kelurahan_id',
        'kelurahan_nama',
        'detail_lokasi',
        'tempat',
        'target_peserta',
        'is_primary',
        'status_realisasi',
        'realisasi_peserta',
        'realisasi_tempat',
        'catatan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_peserta' => 'integer',
            'is_primary' => 'boolean',
            'realisasi_peserta' => 'integer',
        ];
    }

    /**
     * Kegiatan induk dari titik lokasi ini.
     */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    /**
     * Nama ringkas titik lokasi untuk tampilan badge/chip.
     */
    public function getLabelRingkasAttribute(): string
    {
        if ($this->kabupaten_nama && $this->detail_lokasi) {
            return "{$this->kabupaten_nama} ({$this->detail_lokasi})";
        }

        return $this->kabupaten_nama ?: ($this->tempat ?: ($this->detail_lokasi ?: 'Titik Lokasi'));
    }

    /**
     * Format alamat lengkap terstruktur titik lokasi ini.
     */
    public function getAlamatLengkapAttribute(): string
    {
        if (! empty($this->tempat)) {
            return $this->tempat;
        }

        $parts = [];
        if (! empty($this->detail_lokasi)) {
            $parts[] = $this->detail_lokasi;
        }
        if (! empty($this->kelurahan_nama)) {
            $parts[] = 'Kel. '.$this->kelurahan_nama;
        }
        if (! empty($this->kecamatan_nama)) {
            $parts[] = 'Kec. '.$this->kecamatan_nama;
        }
        if (! empty($this->kabupaten_nama)) {
            $parts[] = $this->kabupaten_nama;
            $parts[] = 'Jawa Barat';
        }

        return implode(', ', $parts) ?: '-';
    }
}
