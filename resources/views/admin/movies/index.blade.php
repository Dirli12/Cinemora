@extends('layouts.admin')

@section('title', 'Kelola Film')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Daftar Film</h5>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.movies.sync') }}" method="POST">
            @csrf
            <button class="btn btn-outline-warning btn-sm">
                <i class="bi bi-arrow-repeat"></i> Sync TMDB
            </button>
        </form>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Tambah Film
        </a>
    </div>
</div>

<div class="stat-card p-3">
    <table class="table table-dark table-hover">
        <thead>
            <tr class="text-secondary">
                <th>Poster</th>
                <th>Judul</th>
                <th>Genre</th>
                <th>Rating</th>
                <th>Rilis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
            <tr>
                <td>
                    <img src="{{ $movie->poster_url }}" style="width:40px;height:60px;object-fit:cover;border-radius:4px;">
                </td>
                <td class="align-middle">{{ Str::limit($movie->title, 40) }}</td>
                <td class="align-middle">
                    @foreach($movie->genres->take(2) as $g)
                    <span class="badge bg-secondary me-1">{{ $g->name }}</span>
                    @endforeach
                </td>
                <td class="align-middle">
                    <span class="text-warning"><i class="bi bi-star-fill"></i> {{ $movie->vote_average }}</span>
                </td>
                <td class="align-middle small text-secondary">
                    {{ $movie->release_date?->format('d M Y') }}
                </td>
                <td class="align-middle">
                    <a href="{{ route('admin.movies.edit', $movie) }}"
                       class="btn btn-sm btn-outline-primary me-1">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Hapus film ini?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $movies->links() }}
</div>
@endsection
