<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'program_id',
        'name',
        'slug',
        'rencana_pelaksanaan',
        'bulan_pelaksanaan',
        'tempat',
        'kabupaten_id',
        'kabupaten_nama',
        'kecamatan_id',
        'kecamatan_nama',
        'kelurahan_id',
        'kelurahan_nama',
        'detail_lokasi',
        'is_situasional',
        'target_peserta',
        'anggaran_usulan',
        'anggaran_nphd',
        'keterangan_anggaran',
        'tor_file',
        'tor_original_name',
    ];

    /**
     * Model boot logic for auto-generating unique slug with hash token.
     */
    protected static function booted(): void
    {
        static::creating(function (Kegiatan $kegiatan) {
            if (empty($kegiatan->attributes['slug'])) {
                $kegiatan->attributes['slug'] = static::generateUniqueSlug($kegiatan->name ?? 'kegiatan');
            }
        });

        static::updating(function (Kegiatan $kegiatan) {
            if (empty($kegiatan->attributes['slug'])) {
                $kegiatan->attributes['slug'] = static::generateUniqueSlug($kegiatan->name ?? 'kegiatan', $kegiatan->id);
            }
        });
    }

    /**
     * Generate unique slug with title and 6-char random hash token.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kegiatan';
        $base = substr($base, 0, 180);
        $token = strtolower(Str::random(6));
        $slug = "{$base}-{$token}";

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $token = strtolower(Str::random(6));
            $slug = "{$base}-{$token}";
        }

        return $slug;
    }

    /**
     * Use slug with hash token as route key instead of sequential numerical ID.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the value of the model's route key with ID fallback.
     */
    public function getRouteKey(): mixed
    {
        return $this->slug ?: (string) $this->id;
    }

    /**
     * Ensure slug is always present, auto-generating and self-healing if missing.
     */
    public function getSlugAttribute(): ?string
    {
        $value = $this->attributes['slug'] ?? null;
        if (! empty($value)) {
            return $value;
        }

        if (! empty($this->name)) {
            $generated = static::generateUniqueSlug($this->name, $this->id);
            $this->attributes['slug'] = $generated;
            if ($this->exists) {
                $this->newQuery()->where('id', $this->id)->update(['slug' => $generated]);
            }

            return $generated;
        }

        return null;
    }

    /**
     * Resolve route binding by slug or fallback numerical ID.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('slug', $value)
            ->orWhere('id', is_numeric($value) ? (int) $value : 0)
            ->first() ?? abort(404);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'anggaran_usulan' => 'decimal:2',
            'anggaran_nphd' => 'decimal:2',
            'target_peserta' => 'integer',
            'is_situasional' => 'boolean',
        ];
    }

    /**
     * Program induk dari kegiatan ini.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Indikator output kegiatan.
     */
    public function outputs(): HasMany
    {
        return $this->hasMany(KegiatanOutput::class);
    }

    /**
     * Titik-titik lokasi pelaksanaan kegiatan ini.
     */
    public function lokasis(): HasMany
    {
        return $this->hasMany(KegiatanLokasi::class);
    }

    /**
     * Cek apakah kegiatan ini diselenggarakan di lebih dari 1 titik lokasi.
     */
    public function getIsMultiLokasiAttribute(): bool
    {
        return $this->relationLoaded('lokasis')
            ? $this->lokasis->count() > 1
            : $this->lokasis()->count() > 1;
    }

    /**
     * Daftar seluruh titik lokasi dalam bentuk teks ringkas terformat.
     */
    public function getDaftarLokasiAttribute(): string
    {
        $lokasiList = $this->relationLoaded('lokasis') ? $this->lokasis : $this->lokasis()->get();
        if ($lokasiList->isNotEmpty()) {
            return $lokasiList->map(fn ($l) => $l->label_ringkas)->implode(', ');
        }

        return $this->tempat ?: '-';
    }

    /**
     * Sinkronisasi titik-titik lokasi kegiatan dan perbarui kolom ringkasan utama pada tabel kegiatans.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    public function syncLokasis(array $items): void
    {
        $validItems = array_filter($items, function ($item) {
            return ! empty($item['kabupaten_nama']) ||
                   ! empty($item['kabupaten_id']) ||
                   ! empty($item['tempat']) ||
                   ! empty($item['detail_lokasi']);
        });

        if (empty($validItems)) {
            return;
        }

        // Hapus titik lokasi lama
        $this->lokasis()->delete();

        $primaryItem = null;
        $allTempatParts = [];

        foreach (array_values($validItems) as $idx => $data) {
            $isPrimary = ! empty($data['is_primary']) || ($idx === 0 && ! $primaryItem);

            // Format tempat jika belum ada
            $detailTempat = trim((string) ($data['detail_lokasi'] ?? ''));
            $kabNama = trim((string) ($data['kabupaten_nama'] ?? ''));
            $kecNama = trim((string) ($data['kecamatan_nama'] ?? ''));
            $kelNama = trim((string) ($data['kelurahan_nama'] ?? ''));

            $formattedTempat = $data['tempat'] ?? null;
            if (empty($formattedTempat)) {
                $parts = [];
                if ($detailTempat) {
                    $parts[] = $detailTempat;
                }
                if ($kelNama) {
                    $parts[] = 'Kel. '.$kelNama;
                }
                if ($kecNama) {
                    $parts[] = 'Kec. '.$kecNama;
                }
                if ($kabNama) {
                    $parts[] = $kabNama;
                    $parts[] = 'Jawa Barat';
                }
                $formattedTempat = implode(', ', $parts);
            }

            $created = $this->lokasis()->create([
                'kabupaten_id' => $data['kabupaten_id'] ?? null,
                'kabupaten_nama' => $kabNama ?: null,
                'kecamatan_id' => $data['kecamatan_id'] ?? null,
                'kecamatan_nama' => $kecNama ?: null,
                'kelurahan_id' => $data['kelurahan_id'] ?? null,
                'kelurahan_nama' => $kelNama ?: null,
                'detail_lokasi' => $detailTempat ?: null,
                'tempat' => $formattedTempat ?: null,
                'target_peserta' => (int) ($data['target_peserta'] ?? 0),
                'is_primary' => $isPrimary,
                'status_realisasi' => $data['status_realisasi'] ?? 'terlaksana',
                'realisasi_peserta' => (int) ($data['realisasi_peserta'] ?? 0),
                'realisasi_tempat' => $data['realisasi_tempat'] ?? $formattedTempat,
                'catatan' => $data['catatan'] ?? null,
            ]);

            if ($isPrimary && ! $primaryItem) {
                $primaryItem = $created;
            }

            $allTempatParts[] = $created->label_ringkas;
        }

        // Sinkronisasi data ke kolom utama kegiatans untuk backward compatibility
        if ($primaryItem) {
            $this->updateQuietly([
                'kabupaten_id' => $primaryItem->kabupaten_id,
                'kabupaten_nama' => $primaryItem->kabupaten_nama,
                'kecamatan_id' => $primaryItem->kecamatan_id,
                'kecamatan_nama' => $primaryItem->kecamatan_nama,
                'kelurahan_id' => $primaryItem->kelurahan_id,
                'kelurahan_nama' => $primaryItem->kelurahan_nama,
                'detail_lokasi' => $primaryItem->detail_lokasi,
                'tempat' => Str::limit(
                    count($allTempatParts) > 1 ? implode('; ', $allTempatParts) : (string) $primaryItem->tempat,
                    250
                ),
            ]);
        }
    }

    /**
     * Indikator outcome kegiatan.
     */
    public function outcomes(): HasMany
    {
        return $this->hasMany(KegiatanOutcome::class);
    }

    /**
     * Selisih anggaran = Usulan - NPHD.
     */
    public function getSelisihAnggaranAttribute(): float
    {
        return (float) $this->anggaran_usulan - (float) $this->anggaran_nphd;
    }

    /**
     * Alias for selisih_anggaran.
     */
    public function getSelisihAttribute(): float
    {
        return $this->getSelisihAnggaranAttribute();
    }

    /**
     * Cek apakah kegiatan memiliki lampiran TOR/proposal.
     */
    public function hasTor(): bool
    {
        return ! empty($this->tor_file);
    }

    /**
     * Cek apakah kegiatan sudah selesai diupdate NPHD-nya (atau berstatus situasional/bebas NPHD).
     */
    public function isNphdUpdated(): bool
    {
        return $this->is_situasional || ((float) $this->anggaran_nphd > 0);
    }

    /**
     * Cek apakah kegiatan reguler ini masih perlu diupdate NPHD-nya (anggaran NPHD masih 0).
     */
    public function needsNphdUpdate(): bool
    {
        return ! $this->is_situasional && ((float) $this->anggaran_nphd <= 0);
    }

    /**
     * Cek apakah kegiatan telah memiliki target capaian / output.
     */
    public function hasOutputs(): bool
    {
        return $this->relationLoaded('outputs')
            ? $this->outputs->isNotEmpty()
            : $this->outputs()->exists();
    }

    /**
     * Cek apakah kegiatan masih wajib mengisi target capaian / output.
     */
    public function needsTargetUpdate(): bool
    {
        return ! $this->hasOutputs();
    }

    /**
     * Laporan realisasi / monev kegiatan ini.
     */
    public function laporan(): HasOne
    {
        return $this->hasOne(KegiatanLaporan::class);
    }

    /**
     * Cek apakah kegiatan ini sudah memiliki laporan realisasi.
     */
    public function isReported(): bool
    {
        return $this->relationLoaded('laporan')
            ? $this->laporan !== null
            : $this->laporan()->exists();
    }

    /**
     * Cek apakah kegiatan ini wajib dilaporkan.
     * Kegiatan wajib dilaporkan jika programnya telah disetujui atau periode monev dibuka, dan belum dilaporkan.
     */
    public function needsReporting(): bool
    {
        return ! $this->isReported();
    }
}
