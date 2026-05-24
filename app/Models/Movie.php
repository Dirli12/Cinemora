<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'tmdb_id', 'title', 'overview', 'poster_path',
        'backdrop_path', 'vote_average', 'release_date',
        'trailer_key', 'duration',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    // Helper URL gambar
    public function getPosterUrlAttribute(): string
    {
        return $this->poster_path
            ? 'https://image.tmdb.org/t/p/w500' . $this->poster_path
            : 'https://via.placeholder.com/500x750?text=No+Poster';
    }

    public function getBackdropUrlAttribute(): string
    {
        return $this->backdrop_path
            ? 'https://image.tmdb.org/t/p/w1280' . $this->backdrop_path
            : '';
    }

    // Relasi
    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
