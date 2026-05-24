@extends('layouts.main')

@section('title', 'Detail Booking')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card bg-dark border-secondary">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Booking</h5>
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
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <img src="{{ $booking->schedule->movie->poster_url }}"
                                 class="img-fluid rounded" alt="{{ $booking->schedule->movie->title }}">
                        </div>
                        <div class="col-md-8">
                            <h5 class="fw-bold">{{ $booking->schedule->movie->title }}</h5>
                            <table class="table table-dark table-sm">
                                <tr>
                                    <td class="text-secondary">Kode Booking</td>
                                    <td class="fw-bold">{{ $booking->booking_code }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary">Tanggal</td>
                                    <td>{{ $booking->schedule->show_date->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary">Jam</td>
                                    <td>{{ substr($booking->schedule->show_time, 0, 5) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary">Studio</td>
                                    <td>{{ $booking->schedule->studio->name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary">Kursi</td>
                                    <td>{{ $booking->seats->pluck('label')->join(', ') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary">Total</td>
                                    <td class="text-warning fw-bold">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Upload Pembayaran --}}
                    @if($booking->status === 'pending')
                    <hr class="border-secondary">
                    <h6 class="mb-3">Upload Bukti Pembayaran</h6>
                    <form action="{{ route('booking.pay', $booking) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <select name="method" class="form-select bg-dark text-white border-secondary" required>
                                    <option value="">Pilih Metode</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="cash">Cash</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="file" name="proof" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-upload"></i> Kirim Bukti
                                </button>
                            </div>
                        </div>
                    </form>

                    <form action="{{ route('booking.cancel', $booking) }}" method="POST" class="mt-2">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                onclick="return confirm('Batalkan booking ini?')">
                            Batalkan Booking
                        </button>
                    </form>
                    @endif

                    {{-- Info Pembayaran --}}
                    @if($booking->payment)
                    <hr class="border-secondary">
                    <h6 class="mb-2">Info Pembayaran</h6>
                    <p class="text-secondary small mb-1">Metode: {{ $booking->payment->method }}</p>
                    <p class="text-secondary small mb-1">
                        Status:
                        <span class="badge bg-{{ $booking->payment->status === 'verified' ? 'success' : 'warning' }}">
                            {{ ucfirst($booking->payment->status) }}
                        </span>
                    </p>
                    @if($booking->payment->proof)
                    <img src="{{ asset('storage/' . $booking->payment->proof) }}"
                         class="img-fluid rounded mt-2" style="max-height:200px;" alt="Bukti Bayar">
                    @endif
                    @endif
                </div>
            </div>

            <a href="{{ route('booking.history') }}" class="btn btn-outline-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
