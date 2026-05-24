@extends('layouts.main')

@section('title', 'Wishlist Saya')

@section('content')
<div class="container py-5">
    <h3 class="section-title mb-4">Wishlist Saya</h3>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3">
        @forelse($wishlists as $wishlist)
        <div class="col-6 col-md-3 col-lg-2">
            <div class="card card-movie h-100">
                <a href="{{ route('movies.show', $wishlist->movie) }}">
                    <img src="{{ $wishlist->movie->poster_url }}" class="card-img-top"
                         alt="{{ $wishlist->movie->title }}">
                </a>
                <div class="card-body p-2">
                    <p class="small fw-bold mb-1 text-white">
                        {{ Str::limit($wishlist->movie->title, 30) }}
                    </p>
                    <form action="{{ route('wishlist.toggle', $wishlist->movie) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger w-100">
                            <i class="bi bi-heart-fill"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-secondary">
            <i class="bi bi-heart display-4"></i>
            <p class="mt-3">Wishlist kamu masih kosong.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Lihat Film</a>
        </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $wishlists->links() }}
    </div>
</div>
@endsection
