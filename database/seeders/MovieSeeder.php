<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $tmdb = new TmdbService();

        // 1. Sync genres dari TMDB
        $this->command->info('Syncing genres...');
        $genreData = $tmdb->getGenres();

        foreach ($genreData['genres'] ?? [] as $g) {
            Genre::updateOrCreate(
                ['tmdb_id' => $g['id']],
                ['name'    => $g['name']]
            );
        }

        // 2. Sync film populer (3 halaman = ~60 film)
        $this->command->info('Syncing popular movies...');
        for ($page = 1; $page <= 3; $page++) {
            $data = $tmdb->getPopularMovies($page);

            foreach ($data['results'] ?? [] as $item) {
                // Ambil detail film untuk dapat trailer & durasi
                $detail = $tmdb->getMovieDetail($item['id']);

                // Cari trailer YouTube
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

                // Attach genres ke movie
                $genreIds = Genre::whereIn('tmdb_id', $item['genre_ids'])->pluck('id');
                $movie->genres()->sync($genreIds);
            }

            $this->command->info("Page {$page} done.");
        }

        $this->command->info('Movies synced: ' . Movie::count());
    }
}
