<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use App\Services\TmdbService;
use App\Services\GeminiService;

class MovieController extends Controller
{
    public function __construct(
        private TmdbService $tmdb,
        private GeminiService $gemini
    ) {}

    public function index()
    {
        $movies  = Movie::with('genres')->latest()->paginate(20);
        $genres  = Genre::all();
        $featured = Movie::inRandomOrder()->first();

        return view('movies.index', compact('movies', 'genres', 'featured'));
    }

    public function show(Movie $movie)
    {
        $movie->load('genres', 'schedules.studio');
        $schedules = $movie->schedules()
            ->where('show_date', '>=', today())
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get()
            ->groupBy(fn($s) => $s->show_date->format('Y-m-d'));

        return view('movies.show', compact('movie', 'schedules'));
    }

    public function search()
    {
        $q          = request('q');
        $genre      = request('genre');
        $ai         = request('ai') == 1;
        $isAiSearch = false;

        if ($ai && $q) {
            $allMovies = Movie::select('id', 'title', 'overview')->get();
            $matchedIds = $this->gemini->searchMovies($allMovies, $q);

            if (!empty($matchedIds)) {
                $idsString = implode(',', $matchedIds);

                $moviesQuery = Movie::with('genres')
                    ->whereIn('id', $matchedIds);

                if ($genre) {
                    $moviesQuery->whereHas('genres', fn($q2) => $q2->where('id', $genre));
                }

                $movies = $moviesQuery->orderByRaw("FIELD(id, {$idsString})")
                    ->paginate(20)
                    ->withQueryString();

                $isAiSearch = true;
            } else {
                session()->flash('warning', 'Pencarian AI tidak menemukan hasil yang cocok atau sedang sibuk. Beralih ke pencarian biasa.');
                $ai = false;
            }
        }

        if (!$isAiSearch) {
            $movies = Movie::with('genres')
                ->when($q, fn($query) => $query->where('title', 'like', "%{$q}%"))
                ->when($genre, fn($query) => $query->whereHas('genres', fn($q2) => $q2->where('id', $genre)))
                ->paginate(20)
                ->withQueryString();
        }

        $genres = Genre::all();

        return view('movies.search', compact('movies', 'genres', 'q', 'genre', 'ai'));
    }
}
