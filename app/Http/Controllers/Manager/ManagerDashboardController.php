<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue'   => Booking::whereIn('status', ['paid', 'confirmed'])->sum('total_price'),
            'total_bookings'  => Booking::count(),
            'confirmed'       => Booking::where('status', 'confirmed')->count(),
            'pending'         => Booking::where('status', 'pending')->count(),
            'total_users'     => User::where('role', 'user')->count(),
            'total_movies'    => Movie::count(),
        ];

        // Pendapatan per bulan (6 bulan terakhir)
        $monthlyRevenue = Booking::whereIn('status', ['paid', 'confirmed'])
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_price) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();

        // Film paling banyak dibooking
        $popularMovies = Movie::withCount(['schedules as booking_count' => function ($q) {
            $q->withCount('bookings')->orderByDesc('bookings_count');
        }])
        ->withCount('schedules')
        ->orderByDesc('schedules_count')
        ->take(10)
        ->get();

        // Booking terbaru
        $recentBookings = Booking::with('user', 'schedule.movie')
            ->latest()->take(10)->get();

        return view('manager.dashboard', compact('stats', 'monthlyRevenue', 'popularMovies', 'recentBookings'));
    }
}
