<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'    => User::count(),
            'movies'   => Movie::count(),
            'schedules'=> Schedule::count(),
            'bookings' => Booking::count(),
            'revenue'  => Booking::whereIn('status', ['paid', 'confirmed'])->sum('total_price'),
        ];

        $recentBookings = Booking::with('user', 'schedule.movie')
            ->latest()->take(8)->get();

        $popularMovies = Movie::withCount('schedules')
            ->orderByDesc('schedules_count')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'popularMovies'));
    }
}
