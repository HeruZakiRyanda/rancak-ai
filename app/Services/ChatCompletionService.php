<?php

namespace App\Services;

use App\Exceptions\AiProviderException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatCompletionService
{
    /**
     * @param  list<array{role: string, content: string}>  $history
     */
    public function reply(array $history, string $message): string
    {
        $apiKey = config('services.rancak_ai.api_key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new AiProviderException('Layanan AI belum dikonfigurasi.', 503);
        }

        $baseUrl = rtrim((string) config('services.rancak_ai.base_url'), '/');

        try {
            $response = Http::acceptJson()
                ->withToken($apiKey)
                ->connectTimeout(5)
                ->timeout(30)
                ->post($baseUrl.'/chat/completions', [
                    'model' => config('services.rancak_ai.model'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Anda adalah RANCAK AI, asisten budaya Minangkabau. Jawab dengan ramah dalam bahasa Indonesia. Jelaskan konteks adat secara hati-hati; jika tradisi memiliki variasi antar nagari atau Anda tidak yakin, nyatakan hal itu dan jangan mengarang fakta.',
                        ],
                        ...$history,
                        [
                            'role' => 'user',
                            'content' => $message,
                        ],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            throw new AiProviderException(
                'Layanan AI sedang tidak dapat dijangkau. Coba lagi nanti.',
                502,
                $exception,
            );
        }

        if (! $response->successful()) {
            Log::warning('RANCAK AI provider returned an unsuccessful response.', [
                'status' => $response->status(),
            ]);

            throw new AiProviderException(
                'Layanan AI sedang bermasalah. Coba lagi nanti.',
                502,
            );
        }

        $reply = $response->json('choices.0.message.content');

        if (! is_string($reply) || trim($reply) === '') {
            Log::warning('RANCAK AI provider returned an invalid response.');

            throw new AiProviderException(
                'Layanan AI mengembalikan respons yang tidak valid.',
                502,
            );
        }

        return trim($reply);
    }
}
