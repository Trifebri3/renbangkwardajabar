<?php

namespace App\Services\Ai;

use App\Models\AiSetting;
use RuntimeException;

class AiManager
{
    /**
     * Buat instance provider aktif berdasarkan AiSetting server-side.
     */
    public function resolve(?AiSetting $setting = null): AiProviderInterface
    {
        $setting = $setting ?? AiSetting::current();

        if (! $setting->is_active) {
            throw new RuntimeException('Integrasi AI sedang dinonaktifkan pada Pengaturan AI.');
        }

        $apiKey = $setting->getDecryptedApiKey();
        if (empty($apiKey)) {
            throw new RuntimeException('API Key AI belum dikonfigurasi. Silakan atur di menu Pengaturan Sistem > Pengaturan AI.');
        }

        return match ($setting->provider) {
            'openai_compatible' => new OpenAiCompatibleProvider(
                apiKey: $apiKey,
                model: $setting->model ?: 'gpt-4o-mini',
                endpointUrl: $setting->endpoint_url ?: 'https://api.openai.com/v1/chat/completions',
                temperature: (float) $setting->temperature,
                maxTokens: (int) $setting->max_tokens,
            ),
            default => new GeminiProvider(
                apiKey: $apiKey,
                model: $setting->model ?: 'gemini-2.5-flash',
                temperature: (float) $setting->temperature,
                maxTokens: (int) $setting->max_tokens,
            ),
        };
    }
}
