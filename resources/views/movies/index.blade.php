@extends('layouts.main')

@section('title', 'Film Populer')

@section('content')

{{-- Hero Section --}}
@if($featured)
<div class="hero d-flex align-items-end pb-5"
     style="background-image: url('{{ $featured->backdrop_url }}');">
    <div class="hero-overlay w-100 h-100 position-absolute top-0 start-0"></div>
    <div class="container position-relative">
        <div class="row">
            <div class="col-md-6">
                <h1 class="fw-bold display-5">{{ $featured->title }}</h1>
                <p class="text-secondary">{{ Str::limit($featured->overview, 150) }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('movies.show', $featured) }}" class="btn btn-primary">
                        <i class="bi bi-play-fill"></i> Lihat Detail
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="container py-5">

    {{-- Filter Genre --}}
    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="{{ route('home') }}"
           class="btn btn-sm {{ !request('genre') ? 'btn-primary' : 'btn-outline-secondary' }}">
            Semua
        </a>
        @foreach($genres as $g)
        <a href="{{ route('movies.search', ['genre' => $g->id]) }}"
           class="btn btn-sm btn-outline-secondary">
            {{ $g->name }}
        </a>
        @endforeach
    </div>

    <h2 class="section-title mb-4">Film Populer</h2>

    <div class="row g-3">
        @foreach($movies as $movie)
        <div class="col-6 col-md-3 col-lg-2">
            <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none">
                <div class="card card-movie h-100">
                    <img src="{{ $movie->poster_url }}" class="card-img-top" alt="{{ $movie->title }}">
                    <div class="card-body p-2">
                        <p class="card-title small fw-bold mb-1 text-white">{{ Str::limit($movie->title, 30) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-warning">
                                <i class="bi bi-star-fill"></i> {{ $movie->vote_average }}
                            </small>
                            <small class="text-secondary">
                                {{ $movie->release_date?->format('Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $movies->links() }}
    </div>

</div>
@endsection
