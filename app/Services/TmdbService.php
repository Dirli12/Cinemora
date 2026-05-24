<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TmdbService
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.tmdb.base_url', 'https://api.themoviedb.org/3');
        $this->apiKey  = config('services.tmdb.api_key', '');
    }

    private function get(string $endpoint, array $params = []): array
    {
        $response = Http::withoutVerifying()
            ->get($this->baseUrl . $endpoint, array_merge(['api_key' => $this->apiKey], $params));

        return $response->successful() ? $response->json() : [];
    }

    public function getPopularMovies(int $page = 1): array
    {
        return $this->get('/movie/popular', ['page' => $page]);
    }

    public function getMovieDetail(int $tmdbId): array
    {
        return $this->get("/movie/{$tmdbId}", ['append_to_response' => 'videos']);
    }

    public function getGenres(): array
    {
        return $this->get('/genre/movie/list');
    }

    public function searchMovies(string $query): array
    {
        return $this->get('/search/movie', ['query' => $query]);
    }

    public function getMoviesByGenre(int $genreId, int $page = 1): array
    {
        return $this->get('/discover/movie', ['with_genres' => $genreId, 'page' => $page]);
    }
}
