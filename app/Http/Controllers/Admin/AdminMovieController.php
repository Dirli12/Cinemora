<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Http\Request;

class AdminMovieController extends Controller
{
    public function __construct(private TmdbService $tmdb) {}

    public function index()
    {
        $movies = Movie::with('genres')->latest()->paginate(20);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.movies.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tmdb_id'      => 'required|integer',
            'title'        => 'required|string|max:255',
            'overview'     => 'nullable|string',
            'release_date' => 'nullable|date',
            'vote_average' => 'nullable|numeric|min:0|max:10',
            'duration'     => 'nullable|integer',
            'genre_ids'    => 'nullable|array',
        ]);

        $movie = Movie::create($request->only(
            'tmdb_id', 'title', 'overview', 'poster_path', 'backdrop_path',
            'vote_average', 'release_date', 'trailer_key', 'duration'
        ));

        if ($request->genre_ids) {
            $movie->genres()->sync($request->genre_ids);
        }

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(Movie $movie)
    {
        $genres = Genre::all();
        return view('admin.movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'vote_average' => 'nullable|numeric|min:0|max:10',
            'duration'     => 'nullable|integer',
        ]);

        $movie->update($request->only(
            'title', 'overview', 'poster_path', 'backdrop_path',
            'vote_average', 'release_date', 'trailer_key', 'duration'
        ));

        if ($request->genre_ids) {
            $movie->genres()->sync($request->genre_ids);
        }

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil diupdate.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return back()->with('success', 'Film berhasil dihapus.');
    }

    // Sync film terbaru dari TMDB
    public function sync()
    {
        $data = $this->tmdb->getPopularMovies();
        $count = 0;

        foreach ($data['results'] ?? [] as $item) {
            $detail = $this->tmdb->getMovieDetail($item['id']);
            $trailerKey = null;
            foreach ($detail['videos']['results'] ?? [] as $video) {
                if ($video['site'] === 'YouTube' && $video['type'] === 'Trailer') {
                    $trailerKey = $video['key'];
                    break;
                }
            }

            $movie = Movie::updateOrCreate(
                ['tmdb_id' => $item['id']],
                [
                    'title'         => $item['title'],
                    'overview'      => $item['overview'],
                    'poster_path'   => $item['poster_path'],
                    'backdrop_path' => $item['backdrop_path'],
                    'vote_average'  => $item['vote_average'],
                    'release_date'  => $item['release_date'] ?: null,
                    'trailer_key'   => $trailerKey,
                    'duration'      => $detail['runtime'] ?? null,
                ]
            );

            $genreIds = Genre::whereIn('tmdb_id', $item['genre_ids'])->pluck('id');
            $movie->genres()->sync($genreIds);
            $count++;
        }

        return back()->with('success', "{$count} film berhasil disync dari TMDB.");
    }
}
