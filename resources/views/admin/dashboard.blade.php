@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Total User</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['users']) }}</div>
                </div>
                <div class="icon bg-primary bg-opacity-25 text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Total Film</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['movies']) }}</div>
                </div>
                <div class="icon bg-warning bg-opacity-25 text-warning">
                    <i class="bi bi-film"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Total Booking</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['bookings']) }}</div>
                </div>
                <div class="icon bg-info bg-opacity-25 text-info">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Total Pendapatan</div>
                    <div class="fs-3 fw-bold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
                </div>
                <div class="icon bg-success bg-opacity-25 text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Booking Terbaru --}}
    <div class="col-md-8">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3">Booking Terbaru</h6>
            <table class="table table-dark table-hover table-sm">
                <thead>
                    <tr class="text-secondary">
                        <th>Kode</th>
                        <th>User</th>
                        <th>Film</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr>
                        <td class="small">{{ $booking->booking_code }}</td>
                        <td class="small">{{ $booking->user->name }}</td>
                        <td class="small">{{ Str::limit($booking->schedule->movie->title, 25) }}</td>
                        <td class="small">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-status-{{ $booking->status }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Film Populer --}}
    <div class="col-md-4">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3">Film Terbanyak Jadwal</h6>
            @foreach($popularMovies as $movie)
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $movie->poster_url }}" style="width:40px;height:60px;object-fit:cover;border-radius:4px;">
                <div>
                    <div class="small fw-bold">{{ Str::limit($movie->title, 25) }}</div>
                    <div class="text-secondary" style="font-size:.75rem;">
                        {{ $movie->schedules_count }} jadwal
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
