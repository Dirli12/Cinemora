<?php

use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('user can search movies by title normally', function () {
    $movie1 = Movie::create([
        'tmdb_id' => 101,
        'title' => 'Interstellar',
        'overview' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
    ]);

    $movie2 = Movie::create([
        'tmdb_id' => 102,
        'title' => 'The Dark Knight',
        'overview' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.',
    ]);

    $response = $this->get(route('movies.search', ['q' => 'Interstellar']));

    $response->assertStatus(200);
    $response->assertSee('Interstellar');
    $response->assertDontSee('The Dark Knight');
});

test('user can search movies semantically using Gemini AI', function () {
    // Set API Key
    config(['services.gemini.api_key' => 'fake-api-key']);

    $movie1 = Movie::create([
        'tmdb_id' => 101,
        'title' => 'Interstellar',
        'overview' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
    ]);

    $movie2 = Movie::create([
        'tmdb_id' => 102,
        'title' => 'The Dark Knight',
        'overview' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.',
    ]);

    // Mock Gemini API Response
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            ['text' => json_encode(['matched_ids' => [$movie1->id]])]
                        ]
                    ]
                ]
            ]
        ], 200)
    ]);

    $response = $this->get(route('movies.search', [
        'q' => 'perjalanan ke luar angkasa',
        'ai' => 1
    ]));

    $response->assertStatus(200);
    $response->assertSee('Interstellar');
    $response->assertDontSee('The Dark Knight');
    $response->assertSee('Hasil Pencarian AI');
});

test('AI search falls back to normal search when Gemini API fails', function () {
    config(['services.gemini.api_key' => 'fake-api-key']);

    $movie1 = Movie::create([
        'tmdb_id' => 101,
        'title' => 'Interstellar',
        'overview' => 'A team of explorers travel through a wormhole in space.',
    ]);

    // Mock Gemini API failure (HTTP 500)
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500)
    ]);

    $response = $this->get(route('movies.search', [
        'q' => 'Interstellar',
        'ai' => 1
    ]));

    $response->assertStatus(200);
    $response->assertSee('Interstellar');
    $response->assertSessionHas('warning', 'Pencarian AI tidak menemukan hasil yang cocok atau sedang sibuk. Beralih ke pencarian biasa.');
});
