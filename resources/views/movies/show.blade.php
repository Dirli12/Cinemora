@extends('layouts.main')

@section('title', $movie->title)

@section('content')

{{-- Backdrop --}}
<div style="background-image: url('{{ $movie->backdrop_url }}'); background-size: cover; background-position: center; min-height: 400px; position: relative;">
    <div style="background: linear-gradient(to top, #0d0d0d 30%, rgba(0,0,0,.5)); position: absolute; inset: 0;"></div>
</div>

<div class="container" style="margin-top: -150px; position: relative;">
    <div class="row g-4">

        {{-- Poster --}}
        <div class="col-md-3">
            <img src="{{ $movie->poster_url }}" class="img-fluid rounded shadow" alt="{{ $movie->title }}">
        </div>

        {{-- Info --}}
        <div class="col-md-9">
            <h1 class="fw-bold">{{ $movie->title }}</h1>

            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach($movie->genres as $genre)
                    <span class="badge badge-genre">{{ $genre->name }}</span>
                @endforeach
            </div>

            <div class="d-flex gap-4 mb-3 text-secondary small">
                <span><i class="bi bi-star-fill text-warning"></i> {{ $movie->vote_average }}/10</span>
                @if($movie->duration)
                    <span><i class="bi bi-clock"></i> {{ $movie->duration }} menit</span>
                @endif
                @if($movie->release_date)
                    <span><i class="bi bi-calendar"></i> {{ $movie->release_date->format('d M Y') }}</span>
                @endif
            </div>

            <p class="text-secondary">{{ $movie->overview }}</p>

            <div class="d-flex gap-2">
                @if($movie->trailer_key)
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trailerModal">
                    <i class="bi bi-play-fill"></i> Tonton Trailer
                </button>
                @endif

            </div>
        </div>
    </div>

    {{-- Jadwal Tayang --}}
    <div class="mt-5">
        <h3 class="section-title mb-4">Jadwal Tayang</h3>

        @forelse($schedules as $date => $daySchedules)
        <div class="mb-4">
            <h6 class="text-secondary mb-3">
                {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
            </h6>
            <div class="d-flex flex-wrap gap-3">
                @foreach($daySchedules as $schedule)
                <div class="card bg-dark border-secondary p-3" style="min-width: 200px;">
                    <div class="fw-bold">{{ substr($schedule->show_time, 0, 5) }}</div>
                    <div class="small text-secondary">{{ $schedule->studio->name }}</div>
                    <div class="small text-secondary">{{ $schedule->studio->type }}</div>
                    <div class="text-warning fw-bold mt-1">
                        Rp {{ number_format($schedule->price, 0, ',', '.') }}
                    </div>
                    @auth
                        @if(auth()->user()->isManager() === false && auth()->user()->isAdmin() === false)
                            <a href="{{ route('booking.create', $schedule) }}"
                               class="btn btn-primary btn-sm mt-2">Pesan</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                           class="btn btn-outline-primary btn-sm mt-2">Daftar untuk Pesan</a>
                    @endauth
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <p class="text-secondary">Belum ada jadwal tayang tersedia.</p>
        @endforelse
    </div>
</div>

{{-- Trailer Modal --}}
@if($movie->trailer_key)
<div class="modal fade" id="trailerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">{{ $movie->title }} — Trailer</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="trailerFrame"
                            src="https://www.youtube.com/embed/{{ $movie->trailer_key }}"
                            allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    // Stop video saat modal ditutup
    document.getElementById('trailerModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('trailerFrame').src = document.getElementById('trailerFrame').src;
    });
</script>
@endpush
@endif

@endsection
