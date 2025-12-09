<?php
declare(strict_types=1);

namespace App\Services;

use GuzzleHttp\Client;

class NewsClient
{
    private Client $http;

    public function __construct(?Client $client = null)
    {
        $this->http = $client ?? new Client(['timeout' => 8.0]);
    }

    public function topHeadlines(string $query = '', int $limit = 5): array
    {
        $apiKey = env('NEWS_API_KEY');
        if (!$apiKey) {
            return [];
        }

        $url = 'https://newsapi.org/v2/everything';
        $resp = $this->http->get($url, [
            'query' => [
                'q' => $query ?: 'technology',
                'pageSize' => $limit,
                'language' => 'fr',
                'apiKey' => $apiKey,
            ],
        ]);

        $data = json_decode((string)$resp->getBody(), true);
        return $data['articles'] ?? [];
    }
}

