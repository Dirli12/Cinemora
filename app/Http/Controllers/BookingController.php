<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Schedule $schedule)
    {
        $schedule->load('movie', 'studio.seats');

        // Kursi yang sudah dipesan pada jadwal ini
        $bookedSeatIds = Seat::whereHas('bookings', function ($q) use ($schedule) {
            $q->where('schedule_id', $schedule->id)
              ->whereIn('status', ['pending', 'paid', 'confirmed']);
        })->pluck('id')->toArray();

        $seats = $schedule->studio->seats->groupBy('row');

        return view('booking.create', compact('schedule', 'seats', 'bookedSeatIds'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        $request->validate([
            'seat_ids'   => 'required|array|min:1|max:6',
            'seat_ids.*' => 'exists:seats,id',
        ]);

        // Cek kursi tidak bentrok
        $alreadyBooked = Seat::whereIn('id', $request->seat_ids)
            ->whereHas('bookings', fn($q) => $q->where('schedule_id', $schedule->id)
                ->whereIn('status', ['pending', 'paid', 'confirmed']))
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Beberapa kursi sudah dipesan, silakan pilih ulang.');
        }

        DB::transaction(function () use ($request, $schedule) {
            $total = $schedule->price * count($request->seat_ids);

            $booking = Booking::create([
                'user_id'     => auth()->id(),
                'schedule_id' => $schedule->id,
                'total_price' => $total,
                'status'      => 'pending',
            ]);

            $booking->seats()->attach($request->seat_ids);
        });

        return redirect()->route('booking.history')->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');
    }

    public function history()
    {
        $bookings = Booking::with('schedule.movie', 'schedule.studio', 'seats', 'payment')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }

    public function detail(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load('schedule.movie', 'schedule.studio', 'seats', 'payment');

        return view('booking.detail', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->status !== 'pending', 403, 'Booking sudah diproses.');

        $request->validate([
            'method' => 'required|string',
            'proof'  => 'required|image|max:2048',
        ]);

        $path = $request->file('proof')->store('payments', 'public');

        $booking->payment()->create([
            'amount' => $booking->total_price,
            'method' => $request->method,
            'proof'  => $path,
            'status' => 'pending',
        ]);

        $booking->update(['status' => 'paid']);

        return redirect()->route('booking.detail', $booking)->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi petugas.');
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->status !== 'pending', 403);

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('booking.history')->with('success', 'Booking dibatalkan.');
    }
}
