<?php
declare(strict_types=1);

namespace App\Services;

use GuzzleHttp\Client;

class LLMClient
{
    private Client $http;

    public function __construct(?Client $client = null)
    {
        $this->http = $client ?? new Client(['timeout' => 12.0]);
    }

    /**
     * Envoie un prompt au LLM choisi.
     * À adapter selon le fournisseur (OpenAI, Mistral, etc.).
     */
    public function generate(array $messages, string $model = null): array
    {
        $apiKey = env('LLM_API_KEY');
        $model ??= env('LLM_MODEL', 'gpt-4o-mini');

        if (!$apiKey) {
            return ['error' => 'LLM_API_KEY manquant'];
        }

        $resp = $this->http->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.6,
            ],
        ]);

        $data = json_decode((string)$resp->getBody(), true);
        return $data['choices'][0]['message'] ?? [];
    }
}

