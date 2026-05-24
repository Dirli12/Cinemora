@extends('layouts.panel')

@section('title', 'Dashboard Petugas')

@section('content')

<h5 class="fw-bold mb-4">Daftar Booking Masuk</h5>

<div class="stat-card p-3">
    <table class="table table-dark table-hover">
        <thead>
            <tr class="text-secondary">
                <th>Kode</th>
                <th>User</th>
                <th>Film</th>
                <th>Jadwal</th>
                <th>Kursi</th>
                <th>Total</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
            <tr>
                <td class="small">{{ $booking->booking_code }}</td>
                <td class="small">{{ $booking->user->name }}</td>
                <td class="small">{{ Str::limit($booking->schedule->movie->title, 20) }}</td>
                <td class="small">
                    {{ $booking->schedule->show_date->format('d M') }}
                    {{ substr($booking->schedule->show_time, 0, 5) }}
                </td>
                <td class="small">{{ $booking->seats->pluck('label')->join(', ') }}</td>
                <td class="small text-warning">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
                <td>
                    @if($booking->payment?->proof)
                    <a href="{{ asset('storage/' . $booking->payment->proof) }}" target="_blank">
                        <img src="{{ asset('storage/' . $booking->payment->proof) }}"
                             style="width:40px;height:40px;object-fit:cover;border-radius:4px;">
                    </a>
                    @else
                    <span class="text-secondary small">-</span>
                    @endif
                </td>
                <td>
                    @php
                        $badge = match($booking->status) {
                            'paid'      => 'info',
                            'confirmed' => 'success',
                            default     => 'secondary',
                        };
                    @endphp
                    <span class="badge bg-{{ $badge }}">{{ ucfirst($booking->status) }}</span>
                </td>
                <td>
                    @if($booking->status === 'paid')
                    <form action="{{ route('petugas.booking.confirm', $booking) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-success">
                            <i class="bi bi-check-lg"></i> Konfirmasi
                        </button>
                    </form>
                    @elseif($booking->status === 'confirmed')
                    <span class="text-success small"><i class="bi bi-check-circle"></i> Terverifikasi</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center text-secondary py-4">Belum ada booking masuk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{ $bookings->links() }}
</div>

@endsection
