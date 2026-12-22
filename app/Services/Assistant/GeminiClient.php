<?php

namespace App\Services\Assistant;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Minimal server-side client for the Gemini generateContent API that asks for
 * structured JSON output. Models from config('services.gemini.models') are
 * tried in order; the next one is used when a model errors, times out or is
 * rate limited, all within one overall time budget. The API key never leaves
 * the server.
 */
class GeminiClient
{
    private const ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent';

    /**
     * Tried in order per model: a model that rejects a thinking level is retried
     * with the next one, ending with no thinking setting at all.
     */
    private const THINKING_LEVELS = ['minimal', 'low', null];

    public function isConfigured(): bool
    {
        return filled(config('services.gemini.key')) && $this->models() !== [];
    }

    /**
     * @param  array<int, array{role: 'user'|'model', text: string}>  $conversation
     * @param  array<string, mixed>  $responseSchema
     * @return array<string, mixed>|null Decoded JSON, or null when every model failed.
     */
    public function generateJson(string $systemInstruction, array $conversation, array $responseSchema): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $payload = [
            'system_instruction' => ['parts' => [['text' => $systemInstruction]]],
            'contents' => array_map(fn (array $turn) => [
                'role' => $turn['role'],
                'parts' => [['text' => $turn['text']]],
            ], $conversation),
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 512,
                'responseMimeType' => 'application/json',
                'responseSchema' => $responseSchema,
            ],
        ];

        $deadline = microtime(true) + (float) config('services.gemini.timeout', 12);

        foreach ($this->models() as $model) {
            // Thinking makes Gemini 3 models far slower; ask for as little as each model allows.
            foreach (self::THINKING_LEVELS as $thinkingLevel) {
                $remaining = $deadline - microtime(true);

                if ($remaining < 1) {
                    Log::warning('Gemini time budget used up; falling back to keyword search.');

                    return null;
                }

                $body = $payload;

                if ($thinkingLevel !== null) {
                    $body['generationConfig']['thinkingConfig'] = ['thinkingLevel' => $thinkingLevel];
                }

                try {
                    $response = Http::withHeaders(['x-goog-api-key' => (string) config('services.gemini.key')])
                        // Google refuses this server's IPv6 address, so always connect over IPv4.
                        ->withOptions(['force_ip_resolve' => 'v4'])
                        ->acceptJson()
                        ->connectTimeout((int) min(5, ceil($remaining)))
                        ->timeout((int) max(1, floor($remaining)))
                        ->post(sprintf(self::ENDPOINT, rawurlencode($model)), $body);
                } catch (ConnectionException $exception) {
                    Log::warning('Gemini request failed to connect.', ['model' => $model, 'error' => $exception->getMessage()]);

                    continue 2;
                }

                if ($response->status() === 400 && str_contains(mb_strtolower((string) $response->json('error.message')), 'thinking')) {
                    continue;
                }

                if ($response->failed()) {
                    Log::warning('Gemini request failed.', ['model' => $model, 'status' => $response->status(), 'error' => $response->json('error.message')]);

                    continue 2;
                }

                $decoded = json_decode((string) $response->json('candidates.0.content.parts.0.text', ''), true);

                if (is_array($decoded)) {
                    return $decoded;
                }

                Log::warning('Gemini returned an unusable response.', ['model' => $model, 'finish_reason' => $response->json('candidates.0.finishReason')]);

                continue 2;
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    protected function models(): array
    {
        return array_values(array_filter((array) config('services.gemini.models', [])));
    }
}
