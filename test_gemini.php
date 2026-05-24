<?php

use App\Services\GeminiService;
use App\Models\Movie;

$gemini = new GeminiService();
$movies = Movie::select('id', 'title', 'overview')->limit(10)->get();
$result = $gemini->searchMovies($movies, 'film animasi hewan');

echo "Matched IDs: " . json_encode($result) . "\n";

if (empty($result)) {
    echo "No results returned. Check laravel.log for errors.\n";
} else {
    $matched = Movie::whereIn('id', $result)->pluck('title');
    echo "Matched Movies:\n";
    foreach ($matched as $title) {
        echo "  - {$title}\n";
    }
}
