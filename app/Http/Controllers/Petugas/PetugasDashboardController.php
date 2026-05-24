<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user', 'schedule.movie', 'schedule.studio', 'seats', 'payment')
            ->whereIn('status', ['paid', 'confirmed'])
            ->latest()
            ->paginate(20);

        return view('petugas.dashboard', compact('bookings'));
    }

    public function confirm(Booking $booking)
    {
        abort_if(!$booking->payment, 404, 'Bukti pembayaran belum diupload.');

        $booking->payment->update([
            'status'      => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function checkin(Booking $booking)
    {
        abort_if($booking->status !== 'confirmed', 403, 'Booking belum dikonfirmasi.');
        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Check-in berhasil.');
    }
}
