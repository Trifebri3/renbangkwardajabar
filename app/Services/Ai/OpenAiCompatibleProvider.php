<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAiCompatibleProvider implements AiProviderInterface
{
    public function __construct(
        protected string $apiKey,
        protected string $model = 'gpt-4o-mini',
        protected string $endpointUrl = 'https://api.openai.com/v1/chat/completions',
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

        $response = Http::timeout(45)
            ->withToken($this->apiKey)
            ->acceptJson()
            ->post($this->endpointUrl, [
                'model' => $model,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        if (! $response->successful()) {
            $errMsg = $response->json('error.message') ?? ('HTTP '.$response->status());
            throw new RuntimeException('AI Provider error: '.$errMsg);
        }

        $json = $response->json();
        $text = (string) data_get($json, 'choices.0.message.content', '');

        return [
            'text' => trim($text),
            'prompt_tokens' => (int) data_get($json, 'usage.prompt_tokens', 0),
            'completion_tokens' => (int) data_get($json, 'usage.completion_tokens', 0),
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
            'Balas singkat: Koneksi AI aktif.',
            ['max_tokens' => 40, 'temperature' => 0.0]
        );

        return [
            'ok' => $result['text'] !== '',
            'message' => $result['text'] !== '' ? 'Terhubung ke provider ('.$result['model'].').' : 'Respons kosong.',
            'model' => $result['model'],
        ];
    }
}
