@extends('layouts.main')

@section('title', 'Pilih Kursi')

@section('content')
<div class="container py-5">

    <div class="row g-4">
        {{-- Info Film & Jadwal --}}
        <div class="col-md-4">
            <div class="card bg-dark border-secondary">
                <img src="{{ $schedule->movie->poster_url }}" class="card-img-top" alt="{{ $schedule->movie->title }}">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $schedule->movie->title }}</h5>
                    <p class="text-secondary small mb-1">
                        <i class="bi bi-calendar"></i>
                        {{ $schedule->show_date->format('d M Y') }}
                    </p>
                    <p class="text-secondary small mb-1">
                        <i class="bi bi-clock"></i>
                        {{ substr($schedule->show_time, 0, 5) }}
                    </p>
                    <p class="text-secondary small mb-1">
                        <i class="bi bi-building"></i>
                        {{ $schedule->studio->name }} ({{ $schedule->studio->type }})
                    </p>
                    <p class="text-warning fw-bold">
                        Rp {{ number_format($schedule->price, 0, ',', '.') }} / kursi
                    </p>
                </div>
            </div>

            {{-- Legenda --}}
            <div class="card bg-dark border-secondary mt-3 p-3">
                <div class="d-flex gap-3 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <div class="seat-btn btn seat-available rounded" style="width:30px;height:30px;"></div>
                        <small>Tersedia</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="seat-btn btn seat-selected rounded" style="width:30px;height:30px;"></div>
                        <small>Dipilih</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="seat-btn btn seat-booked rounded" style="width:30px;height:30px;"></div>
                        <small>Terisi</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pilih Kursi --}}
        <div class="col-md-8">
            <h4 class="section-title mb-4">Pilih Kursi</h4>

            {{-- Layar --}}
            <div class="text-center mb-4">
                <div class="bg-secondary rounded py-2 px-5 d-inline-block text-dark fw-bold small">
                    LAYAR
                </div>
            </div>

            <form action="{{ route('booking.store', $schedule) }}" method="POST" id="bookingForm">
                @csrf
                <div id="seatMap">
                    @foreach($seats as $row => $rowSeats)
                    <div class="d-flex align-items-center gap-2 mb-2 justify-content-center">
                        <span class="text-secondary fw-bold" style="width:20px;">{{ $row }}</span>
                        @foreach($rowSeats as $seat)
                        @php $isBooked = in_array($seat->id, $bookedSeatIds); @endphp
                        <button type="button"
                                class="btn seat-btn rounded {{ $isBooked ? 'seat-booked' : 'seat-available' }}"
                                data-seat-id="{{ $seat->id }}"
                                data-label="{{ $seat->label }}"
                                {{ $isBooked ? 'disabled' : '' }}
                                onclick="toggleSeat(this)">
                            {{ $seat->number }}
                        </button>
                        @endforeach
                    </div>
                    @endforeach
                </div>

                <div id="selectedInfo" class="mt-4 p-3 bg-dark border border-secondary rounded d-none">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-secondary">Kursi dipilih:</small>
                            <span id="selectedLabels" class="fw-bold ms-2"></span>
                        </div>
                        <div>
                            <small class="text-secondary">Total:</small>
                            <span id="totalPrice" class="fw-bold text-warning ms-2"></span>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-ticket-perforated"></i> Pesan Sekarang
                        </button>
                    </div>
                </div>

                <div id="hiddenInputs"></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const price = {{ $schedule->price }};
    let selected = [];

    function toggleSeat(btn) {
        const id    = btn.dataset.seatId;
        const label = btn.dataset.label;

        if (btn.classList.contains('seat-selected')) {
            btn.classList.replace('seat-selected', 'seat-available');
            selected = selected.filter(s => s.id !== id);
        } else {
            if (selected.length >= 6) {
                alert('Maksimal 6 kursi per booking.');
                return;
            }
            btn.classList.replace('seat-available', 'seat-selected');
            selected.push({ id, label });
        }

        updateInfo();
    }

    function updateInfo() {
        const info = document.getElementById('selectedInfo');
        const inputs = document.getElementById('hiddenInputs');

        if (selected.length === 0) {
            info.classList.add('d-none');
            inputs.innerHTML = '';
            return;
        }

        info.classList.remove('d-none');
        document.getElementById('selectedLabels').textContent = selected.map(s => s.label).join(', ');
        document.getElementById('totalPrice').textContent =
            'Rp ' + (price * selected.length).toLocaleString('id-ID');

        inputs.innerHTML = selected.map(s =>
            `<input type="hidden" name="seat_ids[]" value="${s.id}">`
        ).join('');
    }
</script>
@endpush
