<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class AiSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'provider',
        'api_key_encrypted',
        'model',
        'endpoint_url',
        'temperature',
        'max_tokens',
        'is_active',
        'last_tested_at',
        'last_test_status',
        'last_test_message',
        'updated_by',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'api_key_encrypted',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'temperature' => 'decimal:2',
            'max_tokens' => 'integer',
            'is_active' => 'boolean',
            'last_tested_at' => 'datetime',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Ambil pengaturan AI aktif (atau buat default).
     */
    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'provider' => 'gemini',
                'model' => 'gemini-2.5-flash',
                'temperature' => 0.30,
                'max_tokens' => 2048,
                'is_active' => true,
            ]
        );
    }

    /**
     * Dekripsi API key secara aman di sisi server saja (fallback ke .env GEMINI_API_KEY).
     */
    public function getDecryptedApiKey(): ?string
    {
        if (! empty($this->api_key_encrypted)) {
            try {
                return Crypt::decryptString($this->api_key_encrypted);
            } catch (Throwable) {
                return null;
            }
        }

        $envKey = config('services.gemini.api_key');

        return is_string($envKey) && $envKey !== '' ? $envKey : null;
    }

    /**
     * Cek apakah API key sudah tersedia tanpa mengekspos nilainya.
     */
    public function hasApiKey(): bool
    {
        return ! empty($this->getDecryptedApiKey());
    }

    /**
     * Tampilkan bentuk masked API key untuk UI settings.
     */
    public function getMaskedApiKeyAttribute(): string
    {
        $key = $this->getDecryptedApiKey();
        if (! $key) {
            return 'Belum dikonfigurasi';
        }

        $len = strlen($key);
        if ($len <= 8) {
            return str_repeat('*', $len);
        }

        return substr($key, 0, 4).str_repeat('*', $len - 8).substr($key, -4);
    }
}
