@extends('layouts.main')

@section('title', 'Riwayat Tiket')

@section('content')
<div class="container py-5">
    <h3 class="section-title mb-4">Riwayat Tiket Saya</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($bookings as $booking)
    <div class="card bg-dark border-secondary mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="{{ $booking->schedule->movie->poster_url }}"
                         class="img-fluid rounded" style="max-height:100px; object-fit:cover;"
                         alt="{{ $booking->schedule->movie->title }}">
                </div>
                <div class="col-md-7">
                    <h6 class="fw-bold mb-1">{{ $booking->schedule->movie->title }}</h6>
                    <small class="text-secondary d-block">
                        <i class="bi bi-calendar"></i>
                        {{ $booking->schedule->show_date->format('d M Y') }}
                        {{ substr($booking->schedule->show_time, 0, 5) }}
                    </small>
                    <small class="text-secondary d-block">
                        <i class="bi bi-building"></i> {{ $booking->schedule->studio->name }}
                    </small>
                    <small class="text-secondary d-block">
                        <i class="bi bi-grid"></i>
                        Kursi: {{ $booking->seats->pluck('label')->join(', ') }}
                    </small>
                    <small class="text-secondary">
                        Kode: <span class="text-white">{{ $booking->booking_code }}</span>
                    </small>
                </div>
                <div class="col-md-3 text-end">
                    <div class="fw-bold text-warning mb-2">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </div>
                    @php
                        $badge = match($booking->status) {
                            'pending'   => 'warning',
                            'paid'      => 'info',
                            'confirmed' => 'success',
                            'cancelled' => 'danger',
                            default     => 'secondary',
                        };
                    @endphp
                    <span class="badge bg-{{ $badge }} mb-2">{{ ucfirst($booking->status) }}</span>
                    <div>
                        <a href="{{ route('booking.detail', $booking) }}"
                           class="btn btn-sm btn-outline-primary">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-secondary">
        <i class="bi bi-ticket-perforated display-4"></i>
        <p class="mt-3">Belum ada riwayat booking.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Lihat Film</a>
    </div>
    @endforelse

    {{ $bookings->links() }}
</div>
@endsection
