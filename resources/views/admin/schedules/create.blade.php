@extends('layouts.admin')
@section('title', 'Tambah Jadwal')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="stat-card p-4">
            <h6 class="fw-bold mb-4">Tambah Jadwal Tayang</h6>
            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary small">Film</label>
                    <select name="movie_id" class="form-select bg-dark text-white border-secondary" required>
                        <option value="">Pilih Film</option>
                        @foreach($movies as $m)
                        <option value="{{ $m->id }}" {{ old('movie_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Studio</label>
                    <select name="studio_id" class="form-select bg-dark text-white border-secondary" required>
                        <option value="">Pilih Studio</option>
                        @foreach($studios as $s)
                        <option value="{{ $s->id }}" {{ old('studio_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->name }} ({{ $s->type }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Tanggal</label>
                        <input type="date" name="show_date" class="form-control bg-dark text-white border-secondary"
                               value="{{ old('show_date') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-secondary small">Jam</label>
                        <input type="time" name="show_time" class="form-control bg-dark text-white border-secondary"
                               value="{{ old('show_time') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control bg-dark text-white border-secondary"
                           value="{{ old('price', 50000) }}" required>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
