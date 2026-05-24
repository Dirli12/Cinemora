<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['booking_code', 'user_id', 'schedule_id', 'total_price', 'status'];

    // Auto-generate booking_code saat dibuat
    protected static function booted(): void
    {
        static::creating(function ($booking) {
            $booking->booking_code = 'BK-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function seats()
    {
        return $this->belongsToMany(Seat::class, 'booking_seat');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
