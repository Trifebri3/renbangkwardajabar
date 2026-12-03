<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiProvider implements AiProviderInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model = 'gemini-2.5-flash',
        protected float $temperature = 0.3,
        protected int $maxTokens = 2048
    ) {}

    /**
     * {@inheritDoc}
     */
    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $model = (string) ($options['model'] ?? $this->model);
        $temperature = (float) ($options['temperature'] ?? $this->temperature);
        $maxTokens = (int) ($options['max_tokens'] ?? $this->maxTokens);

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}";

        $response = Http::timeout(45)
            ->acceptJson()
            ->post($url, [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemPrompt],
                    ],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $userPrompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => $temperature,
                    'maxOutputTokens' => $maxTokens,
                ],
            ]);

        if (! $response->successful()) {
            $errMsg = $response->json('error.message') ?? ('HTTP '.$response->status());
            throw new RuntimeException('Gemini API error: '.$errMsg);
        }

        $json = $response->json();
        $text = (string) data_get($json, 'candidates.0.content.parts.0.text', '');
        $promptTokens = (int) data_get($json, 'usageMetadata.promptTokenCount', 0);
        $completionTokens = (int) data_get($json, 'usageMetadata.candidatesTokenCount', 0);

        return [
            'text' => trim($text),
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'model' => $model,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function testConnection(): array
    {
        $result = $this->generate(
            'Anda adalah asisten verifikasi koneksi sistem.',
            'Balas singkat dengan kalimat: Koneksi Gemini API aktif.',
            ['max_tokens' => 40, 'temperature' => 0.0]
        );

        return [
            'ok' => $result['text'] !== '',
            'message' => $result['text'] !== '' ? 'Terhubung ke Gemini API ('.$result['model'].').' : 'Respons kosong dari Gemini API.',
            'model' => $result['model'],
        ];
    }
}
