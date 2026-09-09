<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'planning_period_id',
        'bidang_id',
        'name',
        'slug',
        'description',
        'tor_file',
        'tor_original_name',
        'person_in_charge',
        'status',
        'catatan_review',
        'submitted_at',
        'approved_at',
        'approved_by',
        'locked_at',
    ];

    /**
     * Model boot logic for auto-generating unique slug with hash token.
     */
    protected static function booted(): void
    {
        static::creating(function (Program $program) {
            if (empty($program->attributes['slug'])) {
                $program->attributes['slug'] = static::generateUniqueSlug($program->name ?? 'program');
            }
        });

        static::updating(function (Program $program) {
            if (empty($program->attributes['slug'])) {
                $program->attributes['slug'] = static::generateUniqueSlug($program->name ?? 'program', $program->id);
            }
        });
    }

    /**
     * Generate unique slug with title and 6-char random hash token.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'program';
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
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    /**
     * Periode perencanaan program.
     */
    public function planningPeriod(): BelongsTo
    {
        return $this->belongsTo(PlanningPeriod::class);
    }

    /**
     * Bidang penanggung jawab.
     */
    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    /**
     * User pimpinan yang menyetujui program.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Rincian kegiatan di bawah program ini.
     */
    public function kegiatans(): HasMany
    {
        return $this->hasMany(Kegiatan::class);
    }

    /**
     * Total Usulan Anggaran program ini.
     */
    public function getTotalUsulanAttribute(): float
    {
        return (float) $this->kegiatans->sum('anggaran_usulan');
    }

    /**
     * Total Anggaran NPHD (ditetapkan) program ini.
     */
    public function getTotalNphdAttribute(): float
    {
        return (float) $this->kegiatans->sum('anggaran_nphd');
    }

    /**
     * Selisih Anggaran = Usulan - NPHD.
     */
    public function getTotalSelisihAttribute(): float
    {
        return $this->total_usulan - $this->total_nphd;
    }

    /**
     * Persentase kelengkapan pengisian perencanaan (0 - 100%).
     */
    public function getProgressPercentageAttribute(): int
    {
        $kegiatans = $this->kegiatans()->with(['outputs', 'outcomes'])->get();

        $progress = 20; // 20% karena Program sudah dibuat

        if ($kegiatans->isNotEmpty()) {
            $progress += 20; // +20% ada minimal 1 Kegiatan
        }

        if ($kegiatans->sum('anggaran_usulan') > 0) {
            $progress += 20; // +20% usulan anggaran terisi
        }

        $hasOutput = $kegiatans->contains(fn ($k) => $k->outputs->isNotEmpty());
        if ($hasOutput) {
            $progress += 20; // +20% output terisi
        }

        $hasOutcome = $kegiatans->contains(fn ($k) => $k->outcomes->isNotEmpty());
        if ($hasOutcome) {
            $progress += 20; // +20% outcome terisi
        }

        return $progress;
    }

    /**
     * Cek apakah program masih dapat diedit oleh bidang.
     */
    public function isEditableByBidang(): bool
    {
        return in_array($this->status, ['draft', 'dalam_pengisian', 'revisi'], true);
    }

    /**
     * Cek apakah program sudah disahkan atau dikunci.
     */
    /**
     * Cek apakah program memiliki berkas TOR/Proposal terlampir.
     */
    public function hasTor(): bool
    {
        return ! empty($this->tor_file);
    }

    /**
     * Hitung jumlah kegiatan reguler dalam program ini yang masih perlu diupdate NPHD-nya.
     */
    public function pendingNphdKegiatansCount(): int
    {
        return $this->kegiatans->filter(fn ($k) => $k->needsNphdUpdate())->count();
    }

    /**
     * Hitung jumlah kegiatan dalam program ini yang sudah selesai diupdate NPHD-nya.
     */
    public function completedNphdKegiatansCount(): int
    {
        return $this->kegiatans->filter(fn ($k) => $k->isNphdUpdated())->count();
    }

    /**
     * Cek apakah seluruh kegiatan dalam program ini sudah selesai diupdate NPHD-nya.
     */
    public function isFullyNphdUpdated(): bool
    {
        if ($this->kegiatans->isEmpty()) {
            return false;
        }

        return $this->pendingNphdKegiatansCount() === 0;
    }

    /**
     * Hitung jumlah kegiatan dalam program ini yang belum memiliki target capaian / output.
     */
    public function pendingTargetKegiatansCount(): int
    {
        return $this->kegiatans->filter(fn ($k) => $k->needsTargetUpdate())->count();
    }

    /**
     * Hitung jumlah kegiatan dalam program ini yang sudah memiliki target capaian / output.
     */
    public function completedTargetKegiatansCount(): int
    {
        return $this->kegiatans->filter(fn ($k) => $k->hasOutputs())->count();
    }

    /**
     * Cek apakah seluruh kegiatan dalam program ini sudah lengkap target capaiannya.
     */
    public function isFullyTargetUpdated(): bool
    {
        if ($this->kegiatans->isEmpty()) {
            return false;
        }

        return $this->pendingTargetKegiatansCount() === 0;
    }
}
