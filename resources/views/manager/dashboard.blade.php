@extends('layouts.panel')

@section('title', 'Dashboard Manager')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card p-4">
            <div class="text-secondary small">Total Pendapatan</div>
            <div class="fs-4 fw-bold text-warning">
                Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-4">
            <div class="text-secondary small">Total Booking</div>
            <div class="fs-4 fw-bold">{{ number_format($stats['total_bookings']) }}</div>
            <div class="small mt-1">
                <span class="text-success">{{ $stats['confirmed'] }} confirmed</span> ·
                <span class="text-warning">{{ $stats['pending'] }} pending</span>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card p-4">
            <div class="text-secondary small">Total User</div>
            <div class="fs-4 fw-bold">{{ number_format($stats['total_users']) }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card p-4">
            <div class="text-secondary small">Total Film</div>
            <div class="fs-4 fw-bold">{{ number_format($stats['total_movies']) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Grafik Pendapatan --}}
    <div class="col-md-7">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3">Pendapatan 6 Bulan Terakhir</h6>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>

    {{-- Film Populer --}}
    <div class="col-md-5">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3">Film Terbanyak Jadwal</h6>
            @foreach($popularMovies as $movie)
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $movie->poster_url }}"
                     style="width:36px;height:54px;object-fit:cover;border-radius:4px;">
                <div class="flex-grow-1">
                    <div class="small fw-bold">{{ Str::limit($movie->title, 28) }}</div>
                    <div class="progress mt-1" style="height:4px;">
                        <div class="progress-bar bg-danger"
                             style="width:{{ min(100, $movie->schedules_count * 10) }}%"></div>
                    </div>
                </div>
                <span class="text-secondary small">{{ $movie->schedules_count }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Booking Terbaru --}}
    <div class="col-12">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-3">Transaksi Terbaru</h6>
            <table class="table table-dark table-hover table-sm">
                <thead>
                    <tr class="text-secondary">
                        <th>Kode</th><th>User</th><th>Film</th><th>Total</th><th>Status</th><th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr>
                        <td class="small">{{ $booking->booking_code }}</td>
                        <td class="small">{{ $booking->user->name }}</td>
                        <td class="small">{{ Str::limit($booking->schedule->movie->title, 25) }}</td>
                        <td class="small text-warning">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td>
                            @php
                                $badge = match($booking->status) {
                                    'pending'   => 'warning',
                                    'paid'      => 'info',
                                    'confirmed' => 'success',
                                    'cancelled' => 'danger',
                                    default     => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td class="small text-secondary">{{ $booking->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyRevenue->map(fn($r) => date('M Y', mktime(0,0,0,$r->month,1,$r->year)))) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($monthlyRevenue->pluck('total')) !!},
                backgroundColor: 'rgba(229, 9, 20, 0.7)',
                borderColor: '#e50914',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#aaa' }, grid: { color: '#222' } },
                y: { ticks: { color: '#aaa' }, grid: { color: '#222' } }
            }
        }
    });
</script>
@endpush
