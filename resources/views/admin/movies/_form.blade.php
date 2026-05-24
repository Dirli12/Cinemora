    <div class="row g-3">
    <div class="col-md-4">
        <label class="form-label text-secondary small">TMDB ID</label>
        <input type="number" name="tmdb_id" class="form-control bg-dark text-white border-secondary"
               value="{{ old('tmdb_id', $movie->tmdb_id ?? '') }}" required>
    </div>
    <div class="col-md-8">
        <label class="form-label text-secondary small">Judul</label>
        <input type="text" name="title" class="form-control bg-dark text-white border-secondary"
               value="{{ old('title', $movie->title ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label text-secondary small">Rating (0-10)</label>
        <input type="number" name="vote_average" step="0.1" min="0" max="10"
               class="form-control bg-dark text-white border-secondary"
               value="{{ old('vote_average', $movie->vote_average ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label text-secondary small">Deskripsi</label>
        <textarea name="overview" rows="4"
                  class="form-control bg-dark text-white border-secondary">{{ old('overview', $movie->overview ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label text-secondary small">Tanggal Rilis</label>
        <input type="date" name="release_date" class="form-control bg-dark text-white border-secondary"
               value="{{ old('release_date', isset($movie) ? $movie->release_date?->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label text-secondary small">Durasi (menit)</label>
        <input type="number" name="duration" class="form-control bg-dark text-white border-secondary"
               value="{{ old('duration', $movie->duration ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label text-secondary small">Trailer YouTube Key</label>
        <input type="text" name="trailer_key" class="form-control bg-dark text-white border-secondary"
               value="{{ old('trailer_key', $movie->trailer_key ?? '') }}" placeholder="contoh: dQw4w9WgXcQ">
    </div>
    <div class="col-md-6">
        <label class="form-label text-secondary small">Poster Path</label>
        <input type="text" name="poster_path" class="form-control bg-dark text-white border-secondary"
               value="{{ old('poster_path', $movie->poster_path ?? '') }}" placeholder="/xxxx.jpg">
    </div>
    <div class="col-md-6">
        <label class="form-label text-secondary small">Backdrop Path</label>
        <input type="text" name="backdrop_path" class="form-control bg-dark text-white border-secondary"
               value="{{ old('backdrop_path', $movie->backdrop_path ?? '') }}" placeholder="/xxxx.jpg">
    </div>
    <div class="col-12">
        <label class="form-label text-secondary small">Genre</label>
        <div class="d-flex flex-wrap gap-2">
            @foreach($genres as $genre)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="genre_ids[]"
                       value="{{ $genre->id }}" id="genre_{{ $genre->id }}"
                       {{ isset($movie) && $movie->genres->contains($genre->id) ? 'checked' : '' }}>
                <label class="form-check-label text-secondary small" for="genre_{{ $genre->id }}">
                    {{ $genre->name }}
                </label>
            </div>
            @endforeach
        </div>
    </div>
</div>
