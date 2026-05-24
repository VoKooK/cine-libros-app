<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class MovieApiService
{
    private HttpClientInterface $httpClient;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function search(string $query): array
    {
        if (empty(trim($query))) {
            return [];
        }

        try {
            $response = $this->httpClient->request('GET', 'https://api.tvmaze.com/search/shows', [
                'query' => [
                    'q' => $query
                ]
            ]);

            $items = $response->toArray();
            $movies = [];

            foreach ($items as $item) {
                $show = $item['show'] ?? [];
                
                // Format rating
                $rating = $show['rating']['average'] ?? null;
                $genres = $show['genres'] ?? [];
                
                $movies[] = [
                    'id' => (string)($show['id'] ?? ''),
                    'title' => $show['name'] ?? 'Unknown Title',
                    'description' => isset($show['summary']) ? strip_tags($show['summary']) : 'No description available.',
                    'imageUrl' => $show['image']['medium'] ?? $show['image']['original'] ?? null,
                    'rating' => $rating,
                    'genres' => implode(', ', $genres),
                    'premiered' => $show['premiered'] ?? 'Unknown'
                ];
            }

            return $movies;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function get(string $apiId): ?array
    {
        try {
            $response = $this->httpClient->request('GET', "https://api.tvmaze.com/shows/{$apiId}");
            $show = $response->toArray();

            $rating = $show['rating']['average'] ?? null;
            $genres = $show['genres'] ?? [];

            return [
                'id' => (string)($show['id'] ?? ''),
                'title' => $show['name'] ?? 'Unknown Title',
                'description' => isset($show['summary']) ? strip_tags($show['summary']) : 'No description available.',
                'imageUrl' => $show['image']['original'] ?? $show['image']['medium'] ?? null,
                'rating' => $rating,
                'genres' => implode(', ', $genres),
                'premiered' => $show['premiered'] ?? 'Unknown'
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
