<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class BookApiService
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
            $response = $this->httpClient->request('GET', 'https://www.googleapis.com/books/v1/volumes', [
                'query' => [
                    'q' => $query,
                    'maxResults' => 20
                ]
            ]);

            $data = $response->toArray();
            $items = $data['items'] ?? [];

            $books = [];
            foreach ($items as $item) {
                $volumeInfo = $item['volumeInfo'] ?? [];
                
                // Fix potential insecure image links from Google Books API
                $imageUrl = $volumeInfo['imageLinks']['thumbnail'] ?? $volumeInfo['imageLinks']['smallThumbnail'] ?? null;
                if ($imageUrl) {
                    $imageUrl = str_replace('http://', 'https://', $imageUrl);
                }

                $books[] = [
                    'id' => $item['id'],
                    'title' => $volumeInfo['title'] ?? 'Unknown Title',
                    'authors' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Unknown Author',
                    'description' => $volumeInfo['description'] ?? 'No description available.',
                    'imageUrl' => $imageUrl,
                    'publishedDate' => $volumeInfo['publishedDate'] ?? 'Unknown',
                    'categories' => $volumeInfo['categories'] ?? []
                ];
            }

            return $books;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function get(string $apiId): ?array
    {
        try {
            $response = $this->httpClient->request('GET', "https://www.googleapis.com/books/v1/volumes/{$apiId}");
            $item = $response->toArray();
            $volumeInfo = $item['volumeInfo'] ?? [];

            $imageUrl = $volumeInfo['imageLinks']['thumbnail'] ?? $volumeInfo['imageLinks']['smallThumbnail'] ?? null;
            if ($imageUrl) {
                $imageUrl = str_replace('http://', 'https://', $imageUrl);
            }

            return [
                'id' => $item['id'],
                'title' => $volumeInfo['title'] ?? 'Unknown Title',
                'authors' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Unknown Author',
                'description' => $volumeInfo['description'] ?? 'No description available.',
                'imageUrl' => $imageUrl,
                'publishedDate' => $volumeInfo['publishedDate'] ?? 'Unknown',
                'categories' => $volumeInfo['categories'] ?? []
            ];
        } catch (\Exception $e) {
            return null;
        }
    }
}
