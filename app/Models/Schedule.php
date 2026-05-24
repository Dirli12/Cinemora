<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['movie_id', 'studio_id', 'show_date', 'show_time', 'price'];

    protected $casts = [
        'show_date' => 'date',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Kursi yang sudah dipesan pada jadwal ini
    public function bookedSeats()
    {
        return Seat::whereHas('bookings', function ($q) {
            $q->whereHas('schedule', fn($q) => $q->where('id', $this->id))
              ->whereIn('status', ['pending', 'paid', 'confirmed']);
        });
    }
}
