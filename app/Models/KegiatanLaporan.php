<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class KegiatanLaporan extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'status',
        'realisasi_tanggal_mulai',
        'realisasi_tanggal_selesai',
        'realisasi_waktu_deskripsi',
        'realisasi_tempat',
        'realisasi_anggaran',
        'sumber_anggaran_realisasi',
        'penjelasan_anggaran',
        'realisasi_peserta',
        'realisasi_output',
        'deskripsi_hasil',
        'kendala_hambatan',
        'solusi_tindak_lanjut',
        'laporan_file',
        'laporan_original_name',
        'reported_at',
        'verified_at',
        'verified_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'realisasi_tanggal_mulai' => 'date',
            'realisasi_tanggal_selesai' => 'date',
            'realisasi_anggaran' => 'decimal:2',
            'realisasi_peserta' => 'integer',
            'realisasi_output' => 'array',
            'reported_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Kegiatan yang dilaporkan.
     */
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    /**
     * User yang melaporkan kegiatan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * User verifikator / admin renbang.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Foto dokumentasi kegiatan.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(KegiatanLaporanPhoto::class);
    }

    /**
     * Hitung persentase penyerapan anggaran terhadap anggaran usulan (0 - 100%+).
     */
    public function getPersentasePenyerapanUsulanAttribute(): float
    {
        $usulan = (float) $this->kegiatan->anggaran_usulan;
        if ($usulan <= 0) {
            return 0;
        }

        return round(((float) $this->realisasi_anggaran / $usulan) * 100, 1);
    }

    /**
     * Hitung persentase penyerapan anggaran terhadap alokasi NPHD.
     */
    public function getPersentasePenyerapanNphdAttribute(): float
    {
        $nphd = (float) $this->kegiatan->anggaran_nphd;
        if ($nphd <= 0) {
            return 0;
        }

        return round(((float) $this->realisasi_anggaran / $nphd) * 100, 1);
    }

    /**
     * Sisa anggaran / efisiensi penghematan.
     */
    public function getSisaEfisiensiAnggaranAttribute(): float
    {
        $usulan = (float) $this->kegiatan->anggaran_usulan;

        return $usulan - (float) $this->realisasi_anggaran;
    }

    /**
     * Persentase ketercapaian target peserta.
     */
    public function getPersentasePesertaAttribute(): float
    {
        $target = (int) $this->kegiatan->target_peserta;
        if ($target <= 0) {
            return 0;
        }

        return round(((int) $this->realisasi_peserta / $target) * 100, 1);
    }

    /**
     * Cek apakah berkas laporan resmi terlampir.
     */
    public function hasLaporanFile(): bool
    {
        return ! empty($this->laporan_file) && Storage::disk('public')->exists($this->laporan_file);
    }
}
