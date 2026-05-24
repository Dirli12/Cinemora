@extends('layouts.main')

@section('title', 'Cari Film')

@section('content')
<div class="container py-5">

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show bg-dark border-warning text-warning mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <form action="{{ route('movies.search') }}" method="GET" class="card bg-dark border-secondary p-3">
                <div class="d-flex gap-2">
                    <input type="text" name="q" class="form-control bg-dark text-white border-secondary"
                           placeholder="Cari judul atau ketik deskripsi/suasana film..." value="{{ $q }}">
                    <select name="genre" class="form-select bg-dark text-white border-secondary" style="max-width:180px;">
                        <option value="">Semua Genre</option>
                        @foreach($genres as $g)
                        <option value="{{ $g->id }}" {{ $genre == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary px-4" type="submit">Cari</button>
                </div>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="aiSearchSwitch" name="ai" value="1" {{ $ai ? 'checked' : '' }}>
                    <label class="form-check-label text-light small" for="aiSearchSwitch">
                        Cari dengan AI ✨ <span class="text-secondary">(Mencari berdasarkan makna/sinopsis film)</span>
                    </label>
                </div>
            </form>
        </div>
    </div>

    <p class="text-secondary d-flex align-items-center gap-2">
        @if($ai && $q)
            <span class="badge bg-primary"><i class="bi bi-cpu"></i> Hasil Pencarian AI</span>
        @endif
        Ditemukan {{ $movies->total() }} film
    </p>

    <div class="row g-3">
        @forelse($movies as $movie)
        <div class="col-6 col-md-3 col-lg-2">
            <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none">
                <div class="card card-movie h-100">
                    <img src="{{ $movie->poster_url }}" class="card-img-top" alt="{{ $movie->title }}">
                    <div class="card-body p-2">
                        <p class="small fw-bold mb-1 text-white">{{ Str::limit($movie->title, 30) }}</p>
                        <small class="text-warning">
                            <i class="bi bi-star-fill"></i> {{ $movie->vote_average }}
                        </small>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <p class="text-secondary">Film tidak ditemukan.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $movies->links() }}
    </div>

</div>
@endsection
