<?php

namespace App\Services\Ai;

interface AiProviderInterface
{
    /**
     * Kirim prompt ke provider AI dan kembalikan hasil terstruktur.
     *
     * @param  array<string, mixed>  $options
     * @return array{text: string, prompt_tokens: int, completion_tokens: int, model: string}
     */
    public function generate(string $systemPrompt, string $userPrompt, array $options = []): array;

    /**
     * Uji koneksi ke provider AI.
     *
     * @return array{ok: bool, message: string, model: string}
     */
    public function testConnection(): array;
}
